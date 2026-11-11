<div class="flex flex-col w-full">
<!-- Breadcrumb & Top Bar -->
<div class="flex items-center justify-between pb-space-md">
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-label-sm text-label-sm text-outline">
<a class="hover:text-jk-blue transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
        Beranda
      </a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-semibold">Kelas Saya</span>
</nav>
<div class="hidden sm:flex items-center gap-2 font-label-sm text-label-sm text-jk-navy bg-surface-container px-3 py-1 rounded-full">
<span class="w-2 h-2 rounded-full bg-jk-green animate-pulse"></span>
      Tahun Ajaran 2024/2025 Genap
    </div>
</div>
<!-- Header Area -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-lg">
<div class="max-w-2xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-label-sm font-semibold mb-2">
<span class="material-symbols-outlined text-[16px] text-secondary">school</span>
        Ruang Belajar Interaktif
      </div>
<h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight leading-tight">
        Kelas Saya
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">
        Akses seluruh materi pembelajaran, sesi webinar live Zoom, dan tugas mandiri kamu dalam satu kendali belajar terpadu.
      </p>
</div>
<!-- Search & Quick Sort Actions -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm w-full lg:w-auto">
<div class="relative flex-1 sm:w-72">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-12 pl-11 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline font-label-md text-label-md shadow-sm focus:outline-none focus:bg-jk-white transition-all shadow-[0_2px_8px_rgba(3,53,154,0.04)]" id="courseSearchInput" placeholder="Cari nama kelas atau tutor..." type="text"/>
</div>
<div class="relative">
<select class="w-full sm:w-auto h-12 pl-4 pr-10 rounded-xl bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-[0_2px_8px_rgba(3,53,154,0.04)] focus:outline-none appearance-none cursor-pointer" id="courseSortSelect">
<option value="recent">Terbaru Diikuti</option>
<option value="schedule">Jadwal Terdekat</option>
<option value="alpha">Nama Kelas (A-Z)</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">expand_more</span>
</div>
</div>
</div>
<!-- Summary Quick Stat Strip -->
<div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-sm mb-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex flex-wrap items-center gap-space-md sm:gap-space-lg w-full md:w-auto">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-jk-lime-20 flex items-center justify-center text-jk-navy font-bold">
<span class="material-symbols-outlined text-[20px]">play_lesson</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-jk-blue leading-none">2</div>
<div class="font-label-sm text-label-sm text-outline mt-0.5">Kelas Berjalan</div>
</div>
</div>
<div class="h-8 w-px bg-surface-container hidden sm:block"></div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[20px]">upcoming</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-primary leading-none">1</div>
<div class="font-label-sm text-label-sm text-outline mt-0.5">Segera Mulai</div>
</div>
</div>
<div class="h-8 w-px bg-surface-container hidden sm:block"></div>
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-jk-navy font-bold">
<span class="material-symbols-outlined text-[20px]">verified</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-jk-navy leading-none">1</div>
<div class="font-label-sm text-label-sm text-outline mt-0.5">Kelas Selesai</div>
</div>
</div>
</div>
<!-- Active Indicator Pill -->
<div class="w-full md:w-auto flex items-center justify-between md:justify-end gap-3 bg-surface-container-low px-4 py-2 rounded-xl">
<div class="flex items-center gap-2">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-jk-lime opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary-fixed-dim"></span>
</span>
<span class="font-label-sm text-label-sm text-jk-navy font-medium">Sesi Live Hari Ini:</span>
</div>
<span class="font-label-md text-label-md font-semibold text-jk-blue">16.00 WIB (Matematika)</span>
</div>
</div>
<!-- Filter Pill Tabs -->
<div class="flex items-center gap-2 overflow-x-auto pb-2 mb-space-lg scrollbar-none" id="statusFilterBar">
<button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-primary-container text-on-primary font-semibold shadow-[0_4px_14px_rgba(3,53,154,0.18)]" data-filter="all" onclick="filterCourses('all', this)">
      Semua Kelas <span class="ml-1.5 px-2 py-0.5 rounded-full bg-jk-white/20 text-on-primary font-label-sm text-label-sm">4</span>
