<div>
<div class="flex flex-col w-full">
<div class="max-w-[1160px] w-full mx-auto flex flex-col gap-space-xl">
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-start justify-between gap-space-lg">
<div class="flex flex-col max-w-2xl">
<div class="flex items-center gap-space-sm mb-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-primary/10 text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide uppercase">
            PORTAL GURU • PRESENSI
          </span>
<span class="inline-flex items-center gap-1 text-jk-navy/70 font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px] text-jk-green">verified</span>
            SOP Terintegrasi v2.4
          </span>
</div>
<h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight leading-tight">
          Absensi &amp; Presensi Sesi Mengajar
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
          Kelola pencatatan kehadiran peserta setiap sesi webinar. Pastikan presensi diisi tepat waktu maksimal 1x24 jam setelah sesi selesai sebelum terkunci otomatis oleh sistem.
        </p>
</div>
<!-- Header Quick Actions & Simulation Toggle -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm">
<a class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant transition-colors font-label-md text-label-md font-semibold" href="#sop-panduan">
<span class="material-symbols-outlined text-[18px]">menu_book</span>
          Panduan Presensi (SOP)
        </a>
<button class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant transition-colors font-label-md text-label-md font-semibold" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
          Unduh Format Rekap
        </button>
<!-- Mode Simulator Toggle -->
<div class="flex items-center bg-surface-container-high p-1 rounded-xl shadow-inner">
<button class="px-space-sm py-1.5 rounded-lg text-jk-blue bg-surface-container-lowest font-label-sm text-label-sm font-bold shadow-sm transition-all" id="btn-view-normal" type="button">
            Data Aktif (8)
          </button>
<button class="px-space-sm py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm font-medium transition-all" id="btn-view-empty" type="button">
            Simulasi Kosong
          </button>
</div>
</div>
</div>
<!-- Alert Banner Peringatan Tenggat (Deadline Warning) -->
<div class="rounded-[20px] bg-error-container/40 p-space-md shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md" id="urgent-alert">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">timer_off</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-error-container text-[16px] leading-tight">
              1 Sesi Mendekati Batas Waktu Kunci Otomatis
            </span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error text-[10px] font-bold tracking-wider uppercase">
              Darurat
            </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
<strong>Sesi 4 Web Development Dasar</strong> selesai 22 jam lalu. Tenggat hari ini pukul <strong>23:59 WIB</strong>. Segera input kehadiran agar notifikasi presensi otomatis terkirim ke wali murid.
          </p>
</div>
</div>
<button class="shrink-0 px-space-md py-space-xs rounded-xl bg-jk-lime text-jk-blue hover:opacity-90 font-label-md text-label-md font-bold shadow-sm inline-flex items-center gap-1.5 transition-transform active:scale-95" onclick="scrollToSession('sesi-4')">
        Isi Sesi 4 Sekarang
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
<!-- Metric Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Card: Perlu Tindakan -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-error/5 group-hover:scale-110 transition-transform"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Perlu Tindakan</span>
<span class="w-9 h-9 rounded-xl bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">pending_actions</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-error">2</span>
<span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
</div>
<div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-error-container/60 text-error font-label-sm text-label-sm font-semibold mt-1">
<span class="w-1.5 h-1.5 rounded-full bg-error animate-ping"></span>
            Belum Diisi Guru
          </div>
</div>
</div>
<!-- Card: Sudah Diisi -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-jk-lime/10 group-hover:scale-110 transition-transform"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Sudah Diisi (Lengkap)</span>
<span class="w-9 h-9 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">task_alt</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-jk-navy">5</span>
<span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
</div>
<div class="flex items-center gap-2 mt-1 text-on-secondary-container font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[16px] text-jk-green">trending_up</span>
            Rata-rata Kehadiran: <strong>95.8%</strong>
</div>
</div>
</div>
<!-- Card: Terkunci (Final) -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-primary/5 group-hover:scale-110 transition-transform"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Terkunci (Final)</span>
<span class="w-9 h-9 rounded-xl bg-surface-container-high text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">lock</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-on-surface-variant">1</span>
<span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
</div>
<div class="flex items-center gap-1.5 mt-1 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">archive</span>
            Arsip Sistem Selesai
          </div>
