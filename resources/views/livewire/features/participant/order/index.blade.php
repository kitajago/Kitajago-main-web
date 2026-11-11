<div class="flex flex-col w-full">
<!-- Main Container -->
<div class="max-w-[1160px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
<!-- Breadcrumb & Page Header -->
<div class="flex flex-col gap-2">
<nav class="flex items-center gap-2 font-label-sm text-label-sm text-jk-navy/70">
<a class="hover:text-jk-blue transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span class="font-semibold text-primary">Riwayat Order</span>
</nav>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mt-2">
<div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
            Riwayat Order &amp; Pembayaran
          </h1>
<p class="font-body-md text-body-md text-jk-navy mt-1 max-w-2xl">
            Pantau status tagihan, transaksi pembayaran kursus, dan bukti pembayaran resmi kelas kamu.
          </p>
</div>
<!-- Live Invoice Assistance Pill -->
<div class="hidden sm:flex items-center gap-3 px-4 py-2 rounded-xl bg-jk-blue-08 text-jk-navy">
<span class="material-symbols-outlined text-jk-blue text-[22px]">contact_support</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Kendala Pembayaran?</span>
<span class="font-label-md text-label-md font-bold text-jk-blue hover:underline cursor-pointer">Bantuan Tim Finance</span>
</div>
</div>
</div>
</div>
<!-- Summary KPI Strip -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- KPI 1 -->
<div class="bg-surface-container-lowest p-5 rounded-[20px] shadow-[0_2px_12px_rgba(27,70,109,0.05)] flex items-start justify-between relative overflow-hidden group">
<div class="space-y-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-semibold">Total Transaksi</span>
<div class="font-headline-md text-headline-md text-primary font-bold">5 <span class="font-body-md text-body-md text-jk-navy font-normal">Order</span></div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Sejak akun aktif</p>
</div>
<div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[24px]">receipt_long</span>
</div>
</div>
<!-- KPI 2 -->
<div class="bg-surface-container-lowest p-5 rounded-[20px] shadow-[0_2px_12px_rgba(27,70,109,0.05)] flex items-start justify-between relative overflow-hidden group">
<div class="space-y-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Pembayaran Berhasil</span>
<div class="font-headline-md text-headline-md text-secondary font-bold">3 <span class="font-body-md text-body-md text-secondary font-semibold">Lunas</span></div>
<p class="font-label-sm text-label-sm font-semibold text-jk-navy">Rp 2.704.500</p>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/30 flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[24px]">check_circle</span>
</div>
</div>
<!-- KPI 3 -->
<div class="bg-surface-container-lowest p-5 rounded-[20px] shadow-[0_2px_12px_rgba(27,70,109,0.05)] flex items-start justify-between relative overflow-hidden group">
<div class="space-y-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-tertiary-container font-semibold">Menunggu Pembayaran</span>
<div class="font-headline-md text-headline-md text-primary font-bold">1 <span class="font-body-md text-body-md text-tertiary font-medium">Pending</span></div>
<p class="font-label-sm text-label-sm text-error font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">timer</span>
<span>Segera bayar</span>
</p>
</div>
<div class="w-12 h-12 rounded-xl bg-jk-lime-20 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[24px]">hourglass_top</span>
</div>
</div>
<!-- KPI 4 -->
<div class="bg-surface-container-lowest p-5 rounded-[20px] shadow-[0_2px_12px_rgba(27,70,109,0.05)] flex items-start justify-between relative overflow-hidden group">
<div class="space-y-1">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Gagal / Expired</span>
<div class="font-headline-md text-headline-md text-outline font-bold">1 <span class="font-body-md text-body-md text-outline font-normal">Order</span></div>
<p class="font-label-sm text-label-sm text-outline">Kedaluwarsa otomatis</p>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-outline group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[24px]">cancel</span>
</div>
</div>
</div>
<!-- Filters, Search & View Controls -->
<div class="space-y-4">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
<!-- Status Tabs Filter -->
<div class="flex items-center gap-1.5 overflow-x-auto pb-2 lg:pb-0 no-scrollbar">
<button class="px-4 py-2 rounded-full font-label-md text-label-md font-bold bg-primary text-on-primary shadow-sm whitespace-nowrap">
            Semua (5)
          </button>
