<?php

namespace App\Livewire\Features\Participant\Checkout;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.checkout.index')->layout('layouts.participant', [
            'title' => 'Checkout Kelas | Kitajago',
        ]);
    }
}
