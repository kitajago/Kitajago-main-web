<div class="flex flex-col w-full">
<!-- Content Container with max width 1160px for consistent layout balance -->
<div class="w-full max-w-[1160px] mx-auto flex flex-col gap-y-6">
<!-- Top Breadcrumb & Page Header -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
<div class="flex flex-col">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-2 mb-1.5">
<a class="font-label-sm text-label-sm text-outline hover:text-jk-blue transition-colors" href="#">Beranda</a>
<span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
<span class="font-label-sm text-label-sm text-jk-navy font-semibold">Kelola Course</span>
</nav>
<!-- Title & Subtitle -->
<h1 class="font-headline-lg text-headline-lg text-jk-navy tracking-tight">Kelola Course</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl mt-1">
          Kelola katalog program belajar, kurikulum, dan pemantauan batch aktif di Kitajago.
        </p>
</div>
<!-- Header Action Buttons -->
<div class="flex items-center gap-3 self-start lg:self-auto">
<button class="inline-flex items-center gap-2 px-4 h-12 rounded-xl bg-surface-container-lowest text-jk-navy font-label-md text-label-md shadow-sm hover:bg-surface-container-low transition-all" type="button">
<span class="material-symbols-outlined text-[20px] text-jk-navy">file_download</span>
<span>Ekspor Data</span>
</button>
<button class="inline-flex items-center gap-2 px-5 h-12 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg shadow-sm hover:brightness-105 active:scale-[0.98] transition-all" type="button">
<span class="material-symbols-outlined text-[22px] font-bold">add</span>
<span>Buat Course Baru</span>
</button>
</div>
</div>
<!-- KPI Metric Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- Total Course -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex items-center justify-between relative overflow-hidden group">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase font-semibold tracking-wider text-outline mb-1">Total Course</span>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-lg text-headline-lg text-jk-navy leading-none">8</span>
<span class="font-label-md text-label-md text-on-surface-variant">Program</span>
</div>
<span class="font-label-sm text-label-sm text-jk-green mt-2 flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">trending_up</span> +2 semester ini
          </span>
</div>
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[26px]">school</span>
</div>
</div>
<!-- Course Aktif -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase font-semibold tracking-wider text-outline mb-1">Course Aktif</span>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-lg text-headline-lg text-jk-blue leading-none">5</span>
<span class="font-label-md text-label-md text-on-surface-variant">Program</span>
</div>
<span class="font-label-sm text-label-sm text-outline mt-2 flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span> 12 Batch Berjalan
          </span>
</div>
<div class="w-12 h-12 rounded-xl bg-jk-lime-20 flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined text-[26px]">check_circle</span>
</div>
</div>
<!-- Draft Kurikulum -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase font-semibold tracking-wider text-outline mb-1">Draft Kurikulum</span>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-lg text-headline-lg text-jk-navy leading-none">2</span>
<span class="font-label-md text-label-md text-on-surface-variant">Program</span>
</div>
<span class="font-label-sm text-label-sm text-outline mt-2 flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">pending_actions</span> Sedang disusun
          </span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[26px]">edit_note</span>
</div>
</div>
<!-- Diarsipkan -->
<div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase font-semibold tracking-wider text-outline mb-1">Diarsipkan</span>
<div class="flex items-baseline gap-1.5">
<span class="font-headline-lg text-headline-lg text-jk-navy leading-none">1</span>
<span class="font-label-md text-label-md text-on-surface-variant">Program</span>
</div>
<span class="font-label-sm text-label-sm text-outline mt-2 flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">inventory_2</span> Kurikulum lalu
          </span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-[26px]">archive</span>
</div>
</div>
</div>
<!-- Main Card: Controls + Table + Empty State -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
<!-- Toolbar Filter & Search Controls -->
<div class="p-5 flex flex-col gap-4 bg-surface-container-lowest">
<!-- Upper Control Row: Status Filter Tabs + View Mode Toggle -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
<!-- Status Pill Tabs -->
<div class="flex items-center gap-1.5 bg-surface-container-low p-1.5 rounded-xl self-start">
<button class="status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md bg-jk-blue text-jk-white shadow-sm transition-all" id="tab-all" onclick="filterStatus('all')">
              Semua (8)
            </button>
