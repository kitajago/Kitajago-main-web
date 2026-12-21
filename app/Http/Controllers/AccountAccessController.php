<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccountAccessController extends Controller
{
    public function forgot(): View
    {
        return view('auth.password', ['reset' => false]);
    }

    public function send(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return back()->with('message', 'Jika email terdaftar, tautan akan dikirim ke alamat tersebut.');
    }

    public function reset(Request $request, string $token): View
    {
        $user = User::where('email', $request->query('email'))->first();
        $invitation = $user && $user->invited_at && ! $user->activated_at;

        return view('auth.password', ['reset' => true, 'token' => $token, 'email' => $request->query('email'), 'invitation' => $invitation]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['token' => ['required', 'string'], 'email' => ['required', 'email'], 'password' => ['required', 'confirmed', 'min:8'],
            'name' => ['sometimes', 'required', 'string', 'max:255'], 'phone_number' => ['nullable', 'string', 'max:20']]);
        $result = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) use ($request) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            if (in_array('teacher', $user->availableRoles(), true) && $user->invited_at && ! $user->activated_at) {
                $user->activated_at = now();
                $user->email_verified_at = now();
                $user->name = $request->input('name', $user->name);
                $user->phone_number = $request->input('phone_number', $user->phone_number);
            }
            $user->save();
            event(new PasswordReset($user));
        });
        if ($result !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Tautan kedaluwarsa atau tidak valid. Minta tautan baru.']);
        }

        return redirect()->route('login')->with('message', 'Kata sandi tersimpan. Silakan masuk.');
    }
}
