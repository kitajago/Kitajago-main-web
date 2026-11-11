<div class="flex flex-col w-full">
<!-- BREADCRUMB & HEADER -->
<div class="flex flex-col gap-space-xs mb-space-lg">
<div class="flex items-center gap-space-xs font-label-sm text-label-sm text-outline">
<a class="hover:text-jk-blue transition-colors" href="#">Beranda</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-jk-navy font-semibold">Kelola Batch</span>
</div>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div>
<h1 class="font-headline-lg text-headline-lg text-jk-navy tracking-tight">Kelola Batch</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
          Atur jadwal angkatan webinar, penugasan guru &amp; operator, serta kuota pendaftaran peserta.
        </p>
</div>
<button class="inline-flex items-center justify-center gap-space-xs bg-jk-lime hover:bg-[#8fd527] text-jk-blue font-label-lg text-label-lg px-space-lg py-3 rounded-xl shadow-md transition-all active:scale-[0.98]" id="btn-open-drawer" type="button">
<span class="material-symbols-outlined text-[20px] font-bold">add</span>
<span>+ Buat Batch</span>
</button>
</div>
</div>
<!-- KPI SUMMARY CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase font-semibold text-outline tracking-wider">Total Batch Aktif</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">calendar_view_week</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-jk-navy leading-none">18</span>
<span class="font-title-md text-title-md text-outline">Batch</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs flex items-center gap-1.5">
<span class="inline-block w-2 h-2 rounded-full bg-jk-lime"></span>
<span><strong>12</strong> berjalan, <strong>6</strong> segera mulai</span>
</p>
</div>
</div>
<!-- Card 2 (Perlu Penugasan - Warning Highlight) -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5 bg-gradient-to-br from-surface-container-lowest via-surface-container-lowest to-error-container/30">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase font-semibold text-error tracking-wider">Perlu Penugasan</span>
<div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">warning</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-error leading-none">3</span>
<span class="font-title-md text-title-md text-error/80">Batch</span>
</div>
<p class="font-body-sm text-body-sm text-on-error-container mt-space-xs flex items-center gap-1 font-medium">
<span>Perlu instruktur / teknisi Zoom</span>
</p>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase font-semibold text-outline tracking-wider">Rata-rata Keterisian</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">pie_chart</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-jk-navy leading-none">84%</span>
<span class="font-label-md text-label-md text-jk-green font-semibold">Tinggi</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full mt-space-sm overflow-hidden">
<div class="bg-jk-green h-full rounded-full" style="width: 84%;"></div>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between transition-transform hover:-translate-y-0.5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase font-semibold text-outline tracking-wider">Total Pendaftar Aktif</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">group</span>
</div>
</div>
<div class="mt-space-md">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-jk-navy leading-none">745</span>
<span class="font-title-md text-title-md text-outline">Siswa</span>
</div>
<p class="font-body-sm text-body-sm text-jk-green mt-space-xs flex items-center gap-1 font-medium">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>+92 pendaftar 7 hari terakhir</span>
</p>
</div>
</div>
</div>
<!-- TOOLBAR: TABS, FILTERS & SEARCH -->
<div class="bg-surface-container-lowest p-space-md rounded-[20px] shadow-sm mb-space-md flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Status Segment Tabs -->
<div class="flex items-center bg-surface-container-low p-1 rounded-xl overflow-x-auto select-none">
<button class="tab-btn px-space-md py-2 rounded-lg font-label-md text-label-md font-semibold text-jk-blue bg-surface-container-lowest shadow-sm flex items-center gap-1.5 transition-all whitespace-nowrap" type="button">
<span>Semua Batch</span>
<span class="px-2 py-0.5 rounded-full text-[11px] bg-jk-blue-08 text-jk-blue">24</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface flex items-center gap-1.5 transition-all whitespace-nowrap" type="button">
<span>Akan Datang</span>
<span class="px-2 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant">6</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface flex items-center gap-1.5 transition-all whitespace-nowrap" type="button">
<span>Berjalan</span>
<span class="px-2 py-0.5 rounded-full text-[11px] bg-secondary-fixed text-on-secondary-fixed">12</span>
</button>
<button class="tab-btn px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface flex items-center gap-1.5 transition-all whitespace-nowrap" type="button">
<span>Selesai</span>
<span class="px-2 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant">6</span>
</button>
</div>
<!-- Search and Course Select -->
<div class="flex flex-col sm:flex-row items-center gap-space-sm flex-1 lg:max-w-xl justify-end">
<div class="relative w-full sm:w-56">
<select class="w-full h-11 pl-space-md pr-9 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface appearance-none focus:outline-none focus:bg-surface-container-lowest shadow-sm cursor-pointer">
<option value="all">Semua Course</option>
<option value="matematika">Matematika &amp; Numerasi</option>
<option value="logika">Logika Algoritma</option>
<option value="osn">Olimpiade Sains (OSN)</option>
<option value="robotik">Robotik Dasar</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
</div>
<div class="relative w-full flex-1">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-10 pr-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest shadow-sm" placeholder="Cari nama batch, pengajar, atau ID..." type="text"/>
</div>
</div>
</div>
<!-- MAIN TABLE WRAPPER -->
<div class="bg-surface-container-lowest rounded-[20px] shadow-sm overflow-hidden flex flex-col">
<div class="overflow-x-auto w-full">
<table class="w-full text-left border-collapse min-w-[1060px]">
<thead>
<tr class="bg-surface-container-low/70 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-space-md px-space-lg">Nama Batch</th>
<th class="py-space-md px-space-md">Course</th>
<th class="py-space-md px-space-md">Periode</th>
<th class="py-space-md px-space-md">Harga</th>
<th class="py-space-md px-space-md w-44">Keterisian Kuota</th>
<th class="py-space-md px-space-md">Guru Eksternal</th>
<th class="py-space-md px-space-md">Operator</th>
<th class="py-space-md px-space-md">Status</th>
<th class="py-space-md px-space-lg text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-title-md text-title-md text-jk-navy hover:text-jk-blue cursor-pointer">Batch 3 - Reguler Sore</span>
</div>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-jk-blue-08 text-jk-blue font-semibold">#BTC-MAT-03</span>
<span class="text-outline text-[12px]">• Modul 1-8</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-blue">calculate</span>
<span class="truncate max-w-[150px]">Matematika &amp; Numerasi</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-on-surface">10 Mar – 10 Jul 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_repeat</span> 2x / pekan (Senin &amp; Kamis)
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 750.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-jk-navy">46 / 50</span>
<span class="font-bold text-jk-green">92%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-jk-green h-full rounded-full" style="width: 92%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary font-semibold text-xs shadow-sm">
                  HW
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Dr. Hendra W.</span>
<span class="text-[11px] text-outline leading-none">M.Sc</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed font-semibold text-xs shadow-sm">
                  RA
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Rizky Ananda</span>
<span class="text-[11px] text-outline leading-none">Host Zoom</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span>
<span>Berjalan</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Edit Batch" type="button">
<span class="material-symbols-outlined text-[19px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-green hover:bg-secondary-fixed/30 transition-colors" title="Salin Link WhatsApp" type="button">
<span class="material-symbols-outlined text-[19px]">chat</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition-colors" title="Pilihan Lain" type="button">
<span class="material-symbols-outlined text-[19px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 (Warning Guru Belum Ada) -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-jk-navy hover:text-jk-blue cursor-pointer">Batch 2 - Weekend Intensif</span>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-jk-blue-08 text-jk-blue font-semibold">#BTC-OSN-02</span>
<span class="text-outline text-[12px]">• Persiapan Kota</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-tertiary-container">biotech</span>
<span class="truncate max-w-[150px]">Olimpiade Sains (OSN)</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-on-surface">25 Mar – 25 Mei 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_repeat</span> 1x / pekan (Sabtu)
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 900.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-jk-navy">28 / 40</span>
<span class="font-bold text-jk-blue">70%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-jk-blue h-full rounded-full" style="width: 70%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">
<span>⚠️ Belum ada guru</span>
<button class="btn-edit-row underline text-error hover:text-on-error-container ml-1 font-bold" type="button">Tugaskan</button>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-jk-navy font-semibold text-xs shadow-sm">
                  DF
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Diana F.</span>
<span class="text-[11px] text-outline leading-none">Teknis OSN</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-jk-blue-08 text-jk-blue">
<span class="w-2 h-2 rounded-full bg-jk-blue"></span>
<span>Akan Datang</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Edit Batch" type="button">
<span class="material-symbols-outlined text-[19px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-green hover:bg-secondary-fixed/30 transition-colors" title="Salin Link WhatsApp" type="button">
<span class="material-symbols-outlined text-[19px]">chat</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition-colors" title="Pilihan Lain" type="button">
<span class="material-symbols-outlined text-[19px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 (Warning Operator Belum Ada) -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-jk-navy hover:text-jk-blue cursor-pointer">Batch 1 - Robotika Starter</span>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-jk-blue-08 text-jk-blue font-semibold">#BTC-ROB-01</span>
<span class="text-outline text-[12px]">• Kit Arduino Uno</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary">smart_toy</span>
<span class="truncate max-w-[150px]">Robotik Dasar</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-on-surface">01 Apr – 30 Jun 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_repeat</span> 1x / pekan (Minggu)
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 1.250.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-jk-navy">14 / 25</span>
<span class="font-bold text-jk-blue">56%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-jk-blue h-full rounded-full" style="width: 56%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-tertiary-container flex items-center justify-center text-on-tertiary font-semibold text-xs shadow-sm">
                  BS
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Bambang S.</span>
<span class="text-[11px] text-outline leading-none">M.T (Robotics)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">
<span>⚠️ Belum ada operator</span>
<button class="btn-edit-row underline text-error hover:text-on-error-container ml-1 font-bold" type="button">Pilih</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-jk-blue-08 text-jk-blue">
<span class="w-2 h-2 rounded-full bg-jk-blue"></span>
<span>Akan Datang</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Edit Batch" type="button">
<span class="material-symbols-outlined text-[19px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-green hover:bg-secondary-fixed/30 transition-colors" title="Salin Link WhatsApp" type="button">
<span class="material-symbols-outlined text-[19px]">chat</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition-colors" title="Pilihan Lain" type="button">
<span class="material-symbols-outlined text-[19px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-jk-navy hover:text-jk-blue cursor-pointer">Batch 4 - Python Kidz</span>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-jk-blue-08 text-jk-blue font-semibold">#BTC-LOG-04</span>
<span class="text-outline text-[12px]">• Level Fundamental</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-blue">code</span>
<span class="truncate max-w-[150px]">Logika Algoritma</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-on-surface">15 Feb – 15 Jun 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_repeat</span> 2x / pekan (Rabu &amp; Jumat)
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 820.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-jk-navy">38 / 40</span>
<span class="font-bold text-jk-green">95%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-jk-green h-full rounded-full" style="width: 95%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-surface-tint flex items-center justify-center text-on-primary font-semibold text-xs shadow-sm">
                  GP
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Gita Permata</span>
<span class="text-[11px] text-outline leading-none">S.Kom</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed font-semibold text-xs shadow-sm">
                  RA
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Rizky Ananda</span>
<span class="text-[11px] text-outline leading-none">Host Zoom</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span>
<span>Berjalan</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Edit Batch" type="button">
<span class="material-symbols-outlined text-[19px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-green hover:bg-secondary-fixed/30 transition-colors" title="Salin Link WhatsApp" type="button">
<span class="material-symbols-outlined text-[19px]">chat</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition-colors" title="Pilihan Lain" type="button">
<span class="material-symbols-outlined text-[19px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-jk-navy hover:text-jk-blue cursor-pointer">Batch 2 - Numerasi Konseptual</span>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-jk-blue-08 text-jk-blue font-semibold">#BTC-NUM-02</span>
<span class="text-outline text-[12px]">• Persiapan Asesmen</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-jk-navy font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-blue">functions</span>
<span class="truncate max-w-[150px]">Matematika &amp; Numerasi</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-on-surface">01 Feb – 01 Jun 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_repeat</span> 2x / pekan (Selasa &amp; Jumat)
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 750.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-jk-navy">35 / 50</span>
<span class="font-bold text-jk-blue">70%</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-jk-blue h-full rounded-full" style="width: 70%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-semibold text-xs shadow-sm">
                  ML
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Maya Lestari</span>
<span class="text-[11px] text-outline leading-none">S.Si</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed font-semibold text-xs shadow-sm">
                  DB
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy leading-snug">Dimas Bagus</span>
<span class="text-[11px] text-outline leading-none">Admin Room</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span>
<span>Berjalan</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Edit Batch" type="button">
<span class="material-symbols-outlined text-[19px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-green hover:bg-secondary-fixed/30 transition-colors" title="Salin Link WhatsApp" type="button">
<span class="material-symbols-outlined text-[19px]">chat</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/40 transition-colors" title="Pilihan Lain" type="button">
<span class="material-symbols-outlined text-[19px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 6 (Selesai - Full 50/50) -->
<tr class="hover:bg-surface-container-low/50 transition-colors opacity-80">
<td class="py-space-md px-space-lg">
<div class="flex flex-col">
<span class="font-title-md text-title-md text-jk-navy line-through text-outline cursor-pointer">Batch 1 - Kilat Matematika</span>
<div class="flex items-center gap-1.5 mt-0.5">
<span class="inline-flex px-1.5 py-0.5 rounded text-[11px] font-mono bg-surface-container text-outline font-semibold">#BTC-MAT-01</span>
<span class="text-outline text-[12px]">• Selesai Evaluasi</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">calculate</span>
<span class="truncate max-w-[150px]">Matematika Dasar</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="font-semibold text-outline">05 Jan – 05 Feb 2025</div>
<div class="text-[12px] text-outline flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event_available</span> Berakhir
              </div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="font-label-md text-label-md font-semibold text-outline">Rp 500.000</span>
