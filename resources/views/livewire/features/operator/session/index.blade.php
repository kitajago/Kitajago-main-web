<div>
<div class="flex flex-col w-full">
<!-- Toast Feedback Notifikasi -->
<div class="fixed bottom-8 right-8 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-3 px-5 py-3.5 rounded-xl bg-primary text-on-primary shadow-xl" id="toastNotification">
<span class="material-symbols-outlined text-[20px] text-jk-lime" id="toastIcon">check_circle</span>
<span class="font-label-md text-on-primary" id="toastMessage">Tautan Zoom berhasil disalin ke clipboard</span>
</div>
<!-- Header & Primary Action Bar -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-6">
<div class="flex flex-col gap-1 max-w-2xl">
<div class="flex items-center gap-2">
<span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm uppercase tracking-wider text-[11px] font-bold">Portal Operasional</span>
<span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
<span class="font-label-sm text-on-surface-variant text-[12px]">Pekan Pembelajaran Aktif</span>
</div>
<h1 class="font-headline-lg text-primary tracking-tight">Sesi &amp; Jadwal Pembelajaran</h1>
<p class="font-body-md text-on-surface-variant">
        Kelola agenda pertemuan webinar, periksa kesiapan link Zoom room, dan pantau status kelancaran sesi kelas secara real-time.
      </p>
</div>
<div class="flex items-center gap-3 shrink-0">
<button class="flex items-center gap-2 px-4 py-3 rounded-xl bg-surface-container-lowest text-jk-navy hover:bg-surface-container transition-all shadow-sm font-label-md" onclick="triggerSyncCalendar()">
<span class="material-symbols-outlined text-[18px]">sync</span>
<span>Sinkronkan Kalender</span>
</button>
<button class="flex items-center gap-2 px-5 py-3 rounded-xl bg-jk-lime hover:bg-secondary-fixed transition-all shadow-sm font-headline-sm text-primary text-[15px] font-bold" onclick="openModalTambahSesi()">
<span class="material-symbols-outlined text-[20px] font-bold">add</span>
<span>+ Tambah Sesi</span>
</button>
</div>
</div>
<!-- Operational Highlight: Sesi Hari Ini -->
<div class="mb-8 rounded-2xl bg-surface-container-lowest p-6 shadow-sm relative overflow-hidden">
<div class="absolute -right-12 -top-12 w-64 h-64 bg-primary/5 rounded-full pointer-events-none blur-3xl"></div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-surface-container-high">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-jk-lime shadow-inner">
<span class="material-symbols-outlined text-[22px]">emergency_recording</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-title-md text-jk-navy font-bold">Prioritas Operasional Hari Ini</span>
<span class="px-2 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-[11px] font-bold">2 Sesi Terjadwal</span>
</div>
<p class="font-body-sm text-on-surface-variant">Rabu, 26 Februari 2025 • Operator Aktif: Sari Handayani</p>
</div>
</div>
<div class="flex items-center gap-2 self-start sm:self-auto">
<span class="w-2.5 h-2.5 rounded-full bg-jk-green animate-ping"></span>
<span class="font-label-sm text-jk-green font-semibold">Webinar Engine Standby</span>
</div>
</div>
<!-- Dual Cards for Today's Sessions -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
<!-- Sesi 1 Hari Ini -->
<div class="p-5 rounded-xl bg-surface-container-low hover:bg-surface-container-highest/60 transition-all flex flex-col justify-between gap-4">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between gap-2">
<span class="px-2.5 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-[11px] font-semibold">Web Development B-3</span>
<div class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-lowest text-jk-green font-label-sm text-[11px] font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Zoom Siap</span>
</div>
</div>
<h3 class="font-title-md text-on-surface font-bold leading-snug">Sesi 5: Responsive Web Layout dengan CSS Grid &amp; Flexbox</h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-4 font-body-sm text-on-surface-variant text-[13px] pt-1">
<span class="flex items-center gap-1 text-jk-navy font-medium">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
              16:00 - 17:30 WIB (90 Menit)
            </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
              Budi Santoso, M.Kom
            </span>
<span class="flex items-center gap-1 font-mono text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-[15px]">meeting_room</span>
              ID: 882-1920-4410
            </span>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-surface-container-high">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-md bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Mulai dalam 3 Jam</span>
