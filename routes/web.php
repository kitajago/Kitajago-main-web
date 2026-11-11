<?php

use App\Livewire\Public\Landing;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Landing::class)->name('landing');

require __DIR__.'/Auth.php';

require __DIR__.'/Admin.php';

require __DIR__.'/Participant.php';

require __DIR__.'/Teacher.php';

require __DIR__.'/Operator.php';