<div class="text-[11px] text-outline">/ peserta</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[12px]">
<span class="font-semibold text-outline">50 / 50</span>
<span class="font-bold text-outline">Penuh (100%)</span>
</div>
<div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
<div class="bg-outline h-full rounded-full" style="width: 100%;"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-outline font-semibold text-xs shadow-sm">
                  HW
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-outline leading-snug">Dr. Hendra W.</span>
<span class="text-[11px] text-outline leading-none">M.Sc</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-outline font-semibold text-xs shadow-sm">
                  DF
                </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-outline leading-snug">Diana F.</span>
<span class="text-[11px] text-outline leading-none">Host Zoom</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container text-outline">
<span class="w-2 h-2 rounded-full bg-outline"></span>
<span>Selesai</span>
</span>
</td>
<td class="py-space-md px-space-lg text-right">
<div class="inline-flex items-center gap-1 justify-end">
<button class="btn-edit-row p-1.5 rounded-lg text-outline hover:text-jk-blue hover:bg-surface-container transition-colors" title="Lihat Rekap" type="button">
<span class="material-symbols-outlined text-[19px]">visibility</span>
</button>
<button class="p-1.5 rounded-lg text-outline hover:text-jk-blue hover:bg-surface-container transition-colors" title="Download Sertifikat" type="button">
<span class="material-symbols-outlined text-[19px]">download</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- TABLE PAGINATION FOOTER -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md border-t border-surface-container/60">
<div class="font-body-sm text-body-sm text-outline">
        Menampilkan <span class="font-semibold text-on-surface">1 - 6</span> dari <span class="font-semibold text-on-surface">24</span> Batch Terdaftar
      </div>
