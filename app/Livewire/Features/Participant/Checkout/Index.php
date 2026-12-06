<?php

namespace App\Livewire\Features\Participant\Checkout;

use App\Models\Batch;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    public ?Batch $batch = null;

    public bool $accepted = false;

    public string $promoCode = '';

    public function mount(?Batch $batch = null): void
    {
        $this->batch = $batch?->exists ? $batch : null;
    }

    public function checkout(): void
    {
        $this->validate(['accepted' => ['accepted'], 'promoCode' => ['nullable', 'string', 'max:60']]);
        abort_unless($this->batch, 404);
        $order = Order::reserve(auth()->user(), $this->batch->id, $this->promoCode);
        $this->redirectRoute('participant.payment-status.index', ['order' => $order->id]);
    }

    public function render(): View
    {
        return view('livewire.features.participant.checkout.index', [
            'instructions' => DB::table('portal_settings')->where('key', 'payment_instructions')->value('value'),
        ])->layout('layouts.participant', ['title' => 'Checkout Kelas | Kitajago']);
    }
}
