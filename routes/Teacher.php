<?php

use App\Livewire\Features\Teacher;
use Illuminate\Support\Facades\Route;

Route::prefix('teacher')->name('teacher.')->group(function () {
    Route::livewire('/dashboard', Teacher\Dashboard::class)->name('dashboard');

    Route::prefix('batch')->name('batch.')->group(function () {
        Route::livewire('/', Teacher\Batch\Index::class)->name('index');
        Route::livewire('/detail', Teacher\Batch\Show::class)->name('show');
    });

    Route::prefix('material')->name('material.')->group(function () {
        Route::livewire('/', Teacher\Material\Index::class)->name('index');
        Route::livewire('/create', Teacher\Material\Create::class)->name('create');
    });

    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::livewire('/', Teacher\Attendance\Index::class)->name('index');
        Route::livewire('/create', Teacher\Attendance\Create::class)->name('create');
        Route::livewire('/history', Teacher\Attendance\History::class)->name('history');
    });

    Route::livewire('/activation', Teacher\Activation::class)->name('activation');
});
