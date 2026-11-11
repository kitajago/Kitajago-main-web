<div>
<div class="flex flex-col w-full">
<!-- Page Hero / Overview Banner (Subtle & EdTech Polished) -->
<div class="relative overflow-hidden rounded-[20px] bg-gradient-to-r from-jk-navy via-primary-container to-jk-blue text-on-primary p-space-lg mb-space-lg shadow-sm">
<div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-jk-lime/10 blur-2xl pointer-events-none"></div>
<div class="absolute right-40 -bottom-20 w-72 h-72 rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="max-w-2xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-primary-fixed text-label-sm font-label-sm backdrop-blur-md mb-space-xs">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime animate-pulse"></span>
          Tahun Ajaran 2024/2025 Genap
        </div>
<h1 class="font-headline-lg text-headline-lg tracking-tight text-white mb-space-xs">Batch Saya</h1>
<p class="font-body-md text-body-md text-surface-variant font-body-md max-w-xl">
          Kelola seluruh kelas, pantau progres kurikulum pertemuan, dan periksa kelengkapan absensi peserta secara real-time.
        </p>
</div>
<!-- Quick Stat Summary Chips -->
<div class="flex flex-wrap items-center gap-space-sm bg-surface-container-lowest/10 backdrop-blur-md p-space-sm rounded-xl border-none">
<div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Total Diampu</span>
<span class="font-headline-sm text-headline-sm text-white">5 <span class="font-label-md text-label-md text-surface-variant">Batch</span></span>
</div>
<div class="h-8 w-px bg-white/10 hidden sm:block"></div>
<div class="px-space-md py-space-xs rounded-lg bg-jk-lime/15 flex flex-col">
<span class="font-label-sm text-label-sm text-secondary-fixed uppercase tracking-wider">Berjalan</span>
<span class="font-headline-sm text-headline-sm text-jk-lime font-bold">3 <span class="font-label-md text-label-md text-secondary-fixed">Kelas</span></span>
</div>
<div class="h-8 w-px bg-white/10 hidden sm:block"></div>
<div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Mendatang</span>
<span class="font-headline-sm text-headline-sm text-white">1</span>
</div>
<div class="h-8 w-px bg-white/10 hidden sm:block"></div>
<div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Selesai</span>
<span class="font-headline-sm text-headline-sm text-white">1</span>
</div>
</div>
</div>
</div>
<!-- Search, Filter Tabs & State Simulator Controller -->
<div class="flex flex-col gap-space-md mb-space-lg">
<!-- Row 1: Search and Sort Toolbar -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
<!-- Search Input -->
<div class="relative w-full sm:w-96">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">search</span>
<input class="w-full h-12 pl-11 pr-4 bg-surface-container-lowest text-on-surface rounded-xl font-body-sm text-body-sm placeholder:text-outline shadow-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" id="batch-search-input" placeholder="Cari nama course atau batch..." type="text"/>
</div>
<!-- Right controls: Sort Dropdown & Empty State Switcher -->
<div class="flex items-center gap-space-sm flex-wrap sm:flex-nowrap">
<!-- Sort Control -->
<div class="relative flex items-center bg-surface-container-lowest rounded-xl px-3 h-12 shadow-sm">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant mr-2">sort</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mr-1.5">Urutkan:</span>
<select class="bg-transparent text-on-surface font-label-md text-label-md font-semibold cursor-pointer outline-none pr-1" id="batch-sort-select">
<option value="terbaru">Terbaru</option>
<option value="progres">Progres Terbanyak</option>
<option value="jadwal">Jadwal Terdekat</option>
</select>
</div>
<!-- Interactive Simulator Toggle for Reviewer -->
<div class="flex items-center bg-surface-container-low p-1 rounded-xl shadow-inner">
<button class="px-3 py-1.5 rounded-lg text-label-sm font-label-sm transition-all bg-surface-container-lowest text-jk-blue font-semibold shadow-sm" id="btn-mode-normal" onclick="setSimulatorState('normal')" type="button">
            Tampilan Normal (5)
          </button>