<button class="status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-jk-navy hover:bg-surface-container transition-all" id="tab-active" onclick="filterStatus('aktif')">
              Aktif (5)
            </button>
<button class="status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-jk-navy hover:bg-surface-container transition-all" id="tab-draft" onclick="filterStatus('draft')">
              Draft (2)
            </button>
<button class="status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-jk-navy hover:bg-surface-container transition-all" id="tab-archive" onclick="filterStatus('arsip')">
              Arsip (1)
            </button>
</div>
<!-- Quick Toggle for Empty State Preview & Table/Card View Switcher -->
<div class="flex items-center gap-3">
<!-- Simulated Empty State Trigger for Testing -->
<button class="px-3 py-1.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-outline hover:text-jk-navy font-label-sm text-label-sm transition-colors flex items-center gap-1.5" onclick="toggleEmptyState()" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span id="empty-state-toggle-text">Preview Tampilan Kosong</span>
</button>
<!-- Layout Switcher -->
<div class="flex items-center bg-surface-container-low p-1 rounded-xl">
<button aria-label="Tampilan Tabel" class="w-9 h-8 rounded-lg bg-surface-container-lowest text-jk-blue shadow-sm flex items-center justify-center" type="button">
<span class="material-symbols-outlined text-[19px]">table_rows</span>
</button>
<button aria-label="Tampilan Kartu Grid" class="w-9 h-8 rounded-lg text-outline hover:text-on-surface flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[19px]">grid_view</span>
</button>
</div>
</div>
</div>
<!-- Lower Control Row: Search + Dropdown Filters -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-3">
<!-- Search Input -->
<div class="md:col-span-6 relative">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-4 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all" id="course-search-input" oninput="handleSearch(this.value)" placeholder="Cari nama course, kategori, atau kode program..." type="text"/>
</div>
<!-- Category Filter Dropdown -->
<div class="md:col-span-3 relative">
<select class="w-full h-11 px-3.5 bg-surface-container-low rounded-xl font-label-md text-label-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all appearance-none cursor-pointer" id="category-filter" onchange="filterCategory(this.value)">
<option value="all">Semua Kategori</option>
<option value="Matematika &amp; Numerasi">Matematika &amp; Numerasi</option>
<option value="IT &amp; Pemrograman">IT &amp; Pemrograman</option>
<option value="Sains Terpadu">Sains Terpadu</option>
<option value="Teknologi &amp; Robotik">Teknologi &amp; Robotik</option>
<option value="IT &amp; Inovasi">IT &amp; Inovasi</option>
<option value="Kurikulum Lama">Kurikulum Lama</option>
</select>
<span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
</div>
<!-- Sort Dropdown -->
<div class="md:col-span-3 relative">
<select class="w-full h-11 px-3.5 bg-surface-container-low rounded-xl font-label-md text-label-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all appearance-none cursor-pointer">
<option>Terbaru Ditambahkan</option>
<option>Batch Terbanyak</option>
<option>Peserta Terbanyak</option>
<option>Nama (A - Z)</option>
</select>
<span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">sort</span>
</div>
</div>
</div>
<!-- Course Table View Container -->
<div class="overflow-x-auto w-full" id="table-container">
<table class="w-full text-left border-collapse min-w-[980px]">
<thead>
<tr class="bg-surface-container-low font-label-sm text-label-sm text-outline uppercase tracking-wider select-none">
<th class="py-3.5 px-5 font-semibold" scope="col">Course &amp; Identitas</th>
<th class="py-3.5 px-4 font-semibold" scope="col">Tingkat &amp; Format</th>
<th class="py-3.5 px-4 font-semibold" scope="col">Batch</th>
<th class="py-3.5 px-4 font-semibold" scope="col">Peserta</th>
<th class="py-3.5 px-4 font-semibold" scope="col">Status</th>
<th class="py-3.5 px-5 font-semibold text-right" scope="col">Aksi</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm text-on-surface divide-y-0" id="course-table-body">
<!-- Item 1: Matematika & Numerasi Fondasi SD-SMP -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="Matematika &amp; Numerasi" data-status="aktif" data-title="Matematika &amp; Numerasi Fondasi SD-SMP #CRS-MAT-01">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-gradient-to-br from-jk-blue to-tertiary-container flex items-center justify-center flex-shrink-0 text-jk-white shadow-sm">
<span class="material-symbols-outlined text-[24px]">calculate</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Matematika &amp; Numerasi Fondasi SD-SMP
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-jk-blue font-semibold">#CRS-MAT-01</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">Matematika &amp; Numerasi</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Kelas 4-6 SD &amp; 7-9 SMP</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">videocam</span> Webinar Live + Private
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">4 Batch</span>
<span class="font-label-sm text-label-sm text-on-secondary-container">3 Berjalan • 1 Segera</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-jk-navy leading-none">640</span>
<span class="font-label-sm text-[11px] text-outline">Siswa Terdaftar</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-bold bg-jk-lime text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Aktif
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit</span> Edit Course
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_note</span> Lihat Batch (4)
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-outline">content_copy</span> Duplikat
                    </a>
