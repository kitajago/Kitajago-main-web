<?php

namespace App\Livewire\Features\Admin\Order;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.features.admin.order.index')->layout('layouts.admin', [
            'title' => 'Order & Pembayaran | Kitajago Admin',
        ]);
    }
}
