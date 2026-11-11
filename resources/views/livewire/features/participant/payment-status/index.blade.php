<div class="flex flex-col w-full">
<!-- Top Ambient Glow & Accent Bar -->
<div class="relative w-full overflow-hidden">
<div class="absolute -top-32 left-1/4 w-96 h-96 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -top-24 right-1/3 w-80 h-80 bg-secondary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<!-- Main Content Container with max-w-7xl and generous margin -->
<div class="max-w-[1160px] mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-8 relative z-10">
<!-- Section: Breadcrumb & Title Area -->
<header class="flex flex-col gap-4">
<!-- Breadcrumb & Tag -->
<div class="flex flex-wrap items-center justify-between gap-3">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Riwayat Order</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="font-label-md text-label-md font-semibold text-jk-navy bg-primary-fixed/30 px-2.5 py-0.5 rounded-lg">#KJ-2025-0892</span>
</nav>
<div class="flex items-center gap-2 bg-surface-container px-3 py-1.5 rounded-full text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-secondary-fixed-dim animate-ping"></span>
<span>Gateway Terintegrasi · Pembayaran Otomatis</span>
</div>
</div>
<!-- Headline & Subtitle -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<h1 class="font-headline-lg text-headline-lg font-bold text-jk-navy tracking-tight">Status Pembayaran &amp; Aktivasi Kelas</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1.5 max-w-3xl">
              Pantau status verifikasi transaksi gateway dan aktivasi otomatis akses kelas live webinar kamu secara instan dan transparan.
            </p>
</div>
<div class="flex items-center gap-2 self-start md:self-auto bg-surface-container-low p-1 rounded-xl shadow-sm">
<button class="px-3 py-1.5 rounded-lg text-primary font-label-sm text-label-sm font-semibold bg-surface-container-lowest shadow-sm flex items-center gap-1.5 transition-all" id="view-mode-tabs" type="button">
<span class="material-symbols-outlined text-[18px]">tab</span>
<span>Mode Tab</span>
</button>
<button class="px-3 py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm font-medium flex items-center gap-1.5 transition-all" id="view-mode-all" type="button">
<span class="material-symbols-outlined text-[18px]">view_column</span>
<span>Tampilkan Semua (3 State)</span>
</button>
</div>
</div>
<!-- State Switcher Showcase Bar -->
<div class="bg-surface-container-lowest p-2 rounded-2xl shadow-sm">
<div class="grid grid-cols-1 md:grid-cols-3 gap-2" role="tablist">
<!-- Tab 1: Menunggu Pembayaran -->
<button class="state-tab-trigger active flex items-center justify-between p-3.5 rounded-xl transition-all text-left bg-jk-blue text-on-primary shadow-md" data-target="frame-pending" id="tab-btn-pending" type="button">
<div class="flex items-center gap-3 min-w-0">
<div class="w-9 h-9 rounded-lg flex items-center justify-center bg-white/10 text-secondary-fixed shrink-0">
<span class="material-symbols-outlined text-[20px]">hourglass_top</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold opacity-80">State 1 · Active Order</span>
<span class="font-title-md text-title-md font-bold truncate">Menunggu Pembayaran</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-secondary-fixed text-on-secondary-fixed ml-2 shrink-0">
                03:42:15
              </span>
</button>
<!-- Tab 2: Pembayaran Berhasil -->
<button class="state-tab-trigger flex items-center justify-between p-3.5 rounded-xl transition-all text-left bg-surface-container-low hover:bg-surface-container text-on-surface" data-target="frame-success" id="tab-btn-success" type="button">
<div class="flex items-center gap-3 min-w-0">
<div class="w-9 h-9 rounded-lg flex items-center justify-center bg-secondary-fixed/40 text-secondary shrink-0">
<span class="material-symbols-outlined text-[20px]">verified</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant">State 2 · Lunas</span>
<span class="font-title-md text-title-md font-bold text-jk-navy truncate">Pembayaran Berhasil</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full text-xs font-bold bg-secondary-fixed-dim/30 text-secondary ml-2 shrink-0">
                Kelas Aktif
              </span>
</button>
<!-- Tab 3: Gagal / Expired -->
<button class="state-tab-trigger flex items-center justify-between p-3.5 rounded-xl transition-all text-left bg-surface-container-low hover:bg-surface-container text-on-surface" data-target="frame-expired" id="tab-btn-expired" type="button">
<div class="flex items-center gap-3 min-w-0">
<div class="w-9 h-9 rounded-lg flex items-center justify-center bg-error-container text-error shrink-0">
<span class="material-symbols-outlined text-[20px]">event_busy</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-on-surface-variant">State 3 · Batal</span>
<span class="font-title-md text-title-md font-bold text-jk-navy truncate">Kedaluwarsa (Expired)</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full text-xs font-bold bg-error-container text-error ml-2 shrink-0">
                Batas Habis
              </span>
