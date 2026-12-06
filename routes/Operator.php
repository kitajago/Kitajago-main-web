<?php

use App\Livewire\Features\Operator;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::livewire('/dashboard', Operator\Dashboard::class)->name('dashboard');

    Route::prefix('batch')->name('batch.')->group(function () {
        Route::livewire('/', Operator\Batch\Index::class)->name('index');
        Route::livewire('/create', Operator\Batch\Create::class)->name('create');
        Route::livewire('/{batch}/edit', Operator\Batch\Edit::class)->name('edit');
        Route::livewire('/{batch}', Operator\Batch\Show::class)->name('show');
        Route::livewire('/{batch}/view', Operator\Batch\Show::class)->name('view');
    });

    Route::prefix('class')->name('class.')->group(function () {
        Route::livewire('/', Operator\Class\Index::class)->name('index');
        Route::livewire('/create', Operator\Class\Create::class)->name('create');
        Route::livewire('/{course}/edit', Operator\Class\Edit::class)->name('edit');
        Route::livewire('/{course}', Operator\Class\Show::class)->name('show');
        Route::livewire('/{course}/view', Operator\Class\Show::class)->name('view');
    });

    Route::prefix('course')->name('course.')->group(function () {
        Route::livewire('/', Operator\Class\Index::class)->name('index');
        Route::livewire('/create', Operator\Class\Create::class)->name('create');
        Route::livewire('/{course}/edit', Operator\Class\Edit::class)->name('edit');
        Route::livewire('/{course}', Operator\Class\Show::class)->name('show');
    });

    Route::prefix('order')->name('order.')->group(function () {
        Route::livewire('/', Operator\Order\Index::class)->name('index');
    });

    Route::prefix('session')->name('session.')->group(function () {
        Route::livewire('/', Operator\Session\Index::class)->name('index');
        Route::livewire('/create', Operator\Session\Form::class)->name('create');
        Route::livewire('/{session}/edit', Operator\Session\Form::class)->name('edit');
        Route::livewire('/modal-status', Operator\Session\StatusModal::class)->name('status-modal');
    });

    Route::prefix('material')->name('material.')->group(function () {
        Route::livewire('/', Operator\Material\Index::class)->name('index');
        Route::livewire('/detail/{material?}', Operator\Material\Show::class)->name('show');
    });

    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::livewire('/', Operator\Attendance\Index::class)->name('index');
    });
});
