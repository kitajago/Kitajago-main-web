<?php

namespace App\Livewire\Features\Teacher\Material;

use Livewire\Component;

class Create extends Component
{
    public function render()
    {
        return view('livewire.features.teacher.material.create')->layout('layouts.teacher', [
            'title' => 'Unggah Materi & Modul Ajar | Kitajago',
            'headerTitle' => 'Upload Materi & Modul Ajar',
        ]);
    }
}
