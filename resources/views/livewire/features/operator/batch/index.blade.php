<div>
<div class="flex flex-col w-full">
<!-- Top Operational Banner & Stats Bar -->
<div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">
<!-- Page Title & Operational Context -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pt-2">
<div class="flex flex-col gap-1.5 max-w-2xl">
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm font-semibold tracking-wide uppercase text-[11px]">
            Tugas Aktif Operasional
          </span>
<span class="text-on-surface-variant font-label-sm text-[12px] flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Sinkronisasi Real-Time
          </span>
</div>
<h1 class="font-headline-lg text-jk-blue tracking-tight">Batch Ditugaskan</h1>
<p class="font-body-md text-jk-navy text-[15px] leading-relaxed">
          Kelola dan pantau seluruh batch pembelajaran aktif yang ditugaskan kepada Anda. Pastikan tautan webinar dan kelayakan materi siap tepat waktu.
        </p>
</div>
<!-- Quick Action Controls -->
<div class="flex items-center gap-3 self-start md:self-auto">
<button class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md transition-all shadow-sm" id="btn-toggle-empty" onclick="toggleEmptyStateSimulation()">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Simulasi Empty State</span>
</button>
<button class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-medium transition-all shadow-sm" onclick="refreshData()">
<span class="material-symbols-outlined text-[18px]">sync</span>
<span>Sinkronkan Batch</span>
</button>
</div>
</div>
<!-- Quick Stats Summary Cards -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-3.5">
<!-- Stat 1: Total -->
<div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
<div class="flex items-center justify-between">
<span class="font-label-sm text-on-surface-variant">Total Ditugaskan</span>
<span class="w-8 h-8 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">layers</span>
</span>
</div>
<div class="mt-3 flex items-baseline gap-1.5">
<span class="font-headline-md text-jk-blue leading-none">4</span>
<span class="font-label-sm text-jk-navy">Batch</span>
</div>
</div>
<!-- Stat 2: Berjalan -->
<div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
<div class="flex items-center justify-between">
<span class="font-label-sm text-on-surface-variant">Berjalan Aktif</span>
<span class="w-8 h-8 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">play_circle</span>
</span>
</div>
<div class="mt-3 flex items-baseline gap-1.5">
<span class="font-headline-md text-secondary leading-none">2</span>
<span class="font-label-sm text-jk-navy">Kelas Berlangsung</span>
</div>
</div>
<!-- Stat 3: Akan Datang -->
<div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
<div class="flex items-center justify-between">
<span class="font-label-sm text-on-surface-variant">Akan Datang</span>
<span class="w-8 h-8 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">event_upcoming</span>
</span>
</div>
<div class="mt-3 flex items-baseline gap-1.5">
<span class="font-headline-md text-jk-blue leading-none">1</span>
<span class="font-label-sm text-jk-navy">Mendatang</span>
</div>
</div>
<!-- Stat 4: Selesai -->
<div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
<div class="flex items-center justify-between">
<span class="font-label-sm text-on-surface-variant">Selesai / Terarsip</span>
<span class="w-8 h-8 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">task_alt</span>
</span>
</div>
<div class="mt-3 flex items-baseline gap-1.5">
<span class="font-headline-md text-on-surface-variant leading-none">1</span>
<span class="font-label-sm text-jk-navy">Batch Sukses</span>
</div>
</div>
<!-- Stat 5: Perhatian Khusus (Alert) -->
<div class="col-span-2 md:col-span-1 p-4 rounded-2xl bg-error-container/30 shadow-sm flex flex-col justify-between relative overflow-hidden">
<div class="absolute right-0 top-0 w-16 h-16 bg-error/5 rounded-bl-full pointer-events-none"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-error font-semibold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-error animate-ping"></span>
            Perhatian Khusus
          </span>
