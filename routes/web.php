<?php

use App\Http\Controllers\DuitkuPaymentController;
use App\Http\Controllers\LearningDocumentController;
use App\Livewire\Public\Landing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/payments/duitku/callback', DuitkuPaymentController::class)->name('duitku.callback');

Route::livewire('/', Landing::class)->name('landing');

Route::middleware(['auth', 'role:participant,teacher,operator,admin'])->controller(LearningDocumentController::class)->name('learning.')->group(function () {
    Route::get('/invoice/{order}', 'invoice')->name('invoice');
    Route::get('/certificate/{batch}', 'certificate')->name('certificate');
    Route::get('/transcript', 'transcript')->name('transcript');
    Route::get('/materials/{material}/download', 'material')->name('material');
    Route::get('/batches/{batch}/materials.zip', 'archive')->name('archive');
    Route::get('/profile/photo', 'avatar')->name('avatar');
    Route::get('/schedule.ics', 'calendar')->name('calendar');
});

Route::get('/informasi/{key}', function (string $key) {
    $text = DB::table('portal_settings')->where('key', $key)->value('value');
    abort_unless(filled($text), 404);

    return view('components.learning-document', ['title' => $key === 'privacy' ? 'Kebijakan privasi' : 'Syarat dan ketentuan', 'details' => ['Kitajago' => $text]]);
})->whereIn('key', ['privacy', 'terms'])->name('public.policy');

require __DIR__.'/Auth.php';

require __DIR__.'/Admin.php';

require __DIR__.'/Participant.php';

require __DIR__.'/Teacher.php';

require __DIR__.'/Operator.php';