<div class="flex items-center gap-space-xs">
<button class="w-9 h-9 rounded-xl flex items-center justify-center text-outline hover:text-on-surface hover:bg-surface-container-low transition-colors disabled:opacity-40" disabled="" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-xl bg-jk-blue text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center shadow-sm" type="button">1</button>
<button class="w-9 h-9 rounded-xl text-on-surface hover:bg-surface-container-low font-label-md text-label-md transition-colors flex items-center justify-center" type="button">2</button>
<button class="w-9 h-9 rounded-xl text-on-surface hover:bg-surface-container-low font-label-md text-label-md transition-colors flex items-center justify-center" type="button">3</button>
<button class="w-9 h-9 rounded-xl text-on-surface hover:bg-surface-container-low font-label-md text-label-md transition-colors flex items-center justify-center" type="button">4</button>
<button class="w-9 h-9 rounded-xl flex items-center justify-center text-on-surface hover:bg-surface-container-low transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- RIGHT-SIDE SLIDE-OUT DRAWER OVERLAY & PANEL -->
<div class="fixed inset-0 bg-jk-navy/40 backdrop-blur-sm z-50 transition-opacity duration-300 opacity-0 pointer-events-none" id="drawer-backdrop">
<div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
<div class="w-screen max-w-md bg-surface-container-lowest shadow-[0_20px_40px_rgba(27,70,109,0.2)] rounded-l-[24px] transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col justify-between" id="drawer-panel">
<!-- DRAWER HEADER -->
<div class="p-space-lg flex items-start justify-between border-b border-surface-container">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="inline-flex w-3 h-3 rounded-full bg-jk-lime"></span>
<h2 class="font-headline-sm text-headline-sm text-jk-navy">Buat / Edit Batch</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              Lengkapi parameter jadwal, kuota, dan tim operasional batch.
            </p>
