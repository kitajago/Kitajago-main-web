<?php

use App\Livewire\Features\Participant;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:participant'])->prefix('participant')->name('participant.')->group(function () {
    Route::livewire('/dashboard', Participant\Dashboard::class)->name('dashboard');
    Route::livewire('/my-class', Participant\MyClass\Index::class)->name('my-class.index');
    Route::livewire('/order', Participant\Order\Index::class)->name('order.index');
    Route::livewire('/order/{order}', Participant\Order\Show::class)->name('order.show');
    Route::livewire('/completed-class', Participant\CompletedClass\Index::class)->name('completed-class.index');
    Route::livewire('/profile', Participant\Profile\Index::class)->name('profile.index');
    Route::livewire('/checkout/{batch?}', Participant\Checkout\Index::class)->middleware('verified')->name('checkout.index');
    Route::livewire('/payment-status/{order?}', Participant\PaymentStatus\Index::class)->name('payment-status.index');
    Route::livewire('/class-detail/{batch?}', Participant\ClassDetail\Index::class)->name('class-detail.index');
});