<span class="font-label-sm text-on-surface-variant text-[12px]">32 Peserta Terdaftar</span>
</div>
<div class="flex items-center gap-2">
<button class="px-3 py-2 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-jk-navy font-label-md text-[13px] transition-colors flex items-center gap-1.5 shadow-sm" onclick="copyLinkZoom('https://zoom.us/j/88219204410?pwd=WebDevBatch3Ready')">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Salin Link</span>
</button>
<a class="px-4 py-2 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-[13px] font-bold transition-all shadow-sm flex items-center gap-1.5" href="https://zoom.us" target="_blank">
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
<span>Buka Zoom Host</span>
</a>
</div>
</div>
</div>
<!-- Sesi 2 Hari Ini -->
<div class="p-5 rounded-xl bg-surface-container-low hover:bg-surface-container-highest/60 transition-all flex flex-col justify-between gap-4">
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between gap-2">
<span class="px-2.5 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label-sm text-[11px] font-semibold">Matematika &amp; Numerasi B-1</span>
<div class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-lowest text-jk-green font-label-sm text-[11px] font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Zoom Siap</span>
</div>
</div>
<h3 class="font-title-md text-on-surface font-bold leading-snug">Sesi 3: Persamaan Linear Dua Variabel &amp; Aljabar Grafis</h3>
<div class="flex flex-wrap items-center gap-y-1 gap-x-4 font-body-sm text-on-surface-variant text-[13px] pt-1">
<span class="flex items-center gap-1 text-jk-navy font-medium">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
              19:30 - 21:00 WIB (90 Menit)
            </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">person</span>
              Ratna Sari, M.Pd
            </span>
<span class="flex items-center gap-1 font-mono text-[12px] text-on-surface-variant">
<span class="material-symbols-outlined text-[15px]">meeting_room</span>
              ID: 712-4029-9182
            </span>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-surface-container-high">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-[11px] font-bold">Malam Hari</span>
<span class="font-label-sm text-on-surface-variant text-[12px]">28 Peserta Terdaftar</span>
</div>
<div class="flex items-center gap-2">
<button class="px-3 py-2 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-jk-navy font-label-md text-[13px] transition-colors flex items-center gap-1.5 shadow-sm" onclick="copyLinkZoom('https://zoom.us/j/71240299182?pwd=MathLinearNumerasiB1')">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Salin Link</span>
</button>
<a class="px-4 py-2 rounded-xl bg-jk-blue text-jk-white hover:bg-primary transition-all font-headline-sm text-[13px] font-bold shadow-sm flex items-center gap-1.5" href="https://zoom.us" target="_blank">
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
<span>Buka Zoom Host</span>
</a>
</div>
</div>
</div>
</div>
</div>
<!-- Filter Toolbar & View Toggle -->
<div class="rounded-2xl bg-surface-container-lowest p-4 mb-6 shadow-sm flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-4">
<!-- Filters on the left -->
<div class="flex flex-wrap items-center gap-3">
<!-- Filter Batch -->
<div class="relative min-w-[200px]">
<select class="w-full h-11 pl-3 pr-8 rounded-xl bg-surface-container-low font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer" id="filterBatch" onchange="applyFilters()">
<option value="all">Semua Program &amp; Batch</option>
<option value="web-dev">Web Development Dasar B-3</option>
<option value="math">Matematika &amp; Numerasi B-1</option>
<option value="robotik">Robotik &amp; IoT Terapan B-2</option>
<option value="scratch">Scratch Coding Junior B-1</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-3 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
</div>
<!-- Filter Status -->
<div class="relative min-w-[160px]">
<select class="w-full h-11 pl-3 pr-8 rounded-xl bg-surface-container-low font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer" id="filterStatus" onchange="applyFilters()">
<option value="all">Semua Status</option>
<option value="scheduled">Dijadwalkan</option>
<option value="ongoing">Berlangsung</option>
<option value="finished">Selesai</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-3 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
</div>
<!-- Date Range Indicator / Quick Selector -->
<div class="flex items-center gap-2 h-11 px-3.5 rounded-xl bg-surface-container-low text-on-surface font-body-sm">
<span class="material-symbols-outlined text-[18px] text-jk-navy">calendar_month</span>
<span class="font-medium text-[13px]">24 Feb – 02 Mar 2025</span>
<span class="px-1.5 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-[10px]">Pekan Ini</span>
</div>
<!-- Quick Search input -->
<div class="relative flex-1 min-w-[220px]">
<span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant text-[18px]">search</span>
<input class="w-full h-11 pl-9 pr-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" id="searchInput" oninput="applyFilters()" placeholder="Cari sesi atau nama guru..." type="text"/>
</div>
</div>
<!-- Right Segmented View Toggle -->
<div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 pt-2 xl:pt-0 border-t xl:border-t-0 border-surface-container-high">
<button class="text-[12px] font-label-md text-on-surface-variant hover:text-primary transition-colors underline decoration-dotted" onclick="toggleEmptyStateSim()">
        Simulasi Kosong
      </button>