<div class="my-1 h-px bg-surface-container"></div>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#">
<span class="material-symbols-outlined text-[17px]">archive</span> Arsipkan
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 2: Logika Algoritma & Dasar Pemrograman -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="IT &amp; Pemrograman" data-status="aktif" data-title="Logika Algoritma &amp; Dasar Pemrograman #CRS-IT-02">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-gradient-to-br from-tertiary-container to-primary flex items-center justify-center flex-shrink-0 text-jk-lime shadow-sm">
<span class="material-symbols-outlined text-[24px]">code</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Logika Algoritma &amp; Dasar Pemrograman
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-jk-blue font-semibold">#CRS-IT-02</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">IT &amp; Pemrograman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">SMP &amp; SMA</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">sensors</span> Webinar Live
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">3 Batch</span>
<span class="font-label-sm text-label-sm text-outline">2 Berjalan • 1 Selesai</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-jk-navy leading-none">310</span>
<span class="font-label-sm text-[11px] text-outline">Siswa Terdaftar</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-bold bg-jk-lime text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Aktif
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit</span> Edit Course
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_note</span> Lihat Batch (3)
                    </a>
<div class="my-1 h-px bg-surface-container"></div>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#">
<span class="material-symbols-outlined text-[17px]">archive</span> Arsipkan
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 3: Persiapan Olimpiade Sains & Matematika (OSN) -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="Sains Terpadu" data-status="aktif" data-title="Persiapan Olimpiade Sains &amp; Matematika (OSN) #CRS-SCI-03">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-gradient-to-br from-jk-blue to-surface-tint flex items-center justify-center flex-shrink-0 text-jk-white shadow-sm">
<span class="material-symbols-outlined text-[24px]">biotech</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Persiapan Olimpiade Sains &amp; Matematika (OSN)
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-jk-blue font-semibold">#CRS-SCI-03</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">Sains Terpadu</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">SD &amp; SMP</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">psychology</span> Private &amp; Intensif
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">2 Batch</span>
<span class="font-label-sm text-label-sm text-on-secondary-container">2 Berjalan</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-jk-navy leading-none">185</span>
<span class="font-label-sm text-[11px] text-outline">Siswa Terdaftar</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-bold bg-jk-lime text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Aktif
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit</span> Edit Course
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_note</span> Lihat Batch (2)
                    </a>
<div class="my-1 h-px bg-surface-container"></div>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#">
<span class="material-symbols-outlined text-[17px]">archive</span> Arsipkan
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 4: Robotik & Otomasi Dasar Anak -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="Teknologi &amp; Robotik" data-status="draft" data-title="Robotik &amp; Otomasi Dasar Anak #CRS-ROB-04">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center flex-shrink-0 text-jk-navy shadow-sm">
<span class="material-symbols-outlined text-[24px]">smart_toy</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Robotik &amp; Otomasi Dasar Anak
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-outline font-semibold">#CRS-ROB-04</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">Teknologi &amp; Robotik</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">SD Kelas 3-6</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">location_on</span> Tatap Muka Offline
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">1 Batch</span>
<span class="font-label-sm text-label-sm text-outline">Menunggu Kuota</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-jk-navy leading-none">42</span>
<span class="font-label-sm text-[11px] text-outline">Peminat Awal</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold bg-jk-blue-08 text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Draft
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit_note</span> Lanjutkan Draft
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_note</span> Lihat Batch
                    </a>