</button>
</div>
</div>
</header>
<!-- Showcase Container: 3 Frame Visual States -->
<div class="flex flex-col gap-10" id="frames-wrapper">
<!-- ========================================================================= -->
<!-- FRAME 1: STATE "MENUNGGU PEMBAYARAN" (PENDING PAYMENT)                   -->
<!-- ========================================================================= -->
<section class="state-frame flex flex-col gap-6" id="frame-pending">
<!-- State Descriptor Banner -->
<div class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-amber-500/10 text-on-surface">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
<span class="font-label-md text-label-md font-bold text-amber-900">PREVIEW STATE 1: Menunggu Pembayaran (Active Transaction)</span>
</div>
<span class="font-label-sm text-label-sm text-amber-800">No. Order: #KJ-2025-0892</span>
</div>
<!-- Main Pending Card Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
<!-- Left Column: Payment & Countdown (7 Cols) -->
<div class="lg:col-span-7 flex flex-col gap-6">
<!-- Card: Countdown & VA -->
<div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col gap-6 relative overflow-hidden">
<div class="absolute -right-8 -top-8 w-40 h-40 bg-secondary-fixed/15 rounded-full blur-2xl pointer-events-none"></div>
<!-- Header Status -->
<div class="flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 shadow-inner">
<span class="material-symbols-outlined text-[28px] animate-spin" style="animation-duration: 6s;">hourglass_bottom</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-jk-navy">Menunggu Pembayaran</span>
<span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide bg-amber-100 text-amber-800">Pending</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dibuat pada 25 Feb 2025, 14:15 WIB</p>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">ID Transaksi</span>
<span class="font-mono font-bold text-jk-navy font-label-md text-label-md">#KJ-2025-0892</span>
</div>
</div>
<!-- Countdown Alert Banner with live visual progress -->
<div class="bg-surface-container-low rounded-xl p-4 flex flex-col gap-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2 text-on-surface">
<span class="material-symbols-outlined text-amber-600 text-[20px]">alarm</span>
<span class="font-label-md text-label-md font-semibold">Selesaikan pembayaran sebelum:</span>
</div>
<span class="font-mono font-bold text-jk-navy text-headline-sm text-headline-sm tracking-tight text-amber-700" id="countdown-timer">03:42:15</span>
</div>
<!-- Dynamic Progress bar (e.g. 72% remaining of 24h) -->
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full rounded-full bg-secondary-fixed transition-all duration-500" style="width: 68%;"></div>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>Batas Akhir: <strong>26 Feb 2025, 14:15 WIB</strong></span>
<span class="text-amber-800 font-semibold">Otomatis Terverifikasi 1-2 Detik</span>
</div>
</div>
<!-- VA Code Card -->
<div class="bg-surface-container-high/60 rounded-xl p-5 flex flex-col gap-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center font-bold text-primary font-headline-sm shadow-sm">
                        BCA
                      </div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block uppercase font-semibold">Metode Pembayaran</span>