<span class="w-8 h-8 rounded-xl bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">warning</span>
</span>
</div>
<div class="mt-3 flex items-baseline gap-1.5">
<span class="font-headline-md text-error leading-none">2</span>
<span class="font-label-sm text-error">Batch Butuh Aksi</span>
</div>
</div>
</div>
<!-- Filter & Search Toolbar -->
<div class="p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
<!-- Filter Tabs -->
<div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0" id="filter-tabs-container">
<button class="filter-tab px-4 py-2 rounded-xl bg-jk-blue text-jk-white font-label-md font-semibold text-[13px] flex items-center gap-2 transition-all shadow-sm" onclick="setFilter('semua', this)">
<span>Semua</span>
<span class="px-2 py-0.2 rounded-full bg-jk-lime text-jk-blue font-bold text-[11px]" id="count-semua">4</span>
</button>
<button class="filter-tab px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] flex items-center gap-2 transition-all" onclick="setFilter('berjalan', this)">
<span>Berjalan</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-bold text-[11px]" id="count-berjalan">2</span>
</button>
<button class="filter-tab px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] flex items-center gap-2 transition-all" onclick="setFilter('akan-datang', this)">
<span>Akan Datang</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-bold text-[11px]" id="count-upcoming">1</span>
</button>
<button class="filter-tab px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] flex items-center gap-2 transition-all" onclick="setFilter('selesai', this)">
<span>Selesai</span>
<span class="px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-bold text-[11px]" id="count-selesai">1</span>
</button>
</div>
<!-- Search Input Container -->
<div class="relative flex items-center flex-1 max-w-md">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-14 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all text-[13px]" id="search-input" oninput="handleSearch(this.value)" placeholder="Cari nama course, batch, atau nama guru pengampu..." type="text"/>
<div class="absolute right-3 px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-[10px] select-none font-mono">
          ⌘K
        </div>
</div>
</div>
<!-- Active Filter Feedback Chip (Appears if searched/filtered) -->
<div class="hidden items-center justify-between px-4 py-2.5 rounded-xl bg-surface-container-low text-on-surface-variant font-label-sm text-[13px]" id="filter-feedback">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-blue">filter_list</span>
<span>Menampilkan hasil penyaringan untuk: <strong class="text-on-surface font-semibold" id="filter-query-text">Semua</strong></span>
</div>
<button class="text-jk-blue hover:underline font-semibold text-[12px] flex items-center gap-1" onclick="resetFilters()">
<span>Reset Filter</span>
<span class="material-symbols-outlined text-[14px]">close</span>
</button>
</div>
<!-- MAIN GRID OF BATCH CARDS (12-column Bento/Modular Card layout) -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch" id="batch-grid">
<!-- CARD 1: Web Development Dasar (Berjalan, with Critical Alerts) -->
<div class="batch-card flex flex-col justify-between bg-surface-container-lowest rounded-[20px] p-6 shadow-sm hover:shadow-[0_12px_32px_rgba(3,53,154,0.08)] transition-all relative group" data-category="berjalan" data-title="Web Development Dasar Batch 3 Reguler Sore Budi Santoso">
<div class="flex flex-col gap-4">
<!-- Card Header: Badges -->
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px] tracking-wide">
              Web Development
            </span>
<div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px]">
<span class="w-2 h-2 rounded-full bg-secondary-container animate-pulse"></span>
<span>Berjalan</span>
</div>
</div>
<!-- Title & Batch Code -->
<div>
<h3 class="font-headline-sm text-jk-blue group-hover:text-primary transition-colors text-[20px] leading-tight">
              Web Development Dasar
            </h3>
<p class="font-title-md text-jk-navy text-[14px] font-semibold mt-1">
              Batch 3 — Reguler Sore
            </p>
</div>
<!-- Metadata: Period & Capacity -->
<div class="flex flex-col gap-2 pt-1 font-body-sm text-[13px] text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">calendar_today</span>
<span>10 Feb 2025 – 15 Mar 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">group</span>
<span class="font-medium text-on-surface">48 Siswa Terdaftar</span>
<span class="text-[11px] text-on-surface-variant/70">(Kapasitas 50)</span>
</div>
</div>
<!-- Teacher Profile Cardlet -->
<div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-jk-blue text-jk-white flex items-center justify-center font-headline-sm text-[13px] font-bold">
                BS
              </div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-semibold text-[13px] leading-tight">Budi Santoso, M.Kom</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Guru Pengampu Utama</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[10px] text-on-surface-variant uppercase font-mono">
              Lead Mentor
            </span>
