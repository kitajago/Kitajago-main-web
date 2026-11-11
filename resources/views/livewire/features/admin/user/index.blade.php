<div class="flex flex-col w-full">
<!-- Top Breadcrumb & Title Hero Row -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-1">
<nav class="flex items-center gap-2 font-label-sm text-label-sm text-outline mb-1">
<span class="hover:text-jk-blue cursor-pointer transition-colors">Beranda</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-jk-navy font-semibold">Kelola User</span>
</nav>
<h1 class="font-headline-md text-headline-md text-jk-navy tracking-tight">Kelola User</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl">
        Manajemen hak akses, direktori pengguna, dan verifikasi akun untuk peserta, tenaga pengajar eksternal, dan operator kelas.
      </p>
</div>
<!-- Quick Action Buttons -->
<div class="flex items-center gap-space-sm flex-wrap">
<button class="h-12 px-space-md bg-surface-container-lowest hover:bg-surface-container-low text-jk-navy font-label-md text-label-md rounded-xl shadow-sm flex items-center gap-2 transition-all active:scale-[0.98]" type="button">
<span class="material-symbols-outlined text-[20px] text-jk-blue">file_download</span>
<span>Ekspor Data User</span>
</button>
<button class="h-12 px-space-md bg-jk-lime hover:brightness-95 text-jk-blue font-label-md text-label-md font-bold rounded-xl shadow-md hover:shadow-lg flex items-center gap-2 transition-all active:scale-[0.98]" id="open-invite-modal-btn" type="button">
<span class="material-symbols-outlined text-[20px] font-bold">person_add</span>
<span>Undang Guru</span>
</button>
</div>
</div>
<!-- KPI Summary Cards (4 Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-lg">
<!-- Card 1: Total Pengguna -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 bg-jk-blue-08 rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
<div class="flex items-center justify-between mb-3">
<span class="font-label-sm text-label-sm text-outline font-semibold uppercase tracking-wider">Total Pengguna</span>
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">group</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2 mb-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">1.842</span>
<span class="font-label-sm text-label-sm text-outline">Akun</span>
</div>
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-green">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span class="font-semibold">+84 akun</span>
<span class="text-outline">bulan ini</span>
</div>
</div>
</div>
<!-- Card 2: Peserta Aktif -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 bg-jk-lime-20 rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
<div class="flex items-center justify-between mb-3">
<span class="font-label-sm text-label-sm text-outline font-semibold uppercase tracking-wider">Peserta Aktif</span>
<div class="w-10 h-10 rounded-xl bg-jk-lime-20 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">school</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2 mb-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">1.620</span>
<span class="font-label-sm text-label-sm text-outline">Siswa / Wali</span>
</div>
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span>
<span><strong class="text-jk-navy">1.540</strong> terverifikasi</span>
</div>
</div>
</div>
<!-- Card 3: Guru Eksternal (Highlighted / Filter context) -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group ring-2 ring-jk-blue/15">
<div class="absolute -right-6 -bottom-6 w-24 h-24 bg-jk-blue-08 rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
<div class="flex items-center justify-between mb-3">
<span class="font-label-sm text-label-sm text-jk-blue font-bold uppercase tracking-wider flex items-center gap-1">
<span>Guru Eksternal</span>
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue"></span>
</span>
<div class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-[0_4px_12px_rgba(3,53,154,0.2)]">
<span class="material-symbols-outlined text-[22px]">co_present</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2 mb-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">38</span>
<span class="font-label-sm text-label-sm text-outline">Instruktur</span>
</div>
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-blue">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span class="font-semibold">32 aktif</span>
<span class="text-outline">mengajar sesi pekan ini</span>
</div>
</div>
</div>
<!-- Card 4: Operator Kelas -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden group">
<div class="absolute -right-6 -bottom-6 w-24 h-24 bg-surface-container rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
<div class="flex items-center justify-between mb-3">
<span class="font-label-sm text-label-sm text-outline font-semibold uppercase tracking-wider">Operator Kelas</span>
<div class="w-10 h-10 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">support_agent</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-2 mb-1">
<span class="font-headline-md text-headline-md text-jk-navy leading-none">14</span>
<span class="font-label-sm text-label-sm text-outline">Operator</span>
</div>
<div class="flex items-center gap-1.5 font-label-sm text-label-sm text-jk-green">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span class="font-semibold">100% aktif</span>
<span class="text-outline">bertugas hari ini</span>
</div>
</div>
</div>
</div>
<!-- Main Directory Container -->
<div class="bg-surface-container-lowest rounded-[20px] shadow-sm flex flex-col overflow-hidden mb-space-lg">
<!-- Category Tabs Header -->
<div class="px-space-md pt-space-md pb-0 bg-surface-container-lowest flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 overflow-x-auto pb-1" role="tablist">
<!-- Tab 1: Peserta -->
<button aria-selected="false" class="flex items-center gap-2 px-space-md py-2.5 rounded-xl font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-all whitespace-nowrap" role="tab" type="button">
<span>Peserta</span>
<span class="px-2 py-0.5 rounded-full text-[12px] bg-surface-container text-outline font-semibold">1.620</span>
</button>
<!-- Tab 2: Guru Eksternal (ACTIVE) -->
<button aria-selected="true" class="flex items-center gap-2 px-space-md py-2.5 rounded-xl font-label-md text-label-md bg-jk-blue text-on-primary shadow-[0_4px_14px_rgba(3,53,154,0.22)] transition-all whitespace-nowrap" role="tab" type="button">
<span>Guru Eksternal</span>
<span class="px-2 py-0.5 rounded-full text-[12px] bg-jk-lime text-jk-blue font-bold">38</span>
</button>
<!-- Tab 3: Operator -->
<button aria-selected="false" class="flex items-center gap-2 px-space-md py-2.5 rounded-xl font-label-md text-label-md text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-all whitespace-nowrap" role="tab" type="button">
<span>Operator</span>
<span class="px-2 py-0.5 rounded-full text-[12px] bg-surface-container text-outline font-semibold">14</span>
</button>
</div>
<div class="flex items-center gap-2 pb-1 text-on-surface-variant text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[18px] text-jk-green">security</span>
<span>Autentikasi 2FA aktif untuk 34 Guru</span>
</div>
</div>
<!-- Filters & Search Toolbar -->
<div class="p-space-md bg-surface-container-low/50 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md mt-2">
<!-- Search Input -->
<div class="relative flex-1 max-w-xl">
<span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-11 pr-space-md bg-surface-container-lowest rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline shadow-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Cari nama, email, nomor HP, atau ID akun..." type="text"/>
</div>
<!-- Dropdown Selectors & Actions -->
<div class="flex items-center gap-space-sm flex-wrap">
<!-- Status Dropdown -->
<div class="relative min-w-[160px]">
<select class="w-full h-11 pl-3 pr-8 bg-surface-container-lowest rounded-xl font-label-md text-label-md text-on-surface shadow-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 appearance-none cursor-pointer">
<option value="all">Semua Status</option>
<option selected="" value="verified">Terverifikasi (32)</option>
<option value="unverified">Belum Verifikasi (4)</option>
<option value="inactive">Nonaktif (2)</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[20px]">expand_more</span>
</div>
<!-- Sorting Dropdown -->
<div class="relative min-w-[200px]">
<select class="w-full h-11 pl-3 pr-8 bg-surface-container-lowest rounded-xl font-label-md text-label-md text-on-surface shadow-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 appearance-none cursor-pointer">
<option selected="" value="newest">Urutkan: Terbaru Mendaftar</option>
<option value="name_asc">Nama (A - Z)</option>
<option value="name_desc">Nama (Z - A)</option>
<option value="active_sessions">Sesi Terbanyak</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[20px]">sort</span>
</div>
<!-- Reset Button -->
<button class="w-11 h-11 bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-jk-blue rounded-xl shadow-sm flex items-center justify-center transition-colors" title="Segarkan dan Reset Filter" type="button">
<span class="material-symbols-outlined text-[20px]">refresh</span>
</button>
</div>
</div>
<!-- Data Table Container -->
<div class="overflow-x-auto w-full">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-outline font-label-sm text-label-sm uppercase tracking-wider select-none">
<th class="py-3.5 px-space-md pl-space-lg" scope="col">Nama Pengguna</th>
<th class="py-3.5 px-space-md" scope="col">Email</th>
<th class="py-3.5 px-space-md" scope="col">No HP</th>
<th class="py-3.5 px-space-md" scope="col">Status Akun</th>
<th class="py-3.5 px-space-md" scope="col">Tanggal Daftar</th>
<th class="py-3.5 px-space-md pr-space-lg text-right" scope="col">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container/60 font-body-sm text-body-sm text-on-surface">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-primary text-jk-lime font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  HW
                </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Dr. Hendra W., M.Sc</span>
<span class="material-symbols-outlined text-[16px] text-jk-blue" title="Pendidik Resmi Terverifikasi">verified</span>
</div>
<span class="font-label-sm text-label-sm text-outline truncate">Tutor Olimpiade Sains &amp; Matematika</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>hendra.w@kitajago.id</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0812-3456-7890
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              18 Feb 2025
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-tertiary-container text-tertiary-fixed font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  SR
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Siti Rahmawati, S.Pd</span>
<span class="font-label-sm text-label-sm text-outline truncate">Pengajar Numerasi Dasar &amp; Jarimatika</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>siti.rahmawati@gmail.com</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0857-1122-3344
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              12 Jan 2025
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-jk-lime-20 text-secondary font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  BS
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Budi Santoso, M.Kom</span>
<span class="font-label-sm text-label-sm text-outline truncate">Instruktur Robotik &amp; IoT Anak</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>budi.santoso@robotik.id</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0813-8899-0011
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              05 Nov 2024
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 4: Belum Verifikasi -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  AP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Anisa Putri Wardani, S.Si</span>
<span class="font-label-sm text-label-sm text-outline truncate">Tutor Logika &amp; Pemrograman Scratch</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>anisa.putri@partner.kitajago.id</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0821-9988-7766
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-surface-container-highest text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-outline">schedule</span>
                Belum Verifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              02 Feb 2025
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Verifikasi Akun Manual" type="button">
<span class="material-symbols-outlined text-[18px]">how_to_reg</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-primary font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  FA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Fajar Aryanto, S.T</span>
<span class="font-label-sm text-label-sm text-outline truncate">Spesialis IT Python Kids &amp; Game Dev</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>fajar.aryanto@gmail.com</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0878-5544-3322
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              29 Des 2024
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 6: Nonaktif -->
<tr class="hover:bg-surface-container-low/40 transition-colors group opacity-75">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-surface-dim text-outline font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  DN
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Dewi Novitasari, M.Pd</span>
<span class="font-label-sm text-label-sm text-outline truncate">Guru Matematika Aljabar SMP (Cuti)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-outline font-label-md text-label-md">
<span>dewi.novita@alumni.ui.ac.id</span>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              0819-2233-4455
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-surface-container text-outline">
<span class="w-2 h-2 rounded-full bg-outline"></span>
                Nonaktif
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              15 Okt 2024
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Aktifkan Kembali" type="button">
<span class="material-symbols-outlined text-[18px]">restore</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 7 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-jk-blue text-on-primary font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  IH
                </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Ir. Ilham Hidayat, M.T</span>
<span class="material-symbols-outlined text-[16px] text-jk-blue">verified</span>
</div>
<span class="font-label-sm text-label-sm text-outline truncate">Pengampu Kurikulum Robotika &amp; Microcontroller</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>ilham.h@kitajago.id</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0811-2345-6789
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              22 Agu 2024
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
<!-- Row 8 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-space-md px-space-md pl-space-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-secondary text-on-secondary font-title-md text-[15px] flex items-center justify-center shrink-0 shadow-sm font-bold">
                  NA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-jk-navy font-bold truncate">Nurul Aini, S.Mat</span>
<span class="font-label-sm text-label-sm text-outline truncate">Fasilitator Geometri &amp; Penalaran Logika</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-md text-label-md">
<span>nurul.aini@edu.id</span>
<button class="opacity-0 group-hover:opacity-100 text-outline hover:text-jk-blue transition-opacity" title="Salin Email" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-on-surface-variant font-label-md text-label-md">
              0852-4433-2211
            </td>
<td class="py-space-md px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-semibold bg-jk-lime-20 text-on-secondary-container">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terverifikasi
              </span>
</td>
<td class="py-space-md px-space-md whitespace-nowrap text-outline font-label-md text-label-md">
              10 Jul 2024
            </td>
<td class="py-space-md px-space-md pr-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-1">
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Detail Profil Guru" type="button">
<span class="material-symbols-outlined text-[18px]">edit_square</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-jk-blue hover:bg-jk-blue-08 transition-colors" title="Atur Hak Akses" type="button">
<span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
</button>
<button class="p-2 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container transition-colors" title="Opsi Lainnya" type="button">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer / Pagination Bar -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md text-on-surface-variant font-label-md text-label-md">
<span>Menampilkan <strong class="text-jk-navy">1-8</strong> dari <strong class="text-jk-navy">38</strong> Guru Eksternal</span>
<div class="hidden md:flex items-center gap-2">
<span class="text-outline text-label-sm">Tampilkan:</span>
<select class="h-9 px-2 bg-surface-container-low rounded-lg font-label-sm text-label-sm text-jk-navy focus:outline-none cursor-pointer">
<option>10 / halaman</option>
<option>20 / halaman</option>
<option>50 / halaman</option>
</select>
</div>
</div>
<!-- Page Numbers Navigation -->
<div class="flex items-center gap-1 select-none">
<button class="w-9 h-9 rounded-xl flex items-center justify-center text-outline/50 cursor-not-allowed" disabled="" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-9 h-9 rounded-xl bg-jk-blue text-on-primary font-label-md text-label-md font-bold shadow-sm" type="button">
          1
        </button>
<button class="w-9 h-9 rounded-xl hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-md transition-colors" type="button">
          2
        </button>
<button class="w-9 h-9 rounded-xl hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-md transition-colors" type="button">
          3
        </button>
<button class="w-9 h-9 rounded-xl hover:bg-surface-container-low text-on-surface-variant font-label-md text-label-md transition-colors" type="button">
          4
        </button>
<button class="w-9 h-9 rounded-xl hover:bg-surface-container-low text-on-surface-variant flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Interactive Modal "Undang Guru" -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-jk-navy/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300" id="invite-guru-modal">
<!-- Modal Card Window (28px radius, elevated) -->
<div class="relative w-full max-w-lg bg-surface-container-lowest rounded-[28px] shadow-[0_20px_40px_rgba(27,70,109,0.18)] p-space-lg flex flex-col scale-95 transition-transform duration-300" id="invite-guru-card">
<!-- Modal Header -->
<div class="flex items-start justify-between gap-4 mb-space-md">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-2xl bg-jk-lime-20 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]">mark_email_read</span>
</div>
<div class="flex flex-col">
<h3 class="font-headline-sm text-headline-sm text-jk-navy leading-snug">Undang Guru Eksternal Baru</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Kirim tautan undangan resmi untuk bergabung mengajar di Kitajago melalui email.
            </p>
