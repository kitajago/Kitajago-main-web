<?php

namespace App\Livewire\Features\Operator\Batch;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.features.operator.batch.show')->layout('layouts.operator', [
            'title' => 'Detail Batch | Kitajago',
            'headerTitle' => 'Detail Batch: Web Development Dasar',
        ]);
    }
}
