<?php

use App\Http\Controllers\AccountAccessController;
use App\Http\Controllers\GoogleLoginController;
use App\Livewire\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as AuthFacade;
use Illuminate\Support\Facades\Route;

Route::get('/auth/google', [GoogleLoginController::class, 'start'])->middleware('throttle:10,1')->name('google.start');
Route::get('/auth/google/callback', [GoogleLoginController::class, 'callback'])->middleware('throttle:10,1')->name('google.callback');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AccountAccessController::class, 'forgot'])->name('password.request');
    Route::post('/forgot-password', [AccountAccessController::class, 'send'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AccountAccessController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [AccountAccessController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    Route::livewire('/register', Auth\Register::class)->name('register');
    Route::livewire('/login', Auth\Login::class)->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/modules/{role}', function (Request $request, string $role): RedirectResponse {
        $user = $request->user();
        abort_unless(in_array($role, $user->availableRoles(), true), 403);

        $request->session()->put('active_role.'.$user->getKey(), $role);

        return redirect()->route($user->dashboardRoute());
    })->middleware('role:participant,teacher,admin,operator')->name('modules.switch');

    // Logout
    Route::post('/logout', function (Request $request) {
        AuthFacade::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    })->name('logout');

    // Email Verification
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->intended(route($request->user()->dashboardRoute()));
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/resend', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    })->middleware('throttle:6,1')->name('verification.send');
});
