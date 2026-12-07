<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Register extends Component
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|email|max:255|unique:users,email')]
    public string $email = '';

    #[Validate('nullable|string|max:20')]
    public string $phone_number = '';

    #[Validate('required|string|min:8|confirmed')]
    public string $password = '';

    #[Validate('required|string|min:8')]
    public string $password_confirmation = '';

    #[Validate('accepted')]
    public bool $terms = false;

    public function register(): void
    {
        $this->validate();

        $user = User::create([
            'role' => 'participant',
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number ?: null,
            'password' => $this->password,
        ]);

        if (! config('auth.require_registration_email_verification')) {
            $user->markEmailAsVerified();
        }

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route($user->hasVerifiedEmail() ? $user->dashboardRoute() : 'verification.notice'));
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('layouts.auth', ['title' => 'Daftar | Kitajago']);
    }
}