</button>
<button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container" data-filter="berjalan" onclick="filterCourses('berjalan', this)">
      Sedang Berjalan <span class="ml-1.5 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">2</span>
</button>
<button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container" data-filter="akan-datang" onclick="filterCourses('akan-datang', this)">
      Akan Datang <span class="ml-1.5 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">1</span>
</button>
<button class="filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container" data-filter="selesai" onclick="filterCourses('selesai', this)">
      Selesai <span class="ml-1.5 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">1</span>
</button>
</div>
<!-- Course Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg items-stretch" id="courseGrid">
<!-- CARD 1: Matematika & Numerasi (Berjalan) -->
<article class="course-card flex flex-col justify-between rounded-[20px] bg-surface-container-lowest p-space-md sm:p-space-lg shadow-sm hover:shadow-[0_16px_36px_rgba(3,53,154,0.08)] transition-all duration-300 transform hover:-translate-y-1 group" data-status="berjalan" data-title="Matematika &amp; Numerasi Fondasi SD-SMP" data-tutor="Dr. Hendra W.">
<div class="flex flex-col">
<!-- Thumbnail Graphic -->
<div class="relative w-full h-44 rounded-2xl overflow-hidden mb-space-md bg-gradient-to-tr from-primary to-jk-blue flex flex-col justify-between p-4">
<!-- Ambient decorative shapes -->
<div class="absolute -right-6 -bottom-6 w-32 h-32 rounded-full bg-jk-lime opacity-20 blur-xl"></div>
<div class="absolute top-0 right-0 w-24 h-24 bg-jk-white/10 rounded-bl-[40px]"></div>
<img class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40 group-hover:scale-105 transition-transform duration-500" data-alt="Vibrant modern educational 3D illustration of geometric math symbols, numbers, and compass tools in corporate edtech navy blue and electric lime style with soft ambient lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHgDu04Z6qyVuepF67S7wiX6oEdLcE24MivJqC36LvEQRMczKdfphVCCGEpAqNTuVo6OQHP6Nn6mrAS3xK_QvizMEK0iGFy4Sdw84x4M6Rvu0NKEkllxWBJM9GSRAeBmyEUPX4SiU9FxyjtqbATQmi86lqGCJYpoUoVA3C5eL_TOMxgDc-Gkzg2h8SiOtTrk6a0o7CRGQgyckzm4aHfeXg1RPY9HzNlPDD-gqMzTg"/>
<!-- Category Pill and Diagonal Cut Corner Accent -->
<div class="relative z-10 flex items-center justify-between">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span>
              Matematika &amp; Numerasi
            </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-jk-lime text-primary font-label-sm text-label-sm font-bold shadow-[0_2px_8px_rgba(151,222,46,0.35)]">
<span class="material-symbols-outlined text-[14px]">play_circle</span>
              Berjalan
            </span>
</div>
<!-- Bottom Micro Badge -->
<div class="relative z-10 flex items-center justify-between text-on-primary">
<span class="font-label-sm text-label-sm font-mono opacity-80">#BTC-MAT-03</span>
<span class="font-label-sm text-label-sm flex items-center gap-1 bg-jk-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[14px]">videocam</span>
              16 Sesi Live
            </span>
</div>
</div>
<!-- Course Meta Details -->
<div class="flex flex-col gap-1.5">
<div class="font-label-sm text-label-sm text-secondary font-semibold uppercase tracking-wider">
            Batch 3 — Reguler Sore
          </div>
<h2 class="font-title-md text-title-md text-jk-blue leading-snug group-hover:text-surface-tint transition-colors">
            Matematika &amp; Numerasi Fondasi SD-SMP
          </h2>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-outline">calendar_today</span>
