<div class="flex flex-col w-full gap-space-xl">
<!-- PAGE HEADER & PRIMARY ACTION BUTTONS -->
<section class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-md">
<div class="flex flex-col gap-1 max-w-3xl">
<div class="flex items-center gap-space-xs text-jk-blue">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">insights</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Ringkasan Kinerja Akademik &amp; Finansial</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-jk-navy tracking-tight">Laporan &amp; Analitik</h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
        Analisis komprehensif pendapatan, pertumbuhan peserta, performa webinar, dan kehadiran per batch pembelajaran aktif.
      </p>
</div>
<!-- Export Action Triggers -->
<div class="flex items-center gap-space-sm shrink-0">
<button class="group inline-flex items-center gap-space-xs px-space-md py-3 rounded-xl bg-surface-container-lowest text-jk-navy font-label-md text-label-md shadow-[0_1px_8px_rgba(27,70,109,0.06)] hover:bg-surface-container-low transition-all" type="button">
<span class="material-symbols-outlined text-[20px] text-jk-green group-hover:scale-110 transition-transform">table_chart</span>
<span>Ekspor Excel</span>
</button>
<button class="group inline-flex items-center gap-space-xs px-space-md py-3 rounded-xl bg-jk-lime text-jk-blue font-label-md text-label-md shadow-[0_4px_16px_rgba(151,222,46,0.35)] hover:brightness-105 transition-all" type="button">
<span class="material-symbols-outlined text-[20px] group-hover:-translate-y-0.5 transition-transform" style="font-variation-settings: 'FILL' 1;">download</span>
<span>Ekspor PDF</span>
</button>
</div>
</section>
<!-- FILTER CONTROLS BAR -->
<section class="w-full bg-surface-container-lowest rounded-2xl p-space-md shadow-[0_2px_12px_rgba(27,70,109,0.04)]">
<form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-space-md items-end" onsubmit="event.preventDefault();">
<!-- Date Range Picker -->
<div class="flex flex-col gap-1.5 lg:col-span-4">
<label class="font-label-sm text-label-sm text-jk-navy font-semibold flex items-center justify-between" for="filter-date-range">
<span>Rentang Waktu</span>
<span class="text-outline font-normal">WIB (UTC+7)</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-jk-blue text-[20px] pointer-events-none">calendar_today</span>
<input class="w-full h-11 pl-10 pr-24 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface cursor-pointer focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(3,53,154,0.12)] transition-all" id="filter-date-range" readonly="" type="text" value="01 Jan 2025 - 28 Feb 2025"/>
<div class="absolute right-1.5">
<select aria-label="Preset Periode" class="h-8 pl-2 pr-6 rounded-lg bg-surface-container font-label-sm text-[12px] text-jk-navy cursor-pointer focus:outline-none appearance-none">
<option>Kuartal Ini</option>
<option>30 Hari</option>
<option>Bulan Ini</option>
<option>Tahun Ini</option>
</select>
</div>
</div>
</div>
<!-- Course Selection Filter -->
<div class="flex flex-col gap-1.5 lg:col-span-3">
<label class="font-label-sm text-label-sm text-jk-navy font-semibold" for="filter-course">Program Course</label>
<div class="relative">
<select class="w-full h-11 pl-3 pr-8 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(3,53,154,0.12)] appearance-none cursor-pointer transition-all" id="filter-course">
<option value="all">Semua Program Course</option>
<option value="matematika">Matematika &amp; Numerasi Fondasi</option>
<option value="algoritma">Logika Algoritma &amp; Python</option>
<option value="osn">Persiapan Olimpiade Sains (OSN)</option>
<option value="robotik">Robotik &amp; Otomasi Anak</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">arrow_drop_down</span>
</div>
</div>
<!-- Batch Selection Filter -->
<div class="flex flex-col gap-1.5 lg:col-span-2">
<label class="font-label-sm text-label-sm text-jk-navy font-semibold" for="filter-batch">Tingkat Batch</label>
<div class="relative">
<select class="w-full h-11 pl-3 pr-8 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(3,53,154,0.12)] appearance-none cursor-pointer transition-all" id="filter-batch">
<option value="all">Semua Batch</option>
<option value="b1">Batch 1</option>
<option value="b2">Batch 2</option>
<option value="b3">Batch 3</option>
<option value="b4">Batch 4</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">arrow_drop_down</span>
</div>
</div>
<!-- Execution Status Filter -->
<div class="flex flex-col gap-1.5 lg:col-span-2">
<label class="font-label-sm text-label-sm text-jk-navy font-semibold" for="filter-status">Status Kelas</label>
<div class="relative">
<select class="w-full h-11 pl-3 pr-8 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(3,53,154,0.12)] appearance-none cursor-pointer transition-all" id="filter-status">
<option value="all">Semua Status</option>
<option value="berjalan">Sedang Berjalan</option>
<option value="selesai">Selesai</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">arrow_drop_down</span>
</div>
</div>
<!-- Buttons CTA -->
<div class="flex items-center gap-space-xs lg:col-span-1">
<button aria-label="Terapkan Filter" class="flex-1 h-11 flex items-center justify-center bg-jk-blue hover:bg-primary text-on-primary rounded-xl transition-all shadow-[0_2px_8px_rgba(3,53,154,0.2)]" title="Terapkan Filter" type="submit">
<span class="material-symbols-outlined text-[20px]">filter_alt</span>
</button>
<button aria-label="Reset Filter" class="w-11 h-11 flex items-center justify-center bg-surface-container-low hover:bg-surface-container text-on-surface-variant rounded-xl transition-colors" title="Reset Filter" type="reset">
<span class="material-symbols-outlined text-[20px]">restart_alt</span>
</button>
</div>
</form>
</section>
<!-- KEY PERFORMANCE INDICATOR CARDS (SUMMARY METRICS) -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-lg">
<!-- Card 1: Total Pendapatan -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg flex flex-col justify-between shadow-[0_1px_10px_rgba(27,70,109,0.05)] hover:-translate-y-0.5 transition-transform duration-200">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Total Pendapatan</span>
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">account_balance_wallet</span>
</div>
</div>
<div class="flex flex-col mt-4">
<span class="font-headline-md text-headline-md text-jk-blue tracking-tight">Rp 328.750.000</span>
<div class="flex items-center gap-2 mt-2">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-[11px] bg-jk-lime-20 text-on-secondary-fixed font-bold">
<span class="material-symbols-outlined text-[13px]">trending_up</span>
            +18.4%
          </span>
