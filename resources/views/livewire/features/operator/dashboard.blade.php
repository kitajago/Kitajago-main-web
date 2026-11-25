<div>
<div class="flex flex-col w-full">
<!-- Notification Toast -->
@if($showToast)
    <div class="fixed bottom-6 right-6 z-50 transition-all duration-300 bg-jk-navy text-on-tertiary px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border border-jk-lime/30">
        <span class="material-symbols-outlined text-jk-lime text-[24px]">check_circle</span>
        <div class="flex flex-col">
            <span class="font-label-md text-sm font-bold text-white">{{ $toastMessage }}</span>
        </div>
        <button wire:click="closeToast" type="button" class="ml-2 text-white/70 hover:text-white">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
    </div>
@endif

<!-- Container bounds aligned with system layout -->
<div class="w-full max-w-[1160px] mx-auto flex flex-col gap-8 pb-10">
<!-- 1. GREETING HEADER -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-4 pt-2">
<div class="flex flex-col gap-1.5">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-jk-blue-08 text-jk-navy font-label-sm">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
<span>{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
<span class="text-outline-variant">•</span>
<span class="font-medium">Shift Operasional Aktif</span>
</div>
<h1 class="font-headline-md text-jk-blue tracking-tight">Halo, {{ auth()->user()->name }} 👋</h1>
<p class="font-body-md text-jk-navy max-w-2xl">
  Terdapat <span class="font-semibold text-jk-blue">{{ $pendingMaterialsCount }} berkas materi</span> menunggu moderasi Anda.
</p>
</div>
<!-- Quick Action Pill Group -->
<div class="flex items-center gap-3 self-start md:self-auto">
<a wire:navigate href="{{ route('operator.material.index') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-high transition-all text-jk-navy font-label-md shadow-sm no-underline">
<span class="material-symbols-outlined text-[18px] text-jk-blue">fact_check</span>
<span>Review Semua Materi</span>
</a>
<div class="px-3.5 py-2 rounded-xl bg-surface-container-high font-label-sm text-jk-navy flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-blue">timer</span>
<span class="font-mono font-semibold" id="live-clock">{{ now()->format('H:i') }} WIB</span>
</div>
</div>
</section>
<!-- 2. HIGHLIGHT CARD: SESI HARI INI -->
<section class="relative w-full rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden p-6 md:p-8">
<!-- Decorative background accent tint -->
<div class="absolute -right-20 -top-24 w-80 h-80 rounded-full bg-jk-lime-20 filter blur-3xl pointer-events-none"></div>
<div class="absolute -left-20 -bottom-24 w-80 h-80 rounded-full bg-jk-blue-08 filter blur-3xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col gap-6">
<!-- Top Metadata & Pulse -->
<div class="flex flex-wrap items-center justify-between gap-3 pb-4">
<div class="flex items-center gap-3">
<span class="flex h-3 w-3 relative">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed-dim opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-jk-green"></span>
</span>
<span class="font-label-md text-jk-navy font-bold uppercase tracking-wider text-[12px]">Sesi Prioritas Terdekat (Mulai 16:00 WIB)</span>
</div>
<div class="flex items-center gap-2">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
              Sudah Siap
            </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-jk-navy font-label-sm font-mono">
<span class="material-symbols-outlined text-[15px] text-outline">key</span>
              ID: 882-1920-4410
            </span>
</div>
</div>
<!-- Main Info Layout Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
<div class="lg:col-span-8 flex flex-col gap-2">
<span class="font-label-md text-jk-blue font-semibold uppercase tracking-wider text-[13px]">
              Web Development Dasar — Batch 3 (Reguler Sore)
            </span>
<h2 class="font-headline-sm md:font-headline-md text-jk-blue leading-snug">
              Sesi 5: Responsive Web Layout dengan CSS Grid &amp; Flexbox
            </h2>
<div class="flex flex-wrap items-center gap-y-2 gap-x-4 pt-1 font-body-sm text-jk-navy">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-jk-blue">schedule</span>
<span>16:00 - 17:30 WIB (90 Menit)</span>
</div>
<span class="text-outline-variant">•</span>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-jk-blue">meeting_room</span>
<span>Ruang Zoom Main Hall A</span>
</div>
<span class="text-outline-variant">•</span>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-jk-green">person_check</span>
<span class="font-medium">Budi Santoso, M.Kom (Terkonfirmasi Hadir)</span>
</div>
</div>
</div>
<!-- CTAs -->
<div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-end">
<a class="flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-jk-lime hover:brightness-95 transition-all text-jk-blue font-label-lg font-bold shadow-sm text-center" href="https://zoom.us" target="_blank">
<span class="material-symbols-outlined text-[20px]">videocam</span>
<span>Buka Zoom sebagai Host</span>
</a>
<div class="flex items-center gap-2">
<button class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-jk-blue-08 hover:bg-jk-blue/15 text-jk-blue font-label-md font-semibold transition-all">
<span class="material-symbols-outlined text-[18px]">tune</span>
<span>Kelola Sesi</span>
</button>
<button class="w-11 h-11 flex items-center justify-center rounded-xl bg-surface-container-high hover:bg-surface-container-highest transition-colors text-jk-navy" onclick="alert('Link Zoom: https://zoom.us/j/88219204410 (Passcode: jago2025)')" title="Salin Tautan Lengkap">
<span class="material-symbols-outlined text-[20px]">content_copy</span>
</button>
</div>
</div>
</div>
<!-- Pre-session Operational Checklist Banner -->
<div class="pt-4">
<div class="grid grid-cols-1 md:grid-cols-3 gap-3">
<div class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-[18px] text-jk-green mt-0.5" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Link &amp; Akun Zoom Host Siap</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Ruang 01 Pro - Lisensi Aktif</span>
</div>
</div>
<div class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-[18px] text-jk-green mt-0.5" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Guru Sudah Konfirmasi</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Pak Budi terhubung via WA (15m standby)</span>
</div>
</div>
<div class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-[18px] text-jk-green mt-0.5" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Materi Sudah Published</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">Modul 5: Cheat Sheet &amp; Lab Guide lolos kurasi</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 3. ROW OF 4 STAT CARDS -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
<!-- Stat 1 -->
<div class="p-5 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-4 transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-jk-navy font-medium">Batch Ditugaskan</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">layers</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-jk-blue font-bold">{{ $totalBatches }} Batch</span>
<span class="font-body-sm text-on-surface-variant text-[13px] mt-0.5">{{ $totalStudents }} total siswa aktif</span>
</div>
</div>
<!-- Stat 2 -->
<div class="p-5 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-4 transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-jk-navy font-medium">Sesi Minggu Ini</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">calendar_month</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-jk-blue font-bold">{{ $sessionsThisWeek }} Sesi</span>
<span class="font-body-sm text-on-surface-variant text-[13px] mt-0.5">{{ $sessionsThisWeekCompleted }} selesai</span>
</div>
</div>
<!-- Stat 3: Real Pending Materials -->
<div class="p-5 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-4 transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-jk-navy font-medium">Materi Menunggu Review</span>
<div class="w-10 h-10 rounded-xl bg-jk-lime-20 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]">pending_actions</span>
</div>
</div>
<div class="flex flex-col gap-1.5">
<span class="font-headline-md text-jk-blue font-bold">{{ $pendingMaterialsCount }} Modul</span>
@if($pendingMaterialsCount > 0)
    <span class="inline-flex items-center gap-1 self-start px-2 py-0.5 rounded-full bg-jk-lime-20 text-on-secondary-fixed text-[11px] font-label-sm font-semibold">
    <span class="material-symbols-outlined text-[14px] text-secondary">bolt</span>
    <span>Butuh Tindakan Cepat</span>
    </span>
@else
    <span class="inline-flex items-center gap-1 self-start px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant text-[11px] font-label-sm font-medium">
    <span>Semua Selesai Ditinjau</span>
    </span>
@endif
</div>
</div>
<!-- Stat 4 -->
<div class="p-5 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-4 transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-md text-jk-navy font-medium">Sesi Tanpa Link Zoom</span>
<div class="w-10 h-10 rounded-xl bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[22px]">link_off</span>
</div>
</div>
<div class="flex flex-col gap-1.5">
<span class="font-headline-md text-jk-blue font-bold">{{ $sessionsWithoutZoom }} Sesi</span>
@if($sessionsWithoutZoom > 0)
    <span class="inline-flex items-center gap-1 self-start px-2 py-0.5 rounded-full bg-error-container text-on-error-container text-[11px] font-label-sm font-semibold">
    <span class="material-symbols-outlined text-[14px]">warning</span>
    <span>Perlu Dibuatkan Segera</span>
    </span>
@else
    <span class="inline-flex items-center gap-1 self-start px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-label-sm font-semibold">
    <span class="material-symbols-outlined text-[14px]">check</span>
    <span>Semua Link Tersedia</span>
    </span>
@endif
</div>
</div>
</section>
<!-- 4. TWO-COLUMN OPERATIONAL SECTION -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- Left Column: Jadwal Sesi Minggu Ini (7 cols) -->
<div class="lg:col-span-7 flex flex-col rounded-[20px] bg-surface-container-lowest shadow-sm p-6">
<div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 gap-3">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-jk-blue text-[22px]">date_range</span>
<h3 class="font-title-md text-jk-blue">Jadwal Sesi Minggu Ini</h3>
</div>
<!-- Filter Tab Buttons -->
<div class="flex items-center p-1 rounded-xl bg-surface-container-low" id="session-tabs">
<button class="px-3 py-1 rounded-lg text-[13px] font-label-sm font-semibold bg-jk-white text-jk-blue shadow-sm">Semua (12)</button>
<button class="px-3 py-1 rounded-lg text-[13px] font-label-sm text-on-surface-variant hover:text-on-surface transition-colors">Hari Ini (2)</button>
<button class="px-3 py-1 rounded-lg text-[13px] font-label-sm text-on-surface-variant hover:text-on-surface transition-colors">Besok (3)</button>
</div>
</div>
<!-- Session List -->
<div class="flex flex-col">
<!-- Session 1: Akan Datang Prioritas -->
<div class="flex items-start gap-4 py-4 hover:bg-surface-container-low/50 px-2 rounded-xl transition-colors">
<div class="flex flex-col items-center min-w-[64px] pt-1">
<span class="font-label-md font-bold text-jk-blue">16:00</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">Hari Ini</span>
</div>
<div class="flex-1 min-w-0 flex flex-col gap-1">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-label-md font-bold text-jk-navy truncate">Sesi 5: Responsive Web Design</span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-semibold bg-jk-lime-20 text-on-secondary-fixed">
                  Akan Dimulai (45m)
                </span>
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] truncate">
                Web Dev Dasar B-3 • Pengampu: Budi Santoso, M.Kom
              </p>