<div class="my-1 h-px bg-surface-container"></div>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#">
<span class="material-symbols-outlined text-[17px]">delete</span> Hapus
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 5: Numerasi Terapan & Logika Asesmen Nasional -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="Matematika &amp; Numerasi" data-status="aktif" data-title="Numerasi Terapan &amp; Logika Asesmen Nasional #CRS-MAT-05">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-gradient-to-br from-tertiary-container to-jk-navy flex items-center justify-center flex-shrink-0 text-jk-lime shadow-sm">
<span class="material-symbols-outlined text-[24px]">query_stats</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Numerasi Terapan &amp; Logika Asesmen Nasional
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-jk-blue font-semibold">#CRS-MAT-05</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">Matematika &amp; Numerasi</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Kelas 5 SD &amp; 8 SMP</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">co_present</span> Hybrid Interactive
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-bold">2 Batch</span>
<span class="font-label-sm text-label-sm text-on-secondary-container">1 Berjalan • 1 Segera</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-jk-navy leading-none">220</span>
<span class="font-label-sm text-[11px] text-outline">Siswa Terdaftar</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-bold bg-jk-lime text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Aktif
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit</span> Edit Course
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_note</span> Lihat Batch (2)
                    </a>
<div class="my-1 h-px bg-surface-container"></div>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#">
<span class="material-symbols-outlined text-[17px]">archive</span> Arsipkan
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 6: Kecerdasan Buatan (AI) & Prompt Kreatif Remaja -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors" data-category="IT &amp; Inovasi" data-status="draft" data-title="Kecerdasan Buatan (AI) &amp; Prompt Kreatif Remaja #CRS-IT-06">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center flex-shrink-0 text-jk-navy shadow-sm">
<span class="material-symbols-outlined text-[24px]">auto_awesome</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-jk-navy hover:text-jk-blue leading-snug truncate" href="#">
                      Kecerdasan Buatan (AI) &amp; Prompt Kreatif Remaja
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-outline font-semibold">#CRS-IT-06</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">IT &amp; Inovasi</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-jk-navy font-semibold">SMP &amp; SMA</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">terminal</span> Modul Praktik Lab
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-outline font-medium">0 Batch</span>
<span class="font-label-sm text-label-sm text-outline">Penyusunan Modul</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-outline leading-none">0</span>
<span class="font-label-sm text-[11px] text-outline">Belum Dibuka</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold bg-jk-blue-08 text-jk-blue leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span> Draft
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">edit_note</span> Lanjutkan Draft
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-navy">visibility</span> Pratinjau
                    </a>
</div>
</div>
</td>
</tr>
<!-- Item 7: Matematika Cepat & Hitung Mental (Arsip 2024) -->
<tr class="course-row hover:bg-surface-container-low/60 transition-colors opacity-80" data-category="Kurikulum Lama" data-status="arsip" data-title="Matematika Cepat &amp; Hitung Mental (Arsip 2024) #CRS-MAT-99">
<td class="py-4 px-5">
<div class="flex items-center gap-3.5">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center flex-shrink-0 text-outline shadow-sm">
<span class="material-symbols-outlined text-[24px]">history_edu</span>
</div>
<div class="flex flex-col min-w-0">
<a class="font-title-md text-title-md text-on-surface-variant hover:text-jk-blue leading-snug line-through truncate" href="#">
                      Matematika Cepat &amp; Hitung Mental (Arsip 2024)
                    </a>
<div class="flex items-center gap-2 mt-0.5">
<span class="font-label-sm text-label-sm text-outline font-semibold">#CRS-MAT-99</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-outline">Kurikulum Lama</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Umum</span>
<span class="font-label-sm text-label-sm text-outline flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">archive</span> Kursus Berakhir
                  </span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">5 Batch</span>
<span class="font-label-sm text-label-sm text-outline">Semua Selesai</span>
</div>
</td>
<td class="py-4 px-4 align-middle">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-outline">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-[15px] font-bold text-on-surface-variant leading-none">512</span>
<span class="font-label-sm text-[11px] text-outline">Alumni Siswa</span>
</div>
</div>
</td>
<td class="py-4 px-4 align-middle">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold bg-surface-container-highest text-on-surface-variant leading-none">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span> Arsip
                </span>
