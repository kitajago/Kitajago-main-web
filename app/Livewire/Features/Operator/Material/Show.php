<?php

namespace App\Livewire\Features\Operator\Material;

use Livewire\Component;

class Show extends Component
{
    public function render()
    {
        return view('livewire.features.operator.material.show')->layout('layouts.operator', [
            'title' => 'Detail Review Materi | Kitajago',
            'headerTitle' => 'Detail Review Materi: Modul 04',
        ]);
    }
}