</div>
<button class="w-9 h-9 rounded-xl bg-surface-container-low hover:bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors" id="btn-close-drawer" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- DRAWER FORM SCROLLABLE BODY -->
<div class="p-space-lg overflow-y-auto flex-1 flex flex-col gap-space-md">
<!-- Field 1: Pilih Course -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Pilih Course</span>
<span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-12 px-space-md pr-10 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20 appearance-none cursor-pointer">
<option selected="" value="1">Matematika &amp; Numerasi SD-SMP</option>
<option value="2">Logika Algoritma &amp; Pemrograman</option>
<option value="3">Olimpiade Sains (OSN) Tingkat Nasional</option>
<option value="4">Robotik &amp; IoT Starter Kit</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- Field 2: Nama Batch -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Nama Batch</span>
<span class="text-error">*</span>
</label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20 placeholder:text-outline" placeholder="Contoh: Batch 4 - Weekend Pagi" type="text" value="Batch 4 - Weekend Pagi"/>
</div>
<!-- Field 3 & 4: Harga & Kuota Side-by-Side -->
<div class="grid grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Harga Program</span>
<span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="absolute left-3 font-semibold text-outline text-sm">Rp</span>
<input class="w-full h-12 pl-10 pr-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20" type="text" value="750.000"/>
</div>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Kuota Peserta</span>
<span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-12 pl-space-md pr-14 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20" max="100" min="5" type="number" value="50"/>
<span class="absolute right-3 font-semibold text-outline text-xs">Siswa</span>
</div>
</div>
</div>
<!-- Field 5: Tanggal Mulai & Selesai -->
<div class="grid grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Tanggal Mulai</span>
<span class="text-error">*</span>
</label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20" type="date" value="2025-04-01"/>
</div>
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Tanggal Selesai</span>
<span class="text-error">*</span>
</label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20" type="date" value="2025-08-01"/>
</div>
</div>
<!-- Field 6: Pilih Guru Eksternal -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between">
<span class="flex items-center gap-1">
<span>Pilih Guru Eksternal</span>
<span class="text-error">*</span>
</span>
<span class="text-xs text-jk-blue cursor-pointer hover:underline">+ Guru Baru</span>
</label>
<div class="relative">
<select class="w-full h-12 px-space-md pr-10 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20 appearance-none cursor-pointer">
<option selected="" value="1">Dr. Hendra W., M.Sc (Matematika)</option>
<option value="2">Gita Permata, S.Kom (Logika &amp; Koding)</option>
<option value="3">Maya Lestari, S.Si (Numerasi Terapan)</option>
<option value="4">Bambang S., M.T (Robotika)</option>
<option value="unassigned">-- Belum Ditugaskan --</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- Field 7: Assign Operator -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between">
<span class="flex items-center gap-1">
<span>Assign Operator Teknis</span>
<span class="text-error">*</span>
</span>
<span class="text-xs text-outline">Standby Webinar</span>
</label>
<div class="relative">
<select class="w-full h-12 px-space-md pr-10 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20 appearance-none cursor-pointer">
<option selected="" value="op1">Rizky Ananda (Admin Zoom Utama)</option>
<option value="op2">Diana F. (Operator Teknis)</option>
<option value="op3">Dimas Bagus (Moderator Sesi)</option>
<option value="unassigned">-- Belum Ditugaskan --</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<!-- Field 8: Link WhatsApp -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center gap-1">
<span>Link Grup WhatsApp Siswa</span>
<span class="text-error">*</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-jk-green text-[20px]">chat</span>
<input class="w-full h-12 pl-10 pr-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue/20" placeholder="https://chat.whatsapp.com/..." type="url" value="https://chat.whatsapp.com/KitajagoBatch04Reg"/>
</div>
<p class="font-label-sm text-label-sm text-outline mt-0.5">
              Link grup otomatis dilampirkan dalam email invoice &amp; dashboard siswa setelah pembayaran terverifikasi.
            </p>