<span class="font-body-sm text-body-sm text-outline">vs periode lalu</span>
</div>
</div>
<div class="mt-4 pt-3 bg-surface-container-low/60 rounded-lg px-3 py-2 flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-[13px]">Target tercapai</span>
<span class="font-label-sm text-label-sm text-jk-navy font-bold">104.2%</span>
</div>
</div>
<!-- Card 2: Peserta Terdaftar -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg flex flex-col justify-between shadow-[0_1px_10px_rgba(27,70,109,0.05)] hover:-translate-y-0.5 transition-transform duration-200">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Total Peserta Terdaftar</span>
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">school</span>
</div>
</div>
<div class="flex flex-col mt-4">
<span class="font-headline-md text-headline-md text-jk-navy tracking-tight">1.428 <span class="font-body-md text-body-md font-normal text-outline">Siswa</span></span>
<div class="flex items-center gap-2 mt-2">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-[11px] bg-jk-lime-20 text-on-secondary-fixed font-bold">
<span class="material-symbols-outlined text-[13px]">trending_up</span>
            +12.6%
          </span>
<span class="font-body-sm text-body-sm text-outline">vs periode lalu</span>
</div>
</div>
<div class="mt-4 pt-3 bg-surface-container-low/60 rounded-lg px-3 py-2 flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-[13px]">Aktif Terverifikasi</span>
<span class="font-label-sm text-label-sm text-jk-green font-bold">1.380 peserta</span>
</div>
</div>
<!-- Card 3: Rata-rata Kehadiran -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg flex flex-col justify-between shadow-[0_1px_10px_rgba(27,70,109,0.05)] hover:-translate-y-0.5 transition-transform duration-200">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Rata-rata Kehadiran</span>
<div class="w-12 h-12 rounded-xl bg-jk-lime-20 flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">videocam</span>
</div>
</div>
<div class="flex flex-col mt-4">
<span class="font-headline-md text-headline-md text-jk-navy tracking-tight">91.8%</span>
<div class="flex items-center gap-2 mt-2">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-[11px] bg-jk-lime-20 text-on-secondary-fixed font-bold">
<span class="material-symbols-outlined text-[13px]">trending_up</span>
            +4.2%
          </span>
