<main>
    <!-- ==========================================================================
         2. HERO SECTION
         ========================================================================== -->
    <section class="bg-[linear-gradient(135deg,#022368_0%,#03359a_50%,#0f4bbd_100%)] text-white pt-[84px] pb-[100px] relative overflow-hidden" id="hero">
      <!-- Ornamen Dekoratif Matematika Background -->
      <div class="absolute select-none pointer-events-none font-heading text-white/5 font-black z-[1] top-[12%] left-[4%] text-[120px] -rotate-[15deg]">+</div>
      <div class="absolute select-none pointer-events-none font-heading text-white/5 font-black z-[1] bottom-[15%] left-[8%] text-[140px] rotate-[10deg]">×</div>
      <div class="absolute select-none pointer-events-none font-heading text-accent/[0.08] font-black z-[1] top-[18%] right-[42%] text-[90px]">π</div>
      <div class="absolute select-none pointer-events-none font-heading text-white/5 font-black z-[1] bottom-[8%] right-[12%] text-[160px] rotate-[18deg]">÷</div>
      <div class="absolute select-none pointer-events-none font-heading text-white/5 font-black z-[1] top-[48%] left-[46%] text-[80px]">√</div>

      <div class="w-full max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] items-center gap-12 relative z-[2] text-center lg:text-left">
        <div class="fade-up">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-[13px] font-bold tracking-[0.3px] bg-accent/[0.16] text-accent border border-accent/[0.35]">
            <svg fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewbox="0 0 24 24" width="14"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            {{ $batches->count() }} batch terbuka
          </div>
          <h1 class="text-white text-[34px] md:text-[48px] font-black tracking-[-0.5px] mt-[18px] mb-5 leading-[1.15]">
            Belajar sampai <span class="text-accent relative inline-block">benar-benar jago.</span>
          </h1>
          <p class="text-[18px] text-white/90 mb-[34px] font-normal max-w-[560px] mx-auto lg:mx-0">
            Temukan program dan jadwal yang sesuai dengan kebutuhanmu. Dampingi proses belajarmu dengan tutor berpengalaman dan kurikulum terstruktur.
          </p>
          <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
            <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39]" href="#jadwal">
              <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewbox="0 0 24 24" width="18"><line x1="22" x2="11" y1="2" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
              Pilih jadwal kelas
            </a>
            <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center border-2 border-white/70 text-white bg-white/[0.08] backdrop-blur-[8px] hover:border-white hover:bg-white/20 hover:-translate-y-0.5" href="#program">
              Lihat Kelas
            </a>
          </div>
        </div>

        <div class="fade-up text-left">
          <div class="bg-white/[0.08] backdrop-blur-[14px] border border-white/[0.18] rounded-custom-lg py-9 px-[30px] shadow-[0_20px_40px_rgba(0,0,0,0.25)] relative">
            <span class="bg-accent text-primary font-extrabold text-[12px] py-1 px-3 rounded-full inline-block mb-4 uppercase tracking-[0.5px]">Kitajago Live Experience</span>
            <div class="font-heading text-[20px] font-extrabold text-white mb-[18px]">Ruang Belajar Kitajago</div>
            <div class="flex flex-col gap-3.5">
              <div class="flex items-center gap-3.5 py-3 px-4 bg-white/[0.06] rounded-custom-sm border border-white/10">
                <div class="w-9 h-9 rounded-[8px] bg-accent text-primary flex items-center justify-center font-extrabold text-[18px] shrink-0">∑</div>
                <div>
                  <strong class="block text-[14px] text-white">Fondasi Konsep Kuat</strong>
                  <span class="text-[12px] text-white/70">Bukan sekadar hafalan rumus cepat</span>
                </div>
              </div>
              <div class="flex items-center gap-3.5 py-3 px-4 bg-white/[0.06] rounded-custom-sm border border-white/10">
                <div class="w-9 h-9 rounded-[8px] bg-accent text-primary flex items-center justify-center font-extrabold text-[18px] shrink-0">◷</div>
                <div>
                  <strong class="block text-[14px] text-white">Sesi Live Terfokus</strong>
                  <span class="text-[12px] text-white/70">Jadwal dan durasi tersedia pada detail sesi</span>
                </div>
              </div>
              <div class="flex items-center gap-3.5 py-3 px-4 bg-white/[0.06] rounded-custom-sm border border-white/10">
                <div class="w-9 h-9 rounded-[8px] bg-accent text-primary flex items-center justify-center font-extrabold text-[18px] shrink-0">🎯</div>
                <div>
                  <strong class="block text-[14px] text-white">Riwayat belajar</strong>
                  <span class="text-[12px] text-white/70">Presensi dan materi tersimpan di ruang kelas</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="tentang" class="mx-auto max-w-6xl px-6 py-12"><h2 class="text-2xl font-bold text-primary">Belajar bersama Kitajago</h2>
        <p class="mt-3">{{ $participants }} peserta terdaftar · {{ $batches->pluck('course_id')->unique()->count() }} program membuka pendaftaran.</p></section>
    <section id="program" class="bg-bg-page py-14"><div class="mx-auto max-w-6xl px-6"><h2 class="text-3xl font-bold text-primary">Pilihan program belajar</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-3">@forelse($batches->unique('course_id') as $batch)
            <article wire:key="program-{{ $batch->course_id }}" class="rounded-2xl bg-white p-6 shadow-sm"><small>{{ collect([$batch->course->category, $batch->course->study_format, $batch->course->level])->filter()->join(" · ") }}</small><h3 class="my-2 text-xl font-bold text-primary">{{ $batch->course->name }}</h3><p>{{ $batch->course->description }}</p><a class="mt-3 inline-block font-bold text-primary" href="#batch-{{ $batch->id }}">Lihat jadwal →</a></article>
        @empty <p>Belum ada program yang membuka pendaftaran.</p>@endforelse</div></div></section>
    <section class="mx-auto max-w-6xl space-y-3 px-6 py-10"><h2 class="text-2xl font-bold text-primary">Daftar minat program berikutnya</h2>
        @if(session('interest'))<p role="status">{{ session('interest') }}</p>@endif
        @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <form wire:submit="joinList" class="grid gap-3 md:grid-cols-2">
        <label>Format belajar<select class="block w-full rounded-xl border p-2" wire:model="format"><option>Webinar</option><option>Private</option><option>Offline</option></select></label>
        <label>Nama<input class="block w-full rounded-xl border p-2" wire:model="name" required></label>
        <label>Email<input class="block w-full rounded-xl border p-2" type="email" wire:model="email" required></label>
        <label>WhatsApp (opsional)<input class="block w-full rounded-xl border p-2" type="tel" wire:model="phone"></label>
        <button class="w-fit rounded-full bg-accent px-5 py-2 font-bold text-primary">Daftar untuk dihubungi</button></form>
    </section>
    @if($testimonials->isNotEmpty())<section class="mx-auto max-w-6xl px-6 py-10"><h2 class="text-2xl font-bold text-primary">Cerita peserta</h2>
        @foreach($testimonials as $item)<blockquote class="my-3 rounded-xl border p-4"><p>{{ $item->testimonial }}</p><cite>{{ $item->name }} · {{ $item->program }}</cite></blockquote>@endforeach</section>@endif
    <section id="cara-belajar" class="mx-auto max-w-6xl px-6 py-12"><h2 class="text-2xl font-bold text-primary">Cara belajar</h2><p class="mt-3">Ikuti jadwal sesi batch, akses materi yang dipublikasikan, dan pantau presensi dari ruang kelasmu.</p></section>
    <section id="keunggulan" class="bg-bg-page py-12"><div class="mx-auto max-w-6xl px-6"><h2 class="text-2xl font-bold text-primary">Kelas dengan pendampingan pengajar</h2><p class="mt-3">Setiap batch memiliki jadwal, kuota, dan ruang belajar sendiri.</p></div></section>
    <section id="jadwal" class="mx-auto max-w-6xl px-6 py-14"><h2 class="text-3xl font-bold text-primary">Pilihan jadwal batch & biaya</h2>
        <div class="mt-6 grid gap-5 md:grid-cols-2">@forelse($batches as $batch)
            <article id="batch-{{ $batch->id }}" wire:key="batch-{{ $batch->id }}" class="space-y-2 rounded-2xl border bg-white p-6 shadow-sm">
                <small>{{ $batch->course->name }}</small><h3 class="text-xl font-bold text-primary">{{ $batch->name }}</h3><p>{{ $batch->formattedPeriod() }} · {{ $batch->schedule_info }}</p>
                <p>{{ $batch->teacher?->name ?? 'Guru belum ditugaskan' }} · {{ $batch->availableSeats() }} dari {{ $batch->quota }} kursi tersedia</p><strong>Rp {{ number_format($batch->fee(), 0, ',', '.') }}</strong>
                @if ($batch->availableSeats() > 0 && (!auth()->check() || auth()->user()->hasRole('participant')))
                    <a class="block w-fit rounded-full bg-accent px-5 py-2 font-bold text-primary" href="{{ route('participant.checkout.index', $batch) }}">Daftar batch</a>
                @endif
            </article>@empty <p>Jadwal pendaftaran akan tampil saat batch dibuka.</p>@endforelse</div></section>
    <section id="cara-daftar" class="bg-bg-page py-12"><div class="mx-auto max-w-6xl px-6"><h2 class="text-2xl font-bold text-primary">Cara daftar</h2><ol class="mt-3 list-inside list-decimal"><li>Pilih batch dan masuk ke akun peserta.</li><li>Periksa harga dan buat pesanan.</li><li>Ikuti petunjuk pembayaran. Setelah dikonfirmasi, buka Kelas Saya.</li></ol></div></section>
    <section id="faq" class="mx-auto max-w-6xl space-y-4 px-6 py-12"><h2 class="text-2xl font-bold text-primary">Pertanyaan umum</h2>
        <details><summary class="cursor-pointer font-semibold">Berapa lama kursi ditahan?</summary><p>Satu kursi ditahan selama 24 jam sejak pesanan dibuat.</p></details>
        <details><summary class="cursor-pointer font-semibold">Di mana saya bisa melihat rekaman?</summary><p>Buka detail kelas. Tautan rekaman muncul pada sesi setelah ditambahkan oleh pengelola.</p></details>
    </section>
</main>
