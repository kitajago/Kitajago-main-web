<?php

namespace App\Livewire\Features\Participant\MyClass;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.my-class.index')->layout('layouts.participant', [
            'title' => 'Kelas Saya | Kitajago',
        ]);
    }
}