</div>
<a class="p-2 rounded-lg text-jk-blue hover:bg-jk-blue-08 transition-colors self-center" href="#">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</a>
</div>
<!-- Session 2: Malam Ini -->
<div class="flex items-start gap-4 py-4 hover:bg-surface-container-low/50 px-2 rounded-xl transition-colors">
<div class="flex flex-col items-center min-w-[64px] pt-1">
<span class="font-label-md font-bold text-jk-blue">19:30</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">Hari Ini</span>
</div>
<div class="flex-1 min-w-0 flex flex-col gap-1">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-label-md font-bold text-jk-navy truncate">Sesi 3: Persamaan Linear Dua Variabel</span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-medium bg-surface-container-high text-jk-navy">
                  Dijadwalkan
                </span>
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] truncate">
                Matematika &amp; Numerasi B-1 • Pengampu: Ratna Sari, M.Pd
              </p>
</div>
<a class="p-2 rounded-lg text-jk-blue hover:bg-jk-blue-08 transition-colors self-center" href="#">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</a>
</div>
<!-- Session 3: Kamis Besok -->
<div class="flex items-start gap-4 py-4 hover:bg-surface-container-low/50 px-2 rounded-xl transition-colors">
<div class="flex flex-col items-center min-w-[64px] pt-1">
<span class="font-label-md font-bold text-jk-blue">16:00</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">Kamis</span>
</div>
<div class="flex-1 min-w-0 flex flex-col gap-1">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-label-md font-bold text-jk-navy truncate">Sesi 6: Mini Project Interactive Quiz</span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-medium bg-error-container text-on-error-container">
                  Link Zoom Kosong
                </span>
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] truncate">
                Web Dev Dasar B-3 • Pengampu: Budi Santoso, M.Kom
              </p>
