<?php

namespace App\Livewire\Features\Participant\CompletedClass;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.completed-class.index')->layout('layouts.participant', [
            'title' => 'Kelas Selesai | Kitajago',
        ]);
    }
}