</div>
<!-- Session Progress Bar -->
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between text-[12px] font-label-sm">
<span class="text-jk-navy font-semibold">Progres Sesi</span>
<span class="text-jk-blue font-bold">5 dari 8 Sesi (62.5%)</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-gradient-to-r from-jk-blue to-jk-lime rounded-full transition-all" style="width: 62.5%"></div>
</div>
</div>
<!-- Critical Operational Alerts Container -->
<div class="flex flex-col gap-2 pt-2">
<span class="font-label-sm text-[11px] font-semibold uppercase tracking-wider text-error flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">notifications_active</span> Perlu Tindakan Operator
            </span>
<div class="p-2.5 rounded-xl bg-error-container/40 text-error flex items-center gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-error flex-shrink-0">videocam_off</span>
<span class="leading-tight"><strong>2 sesi</strong> belum ada link Zoom webinar</span>
</div>
<div class="p-2.5 rounded-xl bg-amber-50 text-amber-800 flex items-center gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-amber-600 flex-shrink-0">pending_actions</span>
<span class="leading-tight"><strong>3 materi modul</strong> menunggu review operator</span>
</div>
</div>
</div>
<!-- Card Footer Actions -->
<div class="flex items-center gap-2.5 pt-5 mt-4">
<a class="flex-1 h-12 rounded-xl bg-jk-blue hover:bg-jk-navy text-jk-white flex items-center justify-center font-label-md font-semibold text-[14px] transition-all shadow-sm" href="#">
<span>Lihat Batch</span>
</a>
<button class="h-12 px-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue flex items-center justify-center font-label-md transition-all" title="Kelola Link Zoom Langsung">
<span class="material-symbols-outlined text-[20px]">link</span>
</button>
</div>
</div>
<!-- CARD 2: Matematika & Numerasi (Berjalan, Healthy State) -->
<div class="batch-card flex flex-col justify-between bg-surface-container-lowest rounded-[20px] p-6 shadow-sm hover:shadow-[0_12px_32px_rgba(3,53,154,0.08)] transition-all relative group" data-category="berjalan" data-title="Matematika &amp; Numerasi Batch 1 Weekend Intensif Ratna Sari">
<div class="flex flex-col gap-4">
<!-- Card Header: Badges -->
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px] tracking-wide">
              Matematika &amp; Numerasi
            </span>
<div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px]">
<span class="w-2 h-2 rounded-full bg-secondary-container animate-pulse"></span>
<span>Berjalan</span>
</div>
</div>
<!-- Title & Batch Code -->
<div>
<h3 class="font-headline-sm text-jk-blue group-hover:text-primary transition-colors text-[20px] leading-tight">
              Matematika &amp; Numerasi
            </h3>
<p class="font-title-md text-jk-navy text-[14px] font-semibold mt-1">
              Batch 1 — Weekend Intensif
            </p>
</div>
<!-- Metadata: Period & Capacity -->
<div class="flex flex-col gap-2 pt-1 font-body-sm text-[13px] text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">calendar_today</span>
<span>15 Feb 2025 – 10 Apr 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">group</span>
<span class="font-medium text-on-surface">50 Siswa Terdaftar</span>
<span class="text-[11px] text-jk-green font-semibold">(Penuh 100%)</span>
</div>
</div>
<!-- Teacher Profile Cardlet -->
<div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-jk-navy text-jk-white flex items-center justify-center font-headline-sm text-[13px] font-bold">
                RS
              </div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-semibold text-[13px] leading-tight">Ratna Sari, M.Pd</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Pengampu Utama</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[10px] text-on-surface-variant uppercase font-mono">
              Senior Ed
            </span>
