<?php

namespace App\Livewire\Features\Operator\Order;

use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    public function render(): View
    {
        return view('livewire.features.operator.order.index')->layout('layouts.operator', [
            'title' => 'Order & Pembayaran | Kitajago',
            'headerTitle' => 'Order & Pembayaran',
        ]);
    }
}