<span>10 Mar – 10 Jul 2025 • Sel &amp; Kam (16.00 WIB)</span>
</div>
</div>
<!-- Tutor Profile -->
<div class="flex items-center gap-3 my-space-md p-3 rounded-xl bg-surface-container-low">
<div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-label-md">
            HW
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">Dr. Hendra W., M.Sc</span>
<span class="font-label-sm text-label-sm text-outline truncate">Lead Tutor Numerasi</span>
</div>
</div>
<!-- Progress Tracker -->
<div class="space-y-1.5 mb-2">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Progress Kehadiran</span>
<span class="font-semibold text-jk-blue">8 dari 16 Sesi (50%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-gradient-to-r from-jk-blue to-jk-lime rounded-full w-1/2 transition-all duration-500"></div>
</div>
</div>
<!-- Notification Tag -->
<div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-jk-lime-20 text-jk-navy font-label-sm text-label-sm font-medium mb-space-md">
<span class="material-symbols-outlined text-[18px] text-secondary">notifications_active</span>
<span class="truncate">Sesi 9 dijadwalkan sore ini (16.00)</span>
</div>
</div>
<!-- Action Button -->
<a class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg shadow-[0_8px_16px_rgba(151,222,46,0.28)] hover:brightness-105 active:scale-[0.99] transition-all font-semibold" href="#">
<span class="material-symbols-outlined text-[20px]">login</span>
        Masuk Kelas
      </a>
</article>
<!-- CARD 2: Robotik & Otomasi Dasar Anak (Berjalan) -->
<article class="course-card flex flex-col justify-between rounded-[20px] bg-surface-container-lowest p-space-md sm:p-space-lg shadow-sm hover:shadow-[0_16px_36px_rgba(3,53,154,0.08)] transition-all duration-300 transform hover:-translate-y-1 group" data-status="berjalan" data-title="Robotik &amp; Otomasi Dasar Anak" data-tutor="Budi Santoso">
<div class="flex flex-col">
<!-- Thumbnail Graphic -->
<div class="relative w-full h-44 rounded-2xl overflow-hidden mb-space-md bg-gradient-to-tr from-tertiary to-tertiary-container flex flex-col justify-between p-4">
<div class="absolute -left-6 -top-6 w-32 h-32 rounded-full bg-primary-fixed opacity-30 blur-xl"></div>
<div class="absolute bottom-0 right-0 w-24 h-24 bg-jk-white/10 rounded-tl-[40px]"></div>
<img class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40 group-hover:scale-105 transition-transform duration-500" data-alt="Futuristic playful learning robotics concept showing small smart microcontrollers, colorful sensors, and robotic arms built by elementary students with clean studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAllDjnhDrY73x3ZQpaYYXcLhZ-aHoHapLQiAMpw_uIfAWjH_bSFu09TbgYm3IQOjgZSAxVMoEDeJ0Pf8NNRdxhhFc4bvqEi_QdbckLhElyzl_fguNYQA90pGtTWGC9fFy4Ra0g6CTsyJRSkX_83xziX5YdeFqAuw4GmgUhXQS9UxWjObLOU2mGIHS29kuX6q1otiqSI5P8smBeTl2Vc30dMaHrlT-CNOLMmC1Rixg"/>
<!-- Category Pill & Status -->
<div class="relative z-10 flex items-center justify-between">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span>
              STEM &amp; Robotik
            </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-jk-lime text-primary font-label-sm text-label-sm font-bold shadow-[0_2px_8px_rgba(151,222,46,0.35)]">
<span class="material-symbols-outlined text-[14px]">play_circle</span>
              Berjalan
            </span>
</div>
<div class="relative z-10 flex items-center justify-between text-on-primary">
<span class="font-label-sm text-label-sm font-mono opacity-80">#BTC-ROB-01</span>
<span class="font-label-sm text-label-sm flex items-center gap-1 bg-jk-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[14px]">videocam</span>
              8 Sesi Terjadwal
            </span>
</div>
</div>
<!-- Course Meta Details -->
<div class="flex flex-col gap-1.5">
<div class="font-label-sm text-label-sm text-secondary font-semibold uppercase tracking-wider">
            Batch 1 — Robotika Starter
          </div>
<h2 class="font-title-md text-title-md text-jk-blue leading-snug group-hover:text-surface-tint transition-colors">
            Robotik &amp; Otomasi Dasar Anak
          </h2>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-outline">calendar_today</span>
<span>01 Apr – 30 Jun 2025 • Minggu (09.00 WIB)</span>
</div>
</div>
<!-- Tutor Profile -->
<div class="flex items-center gap-3 my-space-md p-3 rounded-xl bg-surface-container-low">
<div class="w-9 h-9 rounded-full bg-tertiary-container text-on-tertiary flex items-center justify-center font-bold text-label-md">
            BS
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">Budi Santoso, M.Kom</span>
<span class="font-label-sm text-label-sm text-outline truncate">Instruktur IoT &amp; Microcontroller</span>
</div>
</div>
<!-- Progress Tracker -->
<div class="space-y-1.5 mb-2">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Progress Kehadiran</span>
<span class="font-semibold text-jk-blue">4 dari 8 Sesi (50%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-gradient-to-r from-jk-blue to-jk-lime rounded-full w-1/2 transition-all duration-500"></div>
</div>
</div>
<!-- Notification Tag -->
<div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-medium mb-space-md">
<span class="material-symbols-outlined text-[18px] text-jk-navy">event</span>
<span class="truncate">Sesi 5 berikutnya: Minggu, 02 Mar</span>
</div>
</div>
<!-- Action Button -->
<a class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg shadow-[0_8px_16px_rgba(151,222,46,0.28)] hover:brightness-105 active:scale-[0.99] transition-all font-semibold" href="#">
<span class="material-symbols-outlined text-[20px]">login</span>
        Masuk Kelas
      </a>
</article>
<!-- CARD 3: Logika Algoritma & Python Kidz (Akan Datang) -->
<article class="course-card flex flex-col justify-between rounded-[20px] bg-surface-container-lowest p-space-md sm:p-space-lg shadow-sm hover:shadow-[0_16px_36px_rgba(3,53,154,0.08)] transition-all duration-300 transform hover:-translate-y-1 group" data-status="akan-datang" data-title="Logika Algoritma &amp; Python Kidz" data-tutor="Gita Permata">
<div class="flex flex-col">
<!-- Thumbnail Graphic -->
<div class="relative w-full h-44 rounded-2xl overflow-hidden mb-space-md bg-gradient-to-tr from-jk-blue to-tertiary-container flex flex-col justify-between p-4">
<div class="absolute -right-4 top-2 w-28 h-28 rounded-full bg-jk-lime-20 blur-xl"></div>
<img class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40 group-hover:scale-105 transition-transform duration-500" data-alt="Creative educational visualization of Python code blocks, algorithm flowchart cards, and friendly digital mascots on dark blue gradient backdrop with lime highlights" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkWqw_XtwqHrIH48pjb9FEmlpCausp-kEhcD0NM5ALDG7glqPiMbo5yriUv6NkVAGGl2GRohMwniDzHCff1m5Zd_bri0-Q9c3c5ij5GTiKzRD0XDJnbnUC0zjiitKrsRGwvOgpseUmdL6W1yf3fei96U8jEh0UZjxkosD3dXq-POY_VMOHIRIg4-tMAJntn9flhK6kQBktiB7xKo-wL0wMhqhwumV9ev1zviD7ofM"/>
<!-- Category Pill & Status -->
<div class="relative z-10 flex items-center justify-between">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-label-sm font-semibold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span>
              Coding &amp; IT
            </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px]">hourglass_top</span>
              Akan Datang
            </span>
</div>
<div class="relative z-10 flex items-center justify-between text-on-primary">
<span class="font-label-sm text-label-sm font-mono opacity-80">#BTC-LOG-04</span>
<span class="font-label-sm text-label-sm flex items-center gap-1 bg-jk-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[14px]">calendar_month</span>
              Mulai 15 Mar
            </span>
</div>
</div>
<!-- Course Meta Details -->
<div class="flex flex-col gap-1.5">
<div class="font-label-sm text-label-sm text-outline font-semibold uppercase tracking-wider">
            Batch 4 — Python Kidz
          </div>
<h2 class="font-title-md text-title-md text-jk-blue leading-snug group-hover:text-surface-tint transition-colors">
            Logika Algoritma &amp; Python Kidz
          </h2>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-outline">calendar_today</span>
<span>15 Mar – 15 Jun 2025 • Sabtu (10.00 WIB)</span>
</div>
</div>
<!-- Tutor Profile -->
<div class="flex items-center gap-3 my-space-md p-3 rounded-xl bg-surface-container-low">
<div class="w-9 h-9 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-label-md">
            GP
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">Gita Permata, S.Kom</span>
<span class="font-label-sm text-label-sm text-outline truncate">Python Coding Mentor</span>
</div>
</div>
<!-- Progress Tracker -->
<div class="space-y-1.5 mb-2">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Persiapan Kelas</span>
<span class="font-semibold text-outline">0 dari 16 Sesi (0%)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-outline-variant rounded-full w-0 transition-all duration-500"></div>
</div>
</div>
<!-- Notification Tag -->
<div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-surface-container-high text-jk-navy font-label-sm text-label-sm font-medium mb-space-md">
<span class="material-symbols-outlined text-[18px] text-jk-green">chat</span>
<span class="truncate">Grup WhatsApp Batch telah dibuka</span>
</div>
</div>
<!-- Action Button -->
<a class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-[0_8px_16px_rgba(3,53,154,0.18)] hover:bg-primary transition-all font-semibold" href="#">
<span class="material-symbols-outlined text-[20px]">info</span>
        Persiapan Kelas
      </a>
</article>
<!-- CARD 4: Kilat Logika & Berpikir Kritis (Selesai) -->
<article class="course-card flex flex-col justify-between rounded-[20px] bg-surface-container-lowest p-space-md sm:p-space-lg shadow-sm hover:shadow-[0_16px_36px_rgba(3,53,154,0.08)] transition-all duration-300 transform hover:-translate-y-1 group" data-status="selesai" data-title="Kilat Logika &amp; Berpikir Kritis" data-tutor="Dr. Hendra W.">
<div class="flex flex-col">
<!-- Thumbnail Graphic -->
<div class="relative w-full h-44 rounded-2xl overflow-hidden mb-space-md bg-gradient-to-tr from-surface-container-high to-jk-navy flex flex-col justify-between p-4">
<div class="absolute right-0 bottom-0 w-32 h-32 rounded-full bg-jk-green opacity-20 blur-xl"></div>
<img class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-30 group-hover:scale-105 transition-transform duration-500" data-alt="Graduation and completion themed educational concept showing certificates, achievement badges, and brain puzzle icons in clean corporate colors" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAgh_-5ZDYLk7CQW-MM40jyRkV4_-lVp_Pcd5OO64ibfrMPktFXuayRmg_aBRzdgEWGCTbBpY4ATqKh-jR4fg-oIiN-fobhAXRlTHB4H54YrYGOYQBd6rRQsE7HvS2peeJ8_VjAqYFh8z8-gDonkEiMPSe5hKJlf547pK2GyfnvAuOUkVKBZSLq4us1FtcP4Vml62s57LWjZNi7mwmdHVPjoDWgn_Zf_71-jKHJ_DI"/>
<!-- Category Pill & Status -->
<div class="relative z-10 flex items-center justify-between">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-navy font-label-sm text-label-sm font-semibold shadow-sm">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span>
              Logika Matematika
            </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px] text-jk-green">check_circle</span>
              Selesai
            </span>
