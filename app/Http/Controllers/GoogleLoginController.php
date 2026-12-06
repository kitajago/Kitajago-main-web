<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleLoginController extends Controller
{
    public function start(Request $request): RedirectResponse
    {
        abort_unless(config('services.google.client_id') && config('services.google.client_secret'), 404);
        $state = Str::random(64);
        $request->session()->put('google_login', ['state' => $state, 'actor' => Auth::id(), 'expires' => now()->addMinutes(10)->timestamp]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'), 'redirect_uri' => route('google.callback'),
            'response_type' => 'code', 'scope' => 'openid email profile', 'state' => $state, 'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        $login = $request->session()->pull('google_login');
        abort_unless($login && $login['actor'] === Auth::id() && $login['expires'] >= now()->timestamp && hash_equals($login['state'], (string) $request->string('state')), 403);
        $back = redirect()->route(Auth::check() ? Auth::user()->dashboardRoute() : 'login');
        if (! $request->filled('code')) {
            return $back->with('message', 'Login Google dibatalkan.');
        }

        try {
            $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'), 'client_secret' => config('services.google.client_secret'),
                'code' => (string) $request->string('code'), 'redirect_uri' => route('google.callback'), 'grant_type' => 'authorization_code',
            ]);
            if (! $token->successful() || ! $token->json('access_token')) {
                return $back->with('message', 'Otorisasi Google gagal. Silakan ulangi.');
            }
            $profile = Http::withToken($token->json('access_token'))->timeout(10)->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (ConnectionException) {
            return $back->with('message', 'Google belum dapat dihubungi. Silakan coba kembali.');
        }
        if (! $profile->successful() || $profile->json('email_verified') !== true || ! $profile->json('sub') || ! filter_var($profile->json('email'), FILTER_VALIDATE_EMAIL)) {
            return $back->with('message', 'Akun Google harus memiliki email terverifikasi.');
        }

        $subject = $profile->json('sub');
        $email = strtolower($profile->json('email'));
        $user = User::where('google_id', $subject)->first();
        try {
            if ($actor = $request->user()) {
                abort_if($actor->disabled_at || ($user && ! $user->is($actor)), 403);
                if (strtolower($actor->email) !== $email) {
                    return $back->with('message', 'Pilih akun Google dengan email yang sama dengan akun Kitajago.');
                }
                $actor->google_id = $subject;
                $actor->email_verified_at ??= now();
                $actor->save();

                return $back->with('message', 'Akun Google berhasil ditautkan.');
            }

            if (! $user) {
                if (User::where('email', $email)->exists()) {
                    return $back->with('message', 'Masuk dengan kata sandi lalu tautkan Google melalui menu profil.');
                }
                $user = new User(['email' => $email, 'name' => Str::limit($profile->json('name') ?: $email, 255, ''),
                    'role' => 'participant', 'password' => Str::random(64)]);
                $user->google_id = $subject;
                $user->email_verified_at = now();
                $user->save();
            }
        } catch (UniqueConstraintViolationException) {
            return $back->with('message', 'Akun sudah terdaftar. Ulangi proses masuk.');
        }

        abort_if($user->disabled_at, 403);
        if ($user->two_factor_enabled) {
            $user->sendLoginChallenge(false);

            return redirect()->route('login');
        }
        Auth::login($user);
        $request->session()->regenerate();

        return $user->hasRole('participant') ? redirect()->intended(route($user->dashboardRoute())) : redirect()->route($user->dashboardRoute());
    }
}