<div class="flex items-center p-1 rounded-xl bg-surface-container-low">
<button class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-lowest text-primary shadow-sm font-label-md text-[13px] transition-all" id="btnListView" onclick="switchView('list')">
<span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
<span>List View</span>
</button>
<button class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-[13px] transition-all" id="btnCalendarView" onclick="switchView('calendar')">
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
<span>Calendar View</span>
</button>
</div>
</div>
</div>
<!-- Content Container 1: LIST VIEW -->
<div class="flex flex-col gap-4" id="listViewContainer">
<div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low font-label-sm text-jk-navy text-[12px] uppercase tracking-wider">
<th class="py-4 px-6 font-semibold">Sesi Pembelajaran</th>
<th class="py-4 px-4 font-semibold">Batch &amp; Program</th>
<th class="py-4 px-4 font-semibold">Jadwal (WIB)</th>
<th class="py-4 px-4 font-semibold">Guru Pengampu</th>
<th class="py-4 px-4 font-semibold">Kesiapan Link Zoom</th>
<th class="py-4 px-4 font-semibold">Status</th>
<th class="py-4 px-6 text-right font-semibold">Aksi Cepat</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high font-body-sm text-on-surface" id="sessionTableBody">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group" data-batch="web-dev" data-search="Sesi 5 Responsive Web Layout Budi Santoso" data-status="scheduled">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-primary/10 text-primary font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                    #5
                  </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">Responsive Web Layout dengan CSS Grid &amp; Flexbox</span>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Modul 03: Desain Komponen Modern</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-semibold">Web Dev B-3</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">IT &amp; Coding</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-semibold text-[13px]">Rabu, 26 Feb 2025</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">16:00 - 17:30 WIB (90 Menit)</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center text-[11px] font-bold">BS</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Budi Santoso, M.Kom</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Instruktur Utama</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold">
<span class="material-symbols-outlined text-[15px]">check_circle</span>
<span>Siap (882-1920-4410)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-[12px] font-medium">
                  Dijadwalkan
                </span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="copyLinkZoom('https://zoom.us/j/88219204410')" title="Salin Tautan Zoom">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="openModalEditSesi('Sesi 5: Responsive Web Layout', 'Web Development B-3')" title="Edit Jadwal">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors" onclick="triggerUpdateStatus(this)" title="Ganti Status">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group" data-batch="math" data-search="Sesi 3 Persamaan Linear Ratna Sari" data-status="scheduled">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-tertiary-container/20 text-tertiary-container font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                    #3
                  </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">Persamaan Linear Dua Variabel &amp; Aljabar Grafis</span>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Modul 02: Logika Pemecahan Masalah</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-[11px] font-semibold">Matematika B-1</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Numerasi Dasar</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-semibold text-[13px]">Rabu, 26 Feb 2025</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">19:30 - 21:00 WIB (90 Menit)</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-tertiary text-on-tertiary flex items-center justify-center text-[11px] font-bold">RS</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Ratna Sari, M.Pd</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Guru Pengampu</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold">
<span class="material-symbols-outlined text-[15px]">check_circle</span>
<span>Siap (712-4029-9182)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-[12px] font-medium">
                  Dijadwalkan
                </span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="copyLinkZoom('https://zoom.us/j/71240299182')" title="Salin Tautan Zoom">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="openModalEditSesi('Sesi 3: Persamaan Linear', 'Matematika B-1')" title="Edit Jadwal">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors" onclick="triggerUpdateStatus(this)" title="Ganti Status">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 3: Alert Belum Ada Link -->
<tr class="hover:bg-surface-container-low/50 transition-colors group" data-batch="robotik" data-search="Sesi 4 Sensor Ultrasonik Robotik Hendra Wijaya" data-status="scheduled">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest text-on-surface font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                    #4
                  </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">Kalibrasi Sensor Ultrasonik &amp; Microcontroller Arduino</span>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Modul 04: Hardware Prototyping</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-semibold">Robotik &amp; IoT B-2</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Teknologi Eksplorasi</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-semibold text-[13px]">Kamis, 27 Feb 2025</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">15:30 - 17:00 WIB (90 Menit)</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center text-[11px] font-bold">HW</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Hendra Wijaya, S.T</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Lead Mentor Robotik</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-2">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-semibold">
<span class="material-symbols-outlined text-[13px]">warning</span>
<span>Belum Ada Link</span>
</span>
<button class="px-2.5 py-1 rounded-lg bg-primary text-on-primary hover:bg-jk-blue font-label-sm text-[11px] font-semibold transition-colors" onclick="generateZoomLink(this)">
                    + Generate
                  </button>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-[12px] font-medium">
                  Dijadwalkan
                </span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-1">
<button class="p-2 rounded-lg text-outline-variant cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="openModalEditSesi('Sesi 4: Sensor Ultrasonik', 'Robotik B-2')" title="Edit Jadwal">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors" onclick="triggerUpdateStatus(this)" title="Ganti Status">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Selesai -->
<tr class="hover:bg-surface-container-low/50 transition-colors group opacity-85" data-batch="scratch" data-search="Sesi 1 Kickoff Scratch Coding Nurul Aini" data-status="finished">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container text-on-surface-variant font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                    #1
                  </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">Kickoff &amp; Logika Dasar Animasi Sprite 2D</span>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Modul 01: Fondasi Logika Blok</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-[11px] font-semibold">Scratch B-1</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Kids Coding</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-on-surface-variant font-semibold text-[13px]">Senin, 24 Feb 2025</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">16:00 - 17:30 WIB (90 Menit)</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-[11px] font-bold">NA</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Nurul Aini, S.Kom</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Tutor Scratch</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[12px]">
