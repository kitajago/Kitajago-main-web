<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Riwayat pesanan</h1>
    <div class="flex flex-wrap gap-3"><select class="rounded-xl p-2" aria-label="Status" wire:model.live="status"><option value="">Semua status</option><option value="paid">Lunas</option><option value="pending">Menunggu</option><option value="cancelled">Dibatalkan</option><option value="expired">Kedaluwarsa</option></select>
        <select aria-label="Periode" wire:model.live="period" class="rounded-xl p-2"><option value="">Semua tanggal</option><option value="30">30 hari terakhir</option><option value="90">90 hari terakhir</option></select>
        <select aria-label="Urutan" wire:model.live="sort" class="rounded-xl p-2"><option value="latest">Terbaru</option><option value="oldest">Terlama</option></select></div>
    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">@forelse ($orders as $order)
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="order-{{ $order->id }}"><div><strong>{{ $order->reference() }} · {{ $order->course_name }}</strong><p class="text-sm text-on-surface-variant">{{ $order->batch_name }} · {{ $order->created_at->format('d/m/Y') }} · {{ $order->statusLabel() }}</p></div>
            <p>Rp {{ number_format($order->amount, 0, ',', '.') }}</p><a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.order.show', $order) }}">Detail pesanan</a></div>
        @empty <p>Belum ada pesanan yang sesuai.</p> @endforelse
        {{ $orders->links() }}
    </section>
</div>