<span class="font-body-sm text-body-sm text-outline">kehadiran Zoom</span>
</div>
</div>
<div class="mt-4 pt-3 bg-surface-container-low/60 rounded-lg px-3 py-2 flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-[13px]">Target operasional</span>
<span class="font-label-sm text-label-sm text-jk-blue font-bold">min. 85.0%</span>
</div>
</div>
<!-- Card 4: Tingkat Penyelesaian -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg flex flex-col justify-between shadow-[0_1px_10px_rgba(27,70,109,0.05)] hover:-translate-y-0.5 transition-transform duration-200">
<div class="flex items-start justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">Tingkat Penyelesaian</span>
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">military_tech</span>
</div>
</div>
<div class="flex flex-col mt-4">
<span class="font-headline-md text-headline-md text-jk-navy tracking-tight">94.2%</span>
<div class="flex items-center gap-2 mt-2">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-[11px] bg-jk-lime-20 text-on-secondary-fixed font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span>
            +2.1%
          </span>
<span class="font-body-sm text-body-sm text-outline">evaluasi kuis</span>
</div>
</div>
<div class="mt-4 pt-3 bg-surface-container-low/60 rounded-lg px-3 py-2 flex items-center justify-between text-on-surface-variant">
<span class="font-body-sm text-[13px]">Rata-rata skor kuis</span>
<span class="font-label-sm text-label-sm text-jk-navy font-bold">86.5 / 100</span>
</div>
</div>
</section>
<!-- ANALYTICS CHARTS SECTION (2 COLUMNS) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<!-- Left Column: Pendapatan per Course (approx 7/12) -->
<div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_2px_14px_rgba(27,70,109,0.05)] flex flex-col justify-between">
<div>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-space-xs mb-space-md">
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-jk-navy">Pendapatan per Course</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Distribusi omzet berdasarkan modul dan mata pelajaran unggulan</p>
</div>
<span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container font-label-sm text-[12px] text-jk-navy font-semibold">
            Total 4 Kategori
          </span>
