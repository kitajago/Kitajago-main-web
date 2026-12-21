<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><a class="font-semibold text-jk-blue hover:underline" href="{{ route('landing') }}#program">← Lihat program</a><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Konfirmasi pesanan</h1>
    @if ($batch)
        <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">{{ $batch->course->name }}</h2><p>{{ $batch->name }} · {{ $batch->formattedPeriod() }}</p>
            <p>{{ $batch->schedule_info }} · {{ $batch->availableSeats() }} kursi tersedia</p><strong>Rp {{ number_format($batch->fee(), 0, ',', '.') }}</strong>
        </section>
        <form class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4" wire:submit="checkout">@if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif
            @if ($batch->fee() && filled(config('services.duitku.key')))
                <p>Setelah membuat pesanan, kamu akan diarahkan ke Duitku Sandbox untuk simulasi pembayaran.</p>
            @elseif ($batch->fee())<p>Pesanan menahan satu kursi selama 24 jam. Akses kelas dibuka setelah pembayaran dikonfirmasi oleh tim Kitajago.</p>
                <p class="whitespace-pre-line">{{ $instructions ?: 'Hubungi tim Kitajago untuk petunjuk pembayaran manual.' }}</p>
            @endif
            <label class="block">Kode promo (opsional)<input wire:model="promoCode" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" maxlength="60"></label>
            <label class="block"><input type="checkbox" wire:model="accepted" required> Saya menyetujui pendaftaran pada batch dan harga ini.</label>
            @if (! $batch->isOpenForEnrollment())<p class="font-semibold">Pendaftaran batch ini sudah ditutup.</p>@endif
            <button @disabled(! $batch->isOpenForEnrollment()) class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" type="submit" wire:loading.attr="disabled">Buat pesanan</button>
        </form>
    @else <p class="rounded-xl bg-surface-container-low p-4 text-on-surface-variant">Pilih batch dari katalog untuk memulai pendaftaran.</p> @endif
</div>
