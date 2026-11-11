<?php

namespace App\Livewire\Features\Teacher\Material;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.material.index')->layout('layouts.teacher', [
            'title' => 'Materi & Modul Ajar | Kitajago',
            'headerTitle' => 'Materi & Modul Ajar',
        ]);
    }
}