</div>
</div>
<!-- DRAWER FOOTER ACTION BUTTONS -->
<div class="p-space-lg border-t border-surface-container bg-surface-container-lowest flex items-center justify-end gap-space-md">
<button class="px-space-lg py-3 rounded-xl font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors" id="btn-cancel-drawer" type="button">
            Batal
          </button>
<button class="px-space-lg py-3 rounded-xl font-label-md text-label-md font-bold bg-jk-lime hover:bg-[#8fd527] text-jk-blue shadow-md transition-all active:scale-[0.98]" id="btn-save-batch" type="button">
            Simpan Batch
          </button>
</div>
</div>
</div>
</div>
<!-- INTERACTIVITY JAVASCRIPT -->
<script>
    (function() {
      const backdrop = document.getElementById('drawer-backdrop');
      const panel = document.getElementById('drawer-panel');
      const openBtn = document.getElementById('btn-open-drawer');
      const closeBtn = document.getElementById('btn-close-drawer');
      const cancelBtn = document.getElementById('btn-cancel-drawer');
      const saveBtn = document.getElementById('btn-save-batch');
      const editRowBtns = document.querySelectorAll('.btn-edit-row');

      function openDrawer() {
        backdrop.classList.remove('opacity-0', 'pointer-events-none');
        backdrop.classList.add('opacity-100', 'pointer-events-auto');
        panel.classList.remove('translate-x-full');
        panel.classList.add('translate-x-0');
        document.body.style.overflow = 'hidden';
      }

      function closeDrawer() {
        backdrop.classList.add('opacity-0', 'pointer-events-none');
        backdrop.classList.remove('opacity-100', 'pointer-events-auto');
        panel.classList.add('translate-x-full');
        panel.classList.remove('translate-x-0');
        document.body.style.overflow = '';
      }

      if (openBtn) openBtn.addEventListener('click', openDrawer);
      if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
      if (cancelBtn) cancelBtn.addEventListener('click', closeDrawer);

      backdrop.addEventListener('click', function(e) {
        if (e.target === backdrop) {
          closeDrawer();
        }
      });

      editRowBtns.forEach(btn => {
        btn.addEventListener('click', openDrawer);
      });

      if (saveBtn) {
        saveBtn.addEventListener('click', function() {
          const originalText = saveBtn.textContent;
          saveBtn.textContent = 'Menyimpan...';
          saveBtn.classList.add('opacity-80');
          setTimeout(() => {
            saveBtn.textContent = originalText;
            saveBtn.classList.remove('opacity-80');
            closeDrawer();
          }, 600);
        });
      }

      // Filter tabs switching
      const tabBtns = document.querySelectorAll('.tab-btn');
      tabBtns.forEach(tab => {
        tab.addEventListener('click', function() {
          tabBtns.forEach(t => {
            t.classList.remove('text-jk-blue', 'bg-surface-container-lowest', 'shadow-sm', 'font-semibold');
            t.classList.add('text-on-surface-variant');
          });
          this.classList.remove('text-on-surface-variant');
          this.classList.add('text-jk-blue', 'bg-surface-container-lowest', 'shadow-sm', 'font-semibold');
        });
      });
    })();
  </script>
</div>
