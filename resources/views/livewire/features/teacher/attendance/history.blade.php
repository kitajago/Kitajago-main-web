<div>
<div class="flex flex-col w-full gap-space-lg pb-16">
<!-- BREADCRUMB & HEADER -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="hover:text-jk-blue cursor-pointer transition-colors">Beranda</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="hover:text-jk-blue cursor-pointer transition-colors">Absensi</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-jk-blue font-semibold">Riwayat Absensi Batch</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight mt-1">
        Riwayat &amp; Rekap Absensi Siswa
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
        Matriks evaluasi kehadiran kumulatif peserta per batch dan per sesi pertemuan webinar.
      </p>
</div>
<!-- HEADER ACTIONS -->
<div class="flex items-center gap-space-sm flex-wrap">
<button class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy hover:bg-surface-container-high transition-all font-label-md text-label-md shadow-sm" onclick="window.print()">
<span class="material-symbols-outlined text-[18px]">print</span>
<span>Cetak Lembar Presensi</span>
</button>
<!-- EXPORT DROPDOWN -->
<div class="relative inline-block text-left" id="exportDropdownContainer">
<button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg font-bold shadow-sm hover:brightness-105 active:scale-95 transition-all" id="exportDropdownBtn">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>Export Rekap</span>
<span class="material-symbols-outlined text-[18px]">expand_more</span>
</button>
<div class="hidden absolute right-0 mt-2 w-56 rounded-xl bg-surface-container-lowest shadow-xl ring-0 z-50 p-1.5 flex flex-col gap-1" id="exportMenu">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-on-surface hover:bg-jk-blue-08 hover:text-jk-blue font-label-md text-label-md transition-colors" href="#">
<span class="material-symbols-outlined text-[18px] text-jk-green">table_chart</span>
<div class="flex flex-col">
<span class="font-semibold leading-tight">Unduh Excel (.xlsx)</span>
<span class="text-on-surface-variant text-[11px]">Format lengkap tabel audit</span>
</div>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-on-surface hover:bg-jk-blue-08 hover:text-jk-blue font-label-md text-label-md transition-colors" href="#">
<span class="material-symbols-outlined text-[18px] text-error">picture_as_pdf</span>
<div class="flex flex-col">
<span class="font-semibold leading-tight">Unduh PDF Ringkas</span>
<span class="text-on-surface-variant text-[11px]">Siap cetak laporan wali</span>
</div>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-on-surface hover:bg-jk-blue-08 hover:text-jk-blue font-label-md text-label-md transition-colors" href="#">
<span class="material-symbols-outlined text-[18px] text-jk-navy">data_table</span>
<div class="flex flex-col">
<span class="font-semibold leading-tight">CSV Data Mentah</span>
<span class="text-on-surface-variant text-[11px]">Kompatibel import LMS</span>
</div>
</a>
</div>
</div>
</div>
</div>
<!-- SELECTOR & QUICK FILTERS -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Active Batch Details Selector -->
<div class="flex items-center gap-space-md flex-1 min-w-0">
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center shrink-0 text-jk-blue">
<span class="material-symbols-outlined text-[26px]">school</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2 flex-wrap">
<label class="font-title-md text-title-md text-primary font-bold truncate">Web Development Dasar — Batch 3 (Reguler Sore)</label>
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
            Aktif
          </span>
</div>
<div class="flex items-center gap-3 text-on-surface-variant font-label-sm text-label-sm flex-wrap mt-0.5">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">group</span> 48 Siswa</span>
<span>•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">calendar_today</span> 8 Sesi Terjadwal</span>
<span>•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">schedule</span> Periode: Feb - Mar 2025</span>
</div>
</div>
</div>
<!-- Filter Tools -->
<div class="flex items-center gap-space-sm flex-wrap justify-end">
<!-- Search Input -->
<div class="relative flex items-center min-w-[200px]">
<span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
<input class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-jk-blue/20" id="searchInput" placeholder="Cari nama / NIS siswa..." type="text"/>
</div>
<!-- Session Range Filter -->
<select class="bg-surface-container-low px-3 py-2 rounded-xl font-label-sm text-label-sm text-on-surface font-medium focus:outline-none focus:ring-2 focus:ring-jk-blue/20">
<option>Semua Sesi (1-8)</option>
<option selected="">Sesi Selesai (1-5)</option>
<option>Sesi Mendatang (6-8)</option>
</select>
<!-- Eligibility Threshold Filter -->
<select class="bg-surface-container-low px-3 py-2 rounded-xl font-label-sm text-label-sm text-on-surface font-medium focus:outline-none focus:ring-2 focus:ring-jk-blue/20">
<option value="all">Semua Status Presensi</option>
<option value="eligible">Memenuhi Syarat (≥80%)</option>
<option value="warning">Butuh Peringatan (&lt;80%)</option>
</select>
</div>
</div>
<!-- 3 SUMMARY STATISTIC CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Card 1: Attendance Rate -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Rata-rata Kehadiran Kelas</span>
<div class="flex items-baseline gap-2 mt-2">
<span class="font-display-lg text-display-lg font-extrabold text-primary leading-none">94.6%</span>
<span class="inline-flex items-center gap-0.5 font-label-sm text-label-sm font-bold text-jk-green">
<span class="material-symbols-outlined text-[16px]">trending_up</span> +1.8%
            </span>