</div>
<!-- Custom Data Bar Representation -->
<div class="flex flex-col gap-space-md mt-6">
<!-- Item 1: Matematika & Numerasi Fondasi -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-md text-label-md">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-jk-blue shrink-0"></span>
<span class="text-jk-navy font-semibold">Matematika &amp; Numerasi Fondasi</span>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-title-md text-[15px] text-jk-blue font-bold">Rp 142.500.000</span>
<span class="font-label-sm text-label-sm text-outline">(43.3%)</span>
</div>
</div>
<div class="w-full h-3 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: 43.3%;"></div>
</div>
<div class="flex justify-between font-body-sm text-[12px] text-outline">
<span>618 siswa terdaftar</span>
<span>Rata-rata Rp 230.500 / siswa</span>
</div>
</div>
<!-- Item 2: Logika Algoritma & Python -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-md text-label-md">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-jk-navy shrink-0"></span>
<span class="text-jk-navy font-semibold">Logika Algoritma &amp; Python Kidz</span>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-title-md text-[15px] text-jk-navy font-bold">Rp 88.200.000</span>
<span class="font-label-sm text-label-sm text-outline">(26.8%)</span>
</div>
</div>
<div class="w-full h-3 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full bg-jk-navy rounded-full transition-all duration-500" style="width: 26.8%;"></div>
</div>
<div class="flex justify-between font-body-sm text-[12px] text-outline">
<span>384 siswa terdaftar</span>
<span>Rata-rata Rp 229.700 / siswa</span>
</div>
</div>
<!-- Item 3: Persiapan Olimpiade Sains (OSN) -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-md text-label-md">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-jk-green shrink-0"></span>
<span class="text-jk-navy font-semibold">Persiapan Olimpiade Sains (OSN)</span>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-title-md text-[15px] text-jk-green font-bold">Rp 58.750.000</span>
<span class="font-label-sm text-label-sm text-outline">(17.9%)</span>
</div>
</div>
<div class="w-full h-3 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full bg-jk-green rounded-full transition-all duration-500" style="width: 17.9%;"></div>
</div>
<div class="flex justify-between font-body-sm text-[12px] text-outline">
<span>235 siswa terdaftar</span>
<span>Rata-rata Rp 250.000 / siswa</span>
</div>
</div>
<!-- Item 4: Robotik & Otomasi Anak -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-md text-label-md">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-jk-lime shrink-0"></span>
<span class="text-jk-navy font-semibold">Robotik &amp; Otomasi Anak</span>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-title-md text-[15px] text-jk-navy font-bold">Rp 39.300.000</span>
<span class="font-label-sm text-label-sm text-outline">(12.0%)</span>
</div>
</div>
<div class="w-full h-3 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full bg-jk-lime rounded-full transition-all duration-500" style="width: 12.0%;"></div>
</div>
<div class="flex justify-between font-body-sm text-[12px] text-outline">
<span>191 siswa terdaftar</span>
<span>Rata-rata Rp 205.700 / siswa</span>
</div>
</div>
</div>
</div>
<div class="mt-space-lg pt-space-sm bg-surface-container-low rounded-xl p-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-jk-blue text-[20px]">verified_user</span>
<span class="font-body-sm text-body-sm text-jk-navy">Margin laba operasional bersih periode ini mencapai <strong>34.8%</strong></span>
</div>
<a class="font-label-sm text-label-sm text-jk-blue hover:underline font-semibold shrink-0" href="#">Lihat Neraca Detail →</a>
</div>
</div>
<!-- Right Column: Pertumbuhan Peserta Baru per Bulan (approx 5/12) -->
<div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_2px_14px_rgba(27,70,109,0.05)] flex flex-col justify-between">
<div>
<div class="flex items-start justify-between mb-2">
<div>
<h2 class="font-title-md text-title-md text-jk-navy">Pertumbuhan Siswa Baru</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Tren akumulasi peserta per bulan (Okt 2024 - Feb 2025)</p>
</div>
<span class="font-title-md text-title-md text-jk-blue font-extrabold">+211%</span>
</div>
<!-- SVG Line & Area Chart Container -->
<div class="relative w-full h-52 mt-4 flex items-end">
<svg class="w-full h-full overflow-visible" preserveaspectratio="none" viewbox="0 0 400 180">
<defs>
<lineargradient id="areaGradient" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#03359a" stop-opacity="0.25"></stop>
<stop offset="100%" stop-color="#03359a" stop-opacity="0.0"></stop>
</lineargradient>
</defs>
<!-- Background Grid Lines -->
<line stroke="#eceef0" stroke-dasharray="3,3" stroke-width="1" x1="0" x2="400" y1="30" y2="30"></line>
<line stroke="#eceef0" stroke-dasharray="3,3" stroke-width="1" x1="0" x2="400" y1="80" y2="80"></line>
<line stroke="#eceef0" stroke-dasharray="3,3" stroke-width="1" x1="0" x2="400" y1="130" y2="130"></line>
<!-- Area Fill -->
<polygon fill="url(#areaGradient)" points="20,150 100,130 190,105 280,68 370,22 370,170 20,170"></polygon>
<!-- Curve Line -->
<path d="M 20 150 Q 60 140, 100 130 T 190 105 T 280 68 T 370 22" fill="none" stroke="#03359a" stroke-linecap="round" stroke-width="3.5"></path>
<!-- Data Circles -->
<circle cx="20" cy="150" fill="#ffffff" r="4.5" stroke="#03359a" stroke-width="2.5"></circle>
<circle cx="100" cy="130" fill="#ffffff" r="4.5" stroke="#03359a" stroke-width="2.5"></circle>
<circle cx="190" cy="105" fill="#ffffff" r="4.5" stroke="#03359a" stroke-width="2.5"></circle>
<circle cx="280" cy="68" fill="#ffffff" r="4.5" stroke="#03359a" stroke-width="2.5"></circle>
<!-- Active Pulser at Peak Feb 2025 -->
<circle cx="370" cy="22" fill="#97de2e" r="6" stroke="#03359a" stroke-width="3"></circle>
</svg>
<!-- Interactive Tooltip Overlay (Feb 2025) -->
<div class="absolute right-4 top-0 bg-jk-navy text-on-secondary px-3 py-1.5 rounded-xl shadow-lg flex flex-col items-start pointer-events-none transform -translate-y-2">
<span class="font-label-sm text-[11px] text-jk-lime font-bold">Feb 2025: 560 Siswa</span>
<span class="font-body-sm text-[10px] text-surface-container opacity-90">+33.3% MoM</span>
</div>
</div>
<!-- Month Labels Axis -->
<div class="grid grid-cols-5 text-center mt-2 font-label-sm text-[12px] text-outline">
<div>Okt (180)</div>
<div>Nov (245)</div>
<div>Des (310)</div>
<div>Jan (420)</div>
<div class="font-bold text-jk-blue">Feb (560)</div>
</div>
</div>
<!-- Quick Insight Badge Card -->
<div class="mt-6 p-space-md rounded-xl bg-jk-lime-20 flex items-start gap- space-sm">
<span class="material-symbols-outlined text-jk-navy text-[22px] shrink-0 mt-0.5">rocket_launch</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy font-bold">Insight Pertumbuhan</span>
<p class="font-body-sm text-[13px] text-jk-navy leading-snug mt-0.5">
            Lonjakan tertinggi terjadi pasca peluncuran <strong>Batch Numerasi Terapan</strong> dan kampanye edukasi sains terpadu.
          </p>