<button class="px-4 py-2 rounded-full font-label-md text-label-md font-medium text-jk-navy hover:bg-surface-container-high transition-colors whitespace-nowrap">
            Berhasil (3)
          </button>
<button class="px-4 py-2 rounded-full font-label-md text-label-md font-medium text-jk-navy hover:bg-surface-container-high transition-colors whitespace-nowrap">
            Pending (1)
          </button>
<button class="px-4 py-2 rounded-full font-label-md text-label-md font-medium text-jk-navy hover:bg-surface-container-high transition-colors whitespace-nowrap">
            Gagal (0)
          </button>
<button class="px-4 py-2 rounded-full font-label-md text-label-md font-medium text-jk-navy hover:bg-surface-container-high transition-colors whitespace-nowrap">
            Expired (1)
          </button>
</div>
<!-- Filter Tools (Search, Date, Sort) -->
<div class="flex flex-wrap items-center gap-3">
<!-- Search Bar -->
<div class="relative min-w-[240px] flex-1 sm:flex-none">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-[20px] pointer-events-none">search</span>
<input class="w-full h-10 pl-9 pr-4 rounded-xl bg-surface-container-lowest text-on-surface text-body-sm font-body-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all shadow-sm" placeholder="Cari ID Order atau kelas..." type="text"/>
</div>
<!-- Date Filter Dropdown -->
<button class="h-10 px-3.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low text-jk-navy font-label-sm text-label-sm font-semibold flex items-center gap-2 shadow-sm transition-colors">
<span class="material-symbols-outlined text-jk-blue text-[18px]">calendar_today</span>
<span>Rentang: 30 Hari Terakhir</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Sort Dropdown -->
<button class="h-10 px-3.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low text-jk-navy font-label-sm text-label-sm font-semibold flex items-center gap-2 shadow-sm transition-colors">
<span class="material-symbols-outlined text-jk-blue text-[18px]">sort</span>
<span>Terbaru</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Quick Toggle for Empty State Demo -->
<button class="h-10 px-3 rounded-xl bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold flex items-center gap-1.5 hover:bg-jk-blue/15 transition-colors" id="toggleEmptyStateBtn" title="Simulasi Tampilan Kosong">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span class="hidden md:inline">Pratinjau Kosong</span>
</button>
</div>
</div>
</div>
<!-- Transaction Table View Container -->
<div class="bg-surface-container-lowest rounded-[20px] shadow-[0_4px_24px_rgba(27,70,109,0.06)] overflow-hidden" id="tableSection">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-4 px-6 font-semibold">ID &amp; Tanggal</th>
<th class="py-4 px-6 font-semibold">Kelas &amp; Program</th>
<th class="py-4 px-6 font-semibold">Metode Bayar</th>
<th class="py-4 px-6 font-semibold">Total Tagihan</th>
<th class="py-4 px-6 font-semibold">Status Transaksi</th>
<th class="py-4 px-6 font-semibold text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Row 1: Menunggu Pembayaran (Active Pending) -->
<tr class="hover:bg-surface/60 transition-colors group">
<td class="py-5 px-6 align-top">
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-blue flex items-center gap-1">
                    #KJ-2025-0892
                    <span class="material-symbols-outlined text-[16px] text-jk-blue/50 cursor-pointer hover:text-jk-blue" title="Salin ID">content_copy</span>
</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">27 Feb 2025, 08:30 WIB</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1.5 max-w-xs">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                      Robotics &amp; AI
                    </span>
<span class="text-on-surface-variant text-[11px] font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed-dim"></span> Live Zoom
                    </span>