</div>
</div>
<div class="w-10 h-10 rounded-xl bg-jk-lime-20 flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined text-[22px]">analytics</span>
</div>
</div>
<div class="mt-4 pt-3 flex flex-col gap-1.5">
<div class="w-full bg-surface-container-low h-2 rounded-full overflow-hidden">
<div class="bg-jk-green h-full rounded-full" style="width: 94.6%"></div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
<strong class="text-on-surface font-semibold">42 dari 48 siswa</strong> memenuhi syarat kehadiran minimal 80%.
        </span>
</div>
</div>
<!-- Card 2: Completed Sessions -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-on-surface-variant">Total Sesi Terlaksana</span>
<div class="flex items-baseline gap-2 mt-2">
<span class="font-display-lg text-display-lg font-extrabold text-jk-blue leading-none">5 <span class="text-headline-md font-medium text-outline">/ 8 Sesi</span></span>
</div>
</div>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">event_available</span>
</div>
</div>
<div class="mt-4 pt-3 flex flex-col gap-1">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-jk-blue"></span>
<span class="font-semibold">5 Selesai &amp; Terisi</span>
<span class="text-outline">•</span>
<span class="text-on-surface-variant">1 Hari Ini</span>
<span class="text-outline">•</span>
<span class="text-outline">2 Terjadwal</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
          Akumulasi waktu tatap muka: <strong>450 menit ajar</strong>
</span>
</div>
</div>
<!-- Card 3: Attention Needed -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold uppercase tracking-wider text-error">Perhatian Khusus (&lt;80%)</span>
<div class="flex items-baseline gap-2 mt-2">
<span class="font-display-lg text-display-lg font-extrabold text-error leading-none">3 Siswa</span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-bold">
              Follow-up
            </span>