</div>
<!-- Session Progress Bar -->
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between text-[12px] font-label-sm">
<span class="text-jk-navy font-semibold">Progres Sesi</span>
<span class="text-jk-blue font-bold">2 dari 16 Sesi (12.5%)</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-gradient-to-r from-jk-blue to-jk-lime rounded-full transition-all" style="width: 12.5%"></div>
</div>
</div>
<!-- Healthy Status Container -->
<div class="flex flex-col gap-2 pt-2">
<span class="font-label-sm text-[11px] font-semibold uppercase tracking-wider text-jk-green flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Kesiapan Operasional
            </span>
<div class="p-3 rounded-xl bg-secondary-container/15 text-secondary flex items-start gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-secondary flex-shrink-0 mt-0.5">verified</span>
<span class="leading-snug">Link Zoom webinar dan materi untuk 2 sesi mendatang telah diverifikasi &amp; aktif.</span>
</div>
</div>
</div>
<!-- Card Footer Actions -->
<div class="flex items-center gap-2.5 pt-5 mt-4">
<a class="w-full h-12 rounded-xl bg-jk-blue hover:bg-jk-navy text-jk-white flex items-center justify-center font-label-md font-semibold text-[14px] transition-all shadow-sm" href="#">
<span>Lihat Batch</span>
</a>
</div>
</div>
<!-- CARD 3: Robotik & IoT Starter (Akan Datang) -->
<div class="batch-card flex flex-col justify-between bg-surface-container-lowest rounded-[20px] p-6 shadow-sm hover:shadow-[0_12px_32px_rgba(3,53,154,0.08)] transition-all relative group" data-category="akan-datang" data-title="Robotik &amp; IoT Starter Batch 2 Kelas Akhir Pekan Hendra Wijaya">
<div class="flex flex-col gap-4">
<!-- Card Header: Badges -->
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px] tracking-wide">
              Robotik &amp; IoT
            </span>
<div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[11px]">
<span class="material-symbols-outlined text-[14px]">upcoming</span>
<span>Akan Datang</span>
</div>
</div>
<!-- Title & Batch Code -->
<div>
<h3 class="font-headline-sm text-jk-blue group-hover:text-primary transition-colors text-[20px] leading-tight">
              Robotik &amp; IoT Starter
            </h3>
<p class="font-title-md text-jk-navy text-[14px] font-semibold mt-1">
              Batch 2 — Kelas Akhir Pekan
            </p>
</div>
<!-- Metadata: Period & Capacity -->
<div class="flex flex-col gap-2 pt-1 font-body-sm text-[13px] text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">calendar_today</span>
<span>10 Mar 2025 – 25 Apr 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">group</span>
<span class="font-medium text-on-surface">36 Siswa Terdaftar</span>
<span class="text-[11px] text-on-surface-variant/70">(Kuota 40)</span>
</div>
</div>
<!-- Teacher Profile Cardlet -->
<div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-jk-blue text-jk-white flex items-center justify-center font-headline-sm text-[13px] font-bold">
                HW
              </div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-semibold text-[13px] leading-tight">Hendra Wijaya, S.T</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Pengampu Kurikulum IoT</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[10px] text-on-surface-variant uppercase font-mono">
              Hardware
            </span>
</div>
<!-- Session Progress Bar -->
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between text-[12px] font-label-sm">
<span class="text-jk-navy font-semibold">Progres Sesi</span>
<span class="text-on-surface-variant font-bold">0 dari 8 Sesi (0%)</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-surface-container rounded-full" style="width: 0%"></div>
</div>
</div>
<!-- Pre-flight Chips Container -->
<div class="flex flex-col gap-2 pt-2">
<span class="font-label-sm text-[11px] font-semibold uppercase tracking-wider text-jk-navy flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">hourglass_empty</span> Persiapan Kickoff
            </span>
