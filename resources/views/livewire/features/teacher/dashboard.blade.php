<div>
<div class="flex flex-col w-full">
<!-- Container bounds mapped to max 1160px desktop workspace -->
<div class="w-full max-w-[1160px] mx-auto flex flex-col gap-y-8 pb-16">
<!-- 1. GREETING HEADER -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div class="flex flex-col max-w-2xl">
<div class="inline-flex items-center gap-2 mb-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px] text-jk-blue">event_available</span>
            Selasa, 25 Februari 2025
          </span>
<span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Semester Genap 2024/2025</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight font-bold">
          Halo, Pak Budi <span class="inline-block animate-bounce origin-bottom-right">👋</span>
</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1.5 leading-relaxed">
          Hari ini kamu memiliki 1 sesi mengajar webinar Zoom. Pastikan materi dan tautan kelas sudah siap sebelum sesi dimulai.
        </p>
</div>
<div class="flex items-center gap-3">
<a class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-medium shadow-sm transition-all" href="{{ route('teacher.attendance.index') }}" wire:navigate>
<span class="material-symbols-outlined text-[18px] text-jk-blue">schedule</span>
          Sinkronisasi Kalender
        </a>
<a href="{{ route('teacher.material.create') }}" wire:navigate  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-jk-blue hover:bg-primary-container text-jk-white font-label-md text-label-md font-semibold shadow-sm transition-all"><span class="material-symbols-outlined text-[18px]">add_circle</span> Unggah Modul</a>
</div>
</section>
<!-- 2. HIGHLIGHT HERO CARD (SESI MENGAJAR BERIKUTNYA) -->
<section class="relative w-full rounded-[20px] bg-gradient-to-br from-tertiary via-jk-navy to-primary p-7 text-on-tertiary shadow-xl overflow-hidden">
<!-- Decorative Backdrop Graphic -->
<div class="absolute -right-16 -top-24 w-96 h-96 rounded-full bg-surface-tint/20 blur-3xl pointer-events-none"></div>
<div class="absolute right-12 bottom-0 opacity-10 pointer-events-none hidden lg:block">
<svg class="text-jk-white stroke-current" fill="none" height="240" viewbox="0 0 280 240" width="280">
<circle cx="140" cy="140" r="100" stroke-dasharray="6 6" stroke-width="1.5"></circle>
<circle cx="140" cy="140" r="60" stroke-width="2"></circle>
<path d="M140 40 V240 M40 140 H240" stroke-width="1"></path>
</svg>
</div>
<div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
<div class="flex flex-col max-w-3xl">
<!-- Top Badges -->
<div class="flex flex-wrap items-center gap-2.5 mb-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold tracking-wide">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
              SESI BERIKUTNYA • LIVE WEBINAR
            </span>
<span class="px-3 py-1 rounded-full bg-surface-container-lowest/15 backdrop-blur-md text-surface font-label-sm text-label-sm font-medium">
              Coding &amp; Software
            </span>
<span class="inline-flex items-center gap-1 text-tertiary-fixed-dim font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-lime">verified</span>
              Tautan Zoom Terverifikasi oleh Operator
            </span>
</div>
<!-- Title & Course -->
<span class="font-label-lg text-label-lg text-tertiary-fixed font-semibold tracking-wide">
            Web Development Dasar — Batch 3
          </span>
<h2 class="font-headline-md text-headline-md text-jk-white font-bold tracking-tight mt-1 leading-snug">
            Sesi 5: Pengenalan Responsive Layout dengan CSS Grid &amp; Flexbox
          </h2>
<!-- Metadata Pill Bar -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5 pt-4 bg-tertiary-container/40 backdrop-blur-sm rounded-xl p-3.5">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest/10 flex items-center justify-center text-jk-lime">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline-variant font-normal">Waktu &amp; Durasi</span>
<span class="font-label-md text-label-md font-semibold text-jk-white">Hari ini • 16.00 - 17.30 WIB</span>
</div>
</div>
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest/10 flex items-center justify-center text-jk-lime">
<span class="material-symbols-outlined text-[20px]">groups</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline-variant font-normal">Peserta Terdaftar</span>
<span class="font-label-md text-label-md font-semibold text-jk-white">48 Siswa (100% Konfirmasi)</span>
</div>
</div>
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-secondary-container/20 flex items-center justify-center text-jk-lime">
<span class="material-symbols-outlined text-[20px]">hourglass_top</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline-variant font-normal">Hitung Mundur</span>
<span class="font-label-md text-label-md font-bold text-jk-lime">Mulai dlm 1 jam 15 menit</span>
</div>
</div>
</div>
</div>
<!-- Call-to-actions -->
<div class="flex flex-col w-full lg:w-72 shrink-0 bg-surface-container-lowest/10 backdrop-blur-md rounded-2xl p-4 gap-3 self-stretch justify-center">
<button class="w-full py-3.5 px-5 rounded-xl bg-jk-lime hover:bg-secondary-container text-jk-blue font-label-lg text-label-lg font-bold shadow-md flex items-center justify-center gap-2 transition-all hover:scale-[1.02] active:scale-[0.98]" id="btnZoom" onclick="handleZoomClick()">
<span class="material-symbols-outlined text-[22px]">videocam</span>
            Masuk Zoom
          </button>