<span class="material-symbols-outlined text-[15px]">cloud_done</span>
<span>Rekaman Cloud Tersedia</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[12px] font-medium">
<span class="material-symbols-outlined text-[14px]">done_all</span>
<span>Selesai</span>
</span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="copyLinkZoom('https://zoom.us/rec/play/sample-recording-id')" title="Salin Link Rekaman">
<span class="material-symbols-outlined text-[18px]">video_library</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="openModalEditSesi('Sesi 1: Kickoff Scratch', 'Scratch B-1')" title="Detail Sesi">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 5: Berlangsung (Ongoing Session) -->
<tr class="hover:bg-surface-container-low/50 transition-colors group bg-primary-fixed/20" data-batch="web-dev" data-search="Sesi 4 DOM Manipulation Web Dev Budi Santoso" data-status="ongoing">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-jk-blue text-jk-white font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                    #4
                  </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-title-md text-primary font-bold text-[14px] leading-tight">DOM Manipulation &amp; Interaktivitas Web JavaScript</span>
<span class="w-2 h-2 rounded-full bg-error animate-ping"></span>
</div>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Sesi Pendalaman Mandiri Terbimbing</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-semibold">Web Dev B-3</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">IT &amp; Coding</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-primary font-bold text-[13px]">Sedang Berjalan</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">Berakhir dalam 18 Menit</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center text-[11px] font-bold">BS</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Budi Santoso, M.Kom</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Room Host</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold">
<span class="material-symbols-outlined text-[15px]">sensors</span>
<span>Room Aktif (31 Peserta)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-blue text-jk-white font-label-sm text-[12px] font-bold shadow-sm">
<span class="w-2 h-2 rounded-full bg-jk-lime animate-pulse"></span>
<span>Berlangsung</span>
</span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-2">
<a class="px-3 py-1.5 rounded-lg bg-jk-lime text-primary font-headline-sm text-[12px] font-bold hover:bg-secondary-fixed transition-colors flex items-center gap-1" href="https://zoom.us" target="_blank">
<span class="material-symbols-outlined text-[15px]">login</span>
<span>Masuk Sesi</span>
</a>
<button class="p-1.5 rounded-lg hover:bg-surface-container text-on-surface-variant transition-colors" onclick="copyLinkZoom('https://zoom.us/j/ongoing-session-room')" title="Salin Tautan">
<span class="material-symbols-outlined text-[17px]">content_copy</span>
</button>
</div>
</td>
</tr>
<!-- Row 6 -->
<tr class="hover:bg-surface-container-low/50 transition-colors group" data-batch="web-dev" data-search="Sesi 6 Mini Project Interactive Quiz Web Dev" data-status="scheduled">
<td class="py-4 px-6">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-lg bg-primary/10 text-primary font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                    #6
                  </div>
<div class="flex flex-col min-w-0">
<span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">Mini Project: Interactive Quiz App Deployment</span>
<span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5">Modul 04: Project Showcase</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col gap-1 items-start">
<span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-semibold">Web Dev B-3</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">IT &amp; Coding</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-semibold text-[13px]">Sabtu, 01 Mar 2025</span>
<span class="font-body-sm text-on-surface-variant text-[12px]">10:00 - 11:30 WIB (90 Menit)</span>
</div>
</td>
<td class="py-4 px-4">
<div class="flex items-center gap-2.5">
<div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center text-[11px] font-bold">BS</div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-medium text-[13px] leading-none">Budi Santoso, M.Kom</span>
<span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Reviewer Project</span>
</div>
</div>
</td>
<td class="py-4 px-4">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold">
<span class="material-symbols-outlined text-[15px]">check_circle</span>
<span>Siap (993-2194-0199)</span>
</div>
</td>
<td class="py-4 px-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface font-label-sm text-[12px] font-medium">
                  Dijadwalkan
                </span>
</td>
<td class="py-4 px-6 text-right">
<div class="inline-flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="copyLinkZoom('https://zoom.us/j/99321940199')" title="Salin Tautan Zoom">
<span class="material-symbols-outlined text-[18px]">content_copy</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" onclick="openModalEditSesi('Sesi 6: Mini Project Showcase', 'Web Development B-3')" title="Edit Jadwal">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors" onclick="triggerUpdateStatus(this)" title="Ganti Status">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Empty State inside Table if filtered to zero -->
<div class="hidden p-12 text-center flex flex-col items-center justify-center gap-3" id="tableEmptyState">
<div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-outline-variant">
<span class="material-symbols-outlined text-[36px]">event_busy</span>
</div>
<div class="max-w-md">
<h4 class="font-headline-sm text-on-surface font-bold text-[18px]">Tidak Ada Sesi yang Cocok</h4>
<p class="font-body-sm text-on-surface-variant text-[13px] mt-1">
            Tidak ditemukan jadwal pembelajaran yang sesuai kriteria filter atau kata kunci pencarian Anda.
          </p>