</div>
</div>
<!-- Card: Total Terjadwal -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-jk-blue/5 group-hover:scale-110 transition-transform"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-medium">Total Sesi Terjadwal</span>
<span class="w-9 h-9 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">event_available</span>
</span>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-jk-blue">8</span>
<span class="font-label-md text-label-md text-on-surface-variant">Sesi Mengajar</span>
</div>
<div class="flex items-center gap-1 mt-1 text-jk-navy font-label-sm text-label-sm">
<span>3 Batch Berlangsung</span>
</div>
</div>
</div>
</div>
<!-- Integrated Filter & Search Toolbar -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Batch Selector Dropdown -->
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">Batch:</span>
<div class="relative w-full sm:w-auto min-w-[280px]">
<select class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 pr-10 rounded-xl outline-none focus:bg-surface-container focus:ring-2 focus:ring-jk-blue/20 transition-all cursor-pointer" id="filter-batch">
<option value="all">Semua Batch (3 Batch Aktif)</option>
<option value="webdev">Web Development Dasar - Batch 3 (Reguler Sore)</option>
<option value="scratch">Logika Pemrograman &amp; Scratch - Batch 2</option>
<option value="robotik">Robotik &amp; IoT Starter - Batch 1</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-2.5 text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<!-- Search Bar -->
<div class="relative flex-1 max-w-md">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[20px]">search</span>
<input class="w-full bg-surface-container-low pl-10 pr-space-md py-2.5 rounded-xl text-on-surface placeholder:text-outline font-body-sm text-body-sm outline-none focus:bg-surface-container focus:ring-2 focus:ring-jk-blue/20 transition-all" id="search-input" placeholder="Cari sesi, topik, tanggal..." type="text"/>
</div>
</div>
<!-- Filter Tabs Status Absensi -->
<div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
<button class="tab-filter active px-space-md py-1.5 rounded-full font-label-md text-label-md font-semibold transition-all bg-jk-blue text-jk-white" data-tab="all">
          Semua (8)
        </button>
<button class="tab-filter px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="unfilled">
<span class="w-2 h-2 rounded-full bg-error"></span>
          Belum Diisi (2)
        </button>
<button class="tab-filter px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="filled">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
          Sudah Diisi (5)
        </button>
<button class="tab-filter px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container transition-all flex items-center gap-1.5" data-tab="locked">
<span class="material-symbols-outlined text-[14px]">lock</span>
          Terkunci (1)
        </button>
</div>
</div>
<!-- Main Table Container -->
<div class="rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col" id="table-container">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/70 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-space-md px-space-lg">Sesi &amp; Topik</th>
<th class="py-space-md px-space-md">Batch Kelas</th>
<th class="py-space-md px-space-md">Jadwal &amp; Waktu</th>
<th class="py-space-md px-space-md">Status Sesi</th>
<th class="py-space-md px-space-md">Status Absensi</th>
<th class="py-space-md px-space-md">Kehadiran</th>
<th class="py-space-md px-space-lg text-right">Aksi</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm text-on-surface divide-y divide-surface-container" id="attendance-tbody">
<!-- Row 1: Sesi 4 - Selesai | Belum Diisi | Tenggat 23.59 -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors bg-error-container/10" data-batch="webdev" data-status-absensi="unfilled" id="sesi-4">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-error/10 text-error font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    04
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">DOM Manipulation &amp; Event</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Inti 04 • Interaktivitas Web</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Dev Dasar (Batch 3)</span>
<span class="text-xs text-on-surface-variant flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    Zoom ID: 882-1920-441
                  </span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Kemarin, 25 Feb 2025</span>
<span class="text-xs text-on-surface-variant">16:00 - 17:30 WIB (90 Menit)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  Selesai
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col items-start gap-1">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm font-bold animate-pulse">
<span class="material-symbols-outlined text-[13px]">warning</span>
                    Belum Diisi
                  </span>
<span class="text-[11px] text-error font-medium">Batas: Hari ini 23:59 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-outline italic">0 / 48 Siswa</span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-transparent w-0"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<button class="inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-jk-lime text-jk-blue font-label-md text-label-md font-bold shadow-sm hover:opacity-90 active:scale-95 transition-all" type="button">
<span>Isi Absensi</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</td>
</tr>
<!-- Row 2: Sesi 5 - Berlangsung | Belum Diisi -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors" data-batch="webdev" data-status-absensi="unfilled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-primary/10 text-jk-blue font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    05
                  </div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Responsive CSS Flexbox</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-error-container text-error text-[10px] font-bold uppercase animate-pulse">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                        Live
                      </span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Inti 05 • Layout Modern</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Dev Dasar (Batch 3)</span>
<span class="text-xs text-on-surface-variant flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span>
                    Zoom ID: 882-1920-441
                  </span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-jk-blue">Hari Ini, 26 Feb 2025</span>