</div>
<a class="p-2 rounded-lg text-jk-blue hover:bg-jk-blue-08 transition-colors self-center" href="#">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</a>
</div>
<!-- Session 4: Jumat -->
<div class="flex items-start gap-4 py-4 hover:bg-surface-container-low/50 px-2 rounded-xl transition-colors">
<div class="flex flex-col items-center min-w-[64px] pt-1">
<span class="font-label-md font-bold text-jk-blue">14:00</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">Jumat</span>
</div>
<div class="flex-1 min-w-0 flex flex-col gap-1">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-label-md font-bold text-jk-navy truncate">Sesi 4: Sensor Ultrasonik Robotik</span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-medium bg-surface-container-high text-jk-navy">
                  Dijadwalkan
                </span>
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] truncate">
                Robotik &amp; IoT Starter B-1 • Pengampu: Hendra Wijaya, S.T
              </p>
</div>
<a class="p-2 rounded-lg text-jk-blue hover:bg-jk-blue-08 transition-colors self-center" href="#">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</a>
</div>
<!-- Session 5: Selesai -->
<div class="flex items-start gap-4 py-4 hover:bg-surface-container-low/50 px-2 rounded-xl transition-colors opacity-75">
<div class="flex flex-col items-center min-w-[64px] pt-1">
<span class="font-label-md font-bold text-outline">16:00</span>
<span class="font-label-sm text-[11px] text-outline">Kemarin</span>
</div>
<div class="flex-1 min-w-0 flex flex-col gap-1">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-label-md font-medium text-jk-navy truncate line-through">Sesi 4: DOM Manipulation</span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-medium bg-surface-container-high text-on-surface-variant">
                  Selesai
                </span>
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] truncate">
                Web Dev Dasar B-3 • Perlu verifikasi rekaman cloud
              </p>
