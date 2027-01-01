<?php

namespace App\Livewire\Features\Admin\Invoice;

use App\Models\Invoice;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $status = '';

    /**
     * @var array<string, string>
     */
    public array $settings = [];

    public ?UploadedFile $signature = null;

    public function mount(): void
    {
        $this->settings = Invoice::settings();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function markPaid(string $uuid): void
    {
        $invoice = Invoice::where('uuid', $uuid)->firstOrFail();
        $invoice->markPaid();
        session()->flash('message', 'Invoice '.$invoice->number.' ditandai LUNAS.');
    }

    public function markUnpaid(string $uuid): void
    {
        $invoice = Invoice::where('uuid', $uuid)->firstOrFail();
        $invoice->markUnpaid();
        session()->flash('message', 'Invoice '.$invoice->number.' ditandai BELUM DIBAYAR.');
    }

    public function delete(string $uuid): void
    {
        $invoice = Invoice::where('uuid', $uuid)->firstOrFail();
        $invoice->delete();
        session()->flash('message', 'Invoice '.$invoice->number.' dihapus.');
    }

    public function saveSettings(): void
    {
        $this->validate([
            'settings.invoice_bank' => ['nullable', 'string', 'max:60'],
            'settings.invoice_account_number' => ['nullable', 'string', 'max:40'],
            'settings.invoice_account_name' => ['nullable', 'string', 'max:100'],
            'settings.invoice_instagram' => ['nullable', 'string', 'max:60'],
            'settings.invoice_whatsapp' => ['nullable', 'string', 'max:30'],
            'settings.invoice_signer' => ['nullable', 'string', 'max:100'],
            'settings.invoice_terms' => ['nullable', 'string', 'max:2000'],
            'settings.invoice_closing_note' => ['nullable', 'string', 'max:500'],
            'signature' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], attributes: ['signature' => 'tanda tangan']);

        if ($this->signature) {
            $previous = $this->settings['invoice_signature_path'];
            $this->settings['invoice_signature_path'] = $this->signature->store('invoice-signatures', 'local');
            if ($previous !== '') {
                Storage::disk('local')->delete($previous);
            }
            $this->signature = null;
        }

        $this->storeSettings();
        session()->flash('message', 'Pengaturan invoice disimpan.');
    }

    public function removeSignature(): void
    {
        if ($this->settings['invoice_signature_path'] !== '') {
            Storage::disk('local')->delete($this->settings['invoice_signature_path']);
        }
        $this->settings['invoice_signature_path'] = '';
        $this->storeSettings();
    }

    private function storeSettings(): void
    {
        DB::table('portal_settings')->upsert(
            collect(Invoice::Settings)->keys()->map(fn (string $key) => ['key' => $key, 'value' => trim((string) ($this->settings[$key] ?? ''))])->all(),
            ['key'],
            ['value'],
        );
    }

    public function render(): View
    {
        $invoices = Invoice::with('items')
            ->when(trim($this->search) !== '', fn ($query) => $query->search($this->search))
            ->when(in_array($this->status, ['paid', 'unpaid'], true), fn ($query) => $query->where('status', $this->status))
            ->latest('issued_on')->latest('id')->paginate(20);

        return view('livewire.features.admin.invoice.index', ['invoices' => $invoices])
            ->layout('layouts.admin', ['title' => 'Invoice | Kitajago', 'headerTitle' => 'Invoice']);
    }
}
