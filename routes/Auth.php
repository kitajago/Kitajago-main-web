<?php

use App\Livewire\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::livewire('/register', Auth\Register::class)->name('register');
    Route::livewire('/login', Auth\Login::class)->name('login');
});