<div class="p-2.5 rounded-xl bg-error-container/40 text-error flex items-center gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-error flex-shrink-0">videocam_off</span>
<span class="leading-tight"><strong>1 sesi perdana</strong> belum ada link Zoom</span>
</div>
<div class="p-2.5 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-jk-blue flex-shrink-0">timer</span>
<span class="leading-tight font-medium">Mulai dalam 12 hari lagi (10 Maret)</span>
</div>
</div>
</div>
<!-- Card Footer Actions -->
<div class="flex items-center gap-2.5 pt-5 mt-4">
<a class="flex-1 h-12 rounded-xl bg-jk-blue hover:bg-jk-navy text-jk-white flex items-center justify-center font-label-md font-semibold text-[14px] transition-all shadow-sm" href="#">
<span>Lihat Batch</span>
</a>
<button class="h-12 px-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue flex items-center justify-center font-label-md transition-all" title="Atur Link Zoom">
<span class="material-symbols-outlined text-[20px]">add_link</span>
</button>
</div>
</div>
<!-- CARD 4: Scratch & Logika Anak (Selesai / Terarsip) -->
<div class="batch-card flex flex-col justify-between bg-surface-container-lowest rounded-[20px] p-6 shadow-sm hover:shadow-[0_12px_32px_rgba(3,53,154,0.08)] transition-all relative group" data-category="selesai" data-title="Scratch &amp; Logika Anak Batch 1 Kelas Sore Siti Rahmawati">
<div class="flex flex-col gap-4">
<!-- Card Header: Badges -->
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[11px] tracking-wide">
              Scratch &amp; Logika
            </span>
<div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[11px]">
<span class="material-symbols-outlined text-[14px]">done_all</span>
<span>Selesai</span>
</div>
</div>
<!-- Title & Batch Code -->
<div>
<h3 class="font-headline-sm text-jk-navy group-hover:text-jk-blue transition-colors text-[20px] leading-tight">
              Scratch &amp; Logika Anak
            </h3>
<p class="font-title-md text-on-surface-variant text-[14px] font-semibold mt-1">
              Batch 1 — Kelas Sore
            </p>
</div>
<!-- Metadata: Period & Capacity -->
<div class="flex flex-col gap-2 pt-1 font-body-sm text-[13px] text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">calendar_today</span>
<span>05 Jan 2025 – 20 Feb 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">school</span>
<span class="font-medium text-on-surface">32 Siswa Lulus Bersertifikat</span>
</div>
</div>
<!-- Teacher Profile Cardlet -->
<div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-surface-variant text-jk-navy flex items-center justify-center font-headline-sm text-[13px] font-bold">
                SR
              </div>
<div class="flex flex-col">
<span class="font-label-md text-on-surface font-semibold text-[13px] leading-tight">Siti Rahmawati, S.Kom</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Pengampu Modul Anak</span>
</div>
</div>
<span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[10px] text-on-surface-variant uppercase font-mono">
              Arsip
            </span>
</div>
<!-- Session Progress Bar (100% Selesai) -->
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center justify-between text-[12px] font-label-sm">
<span class="text-on-surface-variant font-semibold">Progres Kelulusan</span>
<span class="text-jk-green font-bold">8 dari 8 Sesi (100% Selesai)</span>
</div>
<div class="w-full h-2.5 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 100%"></div>
</div>
</div>
<!-- Archive Notification Container -->
<div class="flex flex-col gap-2 pt-2">
<span class="font-label-sm text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">inventory_2</span> Dokumen Sesi
            </span>