</div>
<a class="p-2 rounded-lg text-jk-navy hover:bg-surface-container transition-colors self-center" href="#">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</a>
</div>
</div>
<div class="pt-4 flex justify-center">
<a class="inline-flex items-center gap-1.5 font-label-md font-bold text-jk-blue hover:underline" href="#">
<span>Lihat Semua Jadwal Sesi</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Right Column: Perlu Tindakan (5 cols) -->
<div class="lg:col-span-5 flex flex-col rounded-[20px] bg-surface-container-lowest shadow-sm p-6">
<div class="flex items-center justify-between pb-4">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-jk-blue text-[22px]">assignment_late</span>
<h3 class="font-title-md text-jk-blue">Perlu Tindakan</h3>
</div>
<span class="px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm font-bold text-[11px]">
            3 Tugas Mendesak
          </span>
</div>
<!-- Task Item List -->
<div class="flex flex-col gap-3.5 pt-2">
<!-- Task 1 -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2 hover:bg-surface-container transition-colors">
<div class="flex items-start justify-between gap-2">
<span class="font-label-md font-bold text-jk-navy leading-snug">
                Siapkan link Zoom: Web Dev Batch 3 Sesi 6
              </span>
<span class="material-symbols-outlined text-error text-[18px] shrink-0">error</span>
</div>
<p class="font-body-sm text-on-surface-variant text-[12px] leading-relaxed">
              Webinar besok sore belum memiliki tautan Zoom Meeting resmi.
            </p>
<div class="pt-1 flex justify-end">
<a class="inline-flex items-center gap-1 text-[13px] font-label-sm font-bold text-jk-blue hover:underline" href="#">
<span>Generate Link Zoom</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Task 2 -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2 hover:bg-surface-container transition-colors">
<div class="flex items-start justify-between gap-2">
<span class="font-label-md font-bold text-jk-navy leading-snug">
                Review materi: Pengantar HTML oleh Budi Santoso
              </span>
