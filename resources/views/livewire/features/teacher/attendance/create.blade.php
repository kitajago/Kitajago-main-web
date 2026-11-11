<div>
<div class="flex flex-col w-full max-w-[1160px] mx-auto pb-24">
<!-- Top Navigation & Breadcrumb -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<a class="hover:text-jk-blue transition-colors" href="#">Beranda</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-jk-blue transition-colors" href="#">Absensi</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-jk-blue font-semibold">Isi Presensi Sesi 4</span>
</div>
<div class="flex items-center gap-3 mt-1">
<h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
          Sesi 4: DOM Manipulation &amp; Event Handling
        </h1>
<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-surface-container text-jk-navy">
          Selesai
        </span>
</div>
</div>
<!-- Mode Selector Toggle -->
<div class="flex items-center bg-surface-container-low p-1.5 rounded-xl self-start md:self-auto shadow-sm">
<button class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold bg-jk-white text-jk-blue shadow-sm transition-all" id="btn-mode-active" onclick="setMode('active')">
<span class="w-2 h-2 rounded-full bg-jk-lime"></span>
        Mode Pengisian Aktif
      </button>
<button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" id="btn-mode-locked" onclick="setMode('locked')">
<span class="material-symbols-outlined text-[16px]">lock</span>
        Mode Terkunci (🔒)
      </button>
</div>
</div>
<!-- Session Meta Card & Notice -->
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm mb-6 flex flex-col gap-5">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[20px]">layers</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Batch Pembelajaran</span>
<span class="font-label-md text-label-md font-bold text-on-surface truncate">Web Dev Dasar — Batch 3</span>
<span class="text-[11px] text-on-surface-variant">Reguler Sore (Kelas A)</span>
</div>
</div>
<div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Jadwal Sesi</span>
<span class="font-label-md text-label-md font-bold text-on-surface">Selasa, 25 Feb 2025</span>
<span class="text-[11px] text-on-surface-variant">16:00 – 17:30 WIB (90 Menit)</span>
</div>
</div>
<div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[20px]">badge</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Instruktur Pengampu</span>
<span class="font-label-md text-label-md font-bold text-on-surface">Budi Santoso, M.Kom</span>
<span class="text-[11px] text-on-surface-variant">Guru IT &amp; Web Programming</span>
</div>
</div>
<div class="flex items-center gap-3.5 p-3 rounded-xl bg-jk-lime-20">
<div class="w-10 h-10 rounded-xl bg-jk-white flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined text-[20px]">groups</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-secondary-container font-medium">Total Peserta Terdaftar</span>
<span class="font-headline-sm text-headline-sm text-on-secondary-container font-bold leading-tight">48 Siswa</span>
<span class="text-[11px] text-on-secondary-container font-medium">Tingkat Kehadiran: 87.5%</span>
</div>
</div>
</div>
<!-- Expiration Warning Banner -->
<div class="flex items-start sm:items-center gap-3 p-3.5 rounded-xl bg-surface-container-low text-on-surface" id="editable-banner">
<span class="material-symbols-outlined text-jk-blue text-[20px] shrink-0 mt-0.5 sm:mt-0">info</span>
<div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs">
<span class="font-semibold text-jk-navy">Pemberitahuan Sistem:</span>
<span class="text-on-surface-variant">Absensi akan terkunci otomatis 7 hari setelah sesi berakhir. Batas akhir perubahan:</span>
<span class="inline-flex items-center font-bold text-jk-blue px-2 py-0.5 rounded-md bg-jk-white">04 Mar 2025, 23:59 WIB</span>
</div>
</div>
<!-- Locked Banner (Initially Hidden) -->
<div class="hidden flex items-start sm:items-center gap-3.5 p-4 rounded-xl bg-surface-container-high text-on-surface" id="locked-banner">
<div class="w-8 h-8 rounded-lg bg-surface-variant flex items-center justify-center text-on-surface-variant shrink-0">
<span class="material-symbols-outlined text-[20px]">lock</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Presensi Sesi Ini Telah Terkunci (Final)</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
          Data absensi telah divalidasi oleh Tim Akademik Kitajago. Seluruh formulir berada dalam mode hanya-baca (<em class="not-italic font-medium">read-only</em>). Hubungi Operator Kurikulum jika memerlukan koreksi status kehadiran.
        </p>
