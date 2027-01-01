<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3">
        <h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Invoice</h1>
        <a wire:navigate href="{{ route('admin.invoice.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">
            <span class="material-symbols-outlined text-[20px]">add</span> Buat Invoice
        </a>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif
    @if (session('message'))
        <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>
    @endif

    <div class="grid gap-3 md:grid-cols-3">
        <label class="md:col-span-2">Cari invoice<input wire:model.live.debounce.300ms="search" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="No. invoice atau nama klien"></label>
        <label>Status<select wire:model.live="status" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"><option value="">Semua</option><option value="unpaid">Belum dibayar</option><option value="paid">Lunas</option></select></label>
    </div>

    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        @forelse ($invoices as $invoice)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="invoice-{{ $invoice->uuid }}">
                <div>
                    <strong>{{ $invoice->number }} · {{ $invoice->client_name }}</strong>
                    <p class="text-sm text-on-surface-variant">{{ $invoice->issued_on->locale('id')->translatedFormat('j F Y') }}{{ $invoice->client_note ? ' · '.$invoice->client_note : '' }}</p>
                </div>
                <div class="text-right">
                    <strong>{{ \App\Models\Invoice::rupiah($invoice->total()) }}</strong>
                    <p><span @class(['rounded-full px-2 py-0.5 text-xs font-bold', 'bg-jk-lime-20 text-jk-navy' => $invoice->isPaid(), 'bg-error-container text-on-error-container' => ! $invoice->isPaid()])>{{ $invoice->statusLabel() }}</span></p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a class="font-semibold text-jk-blue hover:underline" href="{{ route('admin.invoice.show', $invoice) }}" target="_blank">Lihat</a>
                    <a class="font-semibold text-jk-blue hover:underline" href="{{ route('admin.invoice.pdf', $invoice) }}">PDF</a>
                    <a wire:navigate class="font-semibold text-jk-blue hover:underline" href="{{ route('admin.invoice.edit', $invoice) }}">Edit</a>
                    @if ($invoice->isPaid())
                        <button class="font-semibold text-jk-blue hover:underline" wire:click="markUnpaid('{{ $invoice->uuid }}')" wire:confirm="Kembalikan status invoice ini ke BELUM DIBAYAR?">Batal lunas</button>
                    @else
                        <button class="font-semibold text-jk-blue hover:underline" wire:click="markPaid('{{ $invoice->uuid }}')" wire:confirm="Pembayaran invoice ini sudah diterima?">Tandai lunas</button>
                    @endif
                    <button class="font-semibold text-error hover:underline" wire:click="delete('{{ $invoice->uuid }}')" wire:confirm="Hapus invoice {{ $invoice->number }}?">Hapus</button>
                </div>
            </div>
        @empty
            <p>Belum ada invoice yang sesuai.</p>
        @endforelse
        <div class="pt-3">{{ $invoices->links() }}</div>
    </section>

    <form wire:submit="saveSettings" class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        <div>
            <h2 class="font-title-md text-lg font-bold text-jk-navy">Pengaturan invoice</h2>
            <p class="text-sm text-on-surface-variant">Ditampilkan di semua invoice: rekening, kontak, penanda tangan, dan teks default untuk invoice baru.</p>
        </div>
        <div class="grid gap-3 md:grid-cols-3">
            <label>Bank<input wire:model="settings.invoice_bank" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="BCA"></label>
            <label>No. rekening<input wire:model="settings.invoice_account_number" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
            <label>Atas nama<input wire:model="settings.invoice_account_name" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
            <label>Instagram<input wire:model="settings.invoice_instagram" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="@kitajagoedu"></label>
            <label>WhatsApp<input wire:model="settings.invoice_whatsapp" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="0812-xxxx-xxxx"></label>
            <label>Nama penanda tangan<input wire:model="settings.invoice_signer" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
        </div>
        <label class="block">Syarat &amp; ketentuan default (satu poin per baris)<textarea wire:model="settings.invoice_terms" rows="4" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></textarea></label>
        <label class="block">Kalimat penutup default<textarea wire:model="settings.invoice_closing_note" rows="2" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></textarea></label>
        <div class="space-y-2">
            <label class="block">Gambar tanda tangan (PNG transparan, maks. 2 MB)<input type="file" wire:model="signature" accept="image/png,image/jpeg" class="block w-full text-sm"></label>
            @if ($settings['invoice_signature_path'] !== '')
                <p class="text-sm">Tanda tangan sudah diunggah. <button type="button" class="font-semibold text-error hover:underline" wire:click="removeSignature" wire:confirm="Hapus gambar tanda tangan?">Hapus tanda tangan</button></p>
            @endif
        </div>
        <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" wire:loading.attr="disabled">Simpan pengaturan</button>
    </form>
</div>