</div>
<span class="font-label-lg text-label-md font-bold text-jk-navy leading-snug group-hover:text-jk-blue transition-colors">
                    Robotics Creator: Micro:bit &amp; Sensor Fondasi SD
                  </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batch 4 — Akhir Pekan Pagi</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-jk-navy font-title-md text-label-sm">
                    BCA
                  </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Virtual Account</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">8277 0812 9948 201</span>
</div>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="font-title-md text-title-md text-jk-navy font-bold">
                  Rp 1.154.500
                </div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Termasuk PPN &amp; Kode Unik</span>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-label-sm font-bold w-fit">
<span class="material-symbols-outlined text-[16px] text-jk-navy">schedule</span>
                    Menunggu Pembayaran
                  </span>
<span class="font-label-sm text-label-sm font-bold text-error flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">alarm</span>
                    Sisa 03:42:11
                  </span>
</div>
</td>
<td class="py-5 px-6 align-top text-right">
<div class="flex items-center justify-end gap-2">
<button class="px-3.5 py-1.5 rounded-xl bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container font-label-md text-label-md font-bold transition-all shadow-[0_2px_8px_rgba(151,222,46,0.3)] flex items-center gap-1">
<span>Lanjut Bayar</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
<a href="{{ route('participant.order.show', 'KJ-2025-0892') }}" wire:navigate class="p-2 rounded-xl text-jk-navy hover:bg-surface-container-high transition-colors" title="Lihat Rincian">
<span class="material-symbols-outlined text-[20px]">info</span>
</button>
</div>
</td>
</tr>
<!-- Row 2: Berhasil / Lunas (Primary inspected row) -->
<tr class="hover:bg-surface/60 transition-colors group bg-jk-blue-08/20">
<td class="py-5 px-6 align-top">
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-blue flex items-center gap-1">
                    #KJ-2025-0641
                    <span class="material-symbols-outlined text-[16px] text-jk-blue/50 cursor-pointer hover:text-jk-blue" title="Salin ID">content_copy</span>
</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">15 Feb 2025, 10:15 WIB</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1.5 max-w-xs">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold">
                      Matematika &amp; Sains
                    </span>
<span class="text-on-surface-variant text-[11px] font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Live Zoom
                    </span>
</div>
<span class="font-label-lg text-label-md font-bold text-jk-navy leading-snug group-hover:text-jk-blue transition-colors">
                    Matematika &amp; Numerasi Fondasi SD-SMP
                  </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batch 3 — Reguler Sore</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-jk-navy font-title-md text-label-sm">
                    BCA
                  </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Virtual Account</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Lunas Otomatis</span>
</div>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="font-title-md text-title-md text-jk-navy font-bold">
                  Rp 904.500
                </div>
<span class="font-label-sm text-label-sm text-secondary font-semibold">Hemat Rp 300.000</span>
</td>
<td class="py-5 px-6 align-top">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-fixed/50 text-secondary font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">verified</span>
                  Berhasil / Lunas
                </span>
</td>
<td class="py-5 px-6 align-top text-right">
<div class="flex items-center justify-end gap-1.5">
<a href="{{ route('participant.order.show', 'KJ-2025-0641') }}" wire:navigate class="px-3 py-1.5 rounded-xl bg-jk-blue text-on-primary hover:bg-primary font-label-sm text-label-sm font-semibold transition-all flex items-center gap-1">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</a>
<button class="p-2 rounded-xl text-jk-navy hover:bg-surface-container-high transition-colors" title="Unduh Invoice PDF">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
</div>
</td>
</tr>
<!-- Row 3: Berhasil (Python Programming) -->
<tr class="hover:bg-surface/60 transition-colors group">
<td class="py-5 px-6 align-top">
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-blue flex items-center gap-1">
                    #KJ-2025-0420
                    <span class="material-symbols-outlined text-[16px] text-jk-blue/50 cursor-pointer hover:text-jk-blue" title="Salin ID">content_copy</span>
