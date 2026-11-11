<?php

namespace App\Livewire\Features\Participant\Order;

use Livewire\Component;

class Show extends Component
{
    public string $orderId = 'KJ-2025-0641';

    public function mount(?string $order = null): void
    {
        if ($order) {
            $this->orderId = $order;
        }
    }

    public function render()
    {
        return view('livewire.features.participant.order.show')->layout('layouts.participant', [
            'title' => 'Detail Order #'.$this->orderId.' | Kitajago',
        ]);
    }
}
