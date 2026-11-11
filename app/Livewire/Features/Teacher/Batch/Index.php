<?php

namespace App\Livewire\Features\Teacher\Batch;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.batch.index')->layout('layouts.teacher', [
            'title' => 'Batch Saya | Kitajago',
            'headerTitle' => 'Batch Saya',
        ]);
    }
}
