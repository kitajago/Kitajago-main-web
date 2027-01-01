<?php

namespace App\Livewire\Features\Admin\Invoice;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Form extends Component
{
    public ?Invoice $invoice = null;

    public ?int $userId = null;

    public string $clientName = '';

    public string $clientNote = '';

    public string $issuedOn = '';

    public string $dueNote = 'Sebelum sesi pertama';

    public ?int $discount = 0;

    public string $discountLabel = 'Potongan harga paket';

    public string $terms = '';

    public string $closingNote = '';

    public string $status = 'unpaid';

    /**
     * @var list<array{name: string, notes: string, quantity: int|string, unit: string, unitPrice: int|string}>
     */
    public array $items = [];

    public function mount(?Invoice $invoice = null): void
    {
        $settings = Invoice::settings();
        $this->issuedOn = now()->toDateString();
        $this->terms = $settings['invoice_terms'];
        $this->closingNote = $settings['invoice_closing_note'];
        $this->items = [$this->blankItem()];

        if ($invoice?->exists) {
            $this->invoice = $invoice;
            $this->fill([
                'userId' => $invoice->user_id,
                'clientName' => $invoice->client_name,
                'clientNote' => (string) $invoice->client_note,
                'issuedOn' => $invoice->issued_on->toDateString(),
                'dueNote' => (string) $invoice->due_note,
                'discount' => $invoice->discount,
                'discountLabel' => (string) $invoice->discount_label,
                'terms' => (string) $invoice->terms,
                'closingNote' => (string) $invoice->closing_note,
                'status' => $invoice->status,
            ]);
            $this->items = $invoice->items->map(fn ($item) => [
                'name' => $item->name,
                'notes' => implode("\n", $item->notes ?? []),
                'quantity' => $item->quantity,
                'unit' => (string) $item->unit,
                'unitPrice' => $item->unit_price,
            ])->all() ?: [$this->blankItem()];
        }
    }

    #[Computed]
    public function participants(): Collection
    {
        return User::withRole('participant')->orderBy('name')->get(['id', 'name', 'email']);
    }

    /**
     * @return array{subtotal: int, total: int}
     */
    #[Computed]
    public function totals(): array
    {
        $subtotal = collect($this->items)->sum(fn (array $item) => max(0, (int) $item['quantity']) * max(0, (int) $item['unitPrice']));

        return ['subtotal' => $subtotal, 'total' => max(0, $subtotal - max(0, (int) $this->discount))];
    }

    public function updatedUserId(?int $value): void
    {
        if ($value && ($participant = $this->participants->firstWhere('id', $value))) {
            $this->clientName = $participant->name;
        }
    }

    public function addItem(): void
    {
        $this->items[] = $this->blankItem();
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items) ?: [$this->blankItem()];
    }

    public function save(): void
    {
        $this->discount ??= 0;

        $this->validate([
            'userId' => ['nullable', User::existsWithRole('participant')],
            'clientName' => ['required', 'string', 'max:255'],
            'clientNote' => ['nullable', 'string', 'max:255'],
            'issuedOn' => ['required', 'date'],
            'dueNote' => ['nullable', 'string', 'max:255'],
            'discount' => ['required', 'integer', 'min:0', 'max:'.$this->totals['subtotal']],
            'discountLabel' => ['nullable', 'string', 'max:255'],
            'terms' => ['nullable', 'string', 'max:2000'],
            'closingNote' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:unpaid,paid'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit' => ['nullable', 'string', 'max:30'],
            'items.*.unitPrice' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], attributes: [
            'clientName' => 'nama klien', 'issuedOn' => 'tanggal', 'discount' => 'potongan',
            'items.*.name' => 'nama layanan', 'items.*.quantity' => 'qty', 'items.*.unitPrice' => 'harga satuan',
        ]);

        $invoice = DB::transaction(function () {
            $attributes = [
                'user_id' => $this->userId,
                'client_name' => trim($this->clientName),
                'client_note' => trim($this->clientNote) ?: null,
                'issued_on' => $this->issuedOn,
                'due_note' => trim($this->dueNote) ?: null,
                'discount' => $this->discount,
                'discount_label' => trim($this->discountLabel) ?: null,
                'terms' => trim($this->terms) ?: null,
                'closing_note' => trim($this->closingNote) ?: null,
                'status' => $this->status,
                'paid_at' => $this->status === 'paid' ? ($this->invoice?->paid_at ?? now()) : null,
            ];

            $invoice = $this->invoice ?? new Invoice([
                'number' => Invoice::nextNumber(Carbon::parse($this->issuedOn)),
                'created_by' => auth()->id(),
            ]);
            $invoice->fill($attributes)->save();

            $invoice->items()->delete();
            foreach (array_values($this->items) as $position => $item) {
                $invoice->items()->create([
                    'position' => $position,
                    'name' => trim($item['name']),
                    'notes' => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $item['notes'])))),
                    'quantity' => (int) $item['quantity'],
                    'unit' => trim($item['unit']) ?: null,
                    'unit_price' => (int) $item['unitPrice'],
                ]);
            }

            return $invoice;
        }, attempts: 3);

        session()->flash('message', 'Invoice '.$invoice->number.' disimpan.');
        $this->redirect(route('admin.invoice.index'), navigate: true);
    }

    /**
     * @return array{name: string, notes: string, quantity: int, unit: string, unitPrice: int}
     */
    private function blankItem(): array
    {
        return ['name' => '', 'notes' => '', 'quantity' => 1, 'unit' => 'sesi', 'unitPrice' => 0];
    }

    public function render(): View
    {
        $title = $this->invoice ? 'Edit Invoice '.$this->invoice->number : 'Buat Invoice';

        return view('livewire.features.admin.invoice.form')
            ->layout('layouts.admin', ['title' => $title.' | Kitajago', 'headerTitle' => $title]);
    }
}