</div>
<button class="mt-2 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-[13px] hover:bg-jk-blue transition-colors" onclick="resetAllFilters()">
          Reset Filter &amp; Tampilkan Semua
        </button>
</div>
<!-- Table Footer / Pagination -->
<div class="px-6 py-4 bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-4 font-body-sm text-on-surface-variant text-[13px]">
<div class="flex items-center gap-4">
<span>Menampilkan <strong class="text-on-surface font-semibold" id="countDisplay">1–5</strong> dari <strong class="text-on-surface font-semibold">24</strong> sesi</span>
<div class="flex items-center gap-1.5">
<span class="text-[12px]">Baris:</span>
<select class="bg-surface-container-lowest border-0 rounded-lg px-2 py-1 text-[12px] font-label-sm text-on-surface focus:outline-none">
<option>10</option>
<option>25</option>
<option>50</option>
</select>
</div>
</div>
<!-- Navigation Buttons -->
<div class="flex items-center gap-1">
<button class="p-1.5 rounded-lg hover:bg-surface-container text-outline-variant hover:text-on-surface transition-colors disabled:opacity-40" disabled="">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary text-on-primary font-label-md font-bold text-[12px] flex items-center justify-center">1</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface font-label-md text-[12px] flex items-center justify-center transition-colors">2</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface font-label-md text-[12px] flex items-center justify-center transition-colors">3</button>
<span class="px-1 text-on-surface-variant">...</span>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface font-label-md text-[12px] flex items-center justify-center transition-colors">5</button>
<button class="p-1.5 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
<!-- Content Container 2: CALENDAR VIEW (Interactive Month Grid) -->
<div class="hidden flex flex-col gap-4" id="calendarViewContainer">
<div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm flex flex-col gap-6">
<!-- Calendar Header & Controls -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-surface-container-high">
<div class="flex items-center gap-4">
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-primary font-bold" id="calMonthTitle">Februari 2025</h2>
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-jk-navy font-label-sm text-[11px] font-bold">Minggu ke-4</span>
</div>
<div class="flex items-center gap-1">
<button class="w-9 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-center text-on-surface transition-colors" onclick="navigateMonth(-1)" title="Bulan Sebelumnya">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-center text-on-surface transition-colors" onclick="navigateMonth(1)" title="Bulan Berikutnya">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
<button class="px-3 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container font-label-md text-[12px] text-jk-navy font-semibold transition-colors" onclick="goToToday()">
              Hari Ini
            </button>