</div>
</div>
</div>
<!-- Metrics & Live Counter Summary Section -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Hadir</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-on-surface font-bold" id="counter-hadir">42</span>
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
</div>
<div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-secondary-fixed-dim h-full rounded-full" style="width: 87.5%"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Izin</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-on-surface font-bold" id="counter-izin">3</span>
<span class="w-3 h-3 rounded-full bg-tertiary-fixed"></span>
</div>
<div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-tertiary-fixed-dim h-full rounded-full" style="width: 6.2%"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Sakit</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-on-surface font-bold" id="counter-sakit">2</span>
<span class="w-3 h-3 rounded-full bg-primary-fixed"></span>
</div>
<div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-primary-fixed-dim h-full rounded-full" style="width: 4.1%"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Alpa</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-on-surface font-bold" id="counter-alpa">1</span>
<span class="w-3 h-3 rounded-full bg-error-container"></span>
</div>
<div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-error h-full rounded-full" style="width: 2.1%"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Belum Terisi</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-on-surface font-bold" id="counter-unfilled">0</span>
<span class="w-3 h-3 rounded-full bg-surface-variant"></span>
</div>
<div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
<div class="bg-surface-variant h-full rounded-full" style="width: 0%"></div>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">Kelengkapan</span>
<div class="flex items-baseline justify-between mt-2">
<span class="font-headline-md text-headline-md text-jk-blue font-bold">100%</span>
<span class="material-symbols-outlined text-jk-green text-[18px]">verified</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-3 text-right">48 / 48 Selesai</span>
</div>
</div>
<!-- Interactive Search & Action Toolbar -->
<div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="relative w-full sm:w-80">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full h-11 pl-10 pr-4 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all placeholder:text-outline" id="studentSearch" oninput="filterStudents()" placeholder="Cari nama atau email siswa..." type="text"/>
</div>
<div class="flex items-center gap-3 w-full sm:w-auto justify-end">
<button class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-all" id="mark-all-btn" onclick="markAllPresent()">
<span class="material-symbols-outlined text-[18px] text-jk-blue">bolt</span>
        Tandai Semua Hadir
      </button>
<button class="flex items-center gap-2 px-3 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
<span class="hidden md:inline">Filter</span>
</button>
</div>
</div>
<!-- Main Attendance Table Container -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden mb-12">
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm tracking-wider uppercase">
<th class="py-4 px-4 w-12 text-center">No</th>
<th class="py-4 px-6 min-w-[240px]">Nama Peserta</th>
<th class="py-4 px-6 min-w-[200px]">Email Siswa</th>
<th class="py-4 px-6 min-w-[320px]">Status Kehadiran</th>
<th class="py-4 px-6 min-w-[260px]">Catatan / Alasan</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md divide-y-0" id="student-table-body">
<!-- Row 1: Aditiya Pratama -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="aditiya.pratama@siswa.kitajago.id" data-name="Aditiya Pratama">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">01</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-headline-sm text-headline-sm text-primary font-bold">
                  AP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Aditiya Pratama</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-041</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">aditiya.pratama@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="1">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<div class="flex items-center gap-2">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="Tambahkan catatan..." type="text" value="Aktif bertanya di sesi tanya jawab"/>
</div>
</td>
</tr>
<!-- Row 2: Sarah Nurhaliza -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="sarah.nurhaliza@siswa.kitajago.id" data-name="Sarah Nurhaliza">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">02</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-headline-sm text-headline-sm text-on-secondary-container font-bold">
                  SN
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Sarah Nurhaliza</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-042</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">sarah.nurhaliza@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="2">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
<!-- Row 3: Rizky Aditya -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="rizky.aditya@siswa.kitajago.id" data-name="Rizky Aditya">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">03</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed flex items-center justify-center font-headline-sm text-headline-sm text-on-tertiary-fixed font-bold">
                  RA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Rizky Aditya</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-043</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">rizky.aditya@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="3">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-tertiary-fixed text-on-tertiary-fixed transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="Tambahkan catatan..." type="text" value="Mengikuti olimpiade sains sekolah"/>
</td>
</tr>
<!-- Row 4: Bima Arya Sena -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="bima.arya@siswa.kitajago.id" data-name="Bima Arya Sena">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">04</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-headline-sm text-headline-sm text-jk-navy font-bold">
                  BA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Bima Arya Sena</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-044</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">bima.arya@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="4">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