<span class="material-symbols-outlined text-jk-lime text-[18px] shrink-0" style="color: #426900;">priority_high</span>
</div>
<p class="font-body-sm text-on-surface-variant text-[12px] leading-relaxed">
              Diajukan 2 jam lalu untuk Sesi 6 Web Dev Batch 3.
            </p>
<div class="pt-1 flex justify-end">
<a class="inline-flex items-center gap-1 text-[13px] font-label-sm font-bold text-jk-blue hover:underline" href="#">
<span>Buka Review</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Task 3 -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2 hover:bg-surface-container transition-colors">
<div class="flex items-start justify-between gap-2">
<span class="font-label-md font-bold text-jk-navy leading-snug">
                Update status &amp; rekaman sesi kemarin
              </span>
<span class="material-symbols-outlined text-outline text-[18px] shrink-0">info</span>
</div>
<p class="font-body-sm text-on-surface-variant text-[12px] leading-relaxed">
              Sesi 4 Web Dev Dasar telah usai, unggah tautan rekaman Cloud Zoom.
            </p>
<div class="pt-1 flex justify-end">
<a class="inline-flex items-center gap-1 text-[13px] font-label-sm font-bold text-jk-blue hover:underline" href="#">
<span>Update Status</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Task 4 -->
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2 hover:bg-surface-container transition-colors">
<div class="flex items-start justify-between gap-2">
<span class="font-label-md font-bold text-jk-navy leading-snug">
                Konfirmasi kesiapan pengajar: Kak Ratna
              </span>
<span class="material-symbols-outlined text-jk-green text-[18px] shrink-0">chat</span>
</div>
<p class="font-body-sm text-on-surface-variant text-[12px] leading-relaxed">
              Sesi Matematika malam ini pukul 19:30 WIB.
            </p>
<div class="pt-1 flex justify-end">
<a class="inline-flex items-center gap-1 text-[13px] font-label-sm font-bold text-secondary hover:underline" href="#">
<span>Kirim Pengingat WA</span>
<span class="material-symbols-outlined text-[14px]">send</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- 5. CARD: ANTREAN REVIEW MATERI (REAL DATA) -->
<section class="w-full rounded-[20px] bg-surface-container-lowest shadow-sm p-6 md:p-7 flex flex-col gap-5">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-jk-blue text-[24px]">fact_check</span>
<h3 class="font-title-md text-jk-blue">Antrean Review Materi</h3>
@if($pendingMaterialsCount > 0)
<span class="px-2.5 py-0.5 rounded-full bg-jk-lime-20 text-on-secondary-fixed text-[11px] font-label-sm font-bold">
  {{ $pendingMaterialsCount }} Menunggu Review
</span>
@else
<span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-label-sm font-bold">
  Semua Terverifikasi
</span>
@endif
</div>
<p class="font-body-sm text-on-surface-variant text-[13px] mt-1">
  Tinjau kelengkapan format, rubrik, dan kelayakan sebelum dipublikasikan ke siswa.
</p>
</div>
<a wire:navigate href="{{ route('operator.material.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container-high hover:bg-surface-container-highest transition-colors font-label-sm font-semibold text-jk-navy self-start sm:self-auto no-underline">
<span>Kelola Semua Materi</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>

<!-- Real Table Representation -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-jk-navy font-label-sm text-[12px] uppercase tracking-wider">
<th class="py-3 px-4 rounded-l-xl">Judul Materi &amp; Modul</th>
<th class="py-3 px-4">Guru Pengampu</th>
<th class="py-3 px-4">Batch Kelas</th>
<th class="py-3 px-4">Waktu Pengajuan</th>
<th class="py-3 px-4">Status</th>
<th class="py-3 px-4 text-right rounded-r-xl">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high font-body-sm text-on-surface">
@forelse($pendingMaterials as $material)
<tr class="hover:bg-surface-container-low/40 transition-colors">
<td class="py-4 px-4">
<div class="flex flex-col">
  <span class="font-label-md font-bold text-jk-navy">{{ $material->title }}</span>
  <span class="font-body-sm text-[12px] text-on-surface-variant">
    {{ $material->typeLabel() }} • {{ $material->file_size ?: 'Tautan Eksternal' }}
  </span>
