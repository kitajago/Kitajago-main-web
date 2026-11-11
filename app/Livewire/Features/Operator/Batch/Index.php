<?php

namespace App\Livewire\Features\Operator\Batch;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.operator.batch.index')->layout('layouts.operator', [
            'title' => 'Batch Ditugaskan | Kitajago',
            'headerTitle' => 'Batch Ditugaskan',
        ]);
    }
}