</div>
</div>
<button aria-label="Tutup modal" class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-surface-container text-outline hover:text-on-surface flex items-center justify-center transition-colors" id="close-modal-btn" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Form Content -->
<form class="flex flex-col gap-space-md" id="invite-guru-form" onsubmit="event.preventDefault(); handleInviteSubmit();">
<!-- Field 1: Nama Lengkap -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between">
<span>Nama Lengkap Guru <span class="text-error">*</span></span>
<span class="font-label-sm text-label-sm text-outline font-normal">Gelar akademis disarankan</span>
</label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue transition-all" placeholder="contoh: Dr. Rian Pratama, M.Pd" required="" type="text"/>
</div>
<!-- Field 2: Alamat Email -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold">
            Alamat Email Guru <span class="text-error">*</span>
</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-outline text-[20px]">mail</span>
<input class="w-full h-12 pl-11 pr-space-md bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue transition-all" placeholder="guru@email.com" required="" type="email"/>
</div>
</div>
<!-- Field 3: Bidang / Kategori Ajar -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold">
            Bidang / Kategori Ajar
          </label>
<div class="relative">
<select class="w-full h-12 pl-space-md pr-10 bg-surface-container-low rounded-xl font-label-md text-label-md text-on-surface focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue transition-all appearance-none cursor-pointer">
<option value="mat">Matematika &amp; Numerasi</option>
<option value="osn">Olimpiade Sains (OSN)</option>
<option value="it">Logika &amp; Koding IT</option>
<option value="robotik">Robotik Dasar</option>
</select>
<span class="material-symbols-outlined absolute right-space-md top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[22px]">expand_more</span>
</div>
</div>
<!-- Field 4: Catatan / Pesan Undangan (Opsional) -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between">
<span>Catatan / Pesan Undangan</span>
<span class="font-label-sm text-label-sm text-outline font-normal">Opsional</span>
</label>
<textarea class="w-full p-3 bg-surface-container-low rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue transition-all resize-none" placeholder="Sertakan informasi penugasan batch atau jadwal orientasi pengajar..." rows="3"></textarea>
</div>
<!-- Modal Info Callout -->
<div class="p-3 bg-jk-blue-08 rounded-xl flex items-start gap-2.5">
<span class="material-symbols-outlined text-[18px] text-jk-blue shrink-0 mt-0.5">info</span>
<p class="font-label-sm text-label-sm text-on-surface-variant leading-relaxed">
            Tautan konfirmasi akan berlaku selama 7 hari kalender. Calon instruktur dapat melengkapi data sertifikasi pendidik saat registrasi pertama kali.
          </p>