<div class="flex items-center gap-2">
<button class="flex-1 py-2 px-3 rounded-xl bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-jk-white font-label-sm text-label-sm font-semibold transition-colors flex items-center justify-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">visibility</span>
              Lihat Batch
            </button>
<button class="flex-1 py-2 px-3 rounded-xl bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-jk-white font-label-sm text-label-sm font-semibold transition-colors flex items-center justify-center gap-1.5" id="btnCopy" onclick="copyZoomLink()">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
              Salin Link
            </button>
</div>
<p class="font-label-sm text-label-sm text-outline-variant text-center leading-tight">
            Tombol Zoom aktif 15 menit sebelum sesi dimulai. Ruang dibuka pukul 15.45 WIB.
          </p>
</div>
</div>
</section>
<!-- 3. ROW OF 4 STAT CARDS (METRIK GURU) -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
<!-- Stat 1 -->
<div class="rounded-[20px] bg-surface-container-lowest p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-medium text-on-surface-variant">Batch Diampu</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">school</span>
</div>
</div>
<div class="mt-4">
<div class="font-display-lg text-display-lg text-jk-blue font-extrabold tracking-tight leading-none">
            3 <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Batch</span>
</div>
<div class="flex items-center gap-1.5 mt-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
<span>2 Aktif</span>
<span class="text-outline-variant">•</span>
<span>1 Mendatang</span>
</div>
</div>
</div>
<!-- Stat 2 -->
<div class="rounded-[20px] bg-surface-container-lowest p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-medium text-on-surface-variant">Total Peserta</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">person_celebrate</span>
</div>
</div>
<div class="mt-4">
<div class="font-display-lg text-display-lg text-jk-blue font-extrabold tracking-tight leading-none">
            142 <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Siswa</span>
</div>
<div class="flex items-center gap-1.5 mt-2 text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px] text-jk-green">trending_up</span>
<span>Kehadiran rata-rata 94.8%</span>
</div>
</div>
</div>
<!-- Stat 3 -->
<div class="rounded-[20px] bg-surface-container-lowest p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-medium text-on-surface-variant">Materi Pending</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">hourglass_empty</span>
</div>
</div>
<div class="mt-4">
<div class="font-display-lg text-display-lg text-jk-blue font-extrabold tracking-tight leading-none">
            2 <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Modul</span>
</div>
<div class="mt-2">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-surface-tint"></span>
              Sedang Ditinjau Operator
            </span>
</div>
</div>
</div>
<!-- Stat 4 -->
<div class="rounded-[20px] bg-surface-container-lowest p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-medium text-on-surface-variant">Absensi Terbuka</span>
<div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">pending_actions</span>
</div>
</div>
<div class="mt-4">
<div class="font-display-lg text-display-lg text-error font-extrabold tracking-tight leading-none">
            1 <span class="font-headline-sm text-headline-sm font-bold text-on-surface">Sesi</span>
