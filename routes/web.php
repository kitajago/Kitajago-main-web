<?php

use App\Http\Controllers\DuitkuPaymentController;
use App\Http\Controllers\LearningAssetController;
use App\Http\Controllers\LearningDocumentController;
use App\Livewire\Features\Assessment;
use App\Livewire\Features\Operator\ProgramInterests;
use App\Livewire\Features\Product;
use App\Livewire\Public\Landing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/payments/duitku/callback', DuitkuPaymentController::class)->name('duitku.callback');

Route::livewire('/', Landing::class)->name('landing');
Route::livewire('/program/{program}', Landing::class)->whereIn('program', array_keys(Landing::Programs))->name('program.show');
foreach ([
    'online-exclusive' => 'private',
    'offline-exclusive' => 'private',
    'online-basic' => 'team',
    'offline-basic' => 'team',
    'tbl' => 'flex',
    'vbl' => 'flex',
] as $oldProgram => $program) {
    Route::redirect('/program/'.$oldProgram, '/program/'.$program);
}
Route::livewire('/learning-packages/{learningProduct}', Product\Show::class)->name('lms.product.show');

Route::middleware(['auth', 'role:admin,operator,teacher'])->prefix('manage')->name('lms.')->group(function () {
    Route::livewire('/questions', Assessment\QuestionBank::class)->name('questions');
    Route::livewire('/question-packages', Assessment\Manage::class)->name('packages');
    Route::livewire('/exams', Assessment\Manage::class)->name('exams');
    Route::livewire('/exams/{assessment}/monitor', Assessment\Monitor::class)->name('monitor');
});

Route::middleware(['auth', 'role:admin,operator'])->prefix('manage')->name('lms.')->group(function () {
    Route::livewire('/learning-products', Product\Manage::class)->name('product.manage');
    Route::livewire('/program-interests', ProgramInterests::class)->name('interests');
});

Route::middleware(['auth', 'role:participant'])->prefix('participant')->name('lms.')->group(function () {
    Route::livewire('/batches/{batch}/assessments', Assessment\StudentIndex::class)->name('student');
    Route::livewire('/batches/{batch}/assessments/{assessment}', Assessment\Runner::class)->name('runner');
    Route::livewire('/batches/{batch}/assessments/{assessment}/discussion', Assessment\Runner::class)->name('discussion');
    Route::livewire('/learning-products', Product\Show::class)->name('product.student');
    Route::get('/learning-products/{learningProduct}/media/{asset}', [LearningAssetController::class, 'product'])->whereNumber('asset')->name('product.media');
});

Route::get('/questions/{question}/media/{media}', [LearningAssetController::class, 'question'])
    ->middleware(['auth', 'role:participant,teacher,operator,admin'])->whereIn('media', ['image', 'audio'])->name('lms.question.media');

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