</div>
<div class="relative z-10 flex items-center justify-between text-on-primary">
<span class="font-label-sm text-label-sm font-mono opacity-80">#BTC-MAT-01</span>
<span class="font-label-sm text-label-sm flex items-center gap-1 bg-jk-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[14px]">workspace_premium</span>
              Bersertifikat
            </span>
</div>
</div>
<!-- Course Meta Details -->
<div class="flex flex-col gap-1.5">
<div class="font-label-sm text-label-sm text-outline font-semibold uppercase tracking-wider">
            Batch 1 — Liburan Cerdas
          </div>
<h2 class="font-title-md text-title-md text-jk-blue leading-snug group-hover:text-surface-tint transition-colors">
            Kilat Logika &amp; Berpikir Kritis
          </h2>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mt-1">
<span class="material-symbols-outlined text-[16px] text-outline">event_available</span>
<span>05 Jan – 05 Feb 2025 • Program Tuntas</span>
</div>
</div>
<!-- Tutor Profile -->
<div class="flex items-center gap-3 my-space-md p-3 rounded-xl bg-surface-container-low">
<div class="w-9 h-9 rounded-full bg-surface-container-highest text-jk-navy flex items-center justify-center font-bold text-label-md">
            HW
          </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">Dr. Hendra W., M.Sc</span>