</div>
</div>
<!-- Legend Chips -->
<div class="flex flex-wrap items-center gap-3 font-label-sm text-[12px]">
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="text-on-surface-variant">Web Development</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-tertiary"></span>
<span class="text-on-surface-variant">Matematika</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-secondary"></span>
<span class="text-on-surface-variant">Robotik &amp; IoT</span>
</div>
</div>
</div>
<!-- Days of Week Header Grid -->
<div class="grid grid-cols-7 gap-2 text-center font-label-md text-jk-navy font-bold text-[12px] uppercase tracking-wider py-1">
<div>Sen</div>
<div>Sel</div>
<div>Rab</div>
<div>Kam</div>
<div>Jum</div>
<div class="text-error">Sab</div>
<div class="text-error">Min</div>
</div>
<!-- Calendar Days Grid (Sample focused on mid-late Feb 2025) -->
<div class="grid grid-cols-7 gap-2 auto-rows-fr">
<!-- Sun (previous month overflow) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">26</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">27</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">28</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">29</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">30</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/40 opacity-40 flex flex-col justify-between">
<span class="font-headline-sm text-[13px] font-bold text-outline">31</span>
</div>
<!-- 01 Feb -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">1</span>
</div>
<!-- Row 2 (02 - 08 Feb) omitted for brevity or kept condensed -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">2</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">3</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">4</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">5</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">6</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">7</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">8</span>
</div>
<!-- Row 3 (09 - 15 Feb) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">9</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">10</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">11</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">12</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">13</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">14</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">15</span>
</div>
<!-- Row 4 (16 - 22 Feb) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">16</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">17</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">18</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">19</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">20</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">21</span>
</div>
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">22</span>
</div>
<!-- Row 5 (Active Week: 23 - 28 Feb) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">23</span>
</div>
<!-- 24 Feb (Scratch Finished) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low flex flex-col gap-1 hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">24</span>
<span class="material-symbols-outlined text-[14px] text-jk-green">check_circle</span>
</div>
<div class="p-1.5 rounded-lg bg-surface-container-highest text-[10px] font-label-md text-on-surface truncate cursor-pointer hover:shadow-sm" onclick="showCalDetail('Sesi 1: Kickoff Scratch', '16:00 WIB', 'Nurul Aini', 'Selesai')">
<span class="font-bold text-tertiary block truncate">16:00 Scratch #1</span>
<span class="text-on-surface-variant truncate block">Selesai • Cloud Rec</span>
</div>
</div>
<!-- 25 Feb -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">25</span>
</div>
<!-- 26 Feb (TODAY HIGHLIGHT) -->
<div class="min-h-[110px] p-2 rounded-xl bg-primary/10 flex flex-col gap-1 ring-2 ring-primary shadow-sm relative">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-[13px] font-bold text-primary">26</span>
<span class="px-1.5 py-0.2 rounded bg-jk-lime text-primary font-headline-sm text-[9px] font-extrabold uppercase">Hari Ini</span>
</div>
<!-- Event 1 Today -->
<div class="p-1.5 rounded-lg bg-primary text-on-primary text-[10px] font-label-md truncate cursor-pointer hover:opacity-95 shadow-xs" onclick="showCalDetail('Sesi 5: Responsive Web Layout', '16:00 - 17:30 WIB', 'Budi Santoso, M.Kom', 'Zoom Siap: ID 882-1920-4410')">
<span class="font-bold text-jk-lime block truncate">16:00 Web Dev #5</span>
<span class="opacity-90 truncate block">Budi Santoso • Siap</span>
</div>
<!-- Event 2 Today -->
<div class="p-1.5 rounded-lg bg-tertiary-container text-on-tertiary-container text-[10px] font-label-md truncate cursor-pointer hover:opacity-95 shadow-xs" onclick="showCalDetail('Sesi 3: Persamaan Linear Dua Variabel', '19:30 - 21:00 WIB', 'Ratna Sari, M.Pd', 'Zoom Siap: ID 712-4029-9182')">
<span class="font-bold block truncate">19:30 Math B-1 #3</span>
<span class="opacity-90 truncate block">Ratna Sari • Siap</span>
</div>
</div>
<!-- 27 Feb (Robotik Warning) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low flex flex-col gap-1 hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">27</span>
<span class="w-2 h-2 rounded-full bg-error" title="Perlu Zoom Link"></span>
</div>
<div class="p-1.5 rounded-lg bg-secondary-container text-on-secondary-container text-[10px] font-label-md truncate cursor-pointer hover:shadow-sm" onclick="showCalDetail('Sesi 4: Sensor Ultrasonik Robotik', '15:30 - 17:00 WIB', 'Hendra Wijaya, S.T', 'PERHATIAN: Link Zoom Belum Dibuat!')">
<span class="font-bold block truncate">15:30 Robotik #4</span>
<span class="text-error font-semibold truncate block">! Perlu Link</span>
</div>
</div>
<!-- 28 Feb -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low/60 flex flex-col justify-between hover:bg-surface-container transition-all">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">28</span>
</div>
<!-- 01 Mar (Sabtu) -->
<div class="min-h-[110px] p-2 rounded-xl bg-surface-container-low flex flex-col gap-1 hover:bg-surface-container transition-all">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-[13px] font-bold text-on-surface">1 Mar</span>
</div>
<div class="p-1.5 rounded-lg bg-primary/10 text-primary text-[10px] font-label-md truncate cursor-pointer hover:shadow-sm" onclick="showCalDetail('Sesi 6: Mini Project Interactive Quiz', '10:00 - 11:30 WIB', 'Budi Santoso, M.Kom', 'Zoom Siap: ID 993-2194-0199')">
<span class="font-bold block truncate">10:00 Web Dev #6</span>
<span class="text-on-surface-variant truncate block">Showcase Akhir</span>
</div>
</div>
</div>
</div>
</div>
<!-- Modal Popover Detail Kalender (Interaktif) -->
<div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4" id="modalCalDetail">
<div class="w-full max-w-md rounded-2xl bg-surface-container-lowest p-6 shadow-xl flex flex-col gap-4 transform transition-all">
<div class="flex items-center justify-between">
<span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold">Detail Pertemuan Kalender</span>
<button class="w-8 h-8 rounded-full hover:bg-surface-container flex items-center justify-center text-on-surface-variant" onclick="closeCalDetail()">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div>
<h3 class="font-headline-sm text-primary font-bold text-[18px]" id="calModalTitle">Judul Sesi</h3>
<p class="font-label-md text-jk-navy font-semibold text-[13px] mt-1" id="calModalTime">16:00 - 17:30 WIB</p>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-2 font-body-sm text-[13px]">
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Guru / Tutor:</span>
<span class="font-semibold text-on-surface" id="calModalTeacher">Budi Santoso, M.Kom</span>
</div>
<div class="flex items-center justify-between">
<span class="text-on-surface-variant">Status Zoom:</span>
<span class="font-semibold text-jk-green" id="calModalStatus">Sudah Siap</span>
</div>
</div>
<div class="flex items-center justify-end gap-2 pt-2">
<button class="px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high font-label-md text-[13px] text-on-surface transition-colors" onclick="closeCalDetail()">
          Tutup
        </button>