</div>
</td>
<td class="py-4 px-4 font-label-md text-jk-navy">
  {{ $material->teacher?->name ?? 'Guru Pengampu' }}
</td>
<td class="py-4 px-4">
  <span class="font-label-sm text-on-surface-variant">{{ $material->batch?->name ?? '-' }}</span>
</td>
<td class="py-4 px-4 text-on-surface-variant text-[13px]">
  {{ $material->created_at?->diffForHumans() ?? '-' }}
</td>
<td class="py-4 px-4">
  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full {{ $material->statusBadgeClasses() }} text-[11px] font-label-sm font-bold">
    {{ $material->statusLabel() }}
  </span>
</td>
<td class="py-4 px-4 text-right">
  @if($material->status === 'pending')
    <button wire:click="openReviewModal({{ $material->id }})" type="button" class="px-3.5 py-1.5 rounded-xl bg-jk-blue text-jk-white hover:bg-primary transition-all font-label-sm font-semibold shadow-sm">
      Review Modul
    </button>
  @else
    <button wire:click="openReviewModal({{ $material->id }})" type="button" class="px-3.5 py-1.5 rounded-xl bg-surface-container-high text-jk-navy hover:bg-surface-container-highest transition-all font-label-sm font-semibold">
      Detail
    </button>
  @endif
</td>
</tr>
@empty
<tr>
<td colspan="6" class="py-8 text-center text-on-surface-variant text-sm">
  <div class="flex flex-col items-center justify-center gap-2">
    <span class="material-symbols-outlined text-[36px] text-jk-green">task_alt</span>
    <span class="font-semibold text-jk-navy">Tidak ada antrean review materi saat ini.</span>
    <span class="text-xs text-on-surface-variant">Seluruh modul pembelajaran yang diajukan telah dimoderasi.</span>
  </div>
</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>

