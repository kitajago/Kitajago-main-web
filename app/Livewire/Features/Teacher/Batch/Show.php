<?php

namespace App\Livewire\Features\Teacher\Batch;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.batch.show')->layout('layouts.teacher', [
            'title' => 'Detail Batch | Kitajago',
            'headerTitle' => 'Detail Batch: Web Development Dasar',
        ]);
    }
}
