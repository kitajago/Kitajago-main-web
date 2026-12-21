<main @if ($programDetails)
    style="--program-dark: {{ $programDetails['colors'][0] }}; --program-color: {{ $programDetails['colors'][1] }}; --program-tint: {{ $programDetails['colors'][2] }}"
@endif>
    <section id="hero" @class([
        'relative overflow-hidden text-white',
        'bg-[linear-gradient(135deg,var(--program-dark),var(--program-color))]' => $programDetails,
        'bg-[linear-gradient(135deg,#022368_0%,#03359a_60%,#0f4bbd_100%)]' => ! $programDetails,
    ])>
        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-28 h-[460px] w-[460px] rounded-full border border-white/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-16 h-[420px] w-[420px] rounded-full border border-white/10"></div>
        <div class="relative mx-auto grid max-w-[1200px] items-center gap-12 px-6 py-16 md:py-24 lg:grid-cols-[1.25fr_0.75fr]">
            @if ($programDetails)
                <div>
                    <h1 class="max-w-[640px] text-[38px] font-black leading-[1.12] tracking-tight text-white md:text-[56px]">{{ $programDetails['name'] }}</h1>
                    <p class="mt-5 max-w-[520px] text-base text-white/85 md:text-lg">{{ $programDetails['description'] }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#program" class="rounded-full bg-white px-6 py-3 font-bold text-[color:var(--program-color)] transition hover:bg-[var(--program-tint)]">{{ $isFlex ? 'Lihat paket' : 'Lihat kelas' }}</a>
                        @unless ($isFlex)
                            <a href="#cara-daftar" class="rounded-full border border-white/50 px-6 py-3 font-bold text-white transition hover:bg-white/10">Hubungi Admin</a>
                        @endunless
                    </div>
                </div>
                <div class="rounded-3xl border border-white/20 bg-white/10 p-4 shadow-custom-lg">
                    <img src="{{ asset('images/kitajago-'.$program.'.webp') }}" alt="" width="720" height="240" class="block h-auto w-full rounded-2xl bg-white">
                </div>
            @else
                <div>
                    <h1 class="max-w-[640px] text-[38px] font-black leading-[1.12] tracking-tight text-white md:text-[56px]">Belajar sampai <span class="text-accent">benar-benar jago.</span></h1>
                    <p class="mt-5 max-w-[520px] text-base text-white/85 md:text-lg">Belajar 1 on 1 atau dalam kelompok kecil bersama mentor KitaJago. Kamu juga bisa undang mentor ke lokasimu atau belajar mandiri lewat KitaJago Flex.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#program" class="rounded-full bg-accent px-6 py-3 font-bold text-primary transition hover:bg-[#b1f152]">Jelajahi program</a>
                        <a href="#belajar-mandiri" class="rounded-full border border-white/50 px-6 py-3 font-bold text-white transition hover:bg-white/10">KitaJago Flex</a>
                    </div>
                </div>
                <nav aria-label="Pilihan cara belajar" class="grid gap-2 rounded-3xl border border-white/20 bg-white/10 p-4 shadow-[0_20px_45px_rgba(0,0,0,0.2)] backdrop-blur">
                    @foreach ([
                        ['online', 'Kelas Online', 'Sesi live bersama mentor', 'video_camera_front'],
                        ['offline', 'Kelas Offline', 'Tatap muka dengan mentor', 'groups'],
                        ['visit', 'KitaJago Visit', 'Mentor datang ke lokasi kamu', 'location_on'],
                        ['belajar-mandiri', 'KitaJago Flex', 'Paket materi dan playlist video', 'auto_stories'],
                    ] as [$id, $title, $subtitle, $icon])
                        <a wire:key="hero-{{ $id }}" href="#{{ $id }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 transition hover:bg-white/10">
                            <span aria-hidden="true" class="material-symbols-outlined grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-accent text-primary">{{ $icon }}</span>
                            <span class="flex-1"><strong class="block">{{ $title }}</strong><span class="block text-sm text-white/75">{{ $subtitle }}</span></span>
                            <span aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    @if ($programDetails)
        <section id="program" class="scroll-mt-24 bg-[var(--program-tint)] py-14 md:py-20">
            <div class="mx-auto max-w-[1200px] px-6">
                <h2 class="text-3xl text-[color:var(--program-color)] md:text-4xl">{{ $isFlex ? 'Paket belajar mandiri' : 'Pilihan kelas' }}</h2>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @if ($isFlex)
                        @forelse ($products as $product)
                            <article wire:key="public-product-{{ $product->id }}" class="flex flex-col rounded-3xl border border-primary/10 bg-white p-6 shadow-custom-sm">
                                <p class="text-sm font-semibold text-secondary">{{ $product->kind === 'tbl' ? 'Text Based Learning' : 'Video Based Learning' }}</p>
                                <h3 class="mt-2 text-xl text-[color:var(--program-color)]">{{ $product->title }}</h3>
                                @if ($product->description)
                                    <p class="mt-2 text-sm">{{ $product->description }}</p>
                                @endif
                                <div class="mt-auto pt-5">
                                    @if ($product->price !== null)
                                        <p class="mb-2 text-sm font-semibold text-[color:var(--program-color)]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    @endif
                                    <a class="font-semibold text-[color:var(--program-color)] hover:underline" href="{{ route('lms.product.show', $product) }}" aria-label="Lihat paket {{ $product->title }}">Lihat paket →</a>
                                </div>
                            </article>
                        @empty
                            <p class="text-text-muted sm:col-span-2 lg:col-span-3">Belum ada paket yang diterbitkan.</p>
                        @endforelse
                    @else
                        @forelse ($courses as $course)
                            <article wire:key="public-class-{{ $course->id }}" class="flex flex-col rounded-3xl border border-primary/10 bg-white p-6 shadow-custom-sm">
                                <p class="text-sm font-semibold text-secondary">{{ $course->serviceLabel() }}</p>
                                <h3 class="mt-2 text-xl text-[color:var(--program-color)]">{{ $course->name }}</h3>
                                @if ($course->description)
                                    <p class="mt-2 text-sm">{{ $course->description }}</p>
                                @endif
                                <a href="#cara-daftar" wire:click="$set('format', '{{ $course->service_type }}')" aria-label="{{ $program === 'visit' ? 'Tanya penawaran' : 'Tanya jadwal' }} {{ $course->name }}" class="mt-auto pt-5 font-semibold text-[color:var(--program-color)] hover:underline">{{ $program === 'visit' ? 'Tanya penawaran' : 'Tanya jadwal' }} →</a>
                            </article>
                        @empty
                            <p class="text-text-muted sm:col-span-2 lg:col-span-3">Belum ada kelas aktif untuk program ini.</p>
                        @endforelse
                    @endif
                </div>
            </div>
        </section>
    @else
        @php($coursesByService = $courses->groupBy('service_type'))
        @php($productsByKind = $products->groupBy('kind'))
        <section id="program" class="scroll-mt-24 bg-bg-page py-14 md:py-20">
            <div class="mx-auto max-w-[1200px] px-6">
                <h2 class="text-3xl text-primary md:text-4xl">KitaJago Program</h2>
                <x-program-links class="mt-7 grid-cols-2 lg:grid-cols-4" />

                <h3 class="mt-10 text-2xl text-primary md:text-3xl">Kelas bersama mentor</h3>
                <div class="mt-7 grid gap-5 md:grid-cols-3">
                    @foreach (['online' => ['Kelas Online', 'Bertemu mentor secara live dari mana saja.', 'video_camera_front'], 'offline' => ['Kelas Offline', 'Belajar tatap muka di lokasi kelas.', 'groups'], 'visit' => ['KitaJago Visit', 'Undang mentor KitaJago ke lokasimu.', 'location_on']] as $mode => [$title, $description, $icon])
                        <article id="{{ $mode }}" wire:key="service-{{ $mode }}" class="flex scroll-mt-28 flex-col rounded-3xl border border-primary/10 bg-white p-6 shadow-custom-sm">
                            <span aria-hidden="true" class="material-symbols-outlined mb-4 grid h-12 w-12 place-items-center rounded-2xl bg-primary/10 text-primary">{{ $icon }}</span>
                            <h4 class="text-xl text-primary">{{ $title }}</h4>
                            <p class="mt-2 text-sm">{{ $description }}</p>
                            @if ($mode === 'visit')
                                <p class="mt-4 text-sm">Hubungi Admin untuk penawaran berdasarkan jarak dan lokasi.</p>
                                <a href="#cara-daftar" wire:click="$set('format', 'visit')" class="mt-auto block pt-5 font-bold text-primary hover:underline">Hubungi Admin →</a>
                            @else
                                <div class="mt-4 grid gap-2">
                                    @foreach (['exclusive' => 'KitaJago Private', 'basic' => 'KitaJago Team'] as $type => $name)
                                        @php($key = $mode.'-'.$type)
                                        @php([$min, $max] = $services[$key]['capacity'])
                                        <div id="{{ $key }}" wire:key="{{ $key }}" class="scroll-mt-28 rounded-xl bg-bg-page px-3 py-2.5 text-sm">
                                            <strong class="block text-primary">{{ $name }}</strong>
                                            <span>{{ $min === $max ? '1 siswa per mentor' : "{$min}–{$max} siswa per kelas" }}</span>
                                            @foreach ($coursesByService->get($key, collect()) as $course)
                                                <div wire:key="public-class-{{ $course->id }}" class="mt-2 border-t border-border-light pt-2"><strong>{{ $course->name }}</strong>@if ($course->description)<p>{{ $course->description }}</p>@endif</div>
                                            @endforeach
                                            <a href="#cara-daftar" wire:click="$set('format', '{{ $key }}')" class="mt-1 block font-semibold text-primary hover:underline">Tanya jadwal →</a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="belajar-mandiri" class="scroll-mt-24 border-y border-primary/10 bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1200px] px-6">
                <h2 class="text-3xl text-primary md:text-4xl">KitaJago Flex</h2>
                <p class="mt-2">Pilih paket dan belajar sesuai ritme Anda.</p>
                <div class="mt-7 grid gap-5 md:grid-cols-2">
                    @foreach (['tbl' => ['Text Based Learning (TBL)', 'Modul, artikel, dan bank soal.', 'menu_book'], 'vbl' => ['Video Based Learning (VBL)', 'Playlist video pembelajaran.', 'play_circle']] as $kind => [$title, $description, $icon])
                        <div id="{{ $kind }}" wire:key="product-group-{{ $kind }}" class="scroll-mt-28 rounded-3xl border border-primary/10 bg-bg-page p-6">
                            <span aria-hidden="true" class="material-symbols-outlined mb-4 grid h-12 w-12 place-items-center rounded-2xl bg-accent/25 text-primary">{{ $icon }}</span>
                            <h3 class="text-xl text-primary">{{ $title }}</h3>
                            <p class="mt-2 text-sm">{{ $description }}</p>
                            @forelse ($productsByKind->get($kind, collect()) as $product)
                                <a wire:key="public-product-{{ $product->id }}" class="mt-3 flex items-center justify-between gap-4 rounded-xl border border-primary/10 bg-white p-3 font-semibold text-primary hover:border-primary" href="{{ route('lms.product.show', $product) }}">
                                    <span>{{ $product->title }} @if ($product->price !== null)<small class="block font-normal">Rp {{ number_format($product->price, 0, ',', '.') }}</small>@endif</span><span aria-hidden="true">→</span>
                                </a>
                            @empty <p class="mt-4 text-sm text-text-muted">Belum ada paket terbit.</p> @endforelse
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @unless ($isFlex)
        <section id="cara-daftar" class="scroll-mt-24 py-14 md:py-20">
            <div class="mx-auto grid max-w-[1200px] gap-8 px-6 md:grid-cols-[0.75fr_1.25fr]">
                <div><h2 class="text-3xl text-[color:var(--program-color,#03359a)]">Hubungi Admin</h2><p class="mt-3 max-w-sm">@if ($programDetails){{ $program === 'visit' ? 'Ceritakan kebutuhan dan lokasi belajar kamu untuk meminta penawaran.' : 'Tanyakan jadwal dan informasi pendaftaran kepada Admin KitaJago.' }}@else Tanyakan jadwal kelas privat atau minta penawaran Visit.@endif Pesan dari form ini akan otomatis terisi di WhatsApp.</p>
                    @if (config('app.whatsapp_number'))
                        <a href="https://wa.me/{{ ltrim((string) config('app.whatsapp_number'), '+') }}" rel="noopener noreferrer" target="_blank" class="mt-4 inline-block font-bold text-primary hover:underline">Chat WhatsApp →</a>
                    @endif
                </div>
                <form wire:submit="joinList" class="grid gap-3 rounded-3xl border border-primary/10 bg-white p-5 shadow-custom-sm sm:grid-cols-2 sm:p-6">
                    @if ($errors->any()) <p role="alert" class="rounded-xl bg-red-50 p-3 text-red-700 sm:col-span-2">{{ $errors->first() }}</p> @endif
                    <label class="block text-sm font-semibold">Program
                        <select class="mt-1 block w-full rounded-xl border border-border-light p-2.5" wire:model.live="format">
                            @foreach ($services as $key => $service)
                                <option value="{{ $key }}" wire:key="contact-{{ $key }}">{{ $service['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-semibold">Nama<input class="mt-1 block w-full rounded-xl border border-border-light p-2.5" wire:model="name" autocomplete="name" required></label>
                    <label class="block text-sm font-semibold">Email (opsional)<input class="mt-1 block w-full rounded-xl border border-border-light p-2.5" type="email" wire:model="email" autocomplete="email"></label>
                    <label class="block text-sm font-semibold">Nomor WhatsApp<input class="mt-1 block w-full rounded-xl border border-border-light p-2.5" type="tel" wire:model="phone" autocomplete="tel" maxlength="20" required></label>
                    <label class="block text-sm font-semibold sm:col-span-2">Pesan (opsional)
                        <textarea class="mt-1 block w-full rounded-xl border border-border-light p-2.5" wire:model="message" rows="3" maxlength="1000" placeholder="Contoh: Apakah ada jadwal kelas pada akhir pekan?"></textarea>
                    </label>
                    <button type="submit" wire:loading.attr="disabled" class="mt-2 w-fit rounded-full bg-accent px-5 py-2.5 font-bold text-primary disabled:opacity-60">Buka WhatsApp</button>
                </form>
            </div>
        </section>
    @endunless

    @if ($testimonials->isNotEmpty())
        <section class="border-t border-primary/10 bg-white py-14">
            <div class="mx-auto max-w-[1200px] px-6">
                <h2 class="text-2xl text-primary">Cerita peserta</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-3">
                    @foreach ($testimonials as $item)
                        <blockquote wire:key="testimonial-{{ $loop->index }}" class="rounded-2xl border border-primary/10 p-5"><p>{{ $item->testimonial }}</p><cite class="mt-2 block text-sm font-semibold text-primary">{{ $item->name }}</cite></blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>
