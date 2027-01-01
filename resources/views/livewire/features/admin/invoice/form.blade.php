<div class="mx-auto flex w-full max-w-5xl flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3">
        <div>
            <a wire:navigate href="{{ route('admin.invoice.index') }}" class="text-sm font-semibold text-jk-blue hover:underline">&larr; Kembali ke daftar invoice</a>
            <h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">{{ $invoice ? 'Edit Invoice '.$invoice->number : 'Buat Invoice' }}</h1>
        </div>
        @if ($invoice)
            <a class="font-semibold text-jk-blue hover:underline" href="{{ route('admin.invoice.show', $invoice) }}" target="_blank">Lihat invoice</a>
        @endif
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif

    <form wire:submit="save" class="flex flex-col gap-6">
        <section class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="font-title-md text-lg font-bold text-jk-navy">Ditagihkan kepada</h2>
            <label class="block">Pilih peserta terdaftar (opsional)
                <select wire:model.live="userId" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5">
                    <option value="">— Klien bukan peserta terdaftar —</option>
                    @foreach ($this->participants as $participant)
                        <option value="{{ $participant->id }}">{{ $participant->name }}{{ $participant->email ? ' · '.$participant->email : '' }}</option>
                    @endforeach
                </select>
            </label>
            <div class="grid gap-3 md:grid-cols-2">
                <label>Nama klien<input wire:model="clientName" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" required></label>
                <label>Keterangan klien<input wire:model="clientNote" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="Peserta Program UTBK"></label>
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="font-title-md text-lg font-bold text-jk-navy">Detail invoice</h2>
            <div class="grid gap-3 md:grid-cols-3">
                <label>Tanggal<input type="date" wire:model="issuedOn" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" required></label>
                <label>Jatuh tempo<input wire:model="dueNote" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="Sebelum sesi pertama"></label>
                <label>Status<select wire:model="status" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"><option value="unpaid">Belum dibayar</option><option value="paid">Lunas</option></select></label>
            </div>
            <p class="text-sm text-on-surface-variant">No. invoice dibuat otomatis (format KJ/tahun/bulan/urut) saat disimpan.</p>
        </section>

        <section class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-title-md text-lg font-bold text-jk-navy">Layanan</h2>
                <button type="button" wire:click="addItem" class="font-semibold text-jk-blue hover:underline">+ Tambah layanan</button>
            </div>
            @foreach ($items as $index => $item)
                <div class="space-y-3 rounded-xl border border-jk-line p-4" wire:key="item-{{ $index }}">
                    <div class="flex items-center justify-between gap-3">
                        <strong>Layanan {{ $index + 1 }}</strong>
                        @if (count($items) > 1)
                            <button type="button" wire:click="removeItem({{ $index }})" class="text-sm font-semibold text-error hover:underline">Hapus</button>
                        @endif
                    </div>
                    <label class="block">Nama layanan<input wire:model="items.{{ $index }}.name" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="Paket Belajar UTBK - 8 Sesi" required></label>
                    <label class="block">Keterangan (satu poin per baris)<textarea wire:model="items.{{ $index }}.notes" rows="3" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="Record belajar + bank soal"></textarea></label>
                    <div class="grid gap-3 md:grid-cols-3">
                        <label>Qty<input type="number" min="1" wire:model.live.debounce.400ms="items.{{ $index }}.quantity" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" required></label>
                        <label>Satuan<input wire:model="items.{{ $index }}.unit" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="sesi"></label>
                        <label>Harga satuan (Rp)<input type="number" min="0" wire:model.live.debounce.400ms="items.{{ $index }}.unitPrice" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" required></label>
                    </div>
                </div>
            @endforeach
            <div class="grid gap-3 md:grid-cols-2">
                <label>Potongan (Rp)<input type="number" min="0" wire:model.live.debounce.400ms="discount" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
                <label>Label potongan<input wire:model="discountLabel" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
            </div>
            <dl class="ml-auto w-full max-w-sm space-y-1 rounded-xl bg-jk-lime-20 p-4">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ \App\Models\Invoice::rupiah($this->totals['subtotal']) }}</dd></div>
                <div class="flex justify-between"><dt>Potongan</dt><dd>- {{ \App\Models\Invoice::rupiah(max(0, (int) $discount)) }}</dd></div>
                <div class="flex justify-between text-lg font-bold text-jk-navy"><dt>Total bayar</dt><dd>{{ \App\Models\Invoice::rupiah($this->totals['total']) }}</dd></div>
            </dl>
        </section>

        <section class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="font-title-md text-lg font-bold text-jk-navy">Catatan</h2>
            <label class="block">Syarat &amp; ketentuan (satu poin per baris)<textarea wire:model="terms" rows="4" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></textarea></label>
            <label class="block">Kalimat penutup<textarea wire:model="closingNote" rows="2" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></textarea></label>
        </section>

        <div class="flex justify-end gap-3">
            <a wire:navigate href="{{ route('admin.invoice.index') }}" class="inline-flex items-center justify-center rounded-xl border border-jk-line px-4 py-2.5 font-semibold text-jk-navy">Batal</a>
            <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" wire:loading.attr="disabled">Simpan invoice</button>
        </div>
    </form>
</div>
