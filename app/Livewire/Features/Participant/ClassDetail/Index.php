<?php

namespace App\Livewire\Features\Participant\ClassDetail;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.class-detail.index')->layout('layouts.participant', [
            'title' => 'Detail Kelas | Kitajago',
        ]);
    }
}
