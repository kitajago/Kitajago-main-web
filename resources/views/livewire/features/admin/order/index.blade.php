<div class="flex flex-col w-full">
<!-- Breadcrumb & Top Bar -->
<div class="flex flex-col gap-space-xs mb-space-md">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-sm text-label-sm text-outline">
<a class="hover:text-jk-blue transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Beranda</span>
</a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span class="text-jk-navy font-semibold">Order &amp; Pembayaran</span>
</nav>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mt-1">
<div>
<h1 class="font-headline-md text-headline-md text-jk-navy tracking-tight">Order &amp; Pembayaran</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
          Pantau transaksi masuk, verifikasi status pembayaran gateway, dan aktivasi enrollment peserta webinar.
        </p>
</div>
<div class="flex items-center gap-space-sm self-start md:self-auto">
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy font-label-md text-label-md shadow-sm hover:bg-surface-container-low transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">download</span>
<span>Ekspor CSV</span>
</button>
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-xl bg-jk-blue text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">refresh</span>
<span>Sinkronisasi Gateway</span>
</button>
</div>
</div>
</div>
<!-- KPI Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1: Total Order -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
<div class="flex items-start justify-between">
<div>
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Total Order</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">410</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Transaksi</span>
</div>
<p class="font-body-sm text-body-sm text-outline mt-2 flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span>
<span>Rp 328,5jt akumulasi</span>
</p>
</div>
<div class="w-11 h-11 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">receipt_long</span>
</div>
</div>
<div class="mt-3 w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-jk-blue h-full rounded-full" style="width: 100%"></div>
</div>
</div>
<!-- Card 2: Berhasil -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
<div class="flex items-start justify-between">
<div>
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Berhasil</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">312</span>
<span class="font-label-sm text-label-sm text-secondary font-semibold bg-secondary-container/50 px-2 py-0.5 rounded-full">76%</span>
</div>
<p class="font-body-sm text-body-sm text-secondary font-medium mt-2 flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Rp 264.250.000 sukses</span>
</p>
</div>
<div class="w-11 h-11 rounded-xl bg-jk-lime-20 text-on-secondary-fixed-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">check_circle</span>
</div>
</div>
<div class="mt-3 w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-jk-lime h-full rounded-full" style="width: 76%"></div>
</div>
</div>
<!-- Card 3: Pending -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
<div class="flex items-start justify-between">
<div>
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Pending</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">65</span>
<span class="font-label-sm text-label-sm text-tertiary font-semibold bg-tertiary-fixed/60 px-2 py-0.5 rounded-full">16%</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary-fixed-dim"></span>
<span>Rp 48.750.000 menunggu bayar</span>
</p>
</div>
<div class="w-11 h-11 rounded-xl bg-tertiary-fixed/40 text-tertiary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">schedule</span>
</div>
</div>
<div class="mt-3 w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-tertiary h-full rounded-full" style="width: 16%"></div>
</div>
</div>
<!-- Card 4: Gagal / Expired -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
<div class="flex items-start justify-between">
<div>
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Gagal / Expired</span>
<div class="flex items-baseline gap-2 mt-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">33</span>
<span class="font-label-sm text-label-sm text-error font-semibold bg-error-container/60 px-2 py-0.5 rounded-full">8%</span>
</div>
<p class="font-body-sm text-body-sm text-error mt-2 flex items-center gap-1.5">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
<span>Rp 15.500.000 kedaluwarsa</span>
</p>
</div>
<div class="w-11 h-11 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">cancel</span>
</div>
</div>
<div class="mt-3 w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 8%"></div>
</div>
</div>
</div>
<!-- Filter Controls Section -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm mb-space-md">
<div class="flex flex-col lg:flex-row gap-space-sm items-stretch lg:items-center justify-between">
<!-- Search input -->
<div class="relative flex-1 min-w-[280px]">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-10 pr-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Cari ID order (#ORD-...), nama siswa, atau email..." type="text"/>
</div>
<!-- Filters Row -->
<div class="flex flex-wrap items-center gap-space-xs sm:gap-space-sm">
<!-- Date Range Filter -->
<button class="h-11 px-3.5 bg-surface-container-low hover:bg-surface-container rounded-xl flex items-center gap-2 text-on-surface-variant font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[18px] text-outline">calendar_month</span>
<span>01 Feb 2025 - 28 Feb 2025</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Status Filter Tabs / Button -->
<button class="h-11 px-3.5 bg-surface-container-low hover:bg-surface-container rounded-xl flex items-center gap-2 text-on-surface-variant font-label-md text-label-md transition-colors" type="button">
<span class="material-symbols-outlined text-[18px] text-outline">filter_alt</span>
<span>Semua Status</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Course Batch Dropdown Filter -->
<button class="h-11 px-3.5 bg-surface-container-low hover:bg-surface-container rounded-xl flex items-center gap-2 text-on-surface-variant font-label-md text-label-md transition-colors hidden sm:flex" type="button">
<span class="material-symbols-outlined text-[18px] text-outline">auto_stories</span>
<span>Semua Course &amp; Batch</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Payment Method Dropdown Filter -->
<button class="h-11 px-3.5 bg-surface-container-low hover:bg-surface-container rounded-xl flex items-center gap-2 text-on-surface-variant font-label-md text-label-md transition-colors hidden md:flex" type="button">
<span class="material-symbols-outlined text-[18px] text-outline">account_balance_wallet</span>
<span>Semua Metode</span>
<span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
</button>
<!-- Reset Button -->
<button class="w-11 h-11 bg-surface-container-low hover:bg-surface-container rounded-xl flex items-center justify-center text-outline hover:text-on-surface transition-colors" title="Reset Filter" type="button">
<span class="material-symbols-outlined text-[20px]">restart_alt</span>
</button>
</div>
</div>
</div>
<!-- Content Split Layout (Table & Side Drawer) -->
<div class="flex flex-col 2xl:flex-row gap-space-lg items-start">
<!-- Main Table Container -->
<div class="w-full 2xl:flex-1 bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto">
<table class="w-full text-left font-body-sm text-body-sm text-on-surface border-collapse">
<thead>
<tr class="bg-surface-container-low font-label-md text-label-md text-outline">
<th class="py-3.5 px-space-md font-semibold" scope="col">ID Order</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Peserta</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Course &amp; Batch</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Nominal</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Metode</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Status</th>
<th class="py-3.5 px-space-md font-semibold" scope="col">Waktu Dibuat</th>
<th class="py-3.5 px-space-md font-semibold text-center" scope="col">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Row 1: ORD-2025-0842 (Active in Drawer) -->
<tr class="bg-jk-blue-08/40 hover:bg-jk-blue-08/70 transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-blue font-bold">#ORD-2025-0842</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-842</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Rina Pratama</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">rina.pratama@gmail.com</span>
<span class="font-label-sm text-[11px] text-outline">0812-3456-7890</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Matematika &amp; Numerasi</span>
<span class="font-label-sm text-label-sm text-outline">Batch 3 Reguler Sore</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 750.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">account_balance</span>
<span>BCA Virtual Account</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Berhasil</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">24 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">14:32 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-jk-blue text-on-primary font-label-sm text-label-sm shadow-sm hover:bg-primary transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 2: ORD-2025-0841 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0841</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-841</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Budi Santoso</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">budi.santoso@yahoo.com</span>
<span class="font-label-sm text-[11px] text-outline">0857-1122-3344</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Logika Algoritma</span>
<span class="font-label-sm text-label-sm text-outline">Batch 1</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 950.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-secondary">qr_code_2</span>
<span>QRIS (GoPay/Shopee)</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
<span>Pending</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">24 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">13:58 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 3: ORD-2025-0840 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0840</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-840</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Siti Rahmawati</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">siti.rahmawati@gmail.com</span>
<span class="font-label-sm text-[11px] text-outline">0813-8899-0011</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Matematika &amp; Numerasi</span>
<span class="font-label-sm text-label-sm text-outline">Batch 3 Reguler Sore</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 750.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">account_balance</span>
<span>Mandiri Virtual Account</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Berhasil</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">24 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">11:20 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 4: ORD-2025-0839 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0839</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-839</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Dimas Anggara</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">dimas.ang@gmail.com</span>
<span class="font-label-sm text-[11px] text-outline">0878-4455-6677</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Robotik &amp; Otomasi</span>
<span class="font-label-sm text-label-sm text-outline">Batch 2</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 1.250.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">account_balance</span>
<span>BRI Virtual Account</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-error-container text-error font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
<span>Gagal / Expired</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">23 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">20:15 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 5: ORD-2025-0838 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0838</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-838</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Nadia Safitri</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">nadia.safitri@outlook.com</span>
<span class="font-label-sm text-[11px] text-outline">0812-9988-7766</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Persiapan OSN Sains</span>
<span class="font-label-sm text-label-sm text-outline">Batch 2</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 1.500.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">credit_card</span>
<span>Kartu Kredit (Visa)</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Berhasil</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">23 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">18:40 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 6: ORD-2025-0837 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0837</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-837</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Kevin Ardiansyah</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">kevin.ard@gmail.com</span>
<span class="font-label-sm text-[11px] text-outline">0819-2233-4455</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Numerasi Terapan</span>
<span class="font-label-sm text-label-sm text-outline">Batch 4</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 820.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">account_balance</span>
<span>BCA Virtual Account</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Berhasil</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">23 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">15:10 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
<!-- Row 7: ORD-2025-0836 -->
<tr class="hover:bg-surface-container-low transition-colors">
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">#ORD-2025-0836</span>
<span class="block font-label-sm text-[11px] text-outline">INV-KJ-836</span>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[150px]">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Farah Diba</span>
<span class="font-label-sm text-label-sm text-on-surface-variant truncate">farah.diba@gmail.com</span>
<span class="font-label-sm text-[11px] text-outline">0852-6677-8899</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex flex-col min-w-[180px]">
<span class="font-label-md text-label-md text-jk-navy">Matematika &amp; Numerasi</span>
<span class="font-label-sm text-label-sm text-outline">Batch 3 Reguler Sore</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="font-title-md text-title-md text-jk-navy font-bold">Rp 750.000</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">account_balance_wallet</span>
<span>ShopeePay</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
<span>Pending</span>
</span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-jk-navy">23 Feb 2025</span>
<span class="font-label-sm text-label-sm text-outline">12:05 WIB</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap text-center">
<button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-sm text-label-sm transition-all" type="button">
<span>Detail</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md border-t border-surface-container">
<div class="flex items-center gap-space-md">
<span class="font-body-sm text-body-sm text-outline">
            Menampilkan <strong class="text-jk-navy font-semibold">1-7</strong> dari <strong class="text-jk-navy font-semibold">410</strong> order
          </span>
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-outline">Baris:</span>
<select class="bg-surface-container-low rounded-lg px-2 py-1 font-label-sm text-label-sm text-jk-navy focus:outline-none">
<option selected="" value="10">10</option>
<option value="25">25</option>
<option value="50">50</option>
</select>
</div>
</div>
<div class="flex items-center gap-1 font-label-sm text-label-sm">
<button class="w-9 h-9 rounded-lg flex items-center justify-center text-outline-variant cursor-not-allowed" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-lg bg-jk-blue text-on-primary font-bold shadow-sm" type="button">1</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container text-on-surface-variant font-medium transition-colors" type="button">2</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container text-on-surface-variant font-medium transition-colors" type="button">3</button>
<span class="px-1 text-outline">...</span>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container text-on-surface-variant font-medium transition-colors" type="button">41</button>
<button class="w-9 h-9 rounded-lg hover:bg-surface-container text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Side Panel / Drawer: Detail Order #ORD-2025-0842 -->
<aside class="w-full 2xl:w-[440px] shrink-0 bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-lg relative">
<!-- Drawer Header -->
<div class="flex items-start justify-between pb-space-sm border-b border-surface-container">
<div>
<div class="flex items-center gap-2">
<h2 class="font-headline-sm text-headline-sm text-jk-navy tracking-tight">Detail Order</h2>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold uppercase">
<span class="w-1.5 h-1.5 rounded-full bg-jk-lime"></span>
<span>Berhasil / Lunas</span>
</span>
</div>
<p class="font-title-md text-title-md text-jk-blue font-bold mt-0.5">#ORD-2025-0842</p>
</div>
<button class="w-8 h-8 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-center text-outline hover:text-on-surface transition-colors" title="Tutup Detail" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<!-- Gateway Reference Box -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Payment Gateway Info</span>
<span class="inline-flex items-center gap-1 text-[11px] font-label-sm font-semibold text-jk-blue">
<span class="material-symbols-outlined text-[14px]">verified_user</span> Midtrans SNAP
          </span>
</div>
<div class="mt-2 flex flex-col gap-1.5 font-label-sm text-label-sm">
<div class="flex justify-between items-center py-1 border-b border-surface-container/60">
<span class="text-on-surface-variant">Gateway Ref No:</span>
<span class="font-mono text-jk-navy font-semibold select-all text-[11px]">MIDTRANS-SET-99482019482</span>
</div>
<div class="flex justify-between items-center py-1 border-b border-surface-container/60">
<span class="text-on-surface-variant">Merchant Order ID:</span>
<span class="font-mono text-jk-navy font-semibold select-all text-[11px]">KJ-2025-0842-MAT3</span>
</div>
<div class="flex justify-between items-center py-1 border-b border-surface-container/60">
<span class="text-on-surface-variant">Waktu Pelunasan:</span>
<span class="text-jk-navy font-medium">24 Feb 2025, 14:35:12 WIB</span>
</div>
<div class="flex justify-between items-baseline pt-1">
<span class="text-on-surface-variant">Nominal Dibayar:</span>
<div class="text-right">
<span class="font-title-md text-title-md text-jk-blue font-bold">Rp 750.000</span>
<span class="block text-[11px] text-outline font-normal">Biaya Admin Rp 4.500 (Promo Free Admin)</span>
</div>
</div>
</div>
</div>
<!-- Detail Siswa & Batch -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Detail Siswa &amp; Batch</span>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-surface-container flex flex-col gap-2.5 font-body-sm text-body-sm">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-jk-blue-08 text-jk-blue flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">person</span>
</div>
<div>
<span class="font-label-md text-label-md text-jk-navy font-semibold block">Rina Pratama</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tingkat: Kelas 5 SD | Siswa Terdaftar</span>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-surface-container text-outline flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">family_restroom</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-outline block">Data Orang Tua / Wali</span>
<span class="font-label-md text-label-md text-jk-navy font-medium">Hendra Pratama (0812-3456-7890)</span>
</div>
</div>
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-jk-lime-20 text-on-secondary-fixed-variant flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">school</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-outline block">Program Pelatihan</span>
<span class="font-label-md text-label-md text-jk-navy font-semibold">Matematika &amp; Numerasi Fondasi</span>
<span class="font-label-sm text-label-sm text-outline block">Batch 3 Reguler Sore (Mulai 03 Mar 2025)</span>
</div>
</div>
<div class="bg-jk-blue-08/60 rounded-lg p-2.5 mt-1 flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue shrink-0 mt-0.5">check_circle</span>
<div class="font-label-sm text-label-sm text-jk-navy">
<strong class="font-semibold">Akses Terbuka Otomatis:</strong> Terdaftar di Grup WhatsApp <code class="font-mono text-[11px] bg-white px-1 rounded">#BTC-MAT-03</code> dan link Zoom telah terkirim via WhatsApp &amp; Email.
            </div>
</div>
</div>
</div>
<!-- Payment Timeline Stepper -->
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-semibold">Timeline &amp; Ledger Audit</span>
<div class="relative pl-6 space-y-4 before:content-[''] before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-surface-container-high">
<!-- Step 1 -->
<div class="relative">
<div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[13px] font-bold">check</span>
</div>
<div>
<div class="flex items-baseline justify-between">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Order Dibuat</span>
<span class="font-label-sm text-[11px] text-outline">14:32:04 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">Siswa checkout dari landing page Kitajago.</p>
</div>
</div>
<!-- Step 2 -->
<div class="relative">
<div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[13px] font-bold">check</span>
</div>
<div>
<div class="flex items-baseline justify-between">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Menunggu Pembayaran</span>
<span class="font-label-sm text-[11px] text-outline">14:32:10 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
                VA BCA diterbitkan: <code class="font-mono text-[11px] font-semibold text-jk-blue bg-surface-container-low px-1.5 py-0.5 rounded">8801208123456789</code>
</p>
</div>
</div>
<!-- Step 3 -->
<div class="relative">
<div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[13px] font-bold">check</span>
</div>
<div>
<div class="flex items-baseline justify-between">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Webhook Midtrans Diterima</span>
<span class="font-label-sm text-[11px] text-outline">14:35:12 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
                Callback status <code class="font-mono text-[11px] text-secondary font-bold">settlement</code> (HTTP 200 OK).
              </p>
</div>
</div>
<!-- Step 4 -->
<div class="relative">
<div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center ring-4 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[13px] font-bold">check</span>
</div>
<div>
<div class="flex items-baseline justify-between">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Validasi Sistem Ledger</span>
<span class="font-label-sm text-[11px] text-outline">14:35:13 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
                Ledger matching valid Rp 750.000 terverifikasi otomatis.
              </p>
</div>
</div>
<!-- Step 5 -->
<div class="relative">
<div class="absolute -left-6 top-1 w-5 h-5 rounded-full bg-jk-lime text-on-secondary-fixed font-bold flex items-center justify-center ring-4 ring-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-[13px] font-bold">done_all</span>
</div>
<div>
<div class="flex items-baseline justify-between">
<span class="font-label-md text-label-md text-jk-navy font-semibold">Enrollment Aktif</span>
<span class="font-label-sm text-[11px] text-outline">14:35:15 WIB</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant text-[13px]">
                Kuota Batch 3 terpotong (12/20 siswa). Notifikasi konfirmasi WhatsApp terkirim ke wali murid.
              </p>
</div>
</div>
</div>
</div>
<!-- Drawer Action Buttons -->
<div class="flex flex-col gap-space-xs pt-2">
<button class="w-full h-11 rounded-xl bg-jk-lime text-jk-navy font-label-md text-label-md font-bold shadow-sm hover:brightness-105 flex items-center justify-center gap-2 transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">send_to_mobile</span>
<span>Kirim Ulang Invoice WA</span>
</button>
<button class="w-full h-11 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
<span>Unduh Tanda Terima (PDF)</span>
</button>
</div>
</aside>
</div>
</div>
