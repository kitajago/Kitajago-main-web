<div class="mx-auto flex w-full max-w-6xl flex-col gap-6" wire:poll.30s><a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.order.index') }}">← Riwayat pesanan</a>
    @if ($order)
        <h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Pesanan {{ $order->reference() }}</h1><section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">@if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif
            <span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $order->statusLabel() }}</span><h2 class="font-title-md text-lg font-bold text-jk-navy">{{ $order->course_name }}</h2>
            <p>{{ $order->batch_name }} · {{ $order->created_at->format('d/m/Y H:i') }}</p>
            @if ($order->discount)<p>Potongan {{ $order->promo_code }} · Rp {{ number_format($order->discount, 0, ',', '.') }}</p>@endif
            <strong>Total Rp {{ number_format($order->amount, 0, ',', '.') }}</strong>
            @if ($order->effectiveStatus() === 'pending')
                <p>Batas konfirmasi {{ $order->expires_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.</p>
                <p class="whitespace-pre-line">{{ $instructions ?: 'Hubungi tim Kitajago untuk petunjuk pembayaran manual.' }}</p>
                @if (config('app.whatsapp_number'))<a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ rawurlencode('Halo, saya ingin mengonfirmasi pesanan '.$order->reference()) }}">Hubungi admin</a>@endif
                <button class="font-semibold text-jk-blue hover:underline" wire:click="cancel" wire:confirm="Batalkan pesanan dan lepaskan kursi ini?">Batalkan pesanan</button>
            @elseif ($order->status === 'paid')
                <a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="{{ route('participant.class-detail.index', $order->batch_id) }}">Masuk kelas</a>
            @else <a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.checkout.index', $order->batch_id) }}">Pesan kembali</a> @endif
            <a class="font-semibold text-jk-blue hover:underline block" href="{{ route('learning.invoice', $order) }}">Cetak invoice / simpan PDF</a>
        </section>
    @else <p class="rounded-xl bg-surface-container-low p-4 text-on-surface-variant">Belum ada pesanan.</p> @endif
</div>