</td>
<td class="py-4 px-5 align-middle text-right">
<div class="relative inline-block text-left group">
<button aria-label="Menu Aksi" class="w-9 h-9 rounded-xl hover:bg-surface-container flex items-center justify-center text-outline hover:text-jk-navy transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">more_vert</span>
</button>
<div class="absolute right-0 top-full mt-1 w-44 bg-surface-container-lowest rounded-xl shadow-xl p-1.5 hidden group-hover:block z-20 text-left">
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-jk-blue">unarchive</span> Pulihkan Course
                    </a>
<a class="flex items-center gap-2 px-3 py-2 rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container-low transition-colors" href="#">
<span class="material-symbols-outlined text-[17px] text-outline">file_download</span> Ekspor Data
                    </a>
</div>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Empty State Container (Displayed when search/filter returns 0 or toggled) -->
<div class="hidden flex-col items-center justify-center py-16 px-6 text-center" id="empty-state-view">
<!-- Brand Illustration Accent Graphic -->
<div class="relative mb-6">
<div class="w-24 h-24 rounded-full bg-jk-blue-08 flex items-center justify-center">
<div class="w-16 h-16 rounded-2xl bg-surface-container-lowest shadow-md flex items-center justify-center text-jk-navy">
<span class="material-symbols-outlined text-[36px] text-jk-blue">folder_off</span>
</div>
</div>
<span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-jk-lime flex items-center justify-center text-jk-blue font-bold shadow-sm">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-jk-navy tracking-tight max-w-md">
          Tidak ada course yang sesuai
        </h3>
<p class="font-body-sm text-body-sm text-outline max-w-md mt-2 mb-6">
          Coba ubah kata kunci pencarian atau sesuaikan filter status (Draft, Aktif, Arsip) untuk menemukan data course.
        </p>
<div class="flex flex-wrap items-center justify-center gap-3">
<button class="inline-flex items-center gap-2 px-4 h-11 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-label-md transition-all" onclick="resetAllFilters()" type="button">
<span class="material-symbols-outlined text-[18px]">filter_alt_off</span>
<span>Reset Filter</span>
</button>
<button class="inline-flex items-center gap-2 px-5 h-11 rounded-xl bg-jk-lime text-jk-blue font-label-md text-label-md shadow-sm hover:brightness-105 transition-all" type="button">
<span class="material-symbols-outlined text-[20px] font-bold">add</span>
<span>Buat Course Baru</span>
</button>
</div>
</div>
<!-- Footer Pagination Section -->
<div class="p-5 bg-surface-container-lowest border-t-0 flex flex-col sm:flex-row items-center justify-between gap-4">
<!-- Records Count Indicator -->
<span class="font-body-sm text-body-sm text-outline" id="pagination-info">
          Menampilkan <strong class="text-jk-navy font-semibold">1-7</strong> dari <strong class="text-jk-navy font-semibold">8</strong> total course
        </span>
<!-- Pagination Controls and Items Per Page -->
<div class="flex items-center gap-4 flex-wrap">
<!-- Page Limit Selector -->
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-outline">Tampilkan per halaman:</span>
<div class="relative">
<select class="h-9 pl-3 pr-7 bg-surface-container-low rounded-lg font-label-sm text-label-sm text-on-surface focus:outline-none focus:ring-1 focus:ring-jk-blue appearance-none cursor-pointer">
<option>10</option>
<option>20</option>
<option>50</option>
</select>
<span class="material-symbols-outlined absolute right-1.5 top-1/2 -translate-y-1/2 text-outline text-[16px] pointer-events-none">expand_more</span>
</div>
</div>
<!-- Paging Buttons -->
<div class="flex items-center gap-1.5">
<!-- Prev Button (Disabled state) -->
<button aria-label="Halaman Sebelumnya" class="w-9 h-9 rounded-xl bg-surface-container-low text-outline opacity-50 cursor-not-allowed flex items-center justify-center" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<!-- Page 1 (Active) -->
<button class="w-9 h-9 rounded-xl bg-jk-blue text-jk-white font-label-md text-label-md flex items-center justify-center shadow-sm" type="button">
              1
            </button>
<!-- Page 2 -->
<button class="w-9 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-label-md flex items-center justify-center transition-colors" type="button">
              2
            </button>