</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">20 Jan 2025, 14:02 WIB</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1.5 max-w-xs">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
                      Coding &amp; Software
                    </span>
<span class="text-on-surface-variant text-[11px] font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Live Zoom
                    </span>
</div>
<span class="font-label-lg text-label-md font-bold text-jk-navy leading-snug group-hover:text-jk-blue transition-colors">
                    Python for Kids &amp; Teenagers: Game Dev
                  </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batch 2 — Reguler Sore</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-error font-title-md text-label-sm">
                    QRIS
                  </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-jk-navy">GoPay / QRIS</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Lunas Instan</span>
</div>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="font-title-md text-title-md text-jk-navy font-bold">
                  Rp 950.000
                </div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Promo Awal Tahun</span>
</td>
<td class="py-5 px-6 align-top">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-fixed/50 text-secondary font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">verified</span>
                  Berhasil / Lunas
                </span>
</td>
<td class="py-5 px-6 align-top text-right">
<div class="flex items-center justify-end gap-1.5">
<a href="{{ route('participant.order.show', 'KJ-2025-0420') }}" wire:navigate class="px-3 py-1.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-jk-navy font-label-sm text-label-sm font-semibold transition-all flex items-center gap-1">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</a>
<button class="p-2 rounded-xl text-jk-navy hover:bg-surface-container-high transition-colors" title="Unduh Invoice PDF">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Berhasil (Scratch Animation) -->
<tr class="hover:bg-surface/60 transition-colors group">
<td class="py-5 px-6 align-top">
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-blue flex items-center gap-1">
                    #KJ-2025-0112
                    <span class="material-symbols-outlined text-[16px] text-jk-blue/50 cursor-pointer hover:text-jk-blue" title="Salin ID">content_copy</span>
</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">04 Jan 2025, 11:20 WIB</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1.5 max-w-xs">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
                      Coding &amp; Software
                    </span>
<span class="text-on-surface-variant text-[11px] font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Live Zoom
                    </span>
</div>
<span class="font-label-lg text-label-md font-bold text-jk-navy leading-snug group-hover:text-jk-blue transition-colors">
                    Creative Coding with Scratch 3.0
                  </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Batch 1 — Liburan Sekolah</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-primary font-title-md text-label-sm">
                    MDR
                  </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Mandiri VA</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Lunas Otomatis</span>
</div>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="font-title-md text-title-md text-jk-navy font-bold">
                  Rp 850.000
                </div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Harga Reguler</span>
</td>
<td class="py-5 px-6 align-top">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-fixed/50 text-secondary font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">verified</span>
                  Berhasil / Lunas
                </span>
</td>
<td class="py-5 px-6 align-top text-right">
<div class="flex items-center justify-end gap-1.5">
<a href="{{ route('participant.order.show', 'KJ-2025-0112') }}" wire:navigate class="px-3 py-1.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-jk-navy font-label-sm text-label-sm font-semibold transition-all flex items-center gap-1">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-[16px]">visibility</span>
</a>
<button class="p-2 rounded-xl text-jk-navy hover:bg-surface-container-high transition-colors" title="Unduh Invoice PDF">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
</div>
</td>
</tr>
<!-- Row 5: Expired (Web Development Starter) -->
<tr class="hover:bg-surface/60 transition-colors group opacity-85">
<td class="py-5 px-6 align-top">
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-outline flex items-center gap-1">
                    #KJ-2024-0995
                    <span class="material-symbols-outlined text-[16px] text-outline/50 cursor-pointer hover:text-outline" title="Salin ID">content_copy</span>
</span>
<span class="font-body-sm text-body-sm text-outline mt-0.5">18 Des 2024, 19:40 WIB</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex flex-col gap-1.5 max-w-xs">
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 rounded-full bg-surface-container-high text-outline font-label-sm text-label-sm font-semibold">
                      Web Development
                    </span>
<span class="text-outline text-[11px] font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-outline"></span> Live Zoom
                    </span>