<button class="px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-[13px] hover:bg-jk-blue transition-colors flex items-center gap-1.5" onclick="copyLinkZoom('https://zoom.us/sample-link'); closeCalDetail();">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
<span>Salin Tautan</span>
</button>
</div>
</div>
</div>
<!-- Modal Tambah / Edit Sesi -->
<div class="fixed inset-0 bg-on-background/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4" id="modalFormSesi">
<div class="w-full max-w-lg rounded-2xl bg-surface-container-lowest p-6 shadow-xl flex flex-col gap-5 transform transition-all">
<div class="flex items-center justify-between pb-3 border-b border-surface-container-high">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-jk-lime-20 text-jk-navy flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">calendar_add_on</span>
</div>
<h3 class="font-title-md text-primary font-bold text-[17px]" id="formModalHeading">Tambah Sesi Pembelajaran Baru</h3>
</div>
<button class="w-8 h-8 rounded-full hover:bg-surface-container flex items-center justify-center text-on-surface-variant" onclick="closeModalFormSesi()">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div class="flex flex-col gap-3.5">
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Pilih Batch &amp; Program *</label>
<select class="w-full h-11 px-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20">
<option>Web Development Dasar - Batch 3</option>
<option>Matematika &amp; Numerasi - Batch 1</option>
<option>Robotik &amp; IoT Terapan - Batch 2</option>
<option>Scratch Coding Junior - Batch 1</option>
</select>
</div>
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Judul Sesi / Topik Pertemuan *</label>
<input class="w-full h-11 px-3.5 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" id="inputJudulSesi" placeholder="Contoh: Sesi 7: Integrasi REST API &amp; Fetch" type="text"/>
</div>
<div class="grid grid-cols-2 gap-3">
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Tanggal *</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" type="date" value="2025-02-28"/>
</div>
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Waktu Mulai (WIB) *</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20" type="time" value="16:00"/>
</div>
</div>
<div class="grid grid-cols-2 gap-3">
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Durasi (Menit)</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none" type="number" value="90"/>
</div>
<div>
<label class="font-label-sm text-jk-navy font-semibold block mb-1">Guru Pengampu *</label>
<select class="w-full h-11 px-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none">
<option>Budi Santoso, M.Kom</option>
<option>Ratna Sari, M.Pd</option>
<option>Hendra Wijaya, S.T</option>
<option>Nurul Aini, S.Kom</option>
</select>
</div>
</div>
<div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-semibold text-[13px]">Generate Zoom Meeting Otomatis</span>
<span class="font-body-sm text-on-surface-variant text-[11px]">Integrasi API Zoom Kitajago Enterprise</span>
</div>
<input checked="" class="w-5 h-5 accent-jk-blue cursor-pointer" type="checkbox"/>
</div>
</div>
<div class="flex items-center justify-end gap-2.5 pt-3 border-t border-surface-container-high">
<button class="px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container font-label-md text-[13px] text-on-surface transition-colors" onclick="closeModalFormSesi()">
          Batal
        </button>
<button class="px-5 py-2.5 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-[13px] font-bold transition-all shadow-sm" onclick="saveSesi()">
          Simpan Jadwal Sesi
        </button>