<button class="px-3 py-1.5 rounded-lg text-label-sm font-label-sm text-on-surface-variant hover:text-on-surface transition-all font-medium" id="btn-mode-empty" onclick="setSimulatorState('empty')" type="button">
            Simulasi Kosong
          </button>
</div>
</div>
</div>
<!-- Row 2: Status Category Tabs -->
<div class="flex items-center justify-between overflow-x-auto pb-1 no-scrollbar border-b-0">
<div class="flex items-center gap-2" id="filter-tabs-wrapper">
<button class="batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-semibold transition-all bg-jk-blue text-on-primary shadow-sm" data-filter="all" onclick="filterBatches('all')">
          Semua (5)
        </button>
<button class="batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container-high transition-all flex items-center gap-1.5" data-filter="berjalan" onclick="filterBatches('berjalan')">
<span>Berjalan (3)</span>
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
</button>
<button class="batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container-high transition-all" data-filter="akan-datang" onclick="filterBatches('akan-datang')">
          Akan Datang (1)
        </button>
<button class="batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container-high transition-all" data-filter="selesai" onclick="filterBatches('selesai')">
          Selesai (1)
        </button>
</div>
<div class="hidden lg:flex items-center gap-2 text-label-sm font-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-jk-blue">info</span>
<span>Perbarui data absensi segera setelah sesi tatap muka selesai.</span>
</div>
</div>
</div>
<!-- Grid of Batch Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg" id="batch-grid">
<!-- Card 1: Web Development Dasar (Berjalan, Absensi Alert) -->
<div class="batch-card group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1" data-status="berjalan" data-title="web development dasar batch 3 reguler sore">
<div>
<!-- Card Top: Visual banner & Badge -->
<div class="relative w-full h-40 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Modern web development interface mockup showing clean JavaScript and HTML code on ultra sleek screens with indigo and electric lime neon accents in a collaborative classroom studio environment, cinematic lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkusTXygc5LHXxvbW5fwKJO8jUfrSQ-uc1yhJGL4l8DjGSKNuFQUcB7iDaocpQIFPT0A7tZ3xixeeNIGg8CWkWwVC7OweSmOKqVsNGsus_lMwggO_Zz0ZCovP2RKx19LVnb3E3F8If0yPfpDWa38-08_OreEIi5mgSSe0DO-9YiINAeMYMsEGpp6of7_1GbtKTvwV-zSrL4gUufwYUwA40lDmLDrL-B7khPM8fWKU"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-black/20"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide">
              Coding &amp; Software
            </span>
</div>
<div class="absolute top-3 right-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime text-on-secondary-fixed font-label-sm text-label-sm font-bold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
              Berjalan
            </span>