</div>
<span class="font-label-lg text-label-md font-bold text-outline leading-snug">
                    HTML, CSS &amp; Interactive Web for Junior
                  </span>
<span class="font-body-sm text-body-sm text-outline">Batch 1 — Reguler Malam</span>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="flex items-center gap-2.5">
<div class="w-9 h-9 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-outline font-title-md text-label-sm">
                    BNI
                  </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-outline">BNI VA</span>
<span class="font-label-sm text-label-sm text-outline">Tidak Dibayar</span>
</div>
</div>
</td>
<td class="py-5 px-6 align-top">
<div class="font-title-md text-title-md text-outline font-bold">
                  Rp 1.050.000
                </div>
<span class="font-label-sm text-label-sm text-outline">Kedaluwarsa 24 Jam</span>
</td>
<td class="py-5 px-6 align-top">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container-high text-outline font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">history_toggle_off</span>
                  Kedaluwarsa
                </span>
</td>
<td class="py-5 px-6 align-top text-right">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-xl bg-jk-blue-08 hover:bg-jk-blue/15 text-jk-blue font-label-sm text-label-sm font-bold transition-all flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">replay</span>
<span>Order Ulang</span>
</button>
<a href="{{ route('participant.order.show', 'KJ-2024-0995') }}" wire:navigate class="p-2 rounded-xl text-outline hover:bg-surface-container-high transition-colors" title="Lihat Riwayat">
<span class="material-symbols-outlined text-[20px]">info</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="py-4 px-6 bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-4">
<span class="font-body-sm text-body-sm text-on-surface-variant">
          Menampilkan <span class="font-bold text-jk-navy">1 - 5</span> dari <span class="font-bold text-jk-navy">5</span> order
        </span>
<div class="flex items-center gap-2">
<button class="w-9 h-9 rounded-xl bg-surface-container-highest text-outline flex items-center justify-center cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-xl bg-primary text-on-primary font-bold font-label-md text-label-md flex items-center justify-center shadow-sm">
            1
          </button>
<button class="w-9 h-9 rounded-xl bg-surface-container-highest text-outline flex items-center justify-center cursor-not-allowed" disabled="">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Empty State View (Toggleable for demonstration) -->
<div class="hidden bg-surface-container-lowest rounded-[20px] p-12 text-center shadow-[0_4px_24px_rgba(27,70,109,0.06)] flex flex-col items-center justify-center space-y-6" id="emptyStateSection">
<div class="w-24 h-24 rounded-full bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[48px]">shopping_bag</span>
</div>
<div class="max-w-md space-y-2">
<h3 class="font-headline-sm text-headline-sm text-jk-navy font-bold">
          Kamu Belum Memiliki Riwayat Order
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant">
          Pilihan kelas interaktif Kitajago menanti! Daftar kelas pemrograman, matematika, atau robotika favoritmu sekarang.
        </p>
</div>
<div class="flex items-center gap-3">
<button class="px-6 py-3 rounded-xl bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-container font-label-lg text-label-lg font-bold transition-all shadow-[0_4px_16px_rgba(151,222,46,0.3)] flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">explore</span>
<span>Jelajahi Katalog Kelas</span>
</button>
<button class="px-4 py-3 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-jk-navy font-label-md text-label-md font-semibold transition-colors" id="restoreTableBtn">
          Kembali ke Tabel
        </button>
</div>
</div>
<!-- Info Guarantee Banner -->
<div class="rounded-[20px] bg-gradient-to-r from-primary to-jk-navy p-6 text-on-primary flex flex-col md:flex-row items-center justify-between gap-6 shadow-md">
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-xl bg-jk-white/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary-fixed text-[28px]">verified_user</span>
</div>
<div class="space-y-1">
<h4 class="font-title-md text-title-md font-bold tracking-tight">Kwitansi &amp; Dokumen Resmi Terverifikasi</h4>
<p class="font-body-sm text-body-sm text-on-primary/80 max-w-xl">
            Setiap bukti transaksi Kitajago diakui sebagai kwitansi resmi yang sah untuk keperluan reimbursement korporat atau beasiswa pendidikan.
          </p>
