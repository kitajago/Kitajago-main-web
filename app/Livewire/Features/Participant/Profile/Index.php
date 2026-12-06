<?php

namespace App\Livewire\Features\Participant\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $phone_number = '';

    public string $birth_date = '';

    public string $education = '';

    public string $guardian_name = '';

    public string $guardian_phone = '';

    public ?TemporaryUploadedFile $photo = null;

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = auth()->user();
        foreach (['name', 'email', 'phone_number', 'birth_date', 'education', 'guardian_name', 'guardian_phone'] as $field) {
            $this->{$field} = $user->{$field} ?? '';
        }
    }

    public function save(): void
    {
        $user = auth()->user();
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone_number' => ['nullable', 'string', 'max:20'], 'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'education' => ['nullable', 'string', 'max:80'], 'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:20'], 'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        unset($data['photo']);
        $emailChanged = $user->email !== $data['email'];
        if ($emailChanged) {
            $this->validate(['current_password' => ['required', 'current_password']]);
            $user->email_verified_at = null;
            $user->two_factor_enabled = false;
            $user->google_id = null;
        }
        $oldPhoto = $user->avatar_path;
        if ($this->photo) {
            $data['avatar_path'] = $this->photo->store('avatars', 'local');
        }
        $user->fill(array_map(fn ($value) => $value === '' ? null : $value, $data))->save();
        if ($this->photo && $oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }
        $this->reset('photo', 'current_password');
        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }
        session()->flash('message', 'Profil tersimpan.');
    }

    public function removePhoto(): void
    {
        $user = auth()->user();
        $path = $user->avatar_path;
        $user->update(['avatar_path' => null]);
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }

    public function changePassword(): void
    {
        $this->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'min:8', 'confirmed']]);
        auth()->user()->update(['password' => $this->password]);
        Auth::logoutOtherDevices($this->password);
        $this->reset('current_password', 'password', 'password_confirmation');
        session()->flash('message', 'Kata sandi diperbarui.');
    }

    public function toggleTwoFactor(): void
    {
        $this->validate(['current_password' => ['required', 'current_password']]);
        $user = auth()->user();
        if (! $user->hasVerifiedEmail()) {
            $this->addError('email', 'Verifikasi alamat email terlebih dahulu.');

            return;
        }
        $user->two_factor_enabled = ! $user->two_factor_enabled;
        $user->save();
        $this->reset('current_password');
        session()->flash('message', 'Pengaturan verifikasi dua langkah disimpan.');
    }

    public function revokeDevice(string $device): void
    {
        $this->validate(['current_password' => ['required', 'current_password']]);
        abort_unless(config('session.driver') === 'database', 404);
        $sessions = DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', auth()->id())->where('id', '!=', session()->getId());
        foreach ((clone $sessions)->pluck('id') as $id) {
            if (hash_equals(hash_hmac('sha256', $id, config('app.key')), $device)) {
                $sessions->where('id', $id)->delete();
                auth()->user()->setRememberToken(Str::random(60));
                auth()->user()->save();
                $this->reset('current_password');
                session()->flash('message', 'Perangkat dikeluarkan.');

                return;
            }
        }
        $this->addError('device', 'Sesi perangkat sudah berakhir.');
    }

    public function logoutOthers(): void
    {
        $this->validate(['current_password' => ['required', 'current_password']]);
        Auth::logoutOtherDevices($this->current_password);
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', auth()->id())->where('id', '!=', session()->getId())->delete();
        }
        $this->reset('current_password');
        session()->flash('message', 'Perangkat lain dikeluarkan.');
    }

    public function render(): View
    {
        $devices = config('session.driver') === 'database'
            ? DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id', auth()->id())->latest('last_activity')->get(['id', 'user_agent', 'last_activity'])->map(fn ($row) => (object) [
                'user_agent' => $row->user_agent, 'last_activity' => $row->last_activity,
                'handle' => $row->id === session()->getId() ? null : hash_hmac('sha256', $row->id, config('app.key')),
            ])
            : collect();

        return view('livewire.features.participant.profile.index', compact('devices'))->layout('layouts.participant');
    }
}