<!-- OPERATOR REVIEW MODAL ON DASHBOARD -->
@if($showReviewModal && $reviewingMaterial)
<div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
  <div class="relative w-full max-w-2xl bg-surface-container-lowest rounded-[24px] shadow-2xl my-auto overflow-hidden flex flex-col border border-surface-container-high">
    <!-- Top Stripe -->
    <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

    <!-- Header -->
    <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest border-b border-surface-container-high">
      <div class="flex flex-col gap-1">
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold uppercase tracking-wider">
            Review Materi Pembelajaran
          </span>
          <span class="px-2 py-0.5 rounded-full {{ $reviewingMaterial->statusBadgeClasses() }} font-label-sm text-[11px]">
            {{ $reviewingMaterial->statusLabel() }}
          </span>
        </div>
        <h3 class="font-headline-sm text-lg font-bold text-jk-blue">
          {{ $reviewingMaterial->title }}
        </h3>
        <p class="font-body-sm text-xs text-on-surface-variant">
          Diajukan oleh: <strong>{{ $reviewingMaterial->teacher?->name ?? 'Guru Pengampu' }}</strong> • {{ $reviewingMaterial->batch?->name ?? 'Batch' }}
        </p>
      </div>
      <button wire:click="closeReviewModal" type="button" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    <!-- Body Content -->
    <div class="px-7 py-4 flex flex-col gap-4 max-h-[60vh] overflow-y-auto">
      <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-surface-container-low text-xs">
        <div>
          <span class="text-on-surface-variant font-medium block">Tipe Modul:</span>
          <span class="font-semibold text-on-surface">{{ $reviewingMaterial->typeLabel() }}</span>
        </div>
        <div>
          <span class="text-on-surface-variant font-medium block">Sesi Terkait:</span>
          <span class="font-semibold text-on-surface">{{ $reviewingMaterial->session ? 'Sesi #'.$reviewingMaterial->session->session_number.' ('.$reviewingMaterial->session->title.')' : 'Modul Umum Batch' }}</span>
        </div>
        <div>
          <span class="text-on-surface-variant font-medium block">Waktu Pengajuan:</span>
          <span class="font-semibold text-on-surface">{{ $reviewingMaterial->created_at?->isoFormat('D MMMM Y, HH:mm') ?? '-' }} WIB</span>
        </div>
        <div>
          <span class="text-on-surface-variant font-medium block">Ukuran / Berkas:</span>
          <span class="font-semibold text-on-surface">{{ $reviewingMaterial->file_size ?: 'Tautan Eksternal' }}</span>
        </div>
      </div>

      @if($reviewingMaterial->description)
        <div class="flex flex-col gap-1">
          <span class="font-label-sm text-xs font-semibold text-jk-navy">Deskripsi Materi:</span>
          <p class="p-3 rounded-xl bg-surface-container-low text-xs text-on-surface leading-relaxed">
            {{ $reviewingMaterial->description }}
          </p>
        </div>
      @endif

      @if($reviewingMaterial->external_link)
        <div class="flex items-center justify-between p-3 rounded-xl bg-jk-blue-08 text-jk-blue text-xs">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">link</span>
            <span class="font-semibold truncate max-w-sm">{{ $reviewingMaterial->external_link }}</span>
          </div>
          <a href="{{ $reviewingMaterial->external_link }}" target="_blank" rel="noopener" class="px-3 py-1 rounded-lg bg-jk-blue text-white font-semibold hover:bg-primary no-underline text-xs">
            Buka Berkas ↗
          </a>
        </div>
      @endif

      <!-- Curator Feedback Input -->
      <div class="flex flex-col gap-1.5 pt-1">
        <label class="font-label-sm text-xs font-semibold text-jk-navy">
          Catatan Kurator / Feedback ke Guru Pengampu:
        </label>
        <textarea wire:model="curatorNotes" rows="3" class="w-full p-3 rounded-xl bg-surface-container-low text-xs text-on-surface outline-none focus:ring-2 focus:ring-jk-blue placeholder:text-outline border border-outline/20" placeholder="Tuliskan catatan persetujuan atau poin-poin yang perlu direvisi oleh guru pengampu..."></textarea>
      </div>
    </div>

    <!-- Modal Footer Actions -->
    <div class="px-7 py-4 bg-surface-container-low/50 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-surface-container-high">
      <button wire:click="closeReviewModal" type="button" class="px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-xs font-semibold w-full sm:w-auto">
        Tutup
      </button>

      <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
        <button wire:click="rejectMaterialWithRevision" type="button" class="px-4 py-2 rounded-xl bg-error-container hover:opacity-90 text-on-error-container font-label-md text-xs font-bold transition-all flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">history_edu</span>
          <span>Minta Revisi</span>
        </button>
        <button wire:click="approveMaterial" type="button" class="px-5 py-2 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-xs font-bold shadow-sm transition-all flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">verified</span>
          <span>Setujui &amp; Publikasikan</span>
        </button>
      </div>
    </div>
  </div>
</div>
@endif
<!-- 6. SECTION: BATCH YANG SAYA TANGANI -->
<section class="flex flex-col gap-5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-jk-blue text-[24px]">school</span>
<h3 class="font-title-md text-jk-blue">Batch yang Saya Tangani (4 Batch)</h3>
</div>
<a class="inline-flex items-center gap-1.5 font-label-md font-bold text-jk-blue hover:underline" href="#">
<span>Kelola Semua Batch</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
<!-- Batch Card Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<!-- Batch 1 -->
<div class="p-6 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-5 transition-transform hover:-translate-y-1">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between">
<span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px]">
                Web Development
              </span>
<span class="font-label-sm text-on-surface-variant text-[12px]">Feb – Mar 2025</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-jk-blue text-[18px]">Web Development Dasar</h4>
<span class="font-label-sm text-on-surface-variant font-medium">Batch 3 — Reguler Sore</span>
</div>
<div class="flex items-center gap-3 pt-1">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-jk-blue font-bold text-[12px]">
                BS
              </div>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Budi Santoso, M.Kom</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">48 Siswa Aktif</span>