<div class="p-3 rounded-xl bg-surface-container text-on-surface-variant flex items-center gap-2.5 text-[12px] font-label-sm">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant flex-shrink-0">folder_zip</span>
<span class="leading-tight">Seluruh rekaman cloud &amp; nilai akhir telah diarsip ke repositori Kitajago.</span>
</div>
</div>
</div>
<!-- Card Footer Actions -->
<div class="flex items-center gap-2.5 pt-5 mt-4">
<a class="w-full h-12 rounded-xl bg-surface-container-high hover:bg-surface-variant text-jk-navy flex items-center justify-center font-label-md font-semibold text-[14px] transition-all" href="#">
<span>Lihat Arsip Batch</span>
</a>
</div>
</div>
</div>
<!-- EMPTY STATE COMPONENT (Toggled dynamically or when no results found) -->
<div class="hidden flex-col items-center justify-center p-12 lg:p-16 rounded-[20px] bg-surface-container-lowest shadow-sm text-center" id="empty-state-view">
<div class="w-20 h-20 rounded-3xl bg-jk-blue-08 text-jk-blue flex items-center justify-center mb-5">
<span class="material-symbols-outlined text-[44px]">filter_alt_off</span>
</div>
<h3 class="font-headline-sm text-jk-blue text-[22px] tracking-tight">Tidak ada batch pada kategori ini</h3>
<p class="font-body-md text-jk-navy text-[15px] max-w-lg mt-2 leading-relaxed">
        Saat ini belum ada batch pembelajaran dengan status atau kriteria yang Anda cari. Anda dapat mereset pencarian atau memeriksa jadwal penugasan selanjutnya.
      </p>
<div class="flex items-center gap-3 mt-6">
<button class="px-6 py-3 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-semibold transition-all shadow-sm" onclick="resetFilters()">
          Tampilkan Semua Batch (4)
        </button>
<button class="px-5 py-3 rounded-xl bg-surface-container text-jk-navy font-label-md font-medium hover:bg-surface-container-high transition-all" onclick="toggleEmptyStateSimulation()">
          Tutup Mode Simulasi
        </button>
</div>
</div>
<!-- OPERATIONAL GUIDELINES & PROTOCOL CHECKLIST BANNER -->
<div class="mt-4 p-6 rounded-[20px] bg-surface-container-lowest shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-2xl bg-secondary-container/30 text-secondary flex items-center justify-center flex-shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[26px]">fact_check</span>
</div>
<div class="flex flex-col gap-1">
<h4 class="font-title-md text-jk-blue font-bold text-[16px]">Prosedur Standar Operator Kitajago (SOP)</h4>
<p class="font-body-sm text-jk-navy text-[13px] leading-relaxed max-w-2xl">
            Pastikan batch yang Anda kelola berjalan tanpa kendala teknis dengan mengikuti protokol standar berikut:
          </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-2 text-[12px] font-label-sm text-on-surface-variant">
