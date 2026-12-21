<?php

namespace App\Livewire\Features\Operator\Order;

use App\Http\Controllers\LearningDocumentController;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Index extends Component
{
    use WithPagination;

    public string $status = '';

    public string $search = '';

    public string $start = '';

    public string $end = '';

    public ?Order $selected = null;

    public string $instructions = '';

    public string $promoCode = '';

    public int $discount = 0;

    public function mount(): void
    {
        $settings = DB::table('portal_settings')->pluck('value', 'key');
        $this->instructions = $settings['payment_instructions'] ?? '';
        $this->promoCode = $settings['promo_code'] ?? '';
        $this->discount = (int) ($settings['promo_discount'] ?? 0);
    }

    public function saveSettings(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        $this->validate(['instructions' => ['nullable', 'string', 'max:2000'], 'promoCode' => ['nullable', 'alpha_dash', 'max:60'], 'discount' => ['required', 'integer', 'min:0']]);
        DB::table('portal_settings')->upsert([
            ['key' => 'payment_instructions', 'value' => trim($this->instructions)],
            ['key' => 'promo_code', 'value' => strtoupper(trim($this->promoCode))],
            ['key' => 'promo_discount', 'value' => (string) $this->discount],
        ], ['key'], ['value']);
        session()->flash('message', 'Pengaturan pembayaran disimpan.');
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    private function orders(): Builder
    {
        return Order::with('user')->filterStatus($this->status)
            ->when($this->start, fn ($q) => $q->whereDate('created_at', '>=', $this->start))
            ->when($this->end, fn ($q) => $q->whereDate('created_at', '<=', $this->end))
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.trim($this->search).'%';
                $q->where(fn ($q) => $q->where('course_name', 'like', $term)->orWhere('batch_name', 'like', $term)
                    ->orWhere('id', (int) str_ireplace('KJ-', '', $this->search))
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)));
            })->latest('id');
    }

    public function detail(int $id): void
    {
        $this->selected = Order::findOrFail($id);
    }

    public function confirm(int $id): void
    {
        Order::findOrFail($id)->confirm(auth()->user());
        $this->selected?->refresh();
        session()->flash('message', 'Pembayaran dikonfirmasi dan akses kelas sudah aktif.');
    }

    public function cancel(int $id): void
    {
        Order::findOrFail($id)->cancel(auth()->user());
        $this->selected?->refresh();
    }

    public function export(): StreamedResponse
    {
        return LearningDocumentController::csv('pesanan', ['Order', 'Peserta', 'Kelas', 'Batch', 'Total (Rp)', 'Status'], $this->orders()->lazy(200)->map(fn ($order) => [
            $order->reference(), $order->user->name, $order->course_name, $order->batch_name, $order->amount, $order->statusLabel(),
        ]));
    }

    public function render(): View
    {
        return view('livewire.features.operator.order.index', ['orders' => $this->orders()->paginate(20)])
            ->layout('layouts.'.auth()->user()->activeRole(), ['title' => 'Order & Pembayaran | Kitajago', 'headerTitle' => 'Order & Pembayaran']);
    }
}