</div>
</div>
</div>
<!-- Progress -->
<div class="flex flex-col gap-2 pt-2">
<div class="flex justify-between items-center text-[12px] font-label-sm">
<span class="text-on-surface-variant font-medium">5 dari 8 Sesi Selesai</span>
<span class="font-bold text-jk-blue">62.5%</span>
</div>
<div class="w-full h-2 rounded-full bg-jk-blue-08 overflow-hidden">
<div class="h-full bg-jk-lime rounded-full" style="width: 62.5%;"></div>
</div>
<div class="pt-3">
<button class="w-full py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest transition-colors font-label-md font-semibold text-jk-navy text-center">
                Lihat Batch
              </button>
</div>
</div>
</div>
<!-- Batch 2 -->
<div class="p-6 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-5 transition-transform hover:-translate-y-1">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between">
<span class="px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm font-semibold text-[11px]">
                Matematika
              </span>
<span class="font-label-sm text-on-surface-variant text-[12px]">Feb – Apr 2025</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-jk-blue text-[18px]">Matematika &amp; Numerasi</h4>
<span class="font-label-sm text-on-surface-variant font-medium">Batch 1 — Weekend Intensif</span>
</div>
<div class="flex items-center gap-3 pt-1">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-jk-blue font-bold text-[12px]">
                RS
              </div>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Ratna Sari, M.Pd</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">50 Siswa Aktif</span>
</div>
</div>
</div>
<!-- Progress -->
<div class="flex flex-col gap-2 pt-2">
<div class="flex justify-between items-center text-[12px] font-label-sm">
<span class="text-on-surface-variant font-medium">2 dari 16 Sesi Selesai</span>
<span class="font-bold text-jk-blue">12.5%</span>
</div>
<div class="w-full h-2 rounded-full bg-jk-blue-08 overflow-hidden">
<div class="h-full bg-jk-lime rounded-full" style="width: 12.5%;"></div>
</div>
<div class="pt-3">
<button class="w-full py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest transition-colors font-label-md font-semibold text-jk-navy text-center">
                Lihat Batch
              </button>
</div>
</div>
</div>
<!-- Batch 3 -->
<div class="p-6 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-5 transition-transform hover:-translate-y-1">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between">
<span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px]">
                Robotika &amp; IoT
              </span>
<span class="font-label-sm text-on-surface-variant text-[12px]">Feb – Mar 2025</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-jk-blue text-[18px]">Robotik &amp; IoT Starter</h4>
<span class="font-label-sm text-on-surface-variant font-medium">Batch 1 — Kelas Khusus Sabtu</span>
</div>
<div class="flex items-center gap-3 pt-1">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-jk-blue font-bold text-[12px]">
                HW
              </div>
<div class="flex flex-col">
<span class="font-label-sm font-semibold text-jk-navy">Hendra Wijaya, S.T</span>
<span class="font-body-sm text-[12px] text-on-surface-variant">44 Siswa Aktif</span>
</div>
</div>
</div>
<!-- Progress -->
<div class="flex flex-col gap-2 pt-2">
<div class="flex justify-between items-center text-[12px] font-label-sm">
<span class="text-on-surface-variant font-medium">3 dari 8 Sesi Selesai</span>
<span class="font-bold text-jk-blue">37.5%</span>
</div>
<div class="w-full h-2 rounded-full bg-jk-blue-08 overflow-hidden">
<div class="h-full bg-jk-lime rounded-full" style="width: 37.5%;"></div>
</div>
<div class="pt-3">
<button class="w-full py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest transition-colors font-label-md font-semibold text-jk-navy text-center">
                Lihat Batch
              </button>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
<script>
  // Simple live clock for operator status awareness
  function updateClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    el.textContent = `${h}:${m}:${s} WIB`;
  }
  setInterval(updateClock, 1000);
  updateClock();

  // Interactive filter tabs micro-behavior
  document.querySelectorAll('#session-tabs button').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('#session-tabs button').forEach(b => {
        b.className = 'px-3 py-1 rounded-lg text-[13px] font-label-sm text-on-surface-variant hover:text-on-surface transition-colors';
      });
      button.className = 'px-3 py-1 rounded-lg text-[13px] font-label-sm font-semibold bg-jk-white text-jk-blue shadow-sm';
    });
  });
</script>
</div>
