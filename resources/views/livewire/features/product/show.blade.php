<div class="mx-auto max-w-5xl space-y-5 px-5 py-10">
    @if ($product)
        <a href="{{ route('program.show', 'flex') }}" class="font-semibold text-primary hover:underline">← Katalog KitaJago Flex</a>
        <header class="space-y-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-bold text-primary">{{ $product->kind === 'tbl' ? 'Text Based Learning' : 'Video Based Learning' }}</p>
            <h1 class="text-3xl font-bold text-primary">{{ $product->title }}</h1>
            <p class="whitespace-pre-wrap">{{ $product->description }}</p>
            @if ($product->price !== null) <p class="font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</p> @endif
            @if ($access)
                <p class="font-semibold text-primary">Akses aktif</p>
            @elseif ($requested)
                <p class="text-sm">Untuk aktivasi atau perpanjangan akses, hubungi Admin melalui kontak KitaJago.</p>
            @elseif (auth()->user()?->hasRole('participant'))
                <button type="button" wire:click="requestAccess" wire:loading.attr="disabled" class="rounded-xl bg-[#03359a] px-4 py-2 font-semibold text-white">Ajukan pembelian paket</button>
            @elseif (! auth()->check())
                <a class="inline-block rounded-xl bg-[#03359a] px-4 py-2 font-semibold text-white" href="{{ route('login') }}">Masuk untuk membeli paket</a>
            @endif
        </header>
        @if (session('lms')) <p role="status" class="rounded-xl bg-[#97de2e]/20 p-3">{{ session('lms') }}</p> @endif
        <section class="space-y-3">
            <h2 class="text-xl font-bold text-primary">{{ $product->kind === 'vbl' ? 'Playlist' : 'Isi paket' }}</h2>
            @foreach ($assets as $asset)
                <article wire:key="asset-{{ $asset->id }}" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-bold text-primary">{{ $asset->title }}</h3>
                    @if ($access)
                        @if ($asset->kind === 'article')
                            <p class="whitespace-pre-wrap">{{ $asset->body }}</p>
                        @elseif ($asset->kind === 'video')
                            <video class="w-full max-h-[520px] rounded-xl bg-black" controls preload="none" src="{{ route('lms.product.media', [$product, $asset->id]) }}"></video>
                        @else
                            <a class="font-bold text-primary hover:underline" href="{{ route('lms.product.media', [$product, $asset->id]) }}" target="_blank" rel="noopener">Buka modul ↗</a>
                        @endif
                    @endif
                </article>
            @endforeach
        </section>
    @else
        <h1 class="text-3xl font-bold text-primary">Produk Belajar Saya</h1>
        @forelse ($products as $item)
            <article wire:key="owned-{{ $item->id }}" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div><h2 class="font-bold text-primary">{{ $item->title }}</h2><p>{{ $item->canBeReadBy(auth()->user()) ? 'Akses aktif' : 'Akses belum aktif' }}</p></div>
                <a wire:navigate class="font-semibold text-primary hover:underline" href="{{ route('lms.product.show', $item) }}">Buka paket →</a>
            </article>
        @empty
            <p>Belum ada paket Belajar Mandiri di akun Anda.</p>
            <a class="inline-block rounded-xl bg-[#03359a] px-4 py-2 font-semibold text-white" href="{{ route('program.show', 'flex') }}">Lihat katalog</a>
        @endforelse
    @endif
</div>