<span class="font-label-sm text-label-sm text-outline truncate">Lead Tutor Numerasi</span>
</div>
</div>
<!-- Progress Tracker -->
<div class="space-y-1.5 mb-2">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Status Kelulusan</span>
<span class="font-semibold text-jk-green flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
              16 dari 16 Sesi (100%)
            </span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-jk-green rounded-full w-full"></div>
</div>
</div>
<!-- Certificate Link Badge -->
<a class="flex items-center justify-between px-3.5 py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-sm text-label-sm font-semibold transition-colors mb-space-md" href="#">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-amber-500">military_tech</span>
            Unduh Sertifikat Kelulusan
          </span>
<span class="material-symbols-outlined text-[18px]">download</span>
</a>
</div>
<!-- Action Button -->
<a class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-surface-container-high text-jk-navy hover:bg-surface-container-highest font-label-lg text-label-lg transition-all font-semibold" href="#">
<span class="material-symbols-outlined text-[20px]">play_arrow</span>
        Lihat Rekaman &amp; Materi
      </a>
</article>
</div>
<!-- Graceful Empty State (Hidden by default, shown via search or filter when no courses match) -->
<div class="hidden flex-col items-center justify-center text-center p-space-xl rounded-[20px] bg-surface-container-lowest shadow-sm my-4" id="courseEmptyState">
<div class="w-20 h-20 rounded-2xl bg-surface-container-low flex items-center justify-center text-jk-blue mb-space-md">
<span class="material-symbols-outlined text-[44px]">auto_stories</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-jk-blue mb-2">
      Kamu belum punya kelas di kategori ini
    </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-lg mb-space-lg">
      Jelajahi berbagai program kelas webinar interaktif bersama tutor berpengalaman dan tingkatkan keahlian numerasi, coding, dan robotika sekarang!
    </p>