</div>
</div>
<div class="w-10 h-10 rounded-xl bg-error-container/40 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[22px]">warning</span>
</div>
</div>
<div class="mt-4 pt-2 flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px] font-medium text-on-surface py-0.5">
<span class="truncate">Kevin Sanjaya (2 Alpa)</span>
<span class="text-error font-semibold shrink-0">60%</span>
</div>
<div class="flex items-center justify-between text-[12px] font-medium text-on-surface py-0.5">
<span class="truncate">Dimas Wahyu (1 Alpa, 1 Sakit)</span>
<span class="text-error font-semibold shrink-0">60%</span>
</div>
<div class="flex items-center justify-between text-[12px] font-medium text-on-surface py-0.5">
<span class="truncate">Clarissa Putri (1 Alpa)</span>
<span class="text-on-secondary-container font-semibold shrink-0">80%</span>
</div>
</div>
</div>
</div>
<!-- LEGEND BAR & SUMMARY DISTRIBUTION -->
<div class="bg-surface-container-lowest rounded-2xl px-space-lg py-space-md shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<!-- Badges Legend -->
<div class="flex items-center gap-3 flex-wrap">
<span class="font-label-sm text-label-sm font-bold text-on-surface-variant uppercase tracking-wider">Keterangan:</span>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-label-sm text-label-sm font-bold">
<span class="w-5 h-5 rounded-md bg-[#2b6110] text-jk-white flex items-center justify-center text-[11px] font-extrabold">H</span>
<span>Hadir (88.5%)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#e8f1fc] text-[#03359a] font-label-sm text-label-sm font-bold">
<span class="w-5 h-5 rounded-md bg-[#03359a] text-jk-white flex items-center justify-center text-[11px] font-extrabold">I</span>
<span>Izin (4.8%)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#fef6e7] text-[#b45309] font-label-sm text-label-sm font-bold">
<span class="w-5 h-5 rounded-md bg-[#b45309] text-jk-white flex items-center justify-center text-[11px] font-extrabold">S</span>
<span>Sakit (3.2%)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#fee2e2] text-[#b91c1c] font-label-sm text-label-sm font-bold">
<span class="w-5 h-5 rounded-md bg-[#b91c1c] text-jk-white flex items-center justify-center text-[11px] font-extrabold">A</span>
<span>Alpa (3.5%)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-outline font-label-sm text-label-sm font-medium">
<span class="w-5 h-5 rounded-md bg-outline-variant text-surface-container-highest flex items-center justify-center text-[11px] font-extrabold">-</span>
<span>Belum Dimulai</span>
</div>
</div>
<!-- Quick info badge -->
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-blue">info</span>
<span>Presensi dihitung dari 5 sesi yang sudah terlaksana.</span>
</div>
</div>
<!-- ATTENDANCE MATRIX TABLE -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto w-full relative">
<table class="w-full border-collapse text-left text-sm">
<thead>
<tr class="bg-surface-container-low text-on-surface">
<!-- STICKY FIRST COLUMN: STUDENT IDENTITY -->
<th class="sticky left-0 z-30 bg-surface-container-low px-space-md py-4 font-label-md text-label-md font-bold text-jk-navy w-72 min-w-[280px] shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]" scope="col">
<div class="flex items-center justify-between">
<span>Nama Siswa &amp; NIS</span>
<span class="material-symbols-outlined text-[16px] text-outline cursor-pointer">swap_vert</span>
</div>
</th>
<!-- SESSIONS 1 to 8 HEADERS -->
<th class="px-3 py-3 text-center min-w-[110px]" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-jk-blue">Sesi 1</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">10 Feb 2025</span>
<span class="text-[10px] text-jk-navy/60 font-medium truncate max-w-[100px]" title="Pengenalan Dasar HTML &amp; Web">HTML Dasar</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-jk-lime-20 text-[#2b6110] text-[9px] font-bold uppercase">Selesai</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px]" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-jk-blue">Sesi 2</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">12 Feb 2025</span>
<span class="text-[10px] text-jk-navy/60 font-medium truncate max-w-[100px]" title="Struktur Halaman Semantik">Semantik HTML</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-jk-lime-20 text-[#2b6110] text-[9px] font-bold uppercase">Selesai</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px]" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-jk-blue">Sesi 3</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">17 Feb 2025</span>
<span class="text-[10px] text-jk-navy/60 font-medium truncate max-w-[100px]" title="CSS Dasar &amp; Box Model">CSS Box Model</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-jk-lime-20 text-[#2b6110] text-[9px] font-bold uppercase">Selesai</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px]" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-jk-blue">Sesi 4</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">19 Feb 2025</span>
<span class="text-[10px] text-jk-navy/60 font-medium truncate max-w-[100px]" title="Layout Flexbox &amp; Grid">Flexbox &amp; Grid</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-jk-lime-20 text-[#2b6110] text-[9px] font-bold uppercase">Selesai</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px]" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-jk-blue">Sesi 5</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">24 Feb 2025</span>
<span class="text-[10px] text-jk-navy/60 font-medium truncate max-w-[100px]" title="Responsive Web Design">Responsive Web</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-jk-lime-20 text-[#2b6110] text-[9px] font-bold uppercase">Selesai</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px] opacity-60" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-outline">Sesi 6</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">26 Feb 2025</span>
<span class="text-[10px] text-outline font-medium truncate max-w-[100px]" title="DOM &amp; JavaScript Dasar">DOM &amp; JS</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-surface-container text-on-surface-variant text-[9px] font-bold uppercase">Belum</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px] opacity-60" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-outline">Sesi 7</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">03 Mar 2025</span>
<span class="text-[10px] text-outline font-medium truncate max-w-[100px]" title="Event Handling Interaktif">Event Handling</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-surface-container text-on-surface-variant text-[9px] font-bold uppercase">Belum</span>
</div>
</th>
<th class="px-3 py-3 text-center min-w-[110px] opacity-60" scope="col">
<div class="flex flex-col items-center gap-0.5">
<span class="font-headline-sm text-[13px] font-bold text-outline">Sesi 8</span>
<span class="font-label-sm text-[11px] text-on-surface-variant font-medium">05 Mar 2025</span>
<span class="text-[10px] text-outline font-medium truncate max-w-[100px]" title="Final Project &amp; Showcase">Final Project</span>
<span class="mt-1 px-1.5 py-0.2 rounded bg-surface-container text-on-surface-variant text-[9px] font-bold uppercase">Belum</span>
</div>
</th>
<!-- SUMMARY RECAP HEADERS -->
<th class="px-4 py-4 text-center font-label-md text-label-md font-bold text-jk-navy min-w-[120px]" scope="col">
              Rekap Hadir
            </th>
<th class="px-4 py-4 text-center font-label-md text-label-md font-bold text-jk-navy min-w-[120px]" scope="col">
              Tingkat (%)
            </th>
<th class="px-4 py-4 text-center font-label-md text-label-md font-bold text-jk-navy min-w-[140px]" scope="col">
              Status Kelayakan
            </th>
<th class="px-4 py-4 text-center font-label-md text-label-md font-bold text-jk-navy min-w-[80px]" scope="col">
              Aksi
            </th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low font-body-sm text-body-sm text-on-surface">
<!-- ROW 1: Aditiya Pratama (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">01</span>
<div class="w-9 h-9 rounded-full bg-primary text-on-primary font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  AP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Aditiya Pratama</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-001 • aditiya@siswa.kitajago.id</span>
</div>
</div>
</td>
<!-- S1-S5 Hadir, S6-S8 Belum -->
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs" title="10 Feb: Hadir (Tepat Waktu)">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs" title="12 Feb: Hadir (Tepat Waktu)">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs" title="17 Feb: Hadir (Tepat Waktu)">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs" title="19 Feb: Hadir (Tepat Waktu)">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs" title="24 Feb: Hadir (Tepat Waktu)">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors" title="Lihat Rekam Log Detail">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 2: Sarah Nurhaliza (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">02</span>
<div class="w-9 h-9 rounded-full bg-jk-navy text-jk-white font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  SN
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Sarah Nurhaliza</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-002 • sarah.n@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 3: Bima Arya (80% - 1 Izin di Sesi 3) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">03</span>
<div class="w-9 h-9 rounded-full bg-jk-blue text-on-primary font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  BA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Bima Arya Pratama</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-003 • bima.arya@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f1fc] text-[#03359a] font-bold items-center justify-center text-xs" title="17 Feb: Izin (Lomba Robotik Sekolah)">I</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">4 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">80%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 4: Clarissa Putri (80% - 1 Alpa di Sesi 4) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">04</span>
<div class="w-9 h-9 rounded-full bg-[#a3caf8] text-primary font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  CP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Clarissa Putri</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-004 • clarissa@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fee2e2] text-[#b91c1c] font-bold items-center justify-center text-xs" title="19 Feb: Alpa (Tanpa Konfirmasi)">A</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">4 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-title-md text-[13px] font-bold">80%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#fef6e7] text-[#b45309] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">warning</span> Pantau Kehadiran
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 5: Dimas Wahyu (60% - 1 Alpa S2, 1 Sakit S5) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">05</span>
<div class="w-9 h-9 rounded-full bg-error-container text-on-error-container font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  DW
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Dimas Wahyu</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-005 • dimas.w@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fee2e2] text-[#b91c1c] font-bold items-center justify-center text-xs" title="12 Feb: Alpa (Koneksi Terputus)">A</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fef6e7] text-[#b45309] font-bold items-center justify-center text-xs" title="24 Feb: Sakit (Surat Dokter)">S</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">3 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-error-container text-error font-title-md text-[13px] font-bold">60%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-container text-error font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">error</span> Peringatan
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 6: Farah Amalia (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">06</span>
<div class="w-9 h-9 rounded-full bg-secondary text-on-secondary font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  FA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Farah Amalia</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-006 • farah.a@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 7: Kevin Sanjaya (60% - 2 Alpa Sesi 1 & 4) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">07</span>
<div class="w-9 h-9 rounded-full bg-error text-on-error font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  KS
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Kevin Sanjaya</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-007 • kevin.s@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fee2e2] text-[#b91c1c] font-bold items-center justify-center text-xs" title="10 Feb: Alpa">A</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fee2e2] text-[#b91c1c] font-bold items-center justify-center text-xs" title="19 Feb: Alpa">A</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">3 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-error-container text-error font-title-md text-[13px] font-bold">60%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-container text-error font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">error</span> Butuh Tindak Lanjut
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 8: Nabila Syahrani (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">08</span>
<div class="w-9 h-9 rounded-full bg-jk-green text-jk-white font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  NS
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Nabila Syahrani</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-008 • nabila.s@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 9: Farhan Zulkarnaen (80% - 1 Sakit Sesi 3) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">09</span>
<div class="w-9 h-9 rounded-full bg-tertiary-container text-on-tertiary-container font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  FZ
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Farhan Zulkarnaen</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-009 • farhan.z@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#fef6e7] text-[#b45309] font-bold items-center justify-center text-xs" title="17 Feb: Sakit Demam">S</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">4 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">80%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 10: Rizky Aditya (80% - 1 Izin Sesi 4) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">10</span>
<div class="w-9 h-9 rounded-full bg-tertiary text-on-tertiary font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  RA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Rizky Aditya</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-010 • rizky.a@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f1fc] text-[#03359a] font-bold items-center justify-center text-xs" title="19 Feb: Izin (Acara Keluarga)">I</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">4 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">80%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 11: Siti Rahmawati (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">11</span>
<div class="w-9 h-9 rounded-full bg-[#456e00] text-jk-white font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  SR
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Siti Rahmawati</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-011 • siti.r@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
<!-- ROW 12: Zaky Ramadhan (100%) -->
<tr class="hover:bg-surface-bright transition-colors group">
<td class="sticky left-0 z-20 bg-surface-container-lowest group-hover:bg-surface-bright px-space-md py-3.5 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center gap-3">
<span class="text-xs font-bold text-outline w-4">12</span>
<div class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container font-title-md text-[13px] font-bold flex items-center justify-center shrink-0">
                  ZR
                </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-[14px] font-bold text-on-surface truncate">Zaky Ramadhan</span>
<span class="font-label-sm text-[12px] text-on-surface-variant truncate">STU-2025-012 • zaky.r@siswa.kitajago.id</span>
</div>
</div>
</td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-[#e8f7d9] text-[#2b6110] font-bold items-center justify-center text-xs">H</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-3 py-3.5 text-center"><span class="inline-flex w-8 h-8 rounded-lg bg-surface-container text-outline font-bold items-center justify-center text-xs">-</span></td>
<td class="px-4 py-3.5 text-center font-label-sm font-semibold text-jk-navy">5 / 5 Sesi</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-jk-lime-20 text-[#2b6110] font-title-md text-[13px] font-bold">100%</span>
</td>
<td class="px-4 py-3.5 text-center">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#e8f7d9] text-[#2b6110] font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">check_circle</span> Memenuhi Syarat
              </span>
</td>
<td class="px-4 py-3.5 text-center">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-jk-blue flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</td>
</tr>
</tbody>
<!-- SUMMARY ROW (FOOTER) -->
<tfoot>
<tr class="bg-surface-container-low font-label-md text-label-md font-bold text-on-surface">
<td class="sticky left-0 z-30 bg-surface-container-low px-space-md py-4 shadow-[4px_0_10px_-2px_rgba(0,0,0,0.06)]">
<div class="flex items-center justify-between">
<span>Total Hadir / Sesi</span>
<span class="font-label-sm text-on-surface-variant font-normal">(48 Siswa)</span>
</div>
</td>
<!-- Session 1 -->
<td class="px-3 py-3 text-center">
<div class="flex flex-col items-center">
<span class="text-jk-green font-bold">46 Siswa</span>
<span class="text-[11px] text-on-surface-variant font-medium">95.8%</span>
</div>
</td>
<!-- Session 2 -->
<td class="px-3 py-3 text-center">
<div class="flex flex-col items-center">
<span class="text-jk-green font-bold">47 Siswa</span>
<span class="text-[11px] text-on-surface-variant font-medium">97.9%</span>
</div>
</td>
<!-- Session 3 -->
<td class="px-3 py-3 text-center">
<div class="flex flex-col items-center">
<span class="text-jk-green font-bold">45 Siswa</span>
<span class="text-[11px] text-on-surface-variant font-medium">93.7%</span>
</div>
</td>
<!-- Session 4 -->
<td class="px-3 py-3 text-center">
<div class="flex flex-col items-center">
<span class="text-on-secondary-container font-bold">42 Siswa</span>
<span class="text-[11px] text-on-surface-variant font-medium">87.5%</span>
</div>
</td>
<!-- Session 5 -->
<td class="px-3 py-3 text-center">
<div class="flex flex-col items-center">
<span class="text-jk-green font-bold">45 Siswa</span>
<span class="text-[11px] text-on-surface-variant font-medium">93.7%</span>
</div>
</td>
<!-- Session 6-8 (Belum Selesai) -->
<td class="px-3 py-3 text-center text-outline text-xs">-</td>
<td class="px-3 py-3 text-center text-outline text-xs">-</td>
<td class="px-3 py-3 text-center text-outline text-xs">-</td>
<!-- Aggregates -->
<td class="px-4 py-3 text-center font-bold text-primary">225 Kehadiran</td>
<td class="px-4 py-3 text-center font-bold text-jk-green">94.6% Avg</td>
<td class="px-4 py-3 text-center text-jk-navy font-semibold text-xs">42 Lolos • 6 Pantau</td>
<td class="px-4 py-3 text-center">
<span class="material-symbols-outlined text-[18px] text-outline">tune</span>
</td>
</tr>
</tfoot>
</table>
</div>
<!-- PAGINATION & CONTROLS -->
<div class="bg-surface-container-lowest px-space-md py-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
<!-- Records count & page size -->
<div class="flex items-center gap-4 text-on-surface-variant font-body-sm text-body-sm">
<span>Menampilkan <strong class="text-on-surface font-semibold">1-12</strong> dari <strong class="text-on-surface font-semibold">48</strong> siswa terdaftar</span>
<div class="hidden sm:flex items-center gap-2">
<span>Baris:</span>
<select class="bg-surface-container-low px-2 py-1 rounded-lg text-xs font-medium text-on-surface focus:outline-none">
<option selected="">12</option>
<option>24</option>
<option>48</option>
</select>
</div>
</div>
<!-- Pagination Buttons -->
<div class="flex items-center gap-1 font-label-md text-label-md">
<button class="w-8 h-8 rounded-lg flex items-center justify-center text-outline hover:bg-surface-container-high transition-colors" disabled="">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-jk-blue text-jk-white font-bold flex items-center justify-center shadow-sm">1</button>
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center justify-center font-medium">2</button>
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center justify-center font-medium">3</button>
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center justify-center font-medium">4</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- BATCH ATTENDANCE INSIGHTS / BANNER -->
<div class="rounded-2xl p-space-lg bg-gradient-to-r from-jk-navy to-primary text-jk-white shadow-md flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-2xl bg-jk-white/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[32px] text-jk-lime">lightbulb</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm font-bold text-jk-white">Pengingat Presensi Otomatis Aktif</h4>
<p class="font-body-md text-body-md text-jk-white/80 max-w-2xl mt-0.5">
          Sistem Kitajago mengirimkan notifikasi WhatsApp &amp; Email otomatis ke wali murid apabila siswa memiliki 2 sesi ketidakhadiran berturut-turut tanpa kabar.
        </p>
</div>
</div>
<div class="flex items-center gap-3 shrink-0">
<button class="px-4 py-2.5 rounded-xl bg-jk-white/10 hover:bg-jk-white/20 text-jk-white font-label-md text-label-md transition-all">
        Pengaturan Notifikasi
      </button>
<button class="px-5 py-2.5 rounded-xl bg-jk-lime text-primary font-label-md text-label-md font-bold hover:brightness-105 transition-all shadow-sm">
        Kirim Pesan Broadcast
      </button>
</div>
</div>
</div>
<!-- CLIENT INTERACTIONS JAVASCRIPT -->
<script>
  (function () {
    // Dropdown toggle logic
    const exportBtn = document.getElementById('exportDropdownBtn');
    const exportMenu = document.getElementById('exportMenu');

    if (exportBtn && exportMenu) {
      exportBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        exportMenu.classList.toggle('hidden');
      });

      document.addEventListener('click', function (e) {
        if (!exportMenu.contains(e.target) && !exportBtn.contains(e.target)) {
          exportMenu.classList.add('hidden');
        }
      });
    }

    // Interactive Search filtering in table
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('input', function (e) {
        const query = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
          const studentText = row.querySelector('td:first-child')?.innerText.toLowerCase() || '';
          if (studentText.includes(query)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    }
  })();
</script>
</div>
