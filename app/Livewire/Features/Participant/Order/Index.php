<?php

namespace App\Livewire\Features\Participant\Order;

use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $status = '';

    public string $sort = 'latest';

    public string $period = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $orders = auth()->user()->orders()->filterStatus($this->status)
            ->when(in_array($this->period, ['30', '90'], true), fn ($q) => $q->where('created_at', '>=', now()->subDays((int) $this->period)))
            ->orderBy('id', $this->sort === 'oldest' ? 'asc' : 'desc')->paginate(15);

        return view('livewire.features.participant.order.index', compact('orders'))->layout('layouts.participant');
    }
}
