<?php

namespace App\Livewire\Features\Admin;

use App\Models\Batch;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public string $period = '30';

    public function render(): View
    {
        $start = match ($this->period) {
            'month' => now()->startOfMonth(), 'quarter' => now()->startOfQuarter(), default => today()->subDays(29),
        };
        $revenueByDate = Order::where('status', 'paid')->where('paid_at', '>=', $start)
            ->selectRaw('DATE(paid_at) AS day, SUM(amount) AS total')->groupByRaw('DATE(paid_at)')->orderBy('day')->pluck('total', 'day');

        return view('livewire.features.admin.dashboard', [
            'revenue' => $revenueByDate->sum(), 'revenueByDate' => $revenueByDate,
            'pending' => Order::pending()->count(), 'students' => User::where('role', 'participant')->count(),
            'orders' => Order::with('user')->latest('id')->limit(8)->get(),
            'batches' => Batch::openForEnrollment()->with('course')->withCount(['students', 'orders as reserved_count' => fn ($q) => $q->pending()])->get()->sortBy(fn ($batch) => $batch->availableSeats())->take(5),
        ])->layout('layouts.admin');
    }
}
