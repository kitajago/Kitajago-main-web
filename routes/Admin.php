<?php

use App\Livewire\Features\Admin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/dashboard', Admin\Dashboard::class)->name('dashboard');
    Route::livewire('/course', Admin\Course\Index::class)->name('course.index');
    Route::livewire('/batch', Admin\Batch\Index::class)->name('batch.index');
    Route::livewire('/order', Admin\Order\Index::class)->name('order.index');
    Route::livewire('/user', Admin\User\Index::class)->name('user.index');
    Route::livewire('/report', Admin\Report\Index::class)->name('report.index');
});