<a class="h-12 px-space-lg flex items-center justify-center gap-2 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg shadow-[0_8px_20px_rgba(151,222,46,0.30)] hover:brightness-105 active:scale-[0.99] transition-all font-semibold" href="#">
<span class="material-symbols-outlined text-[20px]">explore</span>
      Jelajahi Kelas Kitajago
    </a>
</div>
<!-- Help & Support Callout Footer Banner -->
<div class="mt-space-xl rounded-2xl bg-gradient-to-r from-jk-blue-08 via-surface-container-low to-jk-lime-20 p-space-lg flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-lowest shadow-sm flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[26px]">support_agent</span>
</div>
<div>
<h4 class="font-title-md text-title-md text-jk-navy leading-tight">Kendala Mengakses Link Zoom atau Jadwal?</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Admin layanan siswa siap membantu konfirmasi jadwal &amp; materi kamu via WhatsApp.</p>
</div>
</div>
<a class="whitespace-nowrap px-5 py-2.5 rounded-xl bg-surface-container-lowest text-jk-blue hover:bg-surface-container font-label-md text-label-md font-semibold shadow-sm transition-all flex items-center gap-2" href="#">
<span class="material-symbols-outlined text-[18px]">chat</span>
      Hubungi Helpdesk
    </a>
