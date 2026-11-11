<?php

namespace App\Livewire\Features\Participant\Profile;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.profile.index')->layout('layouts.participant', [
            'title' => 'Profil Siswa | Kitajago',
        ]);
    }
}
