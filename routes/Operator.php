<?php

use App\Livewire\Features\Operator;
use Illuminate\Support\Facades\Route;

Route::prefix('operator')->name('operator.')->group(function () {
    Route::livewire('/dashboard', Operator\Dashboard::class)->name('dashboard');

    Route::prefix('batch')->name('batch.')->group(function () {
        Route::livewire('/', Operator\Batch\Index::class)->name('index');
        Route::livewire('/detail', Operator\Batch\Show::class)->name('show');
    });

    Route::prefix('session')->name('session.')->group(function () {
        Route::livewire('/', Operator\Session\Index::class)->name('index');
        Route::livewire('/create', Operator\Session\Form::class)->name('create');
        Route::livewire('/modal-status', Operator\Session\StatusModal::class)->name('status-modal');
    });

    Route::prefix('material')->name('material.')->group(function () {
        Route::livewire('/', Operator\Material\Index::class)->name('index');
        Route::livewire('/detail', Operator\Material\Show::class)->name('show');
    });

    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::livewire('/', Operator\Attendance\Index::class)->name('index');
    });
});