</div>
</div>
</div>
</section>
<!-- DETAILED ATTENDANCE & PARTICIPATION TABLE SECTION -->
<section class="bg-surface-container-lowest rounded-2xl shadow-[0_2px_14px_rgba(27,70,109,0.05)] overflow-hidden flex flex-col">
<!-- Table Header & Filter Bar -->
<div class="p-space-lg flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-surface-container-lowest">
<div class="flex flex-col max-w-2xl">
<div class="flex items-center gap-2">
<h2 class="font-title-md text-title-md text-jk-navy">Laporan Kehadiran &amp; Partisipasi per Batch</h2>
<span class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-bold">Live Data</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
          Rekapitulasi presensi sesi live Zoom 90 menit (60m Materi + 30m Evaluasi Kuis) dan performa ketuntasan tugas mandiri.
        </p>
</div>
<!-- Search & Rate Filter -->
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
<input class="h-10 pl-9 pr-4 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(3,53,154,0.12)] w-56 transition-all" placeholder="Cari nama batch / kode..." type="text"/>
</div>
<select aria-label="Filter Tingkat Kehadiran" class="h-10 px-3 bg-surface-container-low rounded-xl font-label-sm text-label-sm text-jk-navy focus:outline-none cursor-pointer">
<option>Semua Kehadiran</option>
<option>&gt; 90% (Sangat Baik)</option>
<option>80% - 90% (Baik)</option>
<option>&lt; 80% (Perlu Perhatian)</option>
</select>
</div>
</div>
<!-- Responsive Table -->
<div class="w-full overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-[13px] tracking-wide uppercase">
<th class="py-3.5 px-space-lg font-semibold">Batch &amp; Kode</th>
<th class="py-3.5 px-space-md font-semibold">Program Course</th>
<th class="py-3.5 px-space-md font-semibold text-center">Peserta</th>
<th class="py-3.5 px-space-md font-semibold">Sesi Terlaksana</th>
<th class="py-3.5 px-space-md font-semibold min-w-[170px]">Rata-rata Kehadiran</th>
<th class="py-3.5 px-space-md font-semibold">Tingkat Tugas</th>
<th class="py-3.5 px-space-md font-semibold">Instruktur &amp; Operator</th>
<th class="py-3.5 px-space-md font-semibold text-center">Status</th>
<th class="py-3.5 px-space-lg font-semibold text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 3 - Reguler Sore</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-MAT-03 • Modul 1-8</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-jk-blue-08 text-jk-blue font-label-sm text-[12px] font-semibold">
                Matematika &amp; Numerasi
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              46 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-navy">
<span class="font-bold">12</span> <span class="text-outline">dari 16 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-jk-green">
<span>95.6%</span>
<span class="text-[11px] font-normal text-outline">Tinggi</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 95.6%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-blue">94%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary flex items-center justify-center text-on-primary text-[11px] font-bold">HW</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Dr. Hendra W.</span>
<span class="text-[11px] text-outline">Operator: Rizky A.</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[11px] font-bold">
                Berjalan Aktif
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 4 - Python Kidz</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-PYT-04 • Modul Algoritma</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-jk-navy font-label-sm text-[12px] font-semibold">
                Logika Algoritma
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              38 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-navy">
<span class="font-bold">8</span> <span class="text-outline">dari 16 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-jk-green">
<span>93.2%</span>
<span class="text-[11px] font-normal text-outline">Tinggi</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 93.2%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-blue">90%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-tertiary flex items-center justify-center text-on-tertiary text-[11px] font-bold">GP</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Gita Permata, S.Kom</span>
<span class="text-[11px] text-outline">Operator: Diana F.</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[11px] font-bold">
                Berjalan Aktif
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 2 - Weekend Intensif</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-OSN-02 • Bedah Soal</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[12px] font-semibold">
                Persiapan OSN Sains
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              28 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-navy">
<span class="font-bold">10</span> <span class="text-outline">dari 12 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-jk-navy">
<span>89.5%</span>
<span class="text-[11px] font-normal text-outline">Baik</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-jk-blue rounded-full" style="width: 89.5%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-blue">88%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-secondary flex items-center justify-center text-on-secondary text-[11px] font-bold">FN</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Fajar Nugraha, M.Pd</span>
<span class="text-[11px] text-outline">Operator: Rizky A.</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[11px] font-bold">
                Berjalan Aktif
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 2 - Numerasi Konseptual</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-MAT-02 • Penalaran Cepat</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-jk-blue-08 text-jk-blue font-label-sm text-[12px] font-semibold">
                Matematika &amp; Numerasi
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              35 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-navy">
<span class="font-bold">6</span> <span class="text-outline">dari 16 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-jk-navy">
<span>91.0%</span>
<span class="text-[11px] font-normal text-outline">Baik</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-jk-blue rounded-full" style="width: 91.0%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-blue">85%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-jk-navy flex items-center justify-center text-jk-white text-[11px] font-bold">ML</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Maya Lestari, S.Si</span>
<span class="text-[11px] text-outline">Operator: Diana F.</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[11px] font-bold">
                Berjalan Aktif
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 1 - Robotika Starter</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-ROB-01 • Sensor Microbit</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-jk-navy font-label-sm text-[12px] font-semibold">
                Robotik Dasar
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              14 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-navy">
<span class="font-bold">4</span> <span class="text-outline">dari 8 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-outline">
<span>86.4%</span>
<span class="text-[11px] font-normal text-outline">Cukup</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-outline rounded-full" style="width: 86.4%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-blue">82%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-tertiary-container flex items-center justify-center text-on-tertiary-container text-[11px] font-bold">BS</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Bambang S., M.T</span>
<span class="text-[11px] text-outline">Operator: Rizky A.</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-jk-lime-20 text-on-secondary-fixed font-label-sm text-[11px] font-bold">
                Berjalan Aktif
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- Row 6 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-4 px-space-lg">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">Batch 1 - Kilat Matematika</span>
<span class="font-body-sm text-[12px] text-outline">#BTC-MAT-01 • Kurikulum Lengkap</span>
</div>
</td>
<td class="py-4 px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-jk-blue-08 text-jk-blue font-label-sm text-[12px] font-semibold">
                Matematika Dasar
              </span>