<span class="text-xs text-on-surface-variant">16:00 - 17:30 WIB (Berlangsung)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-bold">
<span class="w-2 h-2 rounded-full bg-jk-green animate-ping"></span>
                  Berlangsung
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium">
                  Belum Diisi
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy">44 / 48 Masuk Zoom</span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 91%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<button class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-xl bg-jk-blue text-jk-white font-label-md text-label-md font-semibold shadow-sm hover:opacity-90 active:scale-95 transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">how_to_reg</span>
<span>Isi Absensi Sekarang</span>
</button>
</td>
</tr>
<!-- Row 3: Sesi 6 - Dijadwalkan | Tombol Disabled + Tooltip -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors opacity-90" data-batch="webdev" data-status-absensi="unfilled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-high text-on-surface-variant font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    06
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Mini Project: Interactive Quiz</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Praktik 06 • Mini Game JS</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Dev Dasar (Batch 3)</span>
<span class="text-xs text-on-surface-variant">Zoom ID: 882-1920-441</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Besok, 27 Feb 2025</span>
<span class="text-xs text-on-surface-variant">16:00 - 17:30 WIB (90 Menit)</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  Dijadwalkan
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="text-on-surface-variant text-label-sm">-</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm text-outline">- / 48 Siswa</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="relative group/tooltip inline-block">
<button class="cursor-not-allowed inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-surface-container-high text-outline font-label-md text-label-md font-semibold" disabled="" type="button">
<span>Isi Absensi</span>
</button>
<!-- Tooltip -->
<div class="absolute right-0 bottom-full mb-2 hidden group-hover/tooltip:flex flex-col w-52 p-2.5 rounded-xl bg-inverse-surface text-inverse-on-surface text-[11px] leading-tight shadow-xl z-50 pointer-events-none">
<span class="font-semibold mb-0.5">Sesi Belum Dimulai</span>
                    Absensi otomatis terbuka ketika webinar dimulai sesuai jadwal.
                  </div>
</div>
</td>
</tr>
<!-- Row 4: Sesi 3 - Selesai | Sudah Diisi -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors" data-batch="webdev" data-status-absensi="filled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-high text-jk-navy font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    03
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Pengenalan Dasar JavaScript</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Teori 03 • Variabel &amp; Logika</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Dev Dasar (Batch 3)</span>
<span class="text-xs text-on-surface-variant">Zoom ID: 882-1920-441</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">23 Feb 2025</span>
<span class="text-xs text-on-surface-variant">16:00 - 17:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  Selesai
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Sudah Diisi
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-surface">46 / 48 Siswa <span class="text-on-secondary-container font-normal">(95.8%)</span></span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 95.8%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<button class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">fact_check</span>
<span>Detail Presensi</span>
</button>
</td>
</tr>
<!-- Row 5: Sesi 2 Scratch - Selesai | Sudah Diisi -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors" data-batch="scratch" data-status-absensi="filled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-high text-jk-navy font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    02
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Gerak &amp; Animasi Karakter Sprite</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Inti 02 • Koordinat X-Y Scratch</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Scratch &amp; Logika (Batch 2)</span>
<span class="text-xs text-on-surface-variant">Zoom ID: 771-4432-119</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">22 Feb 2025</span>
<span class="text-xs text-on-surface-variant">10:00 - 11:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  Selesai
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Sudah Diisi
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-surface">49 / 50 Siswa <span class="text-on-secondary-container font-normal">(98%)</span></span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 98%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<button class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">fact_check</span>
<span>Detail Presensi</span>
</button>
</td>
</tr>
<!-- Row 6: Sesi 1 Scratch - Selesai | Terkunci -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors bg-surface-container-low/40" data-batch="scratch" data-status-absensi="locked">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-highest text-on-surface-variant font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    01
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface-variant leading-tight">Pengenalan Antarmuka Block Programming</span>
<span class="font-body-sm text-body-sm text-outline">Sesi 01 • Orientasi Siswa</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface-variant">Scratch &amp; Logika (Batch 2)</span>
<span class="text-xs text-outline">Zoom ID: 771-4432-119</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface-variant">15 Feb 2025</span>
<span class="text-xs text-outline">10:00 - 11:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  Selesai
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-variant text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">lock</span>
                  Terkunci
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-medium text-on-surface-variant">50 / 50 Siswa <span class="font-bold text-jk-navy">(100%)</span></span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-primary/40 rounded-full" style="width: 100%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="relative group/lock inline-block">
<button class="cursor-pointer inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-surface-container-high text-on-surface-variant hover:bg-surface-variant font-label-md text-label-md font-medium transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>Lihat</span>
<span class="material-symbols-outlined text-[14px]">lock</span>
</button>
<!-- Popover Lock Tooltip -->
<div class="absolute right-0 bottom-full mb-2 hidden group-hover/lock:flex flex-col w-56 p-2.5 rounded-xl bg-inverse-surface text-inverse-on-surface text-[11px] leading-tight shadow-xl z-50 text-left">
<span class="font-semibold text-jk-lime flex items-center gap-1 mb-0.5">
<span class="material-symbols-outlined text-[12px]">lock</span> Absensi Terkunci
                    </span>
                    Batas waktu 1x24 jam telah lewat. Hubungi Admin Operasional untuk mengajukan revisi presensi.
                  </div>
