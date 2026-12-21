<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    <h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Halo, {{ auth()->user()->name }}</h1>
    @if ($pending)
        <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><strong>Pesanan {{ $pending->reference() }} menunggu konfirmasi.</strong>
            <a class="font-semibold text-jk-blue hover:underline ml-2" href="{{ route('participant.payment-status.index', $pending) }}">Lihat pembayaran</a>
        </section>
    @endif
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h2 class="font-title-md text-lg font-bold text-jk-navy">Kelas saya</h2><a class="font-semibold text-jk-blue hover:underline" href="{{ route('landing') }}#program">Jelajahi kelas</a></div>
    <x-enrolled-classes :classes="$classes"/>
    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h2 class="font-title-md text-lg font-bold text-jk-navy">Jadwal terdekat</h2><a class="font-semibold text-jk-blue hover:underline" href="{{ route('learning.calendar') }}">Unduh kalender</a></div>
        @forelse ($sessions as $session)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="session-{{ $session->id }}"><div><strong>{{ $session->title }}</strong><p class="text-sm text-on-surface-variant">{{ $session->batch->name }} · {{ $session->date->format('d/m/Y') }} · {{ $session->formattedTime() }} WIB</p></div>
                <a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.class-detail.index', $session->batch_id) }}">Detail sesi</a>
            </div>
        @empty <p>Belum ada sesi terjadwal.</p> @endforelse
    </section>
    <livewire:batch-news/>
</div>
