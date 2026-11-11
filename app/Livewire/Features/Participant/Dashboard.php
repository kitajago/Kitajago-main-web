<?php

namespace App\Livewire\Features\Participant;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.features.participant.dashboard')->layout('layouts.participant', [
            'title' => 'Dashboard Siswa | Kitajago',
        ]);
    }
}