</div>
</td>
</tr>
<!-- Row 7: Sesi 7 Robotik - Selesai | Sudah Diisi -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors" data-batch="robotik" data-status-absensi="filled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-high text-jk-navy font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    07
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Pengkabelan Sensor Ultrasonik</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Praktik 07 • Arduino Microcontroller</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Robotik &amp; IoT Starter (Batch 1)</span>
<span class="text-xs text-on-surface-variant">Zoom ID: 620-9943-801</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">24 Feb 2025</span>
<span class="text-xs text-on-surface-variant">14:00 - 15:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                  Selesai
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                  Sudah Diisi
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-surface">42 / 44 Siswa <span class="text-on-secondary-container font-normal">(95.4%)</span></span>
<div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 95.4%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-lg text-right">
<button class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">fact_check</span>
<span>Detail Presensi</span>
</button>
</td>
</tr>
<!-- Row 8: Sesi 8 Robotik - Dijadwalkan | Tombol Disabled -->
<tr class="session-row hover:bg-surface-container-low/50 transition-colors opacity-90" data-batch="robotik" data-status-absensi="unfilled">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-surface-container-high text-on-surface-variant font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                    08
                  </div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">Uji Coba Line Follower Robot</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Final 08 • Demonstrasi &amp; Penilaian</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Robotik &amp; IoT Starter (Batch 1)</span>
<span class="text-xs text-on-surface-variant">Zoom ID: 620-9943-801</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">28 Feb 2025</span>
<span class="text-xs text-on-surface-variant">14:00 - 15:30 WIB</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  Dijadwalkan
                </span>
</td>
<td class="py-space-md px-space-md">
<span class="text-on-surface-variant text-label-sm">-</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-label-sm text-label-sm text-outline">- / 44 Siswa</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="relative group/tooltip2 inline-block">
<button class="cursor-not-allowed inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-surface-container-high text-outline font-label-md text-label-md font-semibold" disabled="" type="button">
<span>Isi Absensi</span>
</button>
<div class="absolute right-0 bottom-full mb-2 hidden group-hover/tooltip2:flex flex-col w-52 p-2.5 rounded-xl bg-inverse-surface text-inverse-on-surface text-[11px] leading-tight shadow-xl z-50 pointer-events-none">
<span class="font-semibold mb-0.5">Sesi Belum Dimulai</span>
                    Absensi otomatis terbuka ketika webinar dimulai sesuai jadwal.
                  </div>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer / Pagination Metadata -->
<div class="px-space-lg py-space-md bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-sm text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-jk-navy">info</span>
<span>Menampilkan <strong class="text-jk-blue" id="visible-count">8</strong> dari 8 total sesi mengajar aktif</span>
</div>
<div class="flex items-center gap-2">
<span class="text-xs">Otomatis sinkron ke modul Rekap Wali Murid</span>
</div>
</div>
</div>
<!-- Empty State View (Toggleable via Simulator Button) -->
<div class="hidden rounded-[20px] bg-surface-container-lowest p-space-xl text-center shadow-sm flex flex-col items-center justify-center my-space-sm py-16" id="empty-state-card">
<div class="w-20 h-20 rounded-full bg-secondary-container/50 text-on-secondary-container flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[44px]">verified</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-jk-blue font-bold">
        Semua Presensi Sesi Sudah Lengkap Terdata!
      </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mt-space-xs">
        Tidak ada sesi yang tertunda atau memerlukan tindakan presensi saat ini. Data kehadiran seluruh siswa telah tersimpan dan terkirim ke wali murid.
      </p>
<div class="flex items-center gap-space-sm mt-space-lg">
<button class="px-space-lg py-space-sm rounded-xl bg-jk-blue text-jk-white hover:opacity-90 font-label-md text-label-md font-semibold transition-all" onclick="document.getElementById('btn-view-normal').click()">
          Kembali ke Daftar Presensi
        </button>