<div class="flex items-start gap-2">
<span class="font-bold text-jk-blue">1.</span>
<span>Input tautan Zoom webinar minimal <strong>24 jam</strong> sebelum sesi dimulai.</span>
</div>
<div class="flex items-start gap-2">
<span class="font-bold text-jk-blue">2.</span>
<span>Lakukan kurasi kelayakan modul dan materi ajar dalam kurun waktu <strong>1x24 jam</strong>.</span>
</div>
<div class="flex items-start gap-2">
<span class="font-bold text-jk-blue">3.</span>
<span>Eskalasi ke tim kurikulum bila kuota Zoom mencapai batas maksimal 100 siswa.</span>
</div>
</div>
</div>
</div>
<a class="flex-shrink-0 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-md text-[13px] font-semibold flex items-center gap-1.5 transition-colors" href="#">
<span>Buku Panduan Ops</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
</div>
<script>
  let currentFilter = 'semua';
  let isSimulationActive = false;

  function setFilter(category, buttonEl) {
    if (isSimulationActive) {
      toggleEmptyStateSimulation();
    }
    
    currentFilter = category;
    
    // Style active tab
    const tabs = document.querySelectorAll('.filter-tab');
    tabs.forEach(tab => {
      tab.className = 'filter-tab px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] flex items-center gap-2 transition-all';
      const badge = tab.querySelector('span:last-child');
      if (badge) {
        badge.className = 'px-2 py-0.2 rounded-full bg-surface-container text-on-surface-variant font-bold text-[11px]';
      }
    });

    if (buttonEl) {
      buttonEl.className = 'filter-tab px-4 py-2 rounded-xl bg-jk-blue text-jk-white font-label-md font-semibold text-[13px] flex items-center gap-2 transition-all shadow-sm';
      const activeBadge = buttonEl.querySelector('span:last-child');
      if (activeBadge) {
        activeBadge.className = 'px-2 py-0.2 rounded-full bg-jk-lime text-jk-blue font-bold text-[11px]';
      }
    }

    applyFiltering();
  }

  function handleSearch(query) {
    if (isSimulationActive) {
      toggleEmptyStateSimulation();
    }
    applyFiltering();
  }

  function applyFiltering() {
    const searchVal = document.getElementById('search-input').value.toLowerCase().trim();
    const cards = document.querySelectorAll('.batch-card');
    const emptyView = document.getElementById('empty-state-view');
    const batchGrid = document.getElementById('batch-grid');
    const feedbackBanner = document.getElementById('filter-feedback');
    const queryText = document.getElementById('filter-query-text');

    let visibleCount = 0;

    cards.forEach(card => {
      const cardCategory = card.getAttribute('data-category');
      const cardTitle = card.getAttribute('data-title').toLowerCase();

      const matchesCategory = (currentFilter === 'semua') || (cardCategory === currentFilter);
      const matchesSearch = (searchVal === '') || (cardTitle.includes(searchVal));

      if (matchesCategory && matchesSearch) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Feedback banner logic
    if (currentFilter !== 'semua' || searchVal !== '') {
      feedbackBanner.classList.remove('hidden');
      feedbackBanner.classList.add('flex');
      let statusDesc = currentFilter === 'semua' ? '' : 'Status: ' + currentFilter;
      let searchDesc = searchVal ? 'Kata Kunci: "' + searchVal + '"' : '';
      queryText.textContent = [statusDesc, searchDesc].filter(Boolean).join(' • ');
    } else {
      feedbackBanner.classList.add('hidden');
      feedbackBanner.classList.remove('flex');
    }

    // Toggle Empty state view if count is 0
    if (visibleCount === 0) {
      batchGrid.classList.add('hidden');
      emptyView.classList.remove('hidden');
      emptyView.classList.add('flex');
    } else {
      batchGrid.classList.remove('hidden');
      emptyView.classList.add('hidden');
      emptyView.classList.remove('flex');
    }
  }

  function resetFilters() {
    document.getElementById('search-input').value = '';
    const allTabBtn = document.querySelector('.filter-tab');
    setFilter('semua', allTabBtn);
  }

  function toggleEmptyStateSimulation() {
    isSimulationActive = !isSimulationActive;
    const batchGrid = document.getElementById('batch-grid');
    const emptyView = document.getElementById('empty-state-view');
    const toggleBtn = document.getElementById('btn-toggle-empty');

    if (isSimulationActive) {
      batchGrid.classList.add('hidden');
      emptyView.classList.remove('hidden');
      emptyView.classList.add('flex');
      toggleBtn.classList.add('bg-jk-blue', 'text-jk-white');
      toggleBtn.classList.remove('bg-surface-container-low', 'text-jk-navy');
      toggleBtn.querySelector('span:last-child').textContent = 'Keluar Mode Simulasi';
    } else {
      toggleBtn.classList.remove('bg-jk-blue', 'text-jk-white');
      toggleBtn.classList.add('bg-surface-container-low', 'text-jk-navy');
      toggleBtn.querySelector('span:last-child').textContent = 'Simulasi Empty State';
      resetFilters();
    }
  }

  function refreshData() {
    const btn = event.currentTarget;
    const icon = btn.querySelector('.material-symbols-outlined');
    icon.classList.add('animate-spin');
    setTimeout(() => {
      icon.classList.remove('animate-spin');
    }, 600);
  }

  // Keyboard shortcut listener for Command+K
  document.addEventListener('keydown', function(e) {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      const input = document.getElementById('search-input');
      if (input) {
        input.focus();
        input.select();
      }
    }
  });
</script>
</div>