</div>
<div class="flex items-center gap-1.5 mt-2 text-error font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
<span>Butuh tindakan segera</span>
</div>
</div>
</div>
</section>
<!-- 4. TWO-COLUMN ROW: JADWAL MENGAJAR & PERLU TINDAKAN -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-7">
<!-- Kolom Kiri: Jadwal Mengajar Minggu Ini (7 Kolom) -->
<div class="lg:col-span-7 rounded-[20px] bg-surface-container-lowest p-6 shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-5">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Jadwal Mengajar Minggu Ini</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">Periode 24 Feb – 01 Mar 2025</p>
</div>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md font-semibold text-jk-blue hover:text-primary-container transition-colors" href="#kalender">
              Kalender Lengkap
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<!-- Compact Timeline List -->
<div class="flex flex-col gap-3">
<!-- Sesi 1 (Hari ini / Soon) -->
<div class="flex items-center justify-between p-3.5 rounded-xl bg-secondary-container/20 transition-all">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-secondary-container text-on-secondary-container flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm font-bold uppercase leading-none">Sel</span>
<span class="font-headline-sm text-headline-sm font-extrabold leading-none mt-0.5">25</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface leading-tight">Web Dev Dasar (Batch 3)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Sesi 5 • Pengenalan Flexbox &amp; Grid • 16.00 WIB</span>
</div>
</div>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold shrink-0">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                Berlangsung Segera
              </span>
</div>
<!-- Sesi 2 -->
<div class="flex items-center justify-between p-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-jk-navy flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm font-bold uppercase leading-none">Kam</span>
<span class="font-headline-sm text-headline-sm font-extrabold leading-none mt-0.5">27</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface leading-tight">Web Dev Dasar (Batch 3)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Sesi 6 • Studi Kasus Landing Page • 16.00 WIB</span>
</div>
</div>
<span class="px-3 py-1 rounded-full bg-surface-container-highest text-jk-navy font-label-sm text-label-sm font-semibold shrink-0">
                Dijadwalkan
              </span>
</div>
<!-- Sesi 3 -->
<div class="flex items-center justify-between p-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container transition-all">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-jk-navy flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm font-bold uppercase leading-none">Sab</span>
<span class="font-headline-sm text-headline-sm font-extrabold leading-none mt-0.5">01</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface leading-tight">Scratch &amp; Logika (Batch 2)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Sesi 3 • Logika Perulangan Dinamis • 09.30 WIB</span>
</div>
</div>
<span class="px-3 py-1 rounded-full bg-surface-container-highest text-jk-navy font-label-sm text-label-sm font-semibold shrink-0">
                Dijadwalkan
              </span>
</div>
<!-- Sesi 4 (Kemarin) -->
<div class="flex items-center justify-between p-3.5 rounded-xl bg-surface-container-lowest opacity-75 hover:opacity-100 transition-all">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-variant text-on-surface-variant flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm font-bold uppercase leading-none">Sen</span>
<span class="font-headline-sm text-headline-sm font-extrabold leading-none mt-0.5">24</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-semibold text-on-surface leading-tight">STEM &amp; Robotik (Batch 1)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Sesi 8 • Presentasi Proyek IoT • 16.00 WIB</span>
</div>
</div>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium shrink-0">
<span class="material-symbols-outlined text-[14px]">check</span>
                Selesai
              </span>
</div>
</div>
</div>
<div class="mt-5 pt-4 flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>Total durasi minggu ini: <strong>6 Jam Mengajar</strong></span>
<span class="text-jk-blue font-semibold cursor-pointer hover:underline">Unduh Jadwal (.ics)</span>
</div>
</div>
<!-- Kolom Kanan: Perlu Tindakan / Warnings (5 Kolom) -->
<div class="lg:col-span-5 rounded-[20px] bg-surface-container-lowest p-6 shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-5">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">notifications_active</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Perlu Tindakan Segera</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">3 item membutuhkan respon Anda</p>
</div>
</div>
<span class="w-6 h-6 rounded-full bg-error text-on-error font-label-sm text-label-sm font-bold flex items-center justify-center">
              3
            </span>
</div>
<!-- Task Action Items -->
<div class="flex flex-col gap-3.5">
<!-- Item 1: Absensi Belum Diisi -->
<div class="p-4 rounded-xl bg-error-container/40 flex flex-col gap-2">
<div class="flex items-start justify-between gap-2">
<div class="flex items-center gap-1.5 text-error font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">error</span>
                  ABSENSI BELUM DIISI
                </div>
<span class="font-label-sm text-label-sm text-on-error-container font-medium">Sesi Kemarin</span>
</div>
<h4 class="font-label-lg text-label-lg font-bold text-on-surface leading-tight">
                Absensi Sesi 4 — Web Dev Dasar Batch 2
              </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-normal">
                Sesi selesai kemarin, 24 Feb. 48 siswa menunggu konfirmasi kehadiran mereka.
              </p>
<div class="pt-1">
<button class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-error text-on-error hover:bg-on-error-container font-label-sm text-label-sm font-bold shadow-sm transition-all">
                  Isi Presensi Sekarang
                  <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