<!-- Row 5: Clarissa Putri -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="clarissa.putri@siswa.kitajago.id" data-name="Clarissa Putri">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">05</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-headline-sm text-headline-sm text-primary font-bold">
                  CP
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Clarissa Putri</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-045</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">clarissa.putri@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="5">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-primary-fixed text-primary transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="Tambahkan catatan..." type="text" value="Surat dokter terlampir di grup wali murid"/>
</td>
</tr>
<!-- Row 6: Dimas Wahyu -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="dimas.wahyu@siswa.kitajago.id" data-name="Dimas Wahyu">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">06</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-headline-sm text-headline-sm text-on-secondary-container font-bold">
                  DW
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Dimas Wahyu</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-046</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">dimas.wahyu@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="6">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
<!-- Row 7: Farah Amalia -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="farah.amalia@siswa.kitajago.id" data-name="Farah Amalia">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">07</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-headline-sm text-headline-sm text-primary font-bold">
                  FA
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Farah Amalia</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-047</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">farah.amalia@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="7">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
<!-- Row 8: Kevin Sanjaya -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="kevin.sanjaya@siswa.kitajago.id" data-name="Kevin Sanjaya">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">08</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-error-container flex items-center justify-center font-headline-sm text-headline-sm text-on-error-container font-bold">
                  KS
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Kevin Sanjaya</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-048</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">kevin.sanjaya@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="8">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-error text-on-error transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="Tambahkan catatan..." type="text" value="Belum ada konfirmasi dari wali murid"/>
</td>
</tr>
<!-- Row 9: Nabila Syahrani -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="nabila.syahrani@siswa.kitajago.id" data-name="Nabila Syahrani">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">09</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-headline-sm text-headline-sm text-on-secondary-container font-bold">
                  NS
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Nabila Syahrani</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-049</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">nabila.syahrani@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="9">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
<!-- Row 10: Farhan Zulkarnaen -->
<tr class="hover:bg-surface-container-low/60 transition-colors student-row" data-email="farhan.zul@siswa.kitajago.id" data-name="Farhan Zulkarnaen">
<td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">10</td>
<td class="py-4 px-6">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-headline-sm text-headline-sm text-on-secondary-container font-bold">
                  FZ
                </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Farhan Zulkarnaen</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">STU-2025-050</span>
</div>
</div>
</td>
<td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">farhan.zul@siswa.kitajago.id</td>
<td class="py-4 px-6">
<div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1 status-group" data-student-id="10">
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all" onclick="setStatus(this, 'hadir')" type="button">Hadir</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'izin')" type="button">Izin</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'sakit')" type="button">Sakit</button>
<button class="status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all" onclick="setStatus(this, 'alpa')" type="button">Alpa</button>
</div>
</td>
<td class="py-4 px-6">
<input class="note-input bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px]" placeholder="+ Tambah Catatan" type="text" value=""/>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer / Pagination Note -->
<div class="p-4 bg-surface-container-low flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant">
<span>Menampilkan 10 dari 48 siswa terdaftar (halaman 1 dari 5)</span>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center opacity-50 cursor-not-allowed">
<span class="material-symbols-outlined text-[16px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-jk-blue text-jk-white flex items-center justify-center font-bold">1</button>
<button class="w-8 h-8 rounded-lg bg-surface-container hover:bg-surface-container-high flex items-center justify-center">2</button>
<button class="w-8 h-8 rounded-lg bg-surface-container hover:bg-surface-container-high flex items-center justify-center">3</button>
<button class="w-8 h-8 rounded-lg bg-surface-container hover:bg-surface-container-high flex items-center justify-center">
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Sticky Bottom Action Bar -->
<div class="fixed bottom-6 left-72 right-0 px-8 z-30 pointer-events-none">
<div class="max-w-[1160px] mx-auto bg-surface-container-lowest/95 backdrop-blur-md rounded-2xl p-4 shadow-[0_12px_32px_rgba(3,53,154,0.12)] flex flex-col sm:flex-row items-center justify-between gap-4 pointer-events-auto">
<div class="flex items-center gap-4">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim animate-pulse"></span>
<span class="font-label-md text-label-md font-semibold text-on-surface">Ada 3 perubahan belum disimpan</span>
</div>
<div class="hidden lg:flex items-center gap-3 pl-4 border-l border-surface-variant font-label-sm text-label-sm text-on-surface-variant">
<span>Hadir: <strong class="text-on-surface">42</strong></span>
<span>•</span>
<span>Izin: <strong class="text-on-surface">3</strong></span>
<span>•</span>
<span>Sakit: <strong class="text-on-surface">2</strong></span>
<span>•</span>
<span>Alpa: <strong class="text-on-surface">1</strong></span>
<span class="text-xs text-on-surface-variant">(Total 48 Siswa)</span>
</div>
</div>
<div class="flex items-center gap-3 w-full sm:w-auto justify-end">
<a class="px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-medium transition-all text-center" href="#">
          Batal &amp; Kembali
        </a>
<button class="flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-[15px] font-bold shadow-sm hover:shadow transition-all" id="save-attendance-btn" onclick="saveAttendance()">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
          Simpan Absensi
        </button>
