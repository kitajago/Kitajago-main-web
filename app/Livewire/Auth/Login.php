<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public string $code = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate(['email' => ['required', 'string', 'max:255'], 'password' => ['required', 'string']]);
        $login = trim($this->email);
        $key = 'login:'.hash('sha256', strtolower($login).'|'.request()->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Terlalu banyak percobaan. Coba lagi dalam satu menit.');

            return;
        }
        $field = str_contains($login, '@') ? 'email' : 'phone_number';
        $users = User::where($field, $login)->limit(2)->get();
        $user = $users->count() === 1 ? $users->first() : null;
        if (! $user || $user->disabled_at || ! Hash::check($this->password, $user->password)) {
            RateLimiter::hit($key);
            $this->addError('email', 'Email, nomor HP, atau kata sandi salah.');

            return;
        }
        $this->reset('password');
        if ($user->two_factor_enabled) {
            RateLimiter::hit($key);
            $user->sendLoginChallenge($this->remember);

            return;
        }

        RateLimiter::clear($key);
        $this->signIn($user, $this->remember);
    }

    public function verifyCode(): void
    {
        $this->validate(['code' => ['required', 'digits:6']]);
        $key = 'login-code:'.session('login_challenge');
        $challenge = Cache::get($key);
        if (! $challenge || RateLimiter::tooManyAttempts('attempts:'.$key, 5) || ! Hash::check($this->code, $challenge[1])) {
            RateLimiter::hit('attempts:'.$key, 600);
            $this->addError('code', 'Kode salah atau telah kedaluwarsa.');

            return;
        }

        $user = User::findOrFail($challenge[0]);
        abort_unless(! $user->disabled_at && hash_equals($challenge[3], hash('sha256', $user->password)) && Cache::pull($key), 403);
        $this->signIn($user, $challenge[2]);
    }

    public function restart(): void
    {
        Cache::forget('login-code:'.session()->pull('login_challenge'));
        $this->reset('code');
    }

    private function signIn(User $user, bool $remember): void
    {
        session()->forget('login_challenge');
        Auth::login($user, $remember);
        session()->regenerate();
        $this->redirect($user->hasRole('participant') ? redirect()->intended(route('participant.dashboard'))->getTargetUrl() : route($user->dashboardRoute()));
    }

    public function render(): View
    {
        return view('livewire.auth.login')->layout('layouts.auth', ['title' => 'Masuk | Kitajago']);
    }
}
