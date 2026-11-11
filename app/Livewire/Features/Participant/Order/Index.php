<?php

namespace App\Livewire\Features\Participant\Order;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.order.index')->layout('layouts.participant', [
            'title' => 'Riwayat Order | Kitajago',
        ]);
    }
}
