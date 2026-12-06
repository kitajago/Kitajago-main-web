<?php

namespace App\Livewire\Features\Participant\Order;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public ?Order $order = null;

    public function mount(?Order $order = null): void
    {
        $orders = auth()->user()->orders();
        $this->order = $order?->exists ? $orders->findOrFail($order->id) : $orders->latest('id')->first();
    }

    public function cancel(): void
    {
        abort_unless($this->order, 404);
        $this->order->cancel(auth()->user());
        $this->order->refresh();
    }

    public function render(): View
    {
        return view('livewire.features.participant.order.show', [
            'instructions' => DB::table('portal_settings')->where('key', 'payment_instructions')->value('value'),
        ])->layout('layouts.participant', ['title' => 'Detail Pesanan | Kitajago']);
    }
}