</div>
</div>
</div>
<!-- Success Toast Notification (Hidden by default, triggered on save) -->
<div class="fixed top-24 right-8 z-50 transition-all duration-300 transform translate-y-[-20px] opacity-0 pointer-events-none max-w-md" id="success-toast">
<div class="bg-surface-container-lowest p-4 rounded-2xl shadow-[0_16px_40px_rgba(27,70,109,0.16)] flex items-start gap-3.5">
<div class="w-9 h-9 rounded-xl bg-jk-lime-20 flex items-center justify-center text-on-secondary-container shrink-0">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col min-w-0 pr-2">
<span class="font-headline-sm text-[15px] text-on-surface font-bold">Presensi Sesi 4 Berhasil Disimpan!</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
          Rekap kehadiran 48 siswa telah diperbarui &amp; otomatis tersinkronisasi ke laporan wali murid dan koordinator batch.
        </p>
</div>
<button class="text-on-surface-variant hover:text-on-surface transition-colors p-1" onclick="hideToast()">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
</div>
<script>
  let currentMode = 'active';

  function setMode(mode) {
    currentMode = mode;
    const btnActive = document.getElementById('btn-mode-active');
    const btnLocked = document.getElementById('btn-mode-locked');
    const editableBanner = document.getElementById('editable-banner');
    const lockedBanner = document.getElementById('locked-banner');
    const markAllBtn = document.getElementById('mark-all-btn');
    const saveBtn = document.getElementById('save-attendance-btn');
    const statusButtons = document.querySelectorAll('.status-btn');
    const noteInputs = document.querySelectorAll('.note-input');

    if (mode === 'locked') {
      btnLocked.className = "flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-jk-white text-jk-blue shadow-sm transition-all";
      btnActive.className = "flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all";
      
      editableBanner.classList.add('hidden');
      lockedBanner.classList.remove('hidden');

      markAllBtn.disabled = true;
      markAllBtn.classList.add('opacity-40', 'cursor-not-allowed');

      saveBtn.disabled = true;
      saveBtn.classList.add('opacity-50', 'cursor-not-allowed');

      statusButtons.forEach(btn => {
        btn.disabled = true;
        btn.classList.add('cursor-not-allowed', 'opacity-75');
      });

      noteInputs.forEach(input => {
        input.disabled = true;
        input.classList.add('cursor-not-allowed', 'opacity-60', 'bg-transparent');
      });

    } else {
      btnActive.className = "flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold bg-jk-white text-jk-blue shadow-sm transition-all";
      btnLocked.className = "flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all";

      editableBanner.classList.remove('hidden');
      lockedBanner.classList.add('hidden');

      markAllBtn.disabled = false;
      markAllBtn.classList.remove('opacity-40', 'cursor-not-allowed');

      saveBtn.disabled = false;
      saveBtn.classList.remove('opacity-50', 'cursor-not-allowed');

      statusButtons.forEach(btn => {
        btn.disabled = false;
        btn.classList.remove('cursor-not-allowed', 'opacity-75');
      });

      noteInputs.forEach(input => {
        input.disabled = false;
        input.classList.remove('cursor-not-allowed', 'opacity-60', 'bg-transparent');
      });
    }
  }

  function setStatus(button, type) {
    if (currentMode === 'locked') return;

    const parentGroup = button.closest('.status-group');
    const buttons = parentGroup.querySelectorAll('.status-btn');

    buttons.forEach(btn => {
      btn.className = "status-btn px-3 py-1.5 rounded-lg text-xs font-medium text-on-surface-variant hover:text-on-surface transition-all";
    });

    if (type === 'hadir') {
      button.className = "status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-secondary-container text-on-secondary-container transition-all";
    } else if (type === 'izin') {
      button.className = "status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-tertiary-fixed text-on-tertiary-fixed transition-all";
    } else if (type === 'sakit') {
      button.className = "status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-primary-fixed text-primary transition-all";
    } else if (type === 'alpa') {
      button.className = "status-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-error text-on-error transition-all";
    }
  }

  function markAllPresent() {
    if (currentMode === 'locked') return;
    const groups = document.querySelectorAll('.status-group');
    groups.forEach(group => {
      const hadirBtn = group.querySelector('button:first-child');
      if (hadirBtn) {
        setStatus(hadirBtn, 'hadir');
      }
    });
  }

  function filterStudents() {
    const query = document.getElementById('studentSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.student-row');

    rows.forEach(row => {
      const name = row.getAttribute('data-name').toLowerCase();
      const email = row.getAttribute('data-email').toLowerCase();
      if (name.includes(query) || email.includes(query)) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  function saveAttendance() {
    if (currentMode === 'locked') return;
    const toast = document.getElementById('success-toast');
    toast.classList.remove('opacity-0', 'translate-y-[-20px]', 'pointer-events-none');
    toast.classList.add('opacity-100', 'translate-y-0');

    setTimeout(() => {
      hideToast();
    }, 4500);
  }

  function hideToast() {
    const toast = document.getElementById('success-toast');
    toast.classList.add('opacity-0', 'translate-y-[-20px]', 'pointer-events-none');
    toast.classList.remove('opacity-100', 'translate-y-0');
  }
</script>
</div>
