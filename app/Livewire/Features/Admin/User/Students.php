<?php

namespace App\Livewire\Features\Admin\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Students extends Component
{
    use WithPagination;

    public string $email = '';

    public string $name = '';

    #[Locked]
    public ?int $editingId = null;

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $student = User::where('role', 'participant')->findOrFail($id);
        $this->editingId = $student->id;
        $this->email = $student->email;
        $this->name = $student->name;
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->reset('editingId', 'email', 'name');
        $this->resetValidation();
    }

    public function save(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $student = $this->editingId ? User::where('role', 'participant')->findOrFail($this->editingId) : null;
        $emailRule = Rule::unique('users', 'email');
        if ($student) {
            $emailRule->ignore($student);
        }

        $this->email = trim($this->email);
        $this->validate(['email' => ['required', 'email', 'max:255', $emailRule]]);
        if ($student) {
            $this->name = trim($this->name);
            $this->validate(['name' => ['required', 'string', 'max:255']]);
            $student->fill(['name' => $this->name, 'email' => $this->email]);
            if ($student->isDirty('email')) {
                $student->email_verified_at = null;
            }
            $student->save();
        } else {
            User::create([
                'name' => str($this->email)->before('@')->replace(['.', '_', '-'], ' ')->trim()->title()->value() ?: 'Siswa',
                'email' => $this->email,
                'password' => 'Kitajago01',
                'role' => 'participant',
            ]);
            $this->resetPage();
        }

        session()->flash('message', $student ? 'Akun siswa diperbarui.' : 'Akun siswa dibuat. Akses kelas bisa diberikan dari Kelola User.');
        $this->cancelEdit();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        DB::transaction(function () use ($id) {
            $student = User::where('role', 'participant')->lockForUpdate()->findOrFail($id);
            if (count($student->availableRoles()) > 1) {
                throw ValidationException::withMessages(['delete' => 'Akun memiliki beberapa peran. Kelola akses akun dari Kelola User.']);
            }

            if ($student->enrolledBatches()->exists() || $student->orders()->exists() || $student->attendances()->exists()
                || DB::table('assessment_attempts')->where('user_id', $student->id)->exists()) {
                throw ValidationException::withMessages(['delete' => 'Akun memiliki riwayat belajar. Nonaktifkan akun dari Kelola User.']);
            }
            $student->delete();
        }, attempts: 5);

        if ($this->editingId === $id) {
            $this->cancelEdit();
        }
        $this->resetPage();
        session()->flash('message', 'Akun siswa dihapus.');
    }

    public function render(): View
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        return view('livewire.features.admin.user.students', [
            'students' => User::where('role', 'participant')->latest('id')->paginate(20),
        ])->layout('layouts.admin');
    }
}