</div>
</div>
<!-- SOP & Quick Guidance Note -->
<div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg" id="sop-panduan">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-jk-lime-20 text-on-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">rule</span>
</div>
<div class="flex flex-col">
<h4 class="font-title-md text-title-md text-jk-blue font-bold">Standard Operating Procedure (SOP) Presensi Guru</h4>
<ul class="font-body-sm text-body-sm text-on-surface-variant list-disc list-inside space-y-1 mt-1">
<li>Presensi siswa dapat diisi sejak webinar dimulai hingga maksimal <strong>24 jam</strong> pasca sesi berakhir.</li>
<li>Status kehadiran wajib dicatat jujur: <em>Hadir Penuh</em>, <em>Terlambat &gt;15m</em>, <em>Izin</em>, atau <em>Alpha</em>.</li>
<li>Sesi yang terkunci hanya dapat direvisi dengan persetujuan <em>Academic Supervisor</em> Kitajago.</li>
</ul>
</div>
</div>
<a class="shrink-0 text-jk-blue hover:text-primary font-label-md text-label-md font-semibold flex items-center gap-1 transition-colors" href="#">
        Unduh PDF Pedoman Guru
        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
</a>
</div>
</div>
</div>
<script>
  function scrollToSession(id) {
    const el = document.getElementById(id);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      el.classList.add('ring-2', 'ring-jk-blue');
      setTimeout(() => el.classList.remove('ring-2', 'ring-jk-blue'), 2500);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const viewNormalBtn = document.getElementById('btn-view-normal');
    const viewEmptyBtn = document.getElementById('btn-view-empty');
    const tableContainer = document.getElementById('table-container');
    const emptyStateCard = document.getElementById('empty-state-card');
    const urgentAlert = document.getElementById('urgent-alert');
    const filterBatch = document.getElementById('filter-batch');
    const searchInput = document.getElementById('search-input');
    const tabFilters = document.querySelectorAll('.tab-filter');
    const rows = document.querySelectorAll('.session-row');
    const countDisplay = document.getElementById('visible-count');

    // Simulator Switch
    viewEmptyBtn.addEventListener('click', () => {
      tableContainer.classList.add('hidden');
      emptyStateCard.classList.remove('hidden');
      urgentAlert.classList.add('hidden');
      viewEmptyBtn.classList.remove('text-on-surface-variant');
      viewEmptyBtn.classList.add('bg-surface-container-lowest', 'text-jk-blue', 'font-bold', 'shadow-sm');
      viewNormalBtn.classList.remove('bg-surface-container-lowest', 'text-jk-blue', 'font-bold', 'shadow-sm');
      viewNormalBtn.classList.add('text-on-surface-variant');
    });

    viewNormalBtn.addEventListener('click', () => {
      tableContainer.classList.remove('hidden');
      emptyStateCard.classList.add('hidden');
      urgentAlert.classList.remove('hidden');
      viewNormalBtn.classList.remove('text-on-surface-variant');
      viewNormalBtn.classList.add('bg-surface-container-lowest', 'text-jk-blue', 'font-bold', 'shadow-sm');
      viewEmptyBtn.classList.remove('bg-surface-container-lowest', 'text-jk-blue', 'font-bold', 'shadow-sm');
      viewEmptyBtn.classList.add('text-on-surface-variant');
    });

    let currentTab = 'all';

    function applyFilters() {
      const selectedBatch = filterBatch.value;
      const query = searchInput.value.toLowerCase().trim();
      let visible = 0;

      rows.forEach(row => {
        const batch = row.getAttribute('data-batch');
        const statusAbsensi = row.getAttribute('data-status-absensi');
        const textContent = row.textContent.toLowerCase();

        const matchTab = (currentTab === 'all') || (statusAbsensi === currentTab);
        const matchBatch = (selectedBatch === 'all') || (batch === selectedBatch);
        const matchSearch = query === '' || textContent.includes(query);

        if (matchTab && matchBatch && matchSearch) {
          row.style.display = '';
          visible++;
        } else {
          row.style.display = 'none';
        }
      });

      if (countDisplay) {
        countDisplay.textContent = visible;
      }
    }

    tabFilters.forEach(tab => {
      tab.addEventListener('click', () => {
        tabFilters.forEach(t => {
          t.classList.remove('bg-jk-blue', 'text-jk-white');
          t.classList.add('text-on-surface-variant');
        });
        tab.classList.add('bg-jk-blue', 'text-jk-white');
        tab.classList.remove('text-on-surface-variant');
        currentTab = tab.getAttribute('data-tab');
        applyFilters();
      });
    });

    filterBatch.addEventListener('change', applyFilters);
    searchInput.addEventListener('input', applyFilters);
  });
</script>
</div>