</div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block">ID: BATCH-WEB-03</span>
<h3 class="font-title-md text-title-md font-bold text-white leading-tight truncate">Web Development Dasar</h3>
</div>
</div>
<!-- Meta Details -->
<div class="mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Batch 3 — Reguler Sore</span>
<span class="px-2 py-0.5 rounded-md bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold">Tatap Muka</span>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
<span>10 Feb – 30 Mar 2025</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">group</span>
<span>48 Siswa Terdaftar</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">schedule</span>
<span class="truncate">Setiap Selasa &amp; Kamis, 16.00 – 17.30 WIB</span>
</div>
</div>
</div>
<!-- Progress Tracker -->
<div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Progres Sesi</span>
<span class="font-label-sm text-label-sm font-bold text-jk-blue">4 dari 8 Sesi (50%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: 50%;"></div>
</div>
<div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[13px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-jk-lime">radio_button_checked</span>
              Sesi 5: Hari ini, 16.00 WIB
            </span>
</div>
</div>
<!-- Unfilled Attendance Alert Chip -->
<div class="mb-space-md px-3 py-2.5 rounded-xl bg-error-container/40 text-on-error-container flex items-start gap-2.5">
<span class="material-symbols-outlined text-[18px] text-error flex-shrink-0 mt-0.5">warning</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-error">Absensi Belum Lengkap</span>
<span class="font-body-sm text-[13px] leading-tight">1 Sesi absensi belum diisi (Pertemuan Sesi 4).</span>
</div>
</div>
</div>
<!-- Action Button -->
<div class="pt-space-xs">
<a class="w-full py-2.5 px-4 rounded-xl bg-jk-blue hover:bg-jk-navy text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors shadow-sm group-hover:shadow" href="#">
<span>Lihat Batch &amp; Isi Absensi</span>
<span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Card 2: Logika Pemrograman & Scratch (Berjalan, All Clean) -->
<div class="batch-card group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1" data-status="berjalan" data-title="logika pemrograman &amp; scratch batch 2 akhir pekan ceria">
<div>
<!-- Card Top: Visual banner & Badge -->
<div class="relative w-full h-40 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Vibrant visual programming blocks and playful animated 2D robot sprites on a modern clean tablet screen in a bright cheerful classroom, soft natural daylight, educational children technology aesthetic" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDePu4ywHDDk3wxfLgoxMPOSGVHtiR8TqtgLUoIxqg1vAP4RG85iCDM9deAeRtJIiawpKR2CUBwKvEkePfGdwDewu9WtPUjNI0Iybo6RIyzthOP8KTpt_XttiyNW4KAwGStxKDri0PDyz7PfIFABbNjZt2_EWO5OEtblOngbdLmLNkW4qke80ijKFBfMoJYy_btmIVPyozujqxMKIx9R0xhKEOGNwzP0pjlnm38hi8"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-black/20"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide">
              Logika &amp; Koding Anak
            </span>
</div>
<div class="absolute top-3 right-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime text-on-secondary-fixed font-label-sm text-label-sm font-bold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
              Berjalan
            </span>
</div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block">ID: BATCH-SCR-02</span>
<h3 class="font-title-md text-title-md font-bold text-white leading-tight truncate">Logika Pemrograman &amp; Scratch</h3>
</div>
</div>
<!-- Meta Details -->
<div class="mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Batch 2 — Akhir Pekan Ceria</span>
<span class="px-2 py-0.5 rounded-md bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-bold">Penuh</span>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
<span>15 Feb – 15 Apr 2025</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">group</span>
<span>50 Siswa (Kuota Penuh)</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">schedule</span>
<span class="truncate">Setiap Sabtu, 09.30 – 11.00 WIB</span>
</div>
</div>
</div>
<!-- Progress Tracker -->
<div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Progres Sesi</span>
<span class="font-label-sm text-label-sm font-bold text-jk-blue">2 dari 12 Sesi (16%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: 16%;"></div>
</div>
<div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[13px]">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-primary">event_upcoming</span>
              Sesi 3: Sabtu, 01 Mar 2025
            </span>
</div>
</div>
<!-- Attendance Clean Chip -->
<div class="mb-space-md px-3 py-2.5 rounded-xl bg-secondary-container/20 text-on-secondary-fixed-variant flex items-center gap-2.5">
<span class="material-symbols-outlined text-[20px] text-secondary flex-shrink-0">check_circle</span>
<span class="font-label-sm text-label-sm font-semibold">Seluruh Absensi Lengkap Terdata</span>
</div>
</div>
<!-- Action Button -->
<div class="pt-space-xs">
<a class="w-full py-2.5 px-4 rounded-xl bg-surface-container hover:bg-jk-blue hover:text-on-primary text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Batch</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
<!-- Card 3: Robotik & IoT Starter (Berjalan, Absensi Alert) -->
<div class="batch-card group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1" data-status="berjalan" data-title="robotik &amp; iot starter batch 1 fast track sore">
<div>
<!-- Card Top: Visual banner & Badge -->
<div class="relative w-full h-40 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Microcontroller circuit board with breadboards, glowing LED sensors, jumper cables, and miniature robotics kit arranged neatly on a wooden maker table in a modern STEM lab" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIvyFJgiefmMmoBW02HYh5qXqCWT33S38xXDHUB7seRyd1v1XNmrJ79kroiD6KdueDR8vj1DvuzWahBkIRGKJVz2I7slodl51PrDdQ_pJdv5sSMIOFXWA-oLzdVpFtexQSjgtKGA9Un1leDSXMOQCdAgkegNe3kPMuIO8ndUW2V--Peuc8snWgPrnFs8K5CJ0sRUG6-E2IOZvWMatyuhaHio-KAZnhgGlGLSHD5lo"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-black/20"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide">
              STEM &amp; Robotik
            </span>
</div>
<div class="absolute top-3 right-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime text-on-secondary-fixed font-label-sm text-label-sm font-bold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
              Berjalan
            </span>
</div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block">ID: BATCH-IOT-01</span>
<h3 class="font-title-md text-title-md font-bold text-white leading-tight truncate">Robotik &amp; IoT Starter</h3>
</div>
</div>
<!-- Meta Details -->
<div class="mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Batch 1 — Fast Track Sore</span>
<span class="px-2 py-0.5 rounded-md bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold">Hybrid</span>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
<span>05 Jan – 28 Feb 2025</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">group</span>
<span>44 Siswa Terdaftar</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">schedule</span>
<span class="truncate">Setiap Senin, 16.00 – 17.30 WIB</span>
</div>
</div>
</div>
<!-- Progress Tracker -->
<div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Progres Sesi</span>
<span class="font-label-sm text-label-sm font-bold text-jk-blue">7 dari 8 Sesi (88%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: 88%;"></div>
</div>
<div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[13px]">
<span class="flex items-center gap-1 text-jk-navy font-medium">
<span class="material-symbols-outlined text-[15px] text-jk-navy">flag</span>
              Sesi 8 (Terakhir): Senin depan, 16.00 WIB
            </span>
</div>
</div>
<!-- Unfilled Attendance Alert Chip -->
<div class="mb-space-md px-3 py-2.5 rounded-xl bg-error-container/40 text-on-error-container flex items-start gap-2.5">
<span class="material-symbols-outlined text-[18px] text-error flex-shrink-0 mt-0.5">notification_important</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-error">Perlu Verifikasi Absensi</span>
<span class="font-body-sm text-[13px] leading-tight">1 Sesi absensi belum diverifikasi (Sesi 7).</span>
</div>
</div>
</div>
<!-- Action Button -->
<div class="pt-space-xs">
<a class="w-full py-2.5 px-4 rounded-xl bg-jk-blue hover:bg-jk-navy text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors shadow-sm group-hover:shadow" href="#">
<span>Verifikasi &amp; Lihat Batch</span>
<span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
</a>
</div>
</div>
<!-- Card 4: Python untuk Sains Data Pemula (Akan Datang) -->
<div class="batch-card group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1" data-status="akan-datang" data-title="python untuk sains data pemula batch 1 intensif ramadan">
<div>
<!-- Card Top: Visual banner & Badge -->
<div class="relative w-full h-40 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Python data science visualization dashboard showing colorful clean correlation matrices, scatter plots, and futuristic predictive AI analytics diagrams in Kitajago blue and teal brand colors" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrbWHfvb5n8viKiSyWbcWpL1hznYAwA2qU0F_TVnWTQpwqEgpsJxvJWH8jYaYdm6Yr-UmKG1Hz9BKiq9bXCC6cUJuTUsHx38vG9Gmj2zf2KGlolRPzWcPMoj4PnnK6J692u5OkY8dnfNloU92ccsqnFr3BovpTPl8VWl3XFZRGF_2QIWiTGRacwBfA1pqAZh5SQ4J0sgz9ezrzSIMTvXkqYHaD4OpBbszemz8Ze2E"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-black/20"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide">
              Data &amp; Kecerdasan Buatan
            </span>
</div>
<div class="absolute top-3 right-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold shadow-sm">
<span class="material-symbols-outlined text-[14px]">schedule</span>
              Akan Datang
            </span>
</div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block">ID: BATCH-PYD-01</span>
<h3 class="font-title-md text-title-md font-bold text-white leading-tight truncate">Python Sains Data Pemula</h3>
</div>
</div>
<!-- Meta Details -->
<div class="mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Batch 1 — Intensif Ramadan</span>
<span class="px-2 py-0.5 rounded-md bg-surface-variant text-on-surface-variant font-label-sm text-label-sm font-medium">Online Zoom</span>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
<span>15 Mar – 10 Mei 2025</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">group</span>
<span>36 Siswa (Target 40)</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">schedule</span>
<span class="truncate">Setiap Rabu &amp; Jumat, 15.30 – 17.00 WIB</span>
</div>
</div>
</div>
<!-- Progress Tracker (Not Started) -->
<div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Progres Sesi</span>
<span class="font-label-sm text-label-sm font-semibold text-outline">0 dari 10 Sesi (Belum Dimulai)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-outline-variant rounded-full" style="width: 0%;"></div>
</div>
<div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[13px]">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[15px]">hourglass_top</span>
              Mulai dalam 18 hari
            </span>
</div>
</div>
<!-- Preparation Chip -->
<div class="mb-space-md px-3 py-2.5 rounded-xl bg-primary-fixed/40 text-on-primary-fixed-variant flex items-center gap-2.5">
<span class="material-symbols-outlined text-[18px] text-jk-blue flex-shrink-0">task_alt</span>
<span class="font-label-sm text-label-sm font-semibold truncate">Modul Sesi 1–3 Disetujui Operator</span>
</div>
</div>
<!-- Action Button -->
<div class="pt-space-xs">
<a class="w-full py-2.5 px-4 rounded-xl bg-surface-container hover:bg-jk-blue hover:text-on-primary text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Kelola Silabus &amp; Batch</span>
<span class="material-symbols-outlined text-[18px]">menu_book</span>
</a>
</div>
</div>
<!-- Card 5: Dasar Desain Web & Figma UI/UX (Selesai) -->
<div class="batch-card group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1" data-status="selesai" data-title="dasar desain web &amp; figma ui/ux batch 2 liburan cerdas">
<div>
<!-- Card Top: Visual banner & Badge -->
<div class="relative w-full h-40 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Figma UI UX design workspace showing sleek modern wireframes and mobile user interface cards on a high resolution monitor, creative design studio layout with soft diffused lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCr9ZXrlJui9vjPwhdHzNJrvVSMksQK0f1J90lIlYSXvR3uTWaXOXeI5ZBBVnHDNMm66-Fu9pqa2bzO2Eot8s9gxVjgbR0t3FYwOu3YMSL2bnd0eQwSPG0EffCp7Nz3mwB5bFMZOVORppsNtzNY6Xq_Qot24LnyrrvykY8epwRRVJLzwKdq16hBTFune6p7bl9TANo_ULrKegDs1GVo5LRnGWSK0Nooj2nAV8TWQN8"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-black/20"></div>
<div class="absolute top-3 left-3">
<span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide">
              Desain Grafis &amp; UI/UX
            </span>
</div>
<div class="absolute top-3 right-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm font-bold shadow-sm">
<span class="material-symbols-outlined text-[14px] text-jk-green">done_all</span>
              Selesai
            </span>
</div>
<div class="absolute bottom-3 left-3 right-3 text-white">
<span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider block">ID: BATCH-FIG-02</span>
<h3 class="font-title-md text-title-md font-bold text-white leading-tight truncate">Dasar Desain Web &amp; Figma</h3>
</div>
</div>
<!-- Meta Details -->
<div class="mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Batch 2 — Liburan Cerdas</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-medium">Terselesaikan</span>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
<span>01 Des 2024 – 25 Jan 2025</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">school</span>
<span>42 Siswa Lulus Bersertifikat</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[17px] text-jk-navy">event_available</span>
<span class="truncate">Tuntas pada 25 Jan 2025</span>
</div>
</div>
</div>
<!-- Progress Tracker (Completed 100%) -->
<div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
<div class="flex justify-between items-center mb-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Progres Sesi</span>
<span class="font-label-sm text-label-sm font-bold text-jk-green">8 dari 8 Sesi Selesai (100%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-jk-green rounded-full" style="width: 100%;"></div>
</div>
<div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[13px]">
<span class="flex items-center gap-1 text-jk-green font-medium">
<span class="material-symbols-outlined text-[15px]">verified</span>
              Rapor Terbit &amp; Dikirim ke Orang Tua
            </span>
</div>
</div>
<!-- Capaian Chip -->
<div class="mb-space-md px-3 py-2.5 rounded-xl bg-secondary-container/20 text-on-secondary-fixed-variant flex items-center gap-2.5">
<span class="material-symbols-outlined text-[18px] text-secondary flex-shrink-0">workspace_premium</span>
<span class="font-label-sm text-label-sm font-semibold truncate">Nilai &amp; Absensi Final Terkunci (96%)</span>
</div>
</div>
<!-- Action Button -->
<div class="pt-space-xs">
<a class="w-full py-2.5 px-4 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors" href="#">
<span>Lihat Arsip Batch</span>
<span class="material-symbols-outlined text-[18px]">inventory_2</span>
</a>
</div>
</div>
</div>
<!-- Empty State Container (Hidden by default, can be toggled via simulator switch or empty filter) -->
<div class="hidden flex-col items-center justify-center text-center p-space-xl my-space-lg bg-surface-container-lowest rounded-[20px] shadow-sm max-w-2xl mx-auto w-full" id="empty-state-view">
<!-- Friendly Teacher / Study Thematic Illustration -->
<div class="w-32 h-32 rounded-full bg-primary-fixed flex items-center justify-center mb-space-md text-jk-blue">
<svg class="w-16 h-16 text-jk-blue" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewbox="0 0 64 64">
<path d="M8 50V16a4 4 0 0 1 4-4h40a4 4 0 0 1 4 4v34"></path>
<path d="M4 52h56"></path>
<path d="M22 24h20"></path>
<path d="M22 32h14"></path>
<circle class="fill-jk-lime stroke-jk-blue stroke-[2.5]" cx="48" cy="40" r="10"></circle>
<path class="stroke-primary stroke-[2.5]" d="M48 37v6"></path>
<path class="stroke-primary stroke-[2.5]" d="M45 40h6"></path>
</svg>
</div>
<h2 class="font-headline-md text-headline-md font-bold text-on-surface mb-space-xs">
      Belum Ada Batch yang Kamu Ampu
    </h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mb-space-lg leading-relaxed">
      Saat ini belum ada batch yang ditugaskan kepada akunmu untuk filter ini. Silakan hubungi admin atau operator jika jadwal mengajar belum muncul di portal.
    </p>
<div class="flex flex-col sm:flex-row items-center gap-space-sm w-full justify-center">
<button class="w-full sm:w-auto px-6 py-3 rounded-xl bg-jk-blue hover:bg-jk-navy text-on-primary font-label-md text-label-md font-semibold transition-all shadow-sm flex items-center justify-center gap-2" onclick="setSimulatorState('normal')" type="button">
<span class="material-symbols-outlined text-[18px]">refresh</span>
        Kembali ke Semua Batch
      </button>
<a class="w-full sm:w-auto px-6 py-3 rounded-xl bg-jk-lime hover:brightness-95 text-jk-blue font-label-md text-label-md font-bold transition-all flex items-center justify-center gap-2 shadow-sm" href="#">
<span class="material-symbols-outlined text-[18px]">support_agent</span>
        Hubungi Operator / Bantuan
      </a>
</div>
<div class="mt-space-lg pt-space-md border-t-0 flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-blue">headset_mic</span>
<span>Layanan Operator Kitajago aktif Senin - Sabtu, 08.00 - 18.00 WIB</span>
</div>
</div>
<!-- Bottom Guidance / Quick Help Callout -->
<div class="mt-space-xl p-space-lg rounded-[20px] bg-jk-blue-08 flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-jk-blue text-white flex items-center justify-center flex-shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">school</span>
</div>
<div>
<h4 class="font-title-md text-title-md font-bold text-jk-navy">Panduan Pengisian Absensi &amp; Rapor Kitajago</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl mt-0.5">
          Pastikan untuk mengisi presensi maksimal 2 jam setelah kelas berakhir untuk menjaga keakuratan rekap kehadiran serta sinkronisasi ke aplikasi mobile orang tua murid.
        </p>
</div>
</div>
<div class="flex-shrink-0 w-full md:w-auto flex justify-end">
<a class="px-5 py-2.5 rounded-xl bg-surface-container-lowest text-jk-blue hover:bg-white font-label-md text-label-md font-semibold transition-all shadow-sm flex items-center gap-1.5" href="#">
<span class="material-symbols-outlined text-[18px]">download</span>
        Unduh SOP Mengajar
      </a>
</div>
</div>
</div>
<script>
  let currentFilter = 'all';

  function filterBatches(status) {
    currentFilter = status;
    const cards = document.querySelectorAll('.batch-card');
    const tabs = document.querySelectorAll('.batch-filter-tab');
    const emptyView = document.getElementById('empty-state-view');
    const gridView = document.getElementById('batch-grid');
    const searchVal = document.getElementById('batch-search-input').value.toLowerCase().trim();

    // Update active tab visuals
    tabs.forEach(tab => {
      const tabFilter = tab.getAttribute('data-filter');
      if (tabFilter === status) {
        tab.className = "batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-semibold transition-all bg-jk-blue text-on-primary shadow-sm flex items-center gap-1.5";
      } else {
        tab.className = "batch-filter-tab px-4 py-2 rounded-full font-label-md text-label-md font-medium text-on-surface-variant hover:bg-surface-container-high transition-all flex items-center gap-1.5";
      }
    });

    let visibleCount = 0;
    cards.forEach(card => {
      const cardStatus = card.getAttribute('data-status');
      const cardTitle = card.getAttribute('data-title');
      const matchesStatus = (status === 'all' || cardStatus === status);
      const matchesSearch = (!searchVal || cardTitle.includes(searchVal));

      if (matchesStatus && matchesSearch) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    if (visibleCount === 0) {
      gridView.style.display = 'none';
      emptyView.classList.remove('hidden');
      emptyView.style.display = 'flex';
    } else {
      gridView.style.display = 'grid';
      emptyView.classList.add('hidden');
      emptyView.style.display = 'none';
    }
  }

  function setSimulatorState(mode) {
    const btnNormal = document.getElementById('btn-mode-normal');
    const btnEmpty = document.getElementById('btn-mode-empty');
    const emptyView = document.getElementById('empty-state-view');
    const gridView = document.getElementById('batch-grid');

    if (mode === 'empty') {
      btnEmpty.className = "px-3 py-1.5 rounded-lg text-label-sm font-label-sm transition-all bg-surface-container-lowest text-jk-blue font-semibold shadow-sm";
      btnNormal.className = "px-3 py-1.5 rounded-lg text-label-sm font-label-sm text-on-surface-variant hover:text-on-surface transition-all font-medium";
      
      gridView.style.display = 'none';
      emptyView.classList.remove('hidden');
      emptyView.style.display = 'flex';
    } else {
      btnNormal.className = "px-3 py-1.5 rounded-lg text-label-sm font-label-sm transition-all bg-surface-container-lowest text-jk-blue font-semibold shadow-sm";
      btnEmpty.className = "px-3 py-1.5 rounded-lg text-label-sm font-label-sm text-on-surface-variant hover:text-on-surface transition-all font-medium";
      
      document.getElementById('batch-search-input').value = '';
      filterBatches('all');
    }
  }

  // Interactive Live Search
  document.getElementById('batch-search-input')?.addEventListener('input', function(e) {
    filterBatches(currentFilter);
  });

  // Sort dropdown handling
  document.getElementById('batch-sort-select')?.addEventListener('change', function(e) {
    const grid = document.getElementById('batch-grid');
    const cards = Array.from(grid.querySelectorAll('.batch-card'));
    
    if (e.target.value === 'progres') {
      // Sort logic demo
      cards.reverse().forEach(card => grid.appendChild(card));
    } else if (e.target.value === 'terbaru') {
      cards.forEach(card => grid.appendChild(card));
    }
  });
</script>
</div>