</div>
</div>
<script>
  function filterCourses(status, btnElement) {
    // 1. Update filter pill styles
    const buttons = document.querySelectorAll('.filter-pill');
    buttons.forEach(btn => {
      btn.className = "filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container";
      const span = btn.querySelector('span');
      if (span) {
        span.className = "ml-1.5 px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm";
      }
    });

    btnElement.className = "filter-pill whitespace-nowrap px-5 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 bg-primary-container text-on-primary font-semibold shadow-[0_4px_14px_rgba(3,53,154,0.18)]";
    const activeSpan = btnElement.querySelector('span');
    if (activeSpan) {
      activeSpan.className = "ml-1.5 px-2 py-0.5 rounded-full bg-jk-white/20 text-on-primary font-label-sm text-label-sm";
    }

    // 2. Perform filtering
    applyFilterAndSearch();
  }

  function applyFilterAndSearch() {
    const activeBtn = document.querySelector('.filter-pill.bg-primary-container');
    const activeFilter = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
    const searchQuery = (document.getElementById('courseSearchInput')?.value || '').toLowerCase().trim();

    const cards = document.querySelectorAll('.course-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const cardStatus = card.getAttribute('data-status');
      const cardTitle = (card.getAttribute('data-title') || '').toLowerCase();
      const cardTutor = (card.getAttribute('data-tutor') || '').toLowerCase();

      const matchesStatus = (activeFilter === 'all') || (cardStatus === activeFilter);
      const matchesSearch = !searchQuery || cardTitle.includes(searchQuery) || cardTutor.includes(searchQuery);

      if (matchesStatus && matchesSearch) {
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    const emptyState = document.getElementById('courseEmptyState');
    const courseGrid = document.getElementById('courseGrid');
    if (visibleCount === 0) {
      emptyState.classList.remove('hidden');
      emptyState.classList.add('flex');
    } else {
      emptyState.classList.add('hidden');
      emptyState.classList.remove('flex');
    }
  }

  // Attach search listener
  const searchInput = document.getElementById('courseSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', applyFilterAndSearch);
  }

  // Sorting functionality
  const sortSelect = document.getElementById('courseSortSelect');
  if (sortSelect) {
    sortSelect.addEventListener('change', function() {
      const grid = document.getElementById('courseGrid');
      const cards = Array.from(grid.querySelectorAll('.course-card'));
      const val = this.value;

      if (val === 'alpha') {
        cards.sort((a, b) => {
          const tA = a.getAttribute('data-title') || '';
          const tB = b.getAttribute('data-title') || '';
          return tA.localeCompare(tB);
        });
      } else if (val === 'schedule') {
        // Prioritize 'berjalan', then 'akan-datang', then 'selesai'
        const order = { 'berjalan': 1, 'akan-datang': 2, 'selesai': 3 };
        cards.sort((a, b) => {
          return (order[a.getAttribute('data-status')] || 9) - (order[b.getAttribute('data-status')] || 9);
        });
      }

      cards.forEach(card => grid.appendChild(card));
    });
  }
</script>