</td>
<td class="py-4 px-space-md text-center font-label-md text-label-md font-semibold text-jk-navy">
              50 Siswa
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-green font-bold">
<span>16</span> <span class="text-outline font-normal">dari 16 Sesi</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col gap-1">
<div class="flex justify-between font-label-sm text-[13px] font-bold text-jk-green">
<span>96.8%</span>
<span class="text-[11px] font-normal text-outline">Sempurna</span>
</div>
<div class="w-full h-2 bg-surface-container rounded-full overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 96.8%;"></div>
</div>
</div>
</td>
<td class="py-4 px-space-md font-label-sm text-label-sm text-jk-navy">
<span class="font-bold text-jk-green">98%</span> Mengumpulkan
            </td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary flex items-center justify-center text-on-primary text-[11px] font-bold">HW</div>
<div class="flex flex-col">
<span class="font-label-sm text-[12px] font-bold text-jk-navy">Dr. Hendra W.</span>
<span class="text-[11px] text-outline">Operator: Tim Kitajago</span>
</div>
</div>
</td>
<td class="py-4 px-space-md text-center">
<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-[11px] font-semibold text-outline">
                Selesai
              </span>
</td>
<td class="py-4 px-space-lg text-right">
<button class="p-2 rounded-xl bg-surface-container-low hover:bg-jk-blue-08 text-jk-blue transition-colors" title="Detail Presensi" type="button">
<span class="material-symbols-outlined text-[18px]">verified</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer with Pagination Controls -->
<div class="p-space-md bg-surface-container-low/40 flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md text-outline font-body-sm text-[13px]">
<span>Menampilkan <strong>1 - 6</strong> dari <strong>24</strong> Batch terdaftar</span>
<div class="hidden md:flex items-center gap-1.5 pl-space-sm">
<span>Baris:</span>
<select aria-label="Jumlah baris per halaman" class="h-7 bg-surface-container-lowest rounded-lg px-2 text-jk-navy font-semibold focus:outline-none cursor-pointer">
<option>6</option>
<option>12</option>
<option>24</option>
</select>
</div>
</div>
<div class="flex items-center gap-space-xs">
<button aria-label="Halaman Sebelumnya" class="w-8 h-8 rounded-lg bg-surface-container-lowest text-outline hover:text-jk-blue flex items-center justify-center transition-colors shadow-sm disabled:opacity-40" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-jk-blue text-on-primary font-label-sm text-[12px] font-bold flex items-center justify-center shadow-sm" type="button">
          1
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-label-sm text-[12px] flex items-center justify-center transition-colors shadow-sm" type="button">
          2
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-label-sm text-[12px] flex items-center justify-center transition-colors shadow-sm" type="button">
          3
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container font-label-sm text-[12px] flex items-center justify-center transition-colors shadow-sm" type="button">
          4
        </button>
<button aria-label="Halaman Berikutnya" class="w-8 h-8 rounded-lg bg-surface-container-lowest text-outline hover:text-jk-blue flex items-center justify-center transition-colors shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</section>
</div>
