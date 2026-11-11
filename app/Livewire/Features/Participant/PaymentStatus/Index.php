<?php

namespace App\Livewire\Features\Participant\PaymentStatus;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.participant.payment-status.index')->layout('layouts.participant', [
            'title' => 'Status Pembayaran | Kitajago',
        ]);
    }
}