</div>
<!-- Item 2: Modul Revisi -->
<div class="p-4 rounded-xl bg-surface-container-low flex flex-col gap-2">
<div class="flex items-start justify-between gap-2">
<div class="flex items-center gap-1.5 text-jk-navy font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px] text-tertiary">edit_document</span>
                  REVISI MODUL DIMINTA
                </div>
<span class="font-label-sm text-label-sm text-outline font-medium">Tadi 09:30</span>
</div>
<h4 class="font-label-lg text-label-lg font-bold text-on-surface leading-tight">
                Modul 4: Flexbox Cheat Sheet &amp; Snippets
              </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-normal bg-surface-container-high p-2 rounded-lg italic">
                “Catatan Operator: Mohon perbarui format resolusi PDF dan sertakan latihan mandiri.”
              </p>
<div class="pt-1">
<button class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-primary-container text-jk-white hover:bg-primary font-label-sm text-label-sm font-semibold transition-all">
                  Perbaiki &amp; Re-upload
                  <span class="material-symbols-outlined text-[16px]">upload</span>
</button>
</div>
</div>
<!-- Item 3: Reminder deadline -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-3">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-outline text-[22px]">lock_clock</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Absensi Sesi 3 Terkunci</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batas akhir: 27 Feb 2025, 23.59 WIB</span>
</div>
</div>
<a class="font-label-sm text-label-sm text-jk-blue font-bold hover:underline shrink-0" href="{{ route('teacher.attendance.index') }}" wire:navigate>
                Periksa →
              </a>
</div>
</div>
</div>
<div class="mt-4 pt-3 flex items-center justify-center">
<span class="font-label-sm text-label-sm text-on-surface-variant">Semua tugas admin tersinkronisasi otomatis</span>
</div>
</div>
</section>
<!-- 5. SECTION: BATCH YANG SAYA AMPU -->
<section class="flex flex-col gap-5">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
<div class="flex flex-col">
<div class="flex items-center gap-2">
<h3 class="font-headline-sm text-headline-sm text-jk-blue font-bold">Batch yang Saya Ampu</h3>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-bold">3 Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Kelola silabus, daftar siswa, dan riwayat presensi tiap kelas</p>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md font-semibold text-jk-blue hover:text-primary-container" href="#batch-saya">
          Kelola Semua Batch
          <span class="material-symbols-outlined text-[18px]">chevron_right</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Batch Card 1 -->
<div class="rounded-[20px] bg-surface-container-lowest p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
<div class="flex flex-col">
<div class="flex items-center justify-between mb-3">
<span class="px-3 py-1 rounded-full bg-secondary-container/30 text-on-secondary-container font-label-sm text-label-sm font-bold">
                Batch 3 — Reguler Sore
              </span>
<span class="material-symbols-outlined text-outline-variant group-hover:text-jk-blue transition-colors">code</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-jk-blue transition-colors">
              Web Development Dasar
            </h4>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">HTML5, CSS3, &amp; Tailwind Modern</span>
