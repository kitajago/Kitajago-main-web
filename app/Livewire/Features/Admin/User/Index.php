<?php

namespace App\Livewire\Features\Admin\User;

use App\Http\Controllers\LearningDocumentController;
use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Index extends Component
{
    use WithPagination;

    public string $terms = '';

    public string $privacy = '';

    public function mount(): void
    {
        $policies = DB::table('portal_settings')->whereIn('key', ['terms', 'privacy'])->pluck('value', 'key');
        $this->terms = $policies['terms'] ?? '';
        $this->privacy = $policies['privacy'] ?? '';
        if ($id = request()->integer('student')) {
            $this->selectUser(User::where('role', 'participant')->findOrFail($id)->id);
        }
    }

    public function savePolicies(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate(['terms' => ['nullable', 'string', 'max:50000'], 'privacy' => ['nullable', 'string', 'max:50000']]);
        DB::table('portal_settings')->upsert([
            ['key' => 'terms', 'value' => trim($this->terms)], ['key' => 'privacy', 'value' => trim($this->privacy)],
        ], ['key'], ['value']);
        session()->flash('message', 'Informasi pendaftaran diperbarui.');
    }

    public string $role = 'participant';

    public string $search = '';

    public string $name = '';

    public string $email = '';

    public ?User $selected = null;

    public string $newRole = '';

    public ?int $privateBatchId = null;

    private function privateBatches(): Builder
    {
        return Batch::whereHas('course', fn ($query) => $query->whereIn('service_type', ['online-exclusive', 'offline-exclusive']));
    }

    public function grantPrivateAccess(): void
    {
        abort_unless(auth()->user()->hasRole('admin') && $this->selected, 403);
        $this->validate(['privateBatchId' => ['required', 'integer']]);

        DB::transaction(function () {
            $batch = $this->privateBatches()->lockForUpdate()->find($this->privateBatchId);
            $student = User::where('role', 'participant')->whereNull('disabled_at')->lockForUpdate()->findOrFail($this->selected->id);

            if ($batch?->students()->whereKey($student->id)->exists()) {
                return;
            }

            if (! $batch || $batch->status === 'completed' || $batch->availableSeats() === 0) {
                throw ValidationException::withMessages(['privateBatchId' => 'Pilih batch Kitajago Private yang masih memiliki kursi kosong.']);
            }
            if ($batch->orders()->pending()->where('user_id', $student->id)->exists()) {
                throw ValidationException::withMessages(['privateBatchId' => 'Siswa mempunyai pesanan aktif untuk batch ini.']);
            }

            $batch->students()->attach($student->id);
        }, attempts: 5);

        $this->reset('privateBatchId');
        session()->flash('message', 'Akses Kitajago Private aktif.');
    }

    public function markContacted(int $interestId): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        DB::table('program_interests')->where('id', $interestId)->update(['contacted_at' => now()]);
    }

    public function selectUser(int $id): void
    {
        $this->reset('privateBatchId');
        $this->selected = User::findOrFail($id);
        $this->newRole = $this->selected->role;
    }

    public function verifyEmail(): void
    {
        abort_unless(auth()->user()->hasRole('admin') && $this->selected, 403);
        $user = $this->selected->fresh();
        abort_unless($user->hasRole('participant') && ! $user->disabled_at, 403);
        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }
        $this->selected = $user;
        session()->flash('message', 'Verifikasi email peserta disimpan.');
    }

    public function updateAccess(): void
    {
        abort_unless(auth()->user()->hasRole('admin') && $this->selected && $this->selected->id !== auth()->id(), 403);
        $this->validate(['newRole' => ['required', 'in:participant,teacher,operator,admin']]);
        $user = $this->selected->fresh();
        if ($user->enrolledBatches()->exists() || $user->orders()->exists() || $user->batches()->exists() || $user->courseMaterials()->exists() ||
            Course::where('teacher_id', $user->id)->exists() || $user->courseSessions()->exists() ||
            Batch::where('operator_id', $user->id)->exists() || ($user->invited_at && ! $user->activated_at)) {
            $this->addError('newRole', 'Selesaikan penugasan atau gunakan akun terpisah untuk menjaga riwayat peran.');

            return;
        }
        $user->update(['role' => $this->newRole]);
        $this->selected = $user;
        session()->flash('message', 'Hak akses diperbarui.');
    }

    public function toggleAccess(): void
    {
        abort_unless(auth()->user()->hasRole('admin') && $this->selected && $this->selected->id !== auth()->id(), 403);
        $user = $this->selected->fresh();
        $user->disabled_at = $user->disabled_at ? null : now();
        $user->save();
        $this->selected = $user;
        session()->flash('message', 'Status akun diperbarui.');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function invite(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate(['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email']]);
        $teacher = User::create(['name' => $this->name, 'email' => trim($this->email), 'role' => 'teacher',
            'password' => Str::random(64), 'invited_at' => now()]);
        $this->sendInvite($teacher->id);
        $this->reset('name', 'email');
        $this->role = 'teacher';
    }

    public function sendInvite(int $id): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $teacher = User::where('role', 'teacher')->whereNotNull('invited_at')->whereNull('activated_at')->findOrFail($id);
        $status = Password::sendResetLink(['email' => $teacher->email]);
        session()->flash('message', $status === Password::RESET_LINK_SENT ? 'Tautan aktivasi dikirim melalui email.' : 'Tunggu sebelum mengirim ulang undangan.');
    }

    private function users(): Builder
    {
        return User::where('role', $this->role)->when(trim($this->search) !== '', function ($q) {
            $term = '%'.trim($this->search).'%';
            $q->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone_number', 'like', $term));
        })->orderBy('name');
    }

    public function export(): StreamedResponse
    {
        return LearningDocumentController::csv('pengguna', ['Nama', 'Email', 'Nomor HP', 'Peran'], $this->users()->lazy(200)->map(fn ($u) => [$u->name, $u->email, $u->phone_number, $u->roleLabel()]));
    }

    public function render(): View
    {
        return view('livewire.features.admin.user.index', ['privateBatches' => $this->privateBatches()->where('status', '!=', 'completed')->with('course')->withCount(['students', 'orders as reserved_count' => fn ($query) => $query->pending()])->orderBy('name')->get(),
            'privateEnrollments' => $this->selected?->enrolledBatches()->whereHas('course', fn ($query) => $query->whereIn('service_type', ['online-exclusive', 'offline-exclusive']))->with('course')->get() ?? collect(),
            'users' => $this->users()->paginate(20), 'interests' => DB::table('program_interests')->orderByDesc('id')->paginate(15, ['*'], 'interestsPage')])->layout('layouts.admin');
    }
}
