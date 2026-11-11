<?php

namespace App\Livewire\Features\Operator\Material;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.operator.material.index')->layout('layouts.operator', [
            'title' => 'Review Materi | Kitajago',
            'headerTitle' => 'Review Materi Modul',
        ]);
    }
}