</div>
</div>
</div>
</div>
<script>
  // Tab Switcher between List View and Calendar View
  function switchView(viewType) {
    const listContainer = document.getElementById('listViewContainer');
    const calContainer = document.getElementById('calendarViewContainer');
    const btnList = document.getElementById('btnListView');
    const btnCal = document.getElementById('btnCalendarView');

    if (viewType === 'list') {
      listContainer.classList.remove('hidden');
      calContainer.classList.add('hidden');
      btnList.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      btnList.classList.remove('text-on-surface-variant');
      btnCal.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      btnCal.classList.add('text-on-surface-variant');
    } else {
      listContainer.classList.add('hidden');
      calContainer.classList.remove('hidden');
      btnCal.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      btnCal.classList.remove('text-on-surface-variant');
      btnList.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
      btnList.classList.add('text-on-surface-variant');
    }
  }

  // Toast Notifier
  function showToast(message, isSuccess = true) {
    const toast = document.getElementById('toastNotification');
    const toastMsg = document.getElementById('toastMessage');
    const toastIcon = document.getElementById('toastIcon');

    toastMsg.innerText = message;
    if (isSuccess) {
      toastIcon.innerText = 'check_circle';
      toastIcon.className = 'material-symbols-outlined text-[20px] text-jk-lime';
    } else {
      toastIcon.innerText = 'info';
      toastIcon.className = 'material-symbols-outlined text-[20px] text-tertiary-fixed-dim';
    }

    toast.classList.remove('translate-y-24', 'opacity-0');
    toast.classList.add('translate-y-0', 'opacity-100');

    setTimeout(() => {
      toast.classList.add('translate-y-24', 'opacity-0');
      toast.classList.remove('translate-y-0', 'opacity-100');
    }, 3200);
  }

  // Copy Link Zoom
  function copyLinkZoom(url) {
    navigator.clipboard?.writeText(url).then(() => {
      showToast('Tautan webinar Zoom berhasil disalin!');
    }).catch(() => {
      showToast('Tautan berhasil disalin: ' + url);
    });
  }

  // Generate Zoom Link On the Fly
  function generateZoomLink(buttonElement) {
    const parent = buttonElement.parentElement;
    parent.innerHTML = `
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold animate-pulse">
        <span class="material-symbols-outlined text-[15px]">check_circle</span>
        <span>Siap (819-2041-0082)</span>
      </span>
    `;
    showToast('Link Zoom otomatis di-generate & di-binding ke sesi');
  }

  // Calendar Detail Modal
  function showCalDetail(title, time, teacher, status) {
    document.getElementById('calModalTitle').innerText = title;
    document.getElementById('calModalTime').innerText = time;
    document.getElementById('calModalTeacher').innerText = teacher;
    document.getElementById('calModalStatus').innerText = status;
    document.getElementById('modalCalDetail').classList.remove('hidden');
  }

  function closeCalDetail() {
    document.getElementById('modalCalDetail').classList.add('hidden');
  }

  // Form Modal Tambah / Edit
  function openModalTambahSesi() {
    document.getElementById('formModalHeading').innerText = 'Tambah Sesi Pembelajaran Baru';
    document.getElementById('inputJudulSesi').value = '';
    document.getElementById('modalFormSesi').classList.remove('hidden');
  }

  function openModalEditSesi(judul, batch) {
    document.getElementById('formModalHeading').innerText = 'Edit Jadwal & Detail Sesi';
    document.getElementById('inputJudulSesi').value = judul;
    document.getElementById('modalFormSesi').classList.remove('hidden');
  }

  function closeModalFormSesi() {
    document.getElementById('modalFormSesi').classList.add('hidden');
  }

  function saveSesi() {
    closeModalFormSesi();
    showToast('Jadwal sesi berhasil disimpan dan diperbarui');
  }

  // Status Change Mock
  function triggerUpdateStatus(btn) {
    showToast('Status sesi diperbarui ke tahap berikutnya');
  }

  // Synchronize Calendar Trigger
  function triggerSyncCalendar() {
    showToast('Kalender berhasil disinkronkan dengan Google Calendar & Zoom');
  }

  // Filter Table Logic
  function applyFilters() {
    const batchVal = document.getElementById('filterBatch').value;
    const statusVal = document.getElementById('filterStatus').value;
    const searchVal = document.getElementById('searchInput').value.toLowerCase().trim();

    const rows = document.querySelectorAll('#sessionTableBody tr');
    let visibleCount = 0;

    rows.forEach(row => {
      const rowBatch = row.getAttribute('data-batch');
      const rowStatus = row.getAttribute('data-status');
      const rowSearch = (row.getAttribute('data-search') || '').toLowerCase();

      const matchBatch = (batchVal === 'all' || rowBatch === batchVal);
      const matchStatus = (statusVal === 'all' || rowStatus === statusVal);
      const matchSearch = (searchVal === '' || rowSearch.includes(searchVal));

      if (matchBatch && matchStatus && matchSearch) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    const emptyBox = document.getElementById('tableEmptyState');
    const countDisplay = document.getElementById('countDisplay');

    if (visibleCount === 0) {
      emptyBox.classList.remove('hidden');
      countDisplay.innerText = '0';
    } else {
      emptyBox.classList.add('hidden');
      countDisplay.innerText = '1–' + visibleCount;
    }
  }

  function resetAllFilters() {
    document.getElementById('filterBatch').value = 'all';
    document.getElementById('filterStatus').value = 'all';
    document.getElementById('searchInput').value = '';
    applyFilters();
  }

  // Simulation of Empty State
  let emptyStateActive = false;
  function toggleEmptyStateSim() {
    emptyStateActive = !emptyStateActive;
    if (emptyStateActive) {
      document.getElementById('searchInput').value = 'xyz123NotFoundQuery';
    } else {
      document.getElementById('searchInput').value = '';
    }
    applyFilters();
  }

  // Simple calendar month navigation
  let currentMonthIndex = 1; // 0=Jan, 1=Feb, 2=Mar
  const months = ['Januari 2025', 'Februari 2025', 'Maret 2025'];
  function navigateMonth(direction) {
    currentMonthIndex = Math.max(0, Math.min(2, currentMonthIndex + direction));
    document.getElementById('calMonthTitle').innerText = months[currentMonthIndex];
    showToast('Menampilkan kalender ' + months[currentMonthIndex], false);
  }

  function goToToday() {
    currentMonthIndex = 1;
    document.getElementById('calMonthTitle').innerText = months[1];
    showToast('Kembali ke hari ini (26 Februari 2025)', false);
  }
</script>
</div>