<!-- Meta details -->
<div class="mt-4 pt-3 flex flex-col gap-2 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">date_range</span>
<span>10 Feb – 30 Mar 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">group</span>
<span class="font-medium text-on-surface">48 Siswa Terdaftar</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
<span>Setiap Selasa &amp; Kamis, 16.00 WIB</span>
</div>
</div>
<!-- Progress bar -->
<div class="mt-5 flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Progres Kelas</span>
<span class="text-jk-blue font-bold">4 / 8 Sesi (50%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: 50%;"></div>
</div>
</div>
</div>
<div class="mt-6 pt-4 flex items-center gap-3">
<button class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-jk-blue font-label-md text-label-md font-bold transition-all text-center">
              Lihat Detail Batch
            </button>
<button class="p-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-jk-blue transition-colors" title="Roster Siswa">
<span class="material-symbols-outlined text-[20px]">badge</span>
</button>
</div>
</div>
<!-- Batch Card 2 -->
<div class="rounded-[20px] bg-surface-container-lowest p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
<div class="flex flex-col">
<div class="flex items-center justify-between mb-3">
<span class="px-3 py-1 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-bold">
                Batch 2 — Akhir Pekan Ceria
              </span>
<span class="material-symbols-outlined text-outline-variant group-hover:text-jk-blue transition-colors">extension</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-jk-blue transition-colors">
              Logika Pemrograman &amp; Scratch
            </h4>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">Computational Thinking untuk Anak</span>
<!-- Meta details -->
<div class="mt-4 pt-3 flex flex-col gap-2 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">date_range</span>
<span>15 Feb – 15 Apr 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">group</span>
<span class="font-medium text-on-surface">50 Siswa (Kuota Penuh)</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
<span>Setiap Sabtu, 09.30 WIB</span>
</div>
</div>
<!-- Progress bar -->
<div class="mt-5 flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Progres Kelas</span>
<span class="text-jk-blue font-bold">2 / 12 Sesi (16%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-lime rounded-full transition-all duration-500" style="width: 16%;"></div>
</div>
</div>
</div>
<div class="mt-6 pt-4 flex items-center gap-3">
<button class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-jk-blue font-label-md text-label-md font-bold transition-all text-center">
              Lihat Detail Batch
            </button>
<button class="p-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-jk-blue transition-colors" title="Roster Siswa">
<span class="material-symbols-outlined text-[20px]">badge</span>
</button>
</div>
</div>
<!-- Batch Card 3 -->
<div class="rounded-[20px] bg-surface-container-lowest p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
<div class="flex flex-col">
<div class="flex items-center justify-between mb-3">
<span class="px-3 py-1 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-bold">
                Batch 1 — Fast Track
              </span>
<span class="material-symbols-outlined text-outline-variant group-hover:text-jk-blue transition-colors">precision_manufacturing</span>
</div>
<h4 class="font-title-md text-title-md text-on-surface font-bold group-hover:text-jk-blue transition-colors">
              Robotik &amp; IoT Starter
            </h4>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">Arduino, Sensor &amp; Microcontroller</span>
<!-- Meta details -->
<div class="mt-4 pt-3 flex flex-col gap-2 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">date_range</span>
<span>05 Jan – 28 Feb 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">group</span>
<span class="font-medium text-on-surface">44 Siswa Terdaftar</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
<span>Setiap Senin, 16.00 WIB</span>
</div>
</div>
<!-- Progress bar -->
<div class="mt-5 flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Progres Kelas</span>
<span class="text-jk-green font-bold">7 / 8 Sesi (88%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-green rounded-full transition-all duration-500" style="width: 88%;"></div>
</div>
</div>
</div>
<div class="mt-6 pt-4 flex items-center gap-3">
<button class="flex-1 py-2.5 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-jk-blue font-label-md text-label-md font-bold transition-all text-center">
              Lihat Detail Batch
            </button>
<button class="p-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant hover:text-jk-blue transition-colors" title="Roster Siswa">
<span class="material-symbols-outlined text-[20px]">badge</span>
</button>
</div>
</div>
</div>
</section>
<!-- 6. SECTION: STATUS MATERI TERBARU -->
<section class="rounded-[20px] bg-surface-container-lowest p-6 shadow-sm flex flex-col gap-5">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">library_books</span>
</div>
<div>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Status Materi &amp; Modul Ajar</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">Pantau status kurasi dan review materi oleh Tim Akademik</p>
</div>
</div>
<div class="flex items-center gap-2">
<button class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-jk-blue hover:bg-primary-container text-jk-white font-label-md text-label-md font-semibold transition-all shadow-sm">
<span class="material-symbols-outlined text-[18px]">cloud_upload</span>
            Unggah Materi Baru
          </button>
</div>
</div>
<!-- Table Wrapper -->
<div class="overflow-x-auto w-full">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-3.5 px-4 rounded-l-xl font-semibold">Judul Materi / Modul</th>
<th class="py-3.5 px-4 font-semibold">Batch Terkait</th>
<th class="py-3.5 px-4 font-semibold">Status Kurasi</th>
<th class="py-3.5 px-4 font-semibold">Terakhir Diperbarui</th>
<th class="py-3.5 px-4 rounded-r-xl font-semibold text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Row 1: Menunggu Review -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-4 px-4">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-jk-blue shrink-0">
<span class="material-symbols-outlined text-[20px]">slideshow</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface leading-tight">
                      Modul 5: Layout Modern CSS Grid &amp; Flexbox
                    </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Slide Presentasi • 32 Halaman (PDF)</span>
</div>
</div>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface">
                Web Development Dasar (Batch 3)
              </td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-semibold">
<span class="w-2 h-2 rounded-full bg-surface-tint"></span>
                  Menunggu Review
                </span>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant">
                25 Feb 2025, 10:15 WIB
              </td>
<td class="py-4 px-4 text-right">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-blue font-label-sm text-label-sm font-semibold transition-all">
                  Lihat Detail
                </button>
</td>
</tr>
<!-- Row 2: Published -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-4 px-4">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-secondary-container/20 flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-[20px]">assignment</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface leading-tight">
                      Lembar Kerja Siswa: Latihan Grid 12 Kolom
                    </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tugas Praktik Mandiri • ZIP (Starter Code)</span>
</div>
</div>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface">
                Web Development Dasar (Batch 3)
              </td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Published
                </span>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant">
                24 Feb 2025, 14:00 WIB
              </td>
<td class="py-4 px-4 text-right">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-blue font-label-sm text-label-sm font-semibold transition-all">
<span class="material-symbols-outlined text-[16px]">download</span>
                  Unduh
                </button>
</td>
</tr>
<!-- Row 3: Perlu Revisi -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-4 px-4">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-error-container/30 flex items-center justify-center text-error shrink-0">
<span class="material-symbols-outlined text-[20px]">warning</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface leading-tight">
                      Modul 4: Flexbox Cheat Sheet &amp; Code Snippet
                    </span>
<span class="font-label-sm text-label-sm text-error font-medium">Format PDF perlu disesuaikan</span>
</div>
</div>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface">
                Web Development Dasar (Batch 3)
              </td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-error font-label-sm text-label-sm font-bold">
<span class="w-2 h-2 rounded-full bg-error"></span>
                  Perlu Revisi
                </span>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant">
                24 Feb 2025, 09:30 WIB
              </td>
<td class="py-4 px-4 text-right">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-error text-on-error hover:bg-on-error-container font-label-sm text-label-sm font-semibold transition-all shadow-sm">
                  Unggah Revisi
                </button>
</td>
</tr>
<!-- Row 4: Draft -->
<tr class="hover:bg-surface-container-low/60 transition-colors">
<td class="py-4 px-4">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-lg bg-surface-variant flex items-center justify-center text-outline shrink-0">
<span class="material-symbols-outlined text-[20px]">draft</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface leading-tight">
                      Modul 3: Logika Percabangan &amp; Variabel Scratch
                    </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Draft Dokumen • Terakhir diedit oleh Anda</span>
</div>
</div>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface">
                Scratch &amp; Logika (Batch 2)
              </td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-variant text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                  Draft
                </span>
</td>
<td class="py-4 px-4 font-body-sm text-body-sm text-on-surface-variant">
                22 Feb 2025, 18:20 WIB
              </td>
<td class="py-4 px-4 text-right">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold transition-all">
                  Lanjut Edit
                </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Footer Table -->
<div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-on-surface-variant font-label-sm text-label-sm">
<span>Menampilkan 4 dari 14 materi terunggah</span>
<a class="inline-flex items-center gap-1 text-jk-blue font-bold hover:underline" href="{{ route('teacher.material.index') }}" wire:navigate>
          Lihat Semua Materi (14 Modul)
          <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</section>
</div>
<!-- Interactive Scripts -->
<script>
    function handleZoomClick() {
      // Simulate live zoom access or notification
      const zoomAlert = document.createElement('div');
      zoomAlert.className = 'fixed bottom-6 right-6 z-50 bg-jk-blue text-jk-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 transition-transform duration-300';
      zoomAlert.innerHTML = `
        <span class="material-symbols-outlined text-jk-lime">videocam</span>
        <div class="flex flex-col text-left">
          <span class="font-label-md font-bold">Membuka Aplikasi Zoom...</span>
          <span class="font-label-sm opacity-80">Room ID: 849 2041 9920 • Passcode terisi otomatis</span>
        </div>
      `;
      document.body.appendChild(zoomAlert);
      setTimeout(() => {
        zoomAlert.remove();
      }, 4000);
    }

    function copyZoomLink() {
      const btn = document.getElementById('btnCopy');
      const dummyUrl = "https://zoom.us/j/84920419920?pwd=kitajago-webdev";
      navigator.clipboard?.writeText(dummyUrl).catch(() => {});
      
      const originalText = btn.innerHTML;
      btn.innerHTML = `
        <span class="material-symbols-outlined text-[16px] text-jk-lime">done</span>
        Tersalin!
      `;
      btn.classList.add('bg-secondary-container/40');

      setTimeout(() => {
        btn.innerHTML = originalText;
        btn.classList.remove('bg-secondary-container/40');
      }, 2500);
    }
  </script>
</div>
</div>
