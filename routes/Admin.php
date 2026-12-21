<?php

use App\Livewire\Features\Admin;
use App\Livewire\Features\Operator;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/session/create', Operator\Session\Form::class)->name('session.create');
    Route::livewire('/session', Operator\Session\Index::class)->name('session.index');
    Route::livewire('/session/{session}/edit', Operator\Session\Form::class)->name('session.edit');
    Route::livewire('/material', Operator\Material\Index::class)->name('material.index');
    Route::livewire('/material/{material}', Operator\Material\Show::class)->name('material.show');
    Route::livewire('/dashboard', Admin\Dashboard::class)->name('dashboard');
    Route::livewire('/course', Admin\Course\Index::class)->name('course.index');
    Route::livewire('/batch', Admin\Batch\Index::class)->name('batch.index');
    Route::livewire('/order', Admin\Order\Index::class)->name('order.index');
    Route::livewire('/user/students', Admin\User\Students::class)->name('user.students');
    Route::livewire('/user', Admin\User\Index::class)->name('user.index');
    Route::livewire('/report', Admin\Report\Index::class)->name('report.index');
    Route::livewire('/batch/create', Operator\Batch\Create::class)->name('batch.create');
    Route::livewire('/batch/{batch}/edit', Operator\Batch\Edit::class)->name('batch.edit');
    Route::livewire('/batch/{batch}', Operator\Batch\Show::class)->name('batch.show');
    Route::livewire('/course/create', Operator\Class\Create::class)->name('course.create');
    Route::livewire('/course/{course}/edit', Operator\Class\Edit::class)->name('course.edit');
    Route::livewire('/course/{course}', Operator\Class\Show::class)->name('course.show');
});