</div>
<!-- Modal Actions Buttons -->
<div class="flex items-center justify-end gap-space-sm pt-2">
<button class="h-12 px-space-lg rounded-xl text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md transition-colors" id="cancel-modal-btn" type="button">
            Batal
          </button>
<button class="h-12 px-space-lg bg-jk-lime hover:brightness-95 text-jk-blue font-label-md text-label-md font-bold rounded-xl shadow-md flex items-center gap-2 transition-all active:scale-[0.98]" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>Kirim Undangan</span>
</button>
</div>
</form>
</div>
</div>
<!-- Inline Script for UI Micro-Interactions -->
<script>
    (function initUserManagement() {
      const modal = document.getElementById('invite-guru-modal');
      const card = document.getElementById('invite-guru-card');
      const openBtn = document.getElementById('open-invite-modal-btn');
      const closeBtn = document.getElementById('close-modal-btn');
      const cancelBtn = document.getElementById('cancel-modal-btn');

      function openModal() {
        if (!modal || !card) return;
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100', 'pointer-events-auto');
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
      }

      function closeModal() {
        if (!modal || !card) return;
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.classList.remove('opacity-100', 'pointer-events-auto');
        card.classList.add('scale-95');
        card.classList.remove('scale-100');
      }

      if (openBtn) openBtn.addEventListener('click', openModal);
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

      // Close when clicking outside of modal card
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            closeModal();
          }
        });
      }

      // Close on Escape key
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.classList.contains('pointer-events-none')) {
          closeModal();
        }
      });

      // Submit handler helper
      window.handleInviteSubmit = function() {
        const form = document.getElementById('invite-guru-form');
        if (form) {
          form.reset();
        }
        closeModal();
      };
    })();
  </script>
</div>