<span class="font-label-lg text-label-lg font-bold text-jk-navy">BCA Virtual Account</span>
</div>
</div>
<span class="px-2 py-1 bg-surface-container-lowest rounded-md text-xs font-semibold text-jk-navy font-mono">Real-time Auto Confirm</span>
</div>
<!-- VA Number & Copy -->
<div class="bg-surface-container-lowest rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-inner">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Nomor Virtual Account Siswa</span>
<span class="font-mono text-headline-sm text-headline-sm font-bold text-jk-blue tracking-wider" id="va-number">80777 0812 3456 7890</span>
</div>
<button class="flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-jk-blue-08 hover:bg-jk-blue hover:text-on-primary text-jk-blue font-label-md text-label-md font-bold transition-all shadow-sm" id="copy-va-btn" type="button">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
<span id="copy-btn-text">Salin No. VA</span>
</button>
</div>
<!-- Total Tagihan -->
<div class="flex flex-wrap items-center justify-between pt-2">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">Total Tagihan Transfer</span>
<div class="flex items-center gap-2">
<span class="font-display-lg-mobile text-display-lg-mobile font-bold text-jk-navy tracking-tight">Rp 904.500</span>
<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-secondary-fixed/40 text-on-secondary-fixed">Tepat 3 Digit Terakhir</span>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-on-surface-variant block">Biaya Layanan Gateway</span>
<span class="font-label-md text-label-md font-semibold text-jk-green">Gratis (Rp 0)</span>
</div>
</div>
</div>
<!-- CTA Actions -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
<a class="flex-1 flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold hover:bg-secondary-container transition-all shadow-lg hover:shadow-xl" href="#">
<span class="material-symbols-outlined text-[20px]">account_balance_wallet</span>
<span>Lanjut Bayar di Gateway</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<button class="flex items-center justify-center gap-2 py-3.5 px-5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold hover:bg-primary-container transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px] animate-spin" style="animation-duration: 3s;">sync</span>
<span>Cek Status</span>
</button>
</div>
<!-- Secondary Actions -->
<div class="flex items-center justify-between pt-1 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[18px]">swap_horiz</span>
<span>Ubah Metode Pembayaran</span>
</a>
<a class="hover:text-error transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[18px]">cancel</span>
<span>Batalkan Pesanan</span>
</a>
</div>
<!-- Collapsible Transfer Guide Accordion -->
<div class="bg-surface-container-low rounded-xl p-4 flex flex-col gap-3">
<div class="flex items-center justify-between cursor-pointer" onclick="document.getElementById('guide-content').classList.toggle('hidden')">
<div class="flex items-center gap-2 text-jk-navy font-label-md text-label-md font-bold">
<span class="material-symbols-outlined text-[20px] text-primary">help_outline</span>
<span>Panduan Cara Pembayaran Cepat via BCA</span>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">expand_more</span>
</div>
<div class="flex flex-col gap-2.5 pt-2 text-on-surface-variant font-body-sm text-body-sm" id="guide-content">
<div class="flex items-start gap-2.5">
<span class="w-5 h-5 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">1</span>
<p>Buka aplikasi <strong>BCA Mobile</strong> &gt; Pilih menu <strong>m-Transfer</strong> &gt; <strong>BCA Virtual Account</strong>.</p>
</div>
<div class="flex items-start gap-2.5">
<span class="w-5 h-5 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">2</span>
<p>Masukkan <strong>80777 0812 3456 7890</strong> sebagai nomor Virtual Account dan pastikan nama tertera <strong>KITAJAGO - RINA PRATAMA</strong>.</p>
</div>
<div class="flex items-start gap-2.5">
<span class="w-5 h-5 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">3</span>
<p>Pastikan nominal tagihan tepat <strong>Rp 904.500</strong> lalu masukkan PIN m-BCA kamu.</p>
</div>
<div class="flex items-start gap-2.5">
<span class="w-5 h-5 rounded-full bg-primary-fixed text-primary font-bold flex items-center justify-center text-xs shrink-0 mt-0.5">4</span>
<p>Transaksi berhasil seketika. Halaman ini akan otomatis beralih ke state lunas.</p>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Course Summary & Stepper (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Course Order Summary Card -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col gap-5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Ringkasan Kursus</span>
<span class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-primary font-label-sm text-label-sm font-semibold">Live Interactive</span>
</div>
<!-- Thumbnail Course Preview with Placeholder and prompt -->
<div class="relative rounded-xl overflow-hidden shadow-sm h-40 bg-surface-container">
<img class="w-full h-full object-cover" data-alt="A modern, inspiring EdTech classroom setting with friendly student tutor illustration, geometric math shapes, robotics icons, and bright soft ambient lighting in academic deep navy and fresh lime palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDI15LogXOl5N1xkZ9LPtrAm2GHdAaOfDZ4mFdCbwOuXzUJtRXW7tmfsElwiixytY_LIUaPhNq9r9gkz46DrucvILWRav4eEv9AtyGWnPXuZ8z5Gs287IIDvRVDHY-1yX7SpsW7MRhx3FEW28eXqDbZSO_I713AYEzyn2u1TGzOrlOK_cgtf-Y16P9HzUCx8Jx99cLU3V85Y6WLFAtSCaMapt9JqVENfxllNJSw5UQ"/>
<div class="absolute inset-0 bg-gradient-to-t from-jk-navy/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-3 right-3 text-jk-white">
<span class="px-2 py-0.5 rounded-md bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase">Batch 3 Terbuka</span>
<h2 class="font-title-md text-title-md font-bold leading-tight mt-1">Matematika &amp; Numerasi Fondasi SD-SMP</h2>
</div>
</div>
<!-- Instructor & Class Meta -->
<div class="flex flex-col gap-3">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[22px]">school</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">Instruktur Utama</span>
<span class="font-label-md text-label-md font-bold text-jk-navy">Dr. Hendra W., M.Sc</span>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-3.5 flex flex-col gap-2 text-on-surface-variant font-label-sm text-label-sm">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>Periode Belajar</span>
<span class="font-semibold text-jk-navy">10 Mar – 10 Jul 2025</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">schedule</span>Jadwal Live</span>
<span class="font-semibold text-jk-navy">Selasa &amp; Kamis 16.00 WIB</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">videocam</span>Format Pertemuan</span>
<span class="font-semibold text-jk-navy">32 Sesi Live Zoom + LMS</span>
</div>
</div>
</div>
<!-- Price Breakdown -->
<div class="pt-2 flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span>Biaya Kursus 4 Bulan</span>
<span class="text-jk-navy font-semibold">Rp 1.200.000</span>
</div>
<div class="flex items-center justify-between text-jk-green">
<span>Diskon Early Bird Batch 3</span>
<span class="font-semibold">- Rp 300.000</span>
</div>
<div class="flex items-center justify-between">
<span>Kode Unik Verifikasi</span>
<span class="text-jk-navy font-mono font-semibold">+ Rp 4.500</span>
</div>
<div class="flex items-center justify-between pt-3 font-headline-sm text-headline-sm font-bold text-jk-navy">
<span class="font-title-md text-title-md">Total Pembayaran</span>
<span class="text-primary font-bold">Rp 904.500</span>
</div>
</div>
</div>
<!-- Payment Stepper Timeline Card (Pending State) -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col gap-4">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Status Alur Transaksi</span>
<ol class="relative pl-6 flex flex-col gap-6">
<!-- Vertical connecting line -->
<div class="absolute left-2.5 top-3 bottom-3 w-0.5 bg-surface-container-high"></div>
<!-- Step 1: Order Dibuat (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Order Dibuat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">25 Feb 2025, 14:15 WIB · Terdaftar otomatis</span>
</div>
</li>
<!-- Step 2: Menunggu Pembayaran (Active Pulse) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center z-10 shrink-0 ring-4 ring-primary-fixed shadow-md animate-pulse">
<span class="material-symbols-outlined text-[14px]">sync</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">Menunggu Pembayaran</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Menunggu transfer ke Virtual Account BCA</span>
</div>
</li>
<!-- Step 3: Pembayaran Diterima (Pending) -->
<li class="relative flex items-start gap-4 opacity-50">
<div class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center z-10 shrink-0">
<span class="material-symbols-outlined text-[14px]">hourglass_empty</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Pembayaran Diterima</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Verifikasi otomatis tanpa perlu upload bukti</span>
</div>
</li>
<!-- Step 4: Enrollment Aktif (Pending) -->
<li class="relative flex items-start gap-4 opacity-50">
<div class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center z-10 shrink-0">
<span class="material-symbols-outlined text-[14px]">lock</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Enrollment Aktif</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Akses Zoom, materi LMS, dan modul instan</span>
</div>
</li>
</ol>
</div>
</div>
</div>
</section>
<!-- ========================================================================= -->
<!-- FRAME 2: STATE "PEMBAYARAN BERHASIL" (SUCCESS STATE)                     -->
<!-- ========================================================================= -->
<section class="state-frame flex flex-col gap-6" id="frame-success">
<!-- State Descriptor Banner -->
<div class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-secondary-fixed/30 text-on-surface">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim"></span>
<span class="font-label-md text-label-md font-bold text-on-secondary-fixed-variant">PREVIEW STATE 2: Pembayaran Berhasil &amp; Kelas Aktif</span>
</div>
<span class="font-label-sm text-label-sm text-secondary font-semibold">TRX-KJ-8892011 · Terverifikasi</span>
</div>
<!-- Main Success Container -->
<div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-10 shadow-sm flex flex-col gap-8 relative overflow-hidden">
<!-- Decorative soft ambient circles inside card -->
<div class="absolute -right-20 -top-20 w-80 h-80 bg-secondary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -left-20 -bottom-20 w-80 h-80 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<!-- Top Celebration Hero Box -->
<div class="flex flex-col md:flex-row items-center gap-6 p-6 sm:p-8 rounded-2xl bg-gradient-to-r from-surface-container-low via-surface-container-lowest to-secondary-fixed/15 relative z-10 shadow-sm">
<!-- Success Badge Graphic -->
<div class="relative shrink-0">
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed shadow-xl transform rotate-3 hover:rotate-0 transition-transform">
<span class="material-symbols-outlined text-[64px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<!-- Sparkle Pill -->
<div class="absolute -bottom-2 -right-2 bg-jk-blue text-on-primary font-label-sm text-label-sm font-bold px-3 py-1 rounded-full shadow-md flex items-center gap-1">
<span>RESMI</span>
<span class="material-symbols-outlined text-[14px]">verified</span>
</div>
</div>
<!-- Message Copy -->
<div class="flex flex-col text-center md:text-left gap-2 min-w-0">
<div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
<span class="px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase tracking-wider">
                    Transaksi Sukses
                  </span>
<span class="text-on-surface-variant font-label-sm text-label-sm">
                    Ref ID: TRX-KJ-8892011 · 25 Feb 2025, 14:38 WIB
                  </span>
</div>
<h2 class="font-headline-lg text-headline-lg font-bold text-jk-navy tracking-tight">
                  Pembayaran Berhasil, Kelas Sudah Aktif! 🎉
                </h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                  Selamat Rina Pratama! Kursimu di <strong>Batch 3 Matematika &amp; Numerasi Fondasi</strong> telah terkonfirmasi resmi. Akses modul, jadwal sinkronus kalender, dan link live webinar Zoom telah dibuka di portal belajarmu.
                </p>
</div>
</div>
<!-- 2-Column Success Details -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 relative z-10">
<!-- Left Side: Receipt & Next Preparation (7 Cols) -->
<div class="lg:col-span-7 flex flex-col gap-6">
<!-- Receipt Summary Strip -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<div class="flex items-center justify-between pb-3 border-b-0">
<span class="font-label-md text-label-md font-bold text-jk-navy">Rincian Pembayaran Lunas</span>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">LUNAS OTOMATIS</span>
</div>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-on-surface">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Metode Bayar</span>
<span class="font-label-md text-label-md font-bold text-jk-navy">BCA Virtual Account</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Waktu Pelunasan</span>
<span class="font-label-md text-label-md font-bold text-jk-navy">25 Feb 2025, 14:38</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Nominal Total</span>
<span class="font-label-md text-label-md font-bold text-jk-blue">Rp 904.500</span>
</div>
</div>
</div>
<!-- Quick Action Student Preparation Cards -->
<div class="flex flex-col gap-3">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Langkah Persiapan Belajar Siswa</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<!-- WhatsApp Community Group Card -->
<div class="bg-surface-container rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">forum</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Grup WhatsApp Batch 3</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Diskusi tutor, pengumuman materi mingguan, &amp; pendampingan orang tua.</span>
</div>
</div>
<a class="w-full py-2.5 px-4 rounded-xl bg-jk-blue text-on-primary font-label-md text-label-md font-bold flex items-center justify-center gap-2 hover:bg-primary transition-colors" href="#">
<span>Gabung Grup Diskusi</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
<!-- Add to Google Calendar Card -->
<div class="bg-surface-container rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-blue-100 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">event_available</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Sinkronkan Jadwal Live</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi perdana dimulai Selasa, 10 Maret 2025 pukul 16.00 WIB.</span>
</div>
</div>
<a class="w-full py-2.5 px-4 rounded-xl bg-surface-container-lowest text-primary font-label-md text-label-md font-bold flex items-center justify-center gap-2 hover:bg-primary-fixed transition-colors shadow-sm" href="#">
<span class="material-symbols-outlined text-[18px]">calendar_add_on</span>
<span>Tambah ke Kalender</span>
</a>
</div>
</div>
</div>
<!-- Primary Bottom CTA Buttons -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
<a class="flex-1 flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold hover:bg-secondary-container transition-all shadow-lg hover:shadow-xl" href="#">
<span class="material-symbols-outlined text-[22px]">auto_stories</span>
<span>Masuk Kelas Saya Sekarang</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="flex items-center justify-center gap-2 py-3.5 px-5 rounded-xl bg-surface-container text-jk-navy font-label-md text-label-md font-bold hover:bg-surface-container-high transition-all shadow-sm" href="#">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>Unduh Invoice (PDF)</span>
</a>
</div>
</div>
<!-- Right Side: Course Card & Completed Stepper (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Course Verified Details -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/40 flex items-center justify-center text-secondary font-bold shrink-0">
<span class="material-symbols-outlined text-[24px]">school</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider block">Kelas Terdaftar</span>
<h3 class="font-title-md text-title-md font-bold text-jk-navy leading-snug">Matematika &amp; Numerasi Fondasi SD-SMP</h3>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-4 flex flex-col gap-2.5 font-label-sm text-label-sm text-on-surface-variant shadow-sm">
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Tutor Pengampu:</span>
<span class="font-bold text-jk-navy">Dr. Hendra W., M.Sc</span>
</div>
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Batch:</span>
<span class="font-semibold text-jk-navy">Batch 3 (Reguler Sore)</span>
</div>
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Status Akses:</span>
<span class="font-bold text-jk-green flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-secondary-fixed-dim"></span>
                        Akses LMS Aktif Penuh
                      </span>
</div>
</div>
</div>
<!-- Stepper Timeline: Fully Completed -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Riwayat Status Verifikasi</span>
<ol class="relative pl-6 flex flex-col gap-5">
<div class="absolute left-2.5 top-3 bottom-3 w-0.5 bg-secondary-fixed"></div>
<!-- Step 1 (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Order Dibuat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">25 Feb, 14:15 WIB</span>
</div>
</li>
<!-- Step 2 (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Menunggu Pembayaran</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Virtual Account BCA diterbitkan</span>
</div>
</li>
<!-- Step 3 (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Pembayaran Diterima</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">25 Feb, 14:38 WIB · Terverifikasi gateway</span>
</div>
</li>
<!-- Step 4 (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-secondary">Enrollment Aktif</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Akses kelas dan grup siswa siap digunakan!</span>
</div>
</li>
</ol>
</div>
</div>
</div>
</div>
</section>
<!-- ========================================================================= -->
<!-- FRAME 3: STATE "GAGAL / KEDALUWARSA" (EXPIRED / FAILED STATE)            -->
<!-- ========================================================================= -->
<section class="state-frame flex flex-col gap-6" id="frame-expired">
<!-- State Descriptor Banner -->
<div class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-error-container/50 text-on-surface">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-error"></span>
<span class="font-label-md text-label-md font-bold text-on-error-container">PREVIEW STATE 3: Waktu Pembayaran Kedaluwarsa (Expired)</span>
</div>
<span class="font-label-sm text-label-sm text-error font-semibold">Order #KJ-2025-0841 · Dibatalkan Sistem</span>
</div>
<!-- Main Expired Card Container -->
<div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-10 shadow-sm flex flex-col gap-8 relative overflow-hidden">
<div class="absolute -right-20 -top-20 w-80 h-80 bg-error-container/40 rounded-full blur-3xl pointer-events-none"></div>
<!-- Top Expired Alert Box -->
<div class="flex flex-col md:flex-row items-center gap-6 p-6 sm:p-8 rounded-2xl bg-surface-container-low relative z-10 shadow-sm">
<!-- Expired Badge Graphic -->
<div class="relative shrink-0">
<div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-error-container flex items-center justify-center text-error shadow-md transform -rotate-3 hover:rotate-0 transition-transform">
<span class="material-symbols-outlined text-[64px]">running_with_errors</span>
</div>
<div class="absolute -bottom-2 -right-2 bg-error text-on-error font-label-sm text-label-sm font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
<span>EXPIRED</span>
</div>
</div>
<!-- Expired Message -->
<div class="flex flex-col text-center md:text-left gap-2 min-w-0">
<div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
<span class="px-3 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold uppercase tracking-wider">
                    Batas Waktu Habis
                  </span>
<span class="text-on-surface-variant font-label-sm text-label-sm">
                    Order ID: #KJ-2025-0841 · Batas Akhir: 24 Feb 2025, 12:00 WIB
                  </span>
</div>
<h2 class="font-headline-lg text-headline-lg font-bold text-jk-navy tracking-tight">
                  Waktu Pembayaran Telah Kedaluwarsa
                </h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                  Batas waktu pembayaran 24 jam untuk transaksi order #KJ-2025-0841 telah berakhir. Kuota reservasi kursi pada batch ini telah dikembalikan secara otomatis ke dalam sistem Kitajago.
                </p>
</div>
</div>
<!-- 2-Column Expired Details -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 relative z-10">
<!-- Left Side: Detail & Action Re-order (7 Cols) -->
<div class="lg:col-span-7 flex flex-col gap-6">
<!-- Expired Detail Box -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<span class="font-label-md text-label-md font-bold text-jk-navy">Informasi Tagihan Kedaluwarsa</span>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
<div class="flex flex-col bg-surface-container-lowest p-3.5 rounded-xl shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Order ID</span>
<span class="font-label-md text-label-md font-bold text-jk-navy font-mono">#KJ-2025-0841</span>
</div>
<div class="flex flex-col bg-surface-container-lowest p-3.5 rounded-xl shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Nominal Sebelumnya</span>
<span class="font-label-md text-label-md font-bold text-on-surface">Rp 904.500</span>
</div>
<div class="flex flex-col bg-surface-container-lowest p-3.5 rounded-xl shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Status Tagihan</span>
<span class="font-label-md text-label-md font-bold text-error flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">cancel</span>
                        Kedaluwarsa
                      </span>
</div>
</div>
</div>
<!-- Friendly Recovery Callout Banner -->
<div class="bg-primary-fixed/30 rounded-2xl p-5 flex items-start gap-4">
<div class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">lightbulb</span>
</div>
<div class="flex flex-col gap-1">
<h3 class="font-title-md text-title-md font-bold text-jk-navy">Jangan Khawatir, Masih Ada Kuota Tersedia!</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                      Kamu masih dapat melakukan pendaftaran ulang dengan memilih metode pembayaran yang sama atau metode lain (QRIS, VA Bank lain, Kartu Kredit).
                    </p>
</div>
</div>
<!-- Action Re-order Buttons -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
<a class="flex-1 flex items-center justify-center gap-2 py-3.5 px-6 rounded-xl bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold hover:bg-secondary-container transition-all shadow-lg hover:shadow-xl" href="#">
<span class="material-symbols-outlined text-[20px]">refresh</span>
<span>Buat Order Baru &amp; Daftar Ulang</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<a class="flex items-center justify-center gap-2 py-3.5 px-5 rounded-xl bg-surface-container text-jk-navy font-label-md text-label-md font-bold hover:bg-surface-container-high transition-all shadow-sm" href="#">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
<span>Hubungi CS Kitajago</span>
</a>
</div>
</div>
<!-- Right Side: Course & Broken Stepper (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-6">
<!-- Course Quota Card -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Ketersediaan Kursus</span>
<span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-label-sm font-bold">Sisa 8 Kursi</span>
</div>
<div>
<h3 class="font-title-md text-title-md font-bold text-jk-navy">Matematika &amp; Numerasi Fondasi SD-SMP</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batch 3 · Tutor Dr. Hendra W., M.Sc</span>
</div>
<!-- Quota Gauge -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between text-xs font-semibold text-on-surface-variant">
<span>Kapasitas Batch: 30 Siswa</span>
<span class="text-amber-800">22 Terisi (73%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
<div class="h-full rounded-full bg-amber-500" style="width: 73%;"></div>
</div>
</div>
</div>
<!-- Expired Stepper Timeline -->
<div class="bg-surface-container-low rounded-2xl p-6 flex flex-col gap-4">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-on-surface-variant">Status Alur Transaksi</span>
<ol class="relative pl-6 flex flex-col gap-5">
<div class="absolute left-2.5 top-3 bottom-3 w-0.5 bg-surface-container-high"></div>
<!-- Step 1 (Done) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Order Dibuat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">23 Feb 2025, 12:00 WIB</span>
</div>
</li>
<!-- Step 2 (Failed / Crossed) -->
<li class="relative flex items-start gap-4">
<div class="w-6 h-6 rounded-full bg-error text-on-error flex items-center justify-center z-10 shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px] font-bold">close</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-error">Waktu Pembayaran Habis</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batas 24 jam terlewati (24 Feb, 12:00)</span>
</div>
</li>
<!-- Step 3 (Canceled) -->
<li class="relative flex items-start gap-4 opacity-50">
<div class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center z-10 shrink-0">
<span class="material-symbols-outlined text-[14px]">block</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Pembayaran Dibatalkan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">VA BCA otomatis dinonaktifkan</span>
</div>
</li>
<!-- Step 4 (Inactive) -->
<li class="relative flex items-start gap-4 opacity-50">
<div class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center z-10 shrink-0">
<span class="material-symbols-outlined text-[14px]">lock_reset</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Enrollment Tidak Aktif</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Daftar ulang untuk membuka akses kelas</span>
</div>
</li>
</ol>
</div>
</div>
</div>
</div>
</section>
</div>
<!-- Section: FAQ & Help Desk Support Footer Strip -->
<footer class="mt-4 bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-2xl bg-primary-fixed flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[28px]">headset_mic</span>
</div>
<div class="flex flex-col">
<h4 class="font-title-md text-title-md font-bold text-jk-navy">Kendala Pembayaran atau Butuh Bantuan?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tim Billing &amp; Enrollment Kitajago siap membantu setiap hari pukul 08.00 – 21.00 WIB.</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-3">
<a class="px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-md text-label-md font-semibold transition-colors flex items-center gap-2" href="#">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp Admin</span>
</a>
<a class="px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-md text-label-md font-semibold transition-colors flex items-center gap-2" href="#">
<span class="material-symbols-outlined text-[18px]">help</span>
<span>Pusat Bantuan FAQ</span>
</a>
</div>
</footer>
</div>
</div>
</div>
<script>
  (function() {
    // Mode Toggles & State Tabs Interaction
    const tabPending = document.getElementById('tab-btn-pending');
    const tabSuccess = document.getElementById('tab-btn-success');
    const tabExpired = document.getElementById('tab-btn-expired');
    const tabs = [tabPending, tabSuccess, tabExpired];

    const framePending = document.getElementById('frame-pending');
    const frameSuccess = document.getElementById('frame-success');
    const frameExpired = document.getElementById('frame-expired');
    const frames = [framePending, frameSuccess, frameExpired];

    const viewModeTabs = document.getElementById('view-mode-tabs');
    const viewModeAll = document.getElementById('view-mode-all');

    let currentMode = 'tabs'; // 'tabs' or 'all'

    function updateTabsDisplay(targetId) {
      if (currentMode === 'all') return;

      frames.forEach(frame => {
        if (frame.id === targetId) {
          frame.classList.remove('hidden');
        } else {
          frame.classList.add('hidden');
        }
      });

      tabs.forEach(tab => {
        const isSelected = tab.getAttribute('data-target') === targetId;
        if (isSelected) {
          tab.classList.remove('bg-surface-container-low', 'text-on-surface');
          tab.classList.add('bg-jk-blue', 'text-on-primary', 'shadow-md');
          const title = tab.querySelector('.font-title-md');
          if (title) {
            title.classList.remove('text-jk-navy');
            title.classList.add('text-on-primary');
          }
        } else {
          tab.classList.remove('bg-jk-blue', 'text-on-primary', 'shadow-md');
          tab.classList.add('bg-surface-container-low', 'text-on-surface');
          const title = tab.querySelector('.font-title-md');
          if (title) {
            title.classList.remove('text-on-primary');
            title.classList.add('text-jk-navy');
          }
        }
      });
    }

    tabs.forEach(btn => {
      btn.addEventListener('click', () => {
        if (currentMode === 'all') {
          // Switch back to tabs mode focused on clicked
          switchToTabsMode();
        }
        updateTabsDisplay(btn.getAttribute('data-target'));
      });
    });

    function switchToTabsMode() {
      currentMode = 'tabs';
      viewModeTabs.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      viewModeTabs.classList.remove('text-on-surface-variant');
      viewModeAll.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      viewModeAll.classList.add('text-on-surface-variant');
      updateTabsDisplay('frame-pending');
    }

    function switchToAllMode() {
      currentMode = 'all';
      viewModeAll.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      viewModeAll.classList.remove('text-on-surface-variant');
      viewModeTabs.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      viewModeTabs.classList.add('text-on-surface-variant');

      frames.forEach(frame => frame.classList.remove('hidden'));
    }

    viewModeTabs.addEventListener('click', switchToTabsMode);
    viewModeAll.addEventListener('click', switchToAllMode);

    // Initial state: Show Pending only in tab mode
    updateTabsDisplay('frame-pending');

    // Clipboard Copy for Virtual Account
    const copyVaBtn = document.getElementById('copy-va-btn');
    const copyBtnText = document.getElementById('copy-btn-text');
    const vaNumberEl = document.getElementById('va-number');

    if (copyVaBtn && vaNumberEl) {
      copyVaBtn.addEventListener('click', () => {
        const rawVa = vaNumberEl.innerText.replace(/\s+/g, '');
        navigator.clipboard.writeText(rawVa).then(() => {
          copyBtnText.innerText = 'Tersalin!';
          copyVaBtn.classList.remove('bg-jk-blue-08', 'text-jk-blue');
          copyVaBtn.classList.add('bg-secondary-fixed', 'text-on-secondary-fixed');
          setTimeout(() => {
            copyBtnText.innerText = 'Salin No. VA';
            copyVaBtn.classList.remove('bg-secondary-fixed', 'text-on-secondary-fixed');
            copyVaBtn.classList.add('bg-jk-blue-08', 'text-jk-blue');
          }, 2500);
        }).catch(() => {
          copyBtnText.innerText = 'Tersalin!';
        });
      });
    }

    // Dynamic countdown clock simulation
    let secondsLeft = (3 * 3600) + (42 * 60) + 15;
    const timerElement = document.getElementById('countdown-timer');

    if (timerElement) {
      setInterval(() => {
        if (secondsLeft > 0) {
          secondsLeft--;
          const hrs = Math.floor(secondsLeft / 3600);
          const mins = Math.floor((secondsLeft % 3600) / 60);
          const secs = secondsLeft % 60;
          timerElement.textContent = 
            String(hrs).padStart(2, '0') + ':' + 
            String(mins).padStart(2, '0') + ':' + 
            String(secs).padStart(2, '0');
        }
      }, 1000);
    }
  })();
</script>