<!-- Next Button -->
<button aria-label="Halaman Selanjutnya" class="w-9 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Interactive Client-side Script for Filtering & Empty State Simulation -->
<script>
  let currentStatus = 'all';
  let currentSearch = '';
  let currentCategory = 'all';
  let isManualEmpty = false;

  function applyFilters() {
    const tableContainer = document.getElementById('table-container');
    const emptyStateView = document.getElementById('empty-state-view');
    const rows = document.querySelectorAll('.course-row');
    const paginationInfo = document.getElementById('pagination-info');

    if (isManualEmpty) {
      tableContainer.classList.add('hidden');
      emptyStateView.classList.remove('hidden');
      emptyStateView.classList.add('flex');
      if (paginationInfo) paginationInfo.innerHTML = 'Menampilkan <strong class="text-jk-navy font-semibold">0</strong> dari <strong class="text-jk-navy font-semibold">8</strong> total course';
      return;
    }

    let visibleCount = 0;

    rows.forEach(row => {
      const rowStatus = row.getAttribute('data-status');
      const rowCategory = row.getAttribute('data-category');
      const rowTitle = row.getAttribute('data-title').toLowerCase();

      const matchesStatus = (currentStatus === 'all') || (rowStatus === currentStatus);
      const matchesCategory = (currentCategory === 'all') || (rowCategory === currentCategory);
      const matchesSearch = (currentSearch === '') || rowTitle.includes(currentSearch);

      if (matchesStatus && matchesCategory && matchesSearch) {
        row.classList.remove('hidden');
        visibleCount++;
      } else {
        row.classList.add('hidden');
      }
    });

    if (visibleCount === 0) {
      tableContainer.classList.add('hidden');
      emptyStateView.classList.remove('hidden');
      emptyStateView.classList.add('flex');
      if (paginationInfo) paginationInfo.innerHTML = 'Menampilkan <strong class="text-jk-navy font-semibold">0</strong> dari <strong class="text-jk-navy font-semibold">8</strong> total course';
    } else {
      tableContainer.classList.remove('hidden');
      emptyStateView.classList.add('hidden');
      emptyStateView.classList.remove('flex');
      if (paginationInfo) paginationInfo.innerHTML = `Menampilkan <strong class="text-jk-navy font-semibold">1-${visibleCount}</strong> dari <strong class="text-jk-navy font-semibold">8</strong> total course`;
    }
  }

  function filterStatus(status) {
    currentStatus = status;
    isManualEmpty = false;

    // Update active tab styles
    const tabIds = {
      'all': 'tab-all',
      'aktif': 'tab-active',
      'draft': 'tab-draft',
      'arsip': 'tab-archive'
    };

    Object.keys(tabIds).forEach(key => {
      const tab = document.getElementById(tabIds[key]);
      if (key === status) {
        tab.className = "status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md bg-jk-blue text-jk-white shadow-sm transition-all";
      } else {
        tab.className = "status-tab px-4 py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-jk-navy hover:bg-surface-container transition-all";
      }
    });

    applyFilters();
  }

  function handleSearch(val) {
    currentSearch = val.toLowerCase().trim();
    isManualEmpty = false;
    applyFilters();
  }

  function filterCategory(cat) {
    currentCategory = cat;
    isManualEmpty = false;
    applyFilters();
  }

  function toggleEmptyState() {
    isManualEmpty = !isManualEmpty;
    const toggleBtnText = document.getElementById('empty-state-toggle-text');
    if (toggleBtnText) {
      toggleBtnText.innerText = isManualEmpty ? 'Kembalikan Data' : 'Preview Tampilan Kosong';
    }
    applyFilters();
  }

  function resetAllFilters() {
    isManualEmpty = false;
    currentSearch = '';
    currentCategory = 'all';
    
    const searchInput = document.getElementById('course-search-input');
    if (searchInput) searchInput.value = '';
    
    const categorySelect = document.getElementById('category-filter');
    if (categorySelect) categorySelect.value = 'all';

    const toggleBtnText = document.getElementById('empty-state-toggle-text');
    if (toggleBtnText) toggleBtnText.innerText = 'Preview Tampilan Kosong';

    filterStatus('all');
  }
</script>