</div>
</div>
<button class="px-5 py-2.5 rounded-xl bg-jk-white text-primary hover:bg-surface-container-lowest font-label-md text-label-md font-bold whitespace-nowrap transition-colors flex items-center gap-2 shadow-sm">
<span class="material-symbols-outlined text-[18px]">help</span>
<span>Panduan Klaim</span>
</button>
</div>
</div>
<!-- RIGHT-SIDE DRAWER (DETAIL ORDER #KJ-2025-0641) -->
<div class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-50 flex justify-end transition-opacity duration-300 opacity-0 pointer-events-none hidden" id="drawerOverlay">
<div class="w-full max-w-md sm:max-w-lg bg-surface-container-lowest h-full shadow-2xl flex flex-col justify-between overflow-y-auto transform transition-transform duration-300 translate-x-full" id="drawerPanel">
<!-- Drawer Content -->
<div class="p-6 space-y-6">
<!-- Header -->
<div class="flex items-center justify-between pb-4 border-b border-surface-container">
<div class="space-y-1">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md font-bold text-jk-blue">Order #KJ-2025-0641</span>
<span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed/50 text-secondary font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
                Lunas
              </span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Dibuat pada 15 Februari 2025, 10:15 WIB</p>
</div>
<button class="w-9 h-9 rounded-full bg-surface-container-high hover:bg-surface-container-highest flex items-center justify-center text-jk-navy transition-colors" onclick="closeDrawer()">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Section 1: Item Summary -->
<div class="space-y-3">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">Ringkasan Program</span>
<div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-3">
<div class="flex gap-3">
<div class="w-16 h-16 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]">functions</span>
</div>
<div class="flex flex-col">
<span class="px-2 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold w-fit">
                  Matematika &amp; Sains
                </span>
<h4 class="font-title-md text-label-lg font-bold text-jk-navy mt-1">
                  Matematika &amp; Numerasi Fondasi SD-SMP
                </h4>
<span class="font-body-sm text-body-sm text-on-surface-variant font-medium">Batch 3 — Reguler Sore</span>
</div>
</div>
<div class="pt-3 border-t border-surface-container grid grid-cols-2 gap-2 text-on-surface-variant font-label-sm text-label-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-jk-blue text-[18px]">calendar_month</span>
<span>Sel &amp; Kam, 16.00 WIB</span>
</div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-jk-blue text-[18px]">videocam</span>
<span>16 Sesi Live Zoom</span>
</div>
<div class="flex items-center gap-1.5 col-span-2">
<span class="material-symbols-outlined text-jk-blue text-[18px]">school</span>
<span>Tutor: <strong class="text-jk-navy">Dr. Hendra W., M.Sc.</strong></span>
</div>
</div>
</div>
</div>
<!-- Section 2: Rincian Pembayaran -->
<div class="space-y-3">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">Rincian Pembayaran</span>
<div class="p-4 rounded-2xl bg-surface-container-low space-y-2.5">
<div class="flex justify-between font-body-sm text-body-sm">
<span class="text-on-surface-variant">Harga Resmi Kelas</span>
<span class="font-medium text-jk-navy">Rp 1.200.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm">
<span class="text-secondary font-medium">Promo Early Bird Batch 3</span>
<span class="font-semibold text-secondary">-Rp 250.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm">
<span class="text-secondary font-medium">Kupon Diskon (HEMAT50K)</span>
<span class="font-semibold text-secondary">-Rp 50.000</span>
</div>
<div class="flex justify-between font-body-sm text-body-sm">
<span class="text-on-surface-variant">Biaya Layanan &amp; Administrasi</span>
<span class="font-medium text-jk-navy">Rp 4.500</span>
</div>
<div class="pt-3 border-t border-surface-container flex items-baseline justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Total Bayar</span>
<span class="font-label-sm text-label-sm text-secondary font-bold">Lunas (BCA VA)</span>
</div>
<span class="font-headline-sm text-headline-sm text-jk-blue font-bold">Rp 904.500</span>
</div>
</div>
</div>
<!-- Section 3: Payment Timeline / Stepper -->
<div class="space-y-3">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">Kronologi Transaksi</span>
<div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-secondary-fixed">
<!-- Step 1 -->
<div class="relative group">
<div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-secondary-fixed border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Order Dibuat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">15 Feb 2025, 10:15 WIB</span>
<span class="font-label-sm text-label-sm text-jk-green font-medium mt-0.5">Berhasil diverifikasi oleh sistem</span>
</div>
</div>
<!-- Step 2 -->
<div class="relative group">
<div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-secondary-fixed border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-navy">Pembayaran Terverifikasi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">15 Feb 2025, 10:22 WIB</span>
<span class="font-label-sm text-label-sm text-jk-navy font-medium mt-0.5">Lunas via BCA Virtual Account (Automated)</span>
</div>
</div>
<!-- Step 3 -->
<div class="relative group">
<div class="absolute -left-6 top-0 w-4 h-4 rounded-full bg-primary border-2 border-surface-container-lowest"></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-primary">Akses Kelas Aktif</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">15 Feb 2025, 10:22 WIB</span>
<span class="font-label-sm text-label-sm text-primary font-medium mt-0.5">Otomatis terdaftar ke Batch 3 di portal siswa</span>
</div>
</div>
</div>
</div>
</div>
<!-- Section 4: Action Buttons in Drawer -->
<div class="p-6 bg-surface-container-low border-t border-surface-container space-y-3">
<button class="w-full py-3 px-4 rounded-xl bg-jk-blue hover:bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center gap-2 transition-colors shadow-sm">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>Unduh Bukti Pembayaran (PDF)</span>
</button>
<button class="w-full py-3 px-4 rounded-xl bg-surface-container-highest hover:bg-surface-container-high text-jk-navy font-label-md text-label-md font-bold flex items-center justify-center gap-2 transition-colors">
<span class="material-symbols-outlined text-[20px]">auto_stories</span>
<span>Masuk Ruang Kelas</span>
</button>
</div>
</div>
</div>
<!-- Interactive Script for Drawer & Empty State View -->
<script>
    function openDrawer(orderId) {
      const overlay = document.getElementById('drawerOverlay');
      const panel = document.getElementById('drawerPanel');
      if (overlay && panel) {
        overlay.classList.remove('hidden');
        setTimeout(() => {
          overlay.classList.remove('opacity-0', 'pointer-events-none');
          overlay.classList.add('opacity-100');
          panel.classList.remove('translate-x-full');
          panel.classList.add('translate-x-0');
        }, 10);
      }
    }

    function closeDrawer() {
      const overlay = document.getElementById('drawerOverlay');
      const panel = document.getElementById('drawerPanel');
      if (overlay && panel) {
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        panel.classList.remove('translate-x-0');
        panel.classList.add('translate-x-full');
        setTimeout(() => {
          overlay.classList.add('hidden');
        }, 300);
      }
    }

    // Overlay backdrop click to close
    document.getElementById('drawerOverlay')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeDrawer();
      }
    });

    // Toggle Empty State demo
    const toggleBtn = document.getElementById('toggleEmptyStateBtn');
    const restoreBtn = document.getElementById('restoreTableBtn');
    const tableSection = document.getElementById('tableSection');
    const emptyStateSection = document.getElementById('emptyStateSection');

    function toggleView() {
      if (tableSection.classList.contains('hidden')) {
        tableSection.classList.remove('hidden');
        emptyStateSection.classList.add('hidden');
      } else {
        tableSection.classList.add('hidden');
        emptyStateSection.classList.remove('hidden');
      }
    }

    toggleBtn?.addEventListener('click', toggleView);
    restoreBtn?.addEventListener('click', toggleView);
  </script>
</div>
