<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Order & Pembayaran</h1><button class="font-semibold text-jk-blue hover:underline" wire:click="export">Ekspor CSV</button></div>
    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif @if (session('message'))<p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>@endif
    <div class="grid gap-3 md:grid-cols-4">
        <label>Cari pesanan<input wire:model.live.debounce.300ms="search" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" placeholder="ID, peserta, kelas"></label>
        <label>Status<select wire:model.live="status" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"><option value="">Semua</option><option value="pending">Menunggu</option><option value="paid">Lunas</option><option value="cancelled">Dibatalkan</option><option value="expired">Kedaluwarsa</option></select></label>
        <label>Dari<input type="date" wire:model.live="start" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label><label>Sampai<input type="date" wire:model.live="end" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
    </div>
    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">@forelse ($orders as $order)
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="order-{{ $order->id }}"><div><strong>{{ $order->reference() }} · {{ $order->user->name }}</strong><p>{{ $order->course_name }} · {{ $order->batch_name }}</p></div>
            <div>Rp {{ number_format($order->amount, 0, ',', '.') }}<p class="text-sm text-on-surface-variant">{{ $order->statusLabel() }}</p></div><button class="font-semibold text-jk-blue hover:underline" wire:click="detail({{ $order->id }})">Lihat detail</button></div>
    @empty <p>Belum ada pesanan yang sesuai.</p> @endforelse {{ $orders->links() }}</section>
    @if ($selected)
        <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">{{ $selected->reference() }} · {{ $selected->statusLabel() }}</h2>
            <p>{{ $selected->user->name }} · {{ $selected->user->email }} · {{ $selected->batch_name }}</p>
            <strong>Tagihan Rp {{ number_format($selected->amount, 0, ',', '.') }}</strong>
            @if ($selected->effectiveStatus() === 'pending')
                <p>Cocokkan nominal dengan dana yang sudah masuk sebelum mengaktifkan kelas.</p>
                <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" wire:click="confirm({{ $selected->id }})" wire:confirm="Dana sudah diterima untuk pesanan ini?">Konfirmasi dana diterima</button>
                <button class="font-semibold text-jk-blue hover:underline" wire:click="cancel({{ $selected->id }})" wire:confirm="Batalkan pesanan ini?">Batalkan pesanan</button>
            @endif
            <a class="font-semibold text-jk-blue hover:underline block" href="{{ route('learning.invoice', $selected) }}">Cetak invoice</a>
            @if ($selected->user->phone_number)<a class="font-semibold text-jk-blue hover:underline" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $selected->user->phone_number)) }}?text={{ rawurlencode('Pesanan '.$selected->reference().' · '.route('participant.order.show', $selected)) }}">Bagikan invoice via WhatsApp</a>@endif
        </section>
    @endif
    @if (auth()->user()->hasRole('admin'))
        <form wire:submit="saveSettings" class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Pengaturan pembayaran manual</h2>
            <label class="block">Petunjuk pembayaran untuk peserta<textarea wire:model="instructions" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" rows="3"></textarea></label>
            <label class="block">Kode promo aktif<input wire:model="promoCode" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
            <label class="block">Potongan promo (Rp)<input type="number" min="0" wire:model="discount" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></label>
            <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">Simpan pengaturan</button>
        </form>
    @endif
</div>
