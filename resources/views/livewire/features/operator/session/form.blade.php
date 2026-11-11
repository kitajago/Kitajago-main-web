<div>
<div class="flex flex-col w-full relative">
<!-- ============================================================== -->
<!-- BASE LAYER: "Sesi & Jadwal" Management Page (Dimmed under modal) -->
<!-- ============================================================== -->
<div class="w-full flex flex-col gap-6 select-none opacity-45 pointer-events-none filter blur-[1px]">
<!-- Header Controls & Metrics -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
<div>
<h1 class="font-headline-lg text-primary text-headline-lg tracking-tight">Manajemen Sesi &amp; Jadwal</h1>
<p class="font-body-md text-on-surface-variant text-body-md mt-1">Kelola kurikulum harian, link konferensi live, dan monitor ketersediaan instruktur.</p>
</div>
<div class="flex items-center gap-3">
<button class="h-12 px-5 rounded-xl bg-surface-container-lowest shadow-sm flex items-center gap-2.5 font-label-md text-jk-navy">
<span class="material-symbols-outlined text-[20px]">calendar_month</span>
<span>Tampilan Kalender</span>
</button>
<button class="h-12 px-6 rounded-xl bg-secondary-container text-primary font-headline-sm text-label-lg shadow-sm flex items-center gap-2 font-bold">
<span class="material-symbols-outlined text-[22px]">add_circle</span>
<span>Tambah Sesi</span>
</button>
</div>
</div>
<!-- Quick Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="p-5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<span class="font-label-sm text-on-surface-variant uppercase tracking-wider">Total Sesi Pekan Ini</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg text-jk-blue">38</span>
<span class="px-2.5 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-xs font-semibold">+6 dari pekan lalu</span>
</div>
</div>
<div class="p-5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<span class="font-label-sm text-on-surface-variant uppercase tracking-wider">Sesi Berlangsung / Siap</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg text-secondary">4</span>
<span class="px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-xs font-semibold">Live Room Aktif</span>
</div>
</div>
<div class="p-5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<span class="font-label-sm text-on-surface-variant uppercase tracking-wider">Potensi Bentrok Jadwal</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg text-error">1</span>
<span class="px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-xs font-bold">Perlu Resolusi</span>
</div>
</div>
<div class="p-5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<span class="font-label-sm text-on-surface-variant uppercase tracking-wider">Tingkat Kehadiran Guru</span>
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg text-jk-navy">98.4%</span>
<span class="px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-xs font-semibold">32 Instruktur</span>
</div>
</div>
</div>
<!-- Filter Bar Mock -->
<div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-center justify-between gap-4">
<div class="flex items-center gap-3">
<div class="h-10 px-4 rounded-xl bg-surface-container-low font-label-md text-on-surface flex items-center gap-2">
<span>Semua Batch</span>
<span class="material-symbols-outlined text-[18px]">keyboard_arrow_down</span>
</div>
<div class="h-10 px-4 rounded-xl bg-surface-container-low font-label-md text-on-surface flex items-center gap-2">
<span>Semua Pengampu</span>
<span class="material-symbols-outlined text-[18px]">keyboard_arrow_down</span>
</div>
<div class="h-10 px-4 rounded-xl bg-surface-container-low font-label-md text-on-surface flex items-center gap-2">
<span>Status Zoom: Semua</span>
<span class="material-symbols-outlined text-[18px]">keyboard_arrow_down</span>
</div>
</div>
<span class="font-label-sm text-on-surface-variant">Menampilkan 1-12 dari 48 sesi</span>
</div>
<!-- Sessions Data Table Mock -->
<div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
<table class="w-full text-left font-body-sm text-on-surface">
<thead class="bg-surface-container-low font-label-md text-jk-navy text-xs uppercase tracking-wider">
<tr>
<th class="py-4 px-6">Batch &amp; Program</th>
<th class="py-4 px-6">Pertemuan</th>
<th class="py-4 px-6">Jadwal &amp; Jam</th>
<th class="py-4 px-6">Guru Pengampu</th>
<th class="py-4 px-6">Status Link</th>
<th class="py-4 px-6 text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-high font-body-md text-sm">
<tr class="hover:bg-surface-container-low/50">
<td class="py-4 px-6">
<div class="font-headline-sm text-title-md text-jk-blue font-bold">Web Development Dasar</div>
<div class="text-xs text-on-surface-variant">Batch 3 • Reguler Sore</div>
</td>
<td class="py-4 px-6">
<span class="font-semibold text-jk-navy">Sesi 5</span>
<p class="text-xs text-on-surface-variant">Responsive Layouts &amp; Flexbox</p>
</td>
<td class="py-4 px-6">
<div class="font-medium">Rabu, 26 Feb 2025</div>
<div class="text-xs text-on-surface-variant">16:00 - 17:30 WIB</div>
</td>
<td class="py-4 px-6">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary text-on-primary text-xs flex items-center justify-center font-bold">BS</div>
<span class="font-medium text-jk-navy">Budi Santoso, M.Kom</span>
</div>
</td>
<td class="py-4 px-6">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-xs font-semibold">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terkoneksi
              </span>
</td>
<td class="py-4 px-6 text-right">
<button class="p-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-surface-container-low/50">
<td class="py-4 px-6">
<div class="font-headline-sm text-title-md text-jk-blue font-bold">Robotik &amp; IoT Starter</div>
<div class="text-xs text-on-surface-variant">Batch 2 • Intensif Akhir Pekan</div>
</td>
<td class="py-4 px-6">
<span class="font-semibold text-jk-navy">Sesi 3</span>
<p class="text-xs text-on-surface-variant">Sensor Jarak &amp; Microcontroller Wiring</p>
</td>
<td class="py-4 px-6">
<div class="font-medium">Sabtu, 01 Mar 2025</div>
<div class="text-xs text-on-surface-variant">09:00 - 11:30 WIB</div>
</td>
<td class="py-4 px-6">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-tertiary text-on-tertiary text-xs flex items-center justify-center font-bold">NW</div>
<span class="font-medium text-jk-navy">Nadia Wulandari, S.T.</span>
</div>
</td>
<td class="py-4 px-6">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-xs font-semibold">
<span class="w-2 h-2 rounded-full bg-jk-green"></span>
                Terkoneksi
              </span>
</td>
<td class="py-4 px-6 text-right">
<button class="p-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-jk-navy">
<span class="material-symbols-outlined text-[18px]">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- ============================================================== -->
<!-- MODAL OVERLAY BACKDROP                                         -->
<!-- ============================================================== -->
<div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-40 transition-opacity duration-300" id="drawer-backdrop"></div>
<!-- ============================================================== -->
<!-- SLIDE-OVER DRAWER MODAL ("Tambah / Edit Sesi")                 -->
<!-- ============================================================== -->
<aside class="fixed top-0 right-0 h-screen w-full max-w-[560px] bg-surface-container-lowest shadow-[0_20px_50px_rgba(3,53,154,0.18)] z-50 flex flex-col justify-between overflow-hidden animate-in slide-in-from-right duration-300" id="drawer-container">
<!-- DRAWER HEADER -->
<div class="px-8 pt-7 pb-5 bg-surface-container-lowest shrink-0">
<div class="flex items-start justify-between gap-4">
<div class="flex flex-col gap-1.5">
<div class="flex items-center gap-2.5">
<span class="px-3 py-1 rounded-full bg-primary text-on-primary font-label-sm text-xs font-bold tracking-wide uppercase">
              Mode Tambah Sesi
            </span>
<span class="font-label-sm text-on-surface-variant text-xs flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span>
              Auto-Sync Aktif
            </span>
</div>
<h2 class="font-headline-md text-headline-md text-primary tracking-tight">Tambah Sesi Pembelajaran</h2>
<p class="font-body-sm text-on-surface-variant text-body-sm leading-relaxed">
            Lengkapi parameter jadwal, instruktur, dan tautan Zoom untuk sesi kelas baru.
          </p>
</div>
<!-- Close Drawer Button with Esc shortcut -->
<button class="group flex items-center gap-1.5 p-2 rounded-xl bg-surface-container-low hover:bg-surface-container-high transition-colors text-on-surface-variant hover:text-on-surface" id="btn-close-drawer" title="Tutup modal (Esc)">
<span class="font-label-sm text-[11px] font-mono opacity-60 group-hover:opacity-100 hidden sm:inline">ESC</span>
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Quick Session Context Summary Pill -->
<div class="mt-4 p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-surface-container-lowest shadow-sm flex items-center justify-center text-jk-blue font-bold">
<span class="material-symbols-outlined text-[18px]">terminal</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-semibold text-xs leading-tight">Web Dev Dasar — B3</span>
<span class="font-label-sm text-on-surface-variant text-[11px]">Pertemuan ke-6 dari target 8 sesi</span>
</div>
</div>
<span class="font-label-sm text-xs text-jk-blue font-semibold px-2.5 py-1 rounded-md bg-surface-container-lowest">Shift Sore</span>
</div>
</div>
<!-- DRAWER SCROLLABLE FORM BODY -->
<div class="flex-1 overflow-y-auto px-8 py-5 flex flex-col gap-6">
<!-- Field 1: Batch Dropdown -->
<div class="flex flex-col gap-2">
<div class="flex items-center justify-between">
<label class="font-label-md text-jk-navy font-semibold text-label-md flex items-center gap-1.5" for="input-batch">
            Batch Pelatihan
            <span class="text-error font-bold">*</span>
</label>
<span class="font-label-sm text-xs text-on-surface-variant">5/8 sesi telah terdaftar</span>
</div>
<div class="relative">
<select class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm appearance-none cursor-pointer" id="input-batch">
<option selected="" value="b3-webdev">Web Development Dasar — Batch 3 (Reguler Sore)</option>
<option value="b1-math">Matematika &amp; Numerasi — Batch 1 (Akhir Pekan)</option>
<option value="b2-iot">Robotik &amp; IoT Starter — Batch 2 (Kelas Akselerasi)</option>
</select>
<span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
<p class="font-body-sm text-on-surface-variant text-xs flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-jk-blue">info</span>
          Instruktur dan konfigurasi kurikulum akan otomatis disinkronkan.
        </p>
</div>
<!-- Field 2: Guru Pengampu (Read-only Card) -->
<div class="flex flex-col gap-2">
<label class="font-label-md text-jk-navy font-semibold text-label-md flex items-center justify-between">
<span>Guru Pengampu (Mentor Utama)</span>
<span class="font-label-sm text-xs text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">lock</span>
            Terkunci otomatis
          </span>
</label>
<div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="relative">
<img class="w-11 h-11 rounded-xl object-cover shadow-sm" data-alt="Warm friendly Indonesian male computer science instructor in his late 20s smiling wearing professional navy polo shirt with Kitajago branding in modern clean digital studio setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQFpfyj8hkueOsTmCnPGZ_0WfmGPIza435pJJ3coSoPnli3srQxqowKHRsHaPHiIO2mUqNV_pHoc2_6CkZslYM6mujz7rbIIVOeX58ttywdbNymGZKIgGFwrHUGBdwWFBPaOyEXIhPHTT_MC2P-2lglmMsppopiXWe5nf1rk_GYkZIzJ_GOT2qeAwv5e5DWdjwqJvbEpjkPjiMnhUjbC_ZJ31pxKUon38BzlXaOxM"/>
<div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-secondary-container flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-on-secondary-container text-[11px] font-bold">verified</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-label-md text-jk-navy font-bold leading-tight">Budi Santoso, M.Kom</span>
<span class="font-label-sm text-on-surface-variant text-xs">Lead Mentor • Full-Stack Web Curriculum</span>
</div>
</div>
<span class="px-2.5 py-1 rounded-lg bg-surface-container-highest text-on-surface-variant font-label-sm text-[11px] font-medium">
            Penugasan Tetap
          </span>
</div>
<p class="font-body-sm text-on-surface-variant text-xs">
          Diambil otomatis dari penugasan kurikulum Batch 3. Perubahan guru pengampu hanya dapat dilakukan via Menu Penugasan.
        </p>
</div>
<!-- Field 3: Nomor Pertemuan & Judul Sesi -->
<div class="grid grid-cols-12 gap-3.5">
<div class="col-span-4 flex flex-col gap-2">
<label class="font-label-md text-jk-navy font-semibold text-label-md" for="input-pertemuan">
            Pertemuan Ke-
          </label>
<div class="relative">
<select class="w-full h-12 pl-3.5 pr-8 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm appearance-none" id="input-pertemuan">
<option value="1">Sesi 1</option>
<option value="2">Sesi 2</option>
<option value="3">Sesi 3</option>
<option value="4">Sesi 4</option>
<option value="5">Sesi 5</option>
<option selected="" value="6">Sesi 6</option>
<option value="7">Sesi 7</option>
<option value="8">Sesi 8</option>
</select>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">unfold_more</span>
</div>
</div>
<div class="col-span-8 flex flex-col gap-2">
<label class="font-label-md text-jk-navy font-semibold text-label-md" for="input-judul">
            Judul &amp; Topik Materi Sesi <span class="text-error font-bold">*</span>
</label>
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm" id="input-judul" placeholder="Contoh: Pengenalan Sintaks Tailwind &amp; Komponen" type="text" value="Mini Project: Interactive Quiz App &amp; Deployment"/>
</div>
</div>
<!-- Field 4: Jadwal & Waktu Pelaksanaan -->
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between">
<label class="font-label-md text-jk-navy font-semibold text-label-md flex items-center gap-1.5">
            Jadwal &amp; Jam Pelaksanaan
            <span class="text-error font-bold">*</span>
</label>
<span class="px-2.5 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-xs font-bold">
            Durasi: 90 Menit
          </span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
<!-- Tanggal -->
<div class="sm:col-span-1 flex flex-col gap-1.5">
<span class="font-label-sm text-xs text-on-surface-variant font-medium">Tanggal</span>
<div class="relative">
<input class="w-full h-12 pl-10 pr-3 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm" type="text" value="27 Feb 2025"/>
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-jk-blue text-[18px]">calendar_today</span>
</div>
</div>
<!-- Jam Mulai -->
<div class="flex flex-col gap-1.5">
<span class="font-label-sm text-xs text-on-surface-variant font-medium">Jam Mulai (WIB)</span>
<div class="relative">
<input class="w-full h-12 px-3 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm font-semibold" id="input-time-start" type="time" value="16:00"/>
</div>
</div>
<!-- Jam Selesai -->
<div class="flex flex-col gap-1.5">
<span class="font-label-sm text-xs text-on-surface-variant font-medium">Jam Selesai (WIB)</span>
<div class="relative">
<input class="w-full h-12 px-3 rounded-xl bg-surface-container-lowest font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm font-semibold" id="input-time-end" type="time" value="17:30"/>
</div>
</div>
</div>
</div>
<!-- Field 5: SCHEDULE CONFLICT VALIDATION WARNING (Prominent Yellow/Amber Box) -->
<div class="p-4 rounded-2xl bg-amber-50 shadow-sm flex flex-col gap-3">
<div class="flex items-start gap-3">
<div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-amber-700">
<span class="material-symbols-outlined text-[22px]">warning</span>
</div>
<div class="flex flex-col gap-1 flex-1">
<div class="flex items-center justify-between">
<span class="font-headline-sm text-title-md text-amber-900 text-sm font-bold tracking-tight">
                Peringatan Bentrok Jadwal Terdeteksi!
              </span>
<span class="px-2 py-0.5 rounded bg-amber-200 text-amber-900 font-label-sm text-[10px] font-bold uppercase">
                Overlap 60 Menit
              </span>
</div>
<p class="font-body-sm text-amber-800 text-xs leading-relaxed">
              Guru <strong class="font-bold">Budi Santoso, M.Kom</strong> telah memiliki sesi aktif <em class="not-italic font-semibold">“Konsultasi Proyek Portofolio (Batch 2)”</em> pada <strong class="font-bold">Kamis, 27 Feb pukul 15:30 – 17:00 WIB</strong>.
            </p>
</div>
</div>
<div class="pl-12 flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-amber-200/60">
<span class="font-body-sm text-amber-800 text-xs">
            Disarankan memilih slot malam atau hari lain.
          </span>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-200 hover:bg-amber-300 text-amber-950 font-label-md text-xs font-bold transition-all shadow-sm" id="btn-quick-resolve" type="button">
<span class="material-symbols-outlined text-[15px]">auto_fix_high</span>
            Gunakan rekomendasi: 19:30 – 21:00 WIB
          </button>
</div>
</div>
<!-- Field 6: Informasi Link & Kredensial Zoom -->
<div class="flex flex-col gap-4 p-5 rounded-2xl bg-surface-container-low">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-jk-blue text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">videocam</span>
</div>
<span class="font-headline-sm text-title-md text-jk-navy font-bold text-sm">Konfigurasi Zoom Webinar</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-xs font-bold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
            Link Valid &amp; Terverifikasi
          </span>
</div>
<!-- Zoom URL Field -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-xs text-on-surface-variant font-medium" for="input-zoom-url">
            Tautan Zoom Meeting / Webinar URL
          </label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px]">link</span>
<input class="w-full h-12 pl-10 pr-24 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono" id="input-zoom-url" type="text" value="https://us06web.zoom.us/j/88219204410?pwd=Tkp4TlhvRjB3UkZaS3JadEl6UT09"/>
<button class="absolute right-2 px-2.5 py-1 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-jk-navy font-label-sm text-xs font-semibold transition-colors flex items-center gap-1" id="btn-paste-zoom" type="button">
<span class="material-symbols-outlined text-[14px]">content_paste</span>
              Tempel
            </button>
</div>
</div>
<!-- Zoom ID & Passcode Dual Input -->
<div class="grid grid-cols-2 gap-3">
<div class="flex flex-col gap-1.5">
<span class="font-label-sm text-xs text-on-surface-variant font-medium">Meeting ID</span>
<div class="relative flex items-center">
<input class="w-full h-11 px-3.5 pr-9 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono font-bold" id="input-zoom-id" type="text" value="882 1920 4410"/>
<button class="absolute right-2 text-on-surface-variant hover:text-jk-blue transition-colors" title="Salin Meeting ID" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
</button>
</div>
</div>
<div class="flex flex-col gap-1.5">
<span class="font-label-sm text-xs text-on-surface-variant font-medium">Passcode / Sandi</span>
<div class="relative flex items-center">
<input class="w-full h-11 px-3.5 pr-9 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono font-bold tracking-wider" id="input-zoom-pass" type="text" value="jago2025"/>
<button class="absolute right-2 text-on-surface-variant hover:text-jk-blue transition-colors" id="btn-toggle-pass" title="Tampilkan/Sembunyikan" type="button">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</div>
</div>
</div>
<!-- Co-host & Waiting Room Toggles -->
<div class="pt-2 flex items-center justify-between text-xs font-label-sm text-jk-navy">
<label class="flex items-center gap-2 cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-jk-blue focus:ring-jk-blue cursor-pointer" type="checkbox"/>
<span>Otomatis aktifkan Waiting Room</span>
</label>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-jk-blue focus:ring-jk-blue cursor-pointer" type="checkbox"/>
<span>Rekam Cloud otomatis</span>
</label>
</div>
</div>
<!-- Field 7: Catatan Internal Operator -->
<div class="flex flex-col gap-2 pb-4">
<label class="font-label-md text-jk-navy font-semibold text-label-md flex items-center justify-between" for="input-internal-notes">
<span>Catatan Khusus Koordinasi Operator</span>
<span class="font-label-sm text-xs text-on-surface-variant font-normal">Hanya terlihat oleh tim Kitajago</span>
</label>
<textarea class="w-full p-4 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm resize-none text-xs leading-relaxed" id="input-internal-notes" placeholder="Tulis catatan briefing teknis, materi khusus pendukung, atau instruksi co-host..." rows="3">Mohon standby 15 menit sebelum mulai untuk uji coba screen sharing, mic demo code, serta pengecekan repositori starter code di Github peserta.</textarea>
<div class="flex items-center justify-between text-[11px] font-label-sm text-on-surface-variant">
<span>Tersinkronisasi ke Dashboard Instruktur &amp; Log Notifikasi</span>
<span>142 / 300 karakter</span>
</div>
</div>
</div>
<!-- DRAWER FOOTER (Sticky at bottom) -->
<div class="px-8 py-5 bg-surface-container-lowest shadow-[0_-4px_20px_rgba(0,0,0,0.04)] shrink-0 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px] text-jk-blue">shield_lock</span>
<span class="font-label-sm text-xs">Semua perubahan tercatat di log audit operasional</span>
</div>
<div class="flex items-center gap-3 w-full sm:w-auto justify-end">
<button class="h-12 px-6 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-lg font-semibold transition-all" id="btn-cancel-drawer" type="button">
          Batal
        </button>
<button class="h-12 px-7 rounded-xl bg-secondary-container hover:bg-secondary-fixed text-primary font-headline-sm font-bold tracking-tight text-label-lg shadow-md hover:shadow-lg transition-all flex items-center gap-2 group" id="btn-save-session" type="button">
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:scale-110">bookmark_add</span>
<span>Simpan Sesi</span>
</button>
</div>
</div>
</aside>
<!-- Interactive behavior for the slide-over drawer -->
<script>
    (function() {
      const backdrop = document.getElementById('drawer-backdrop');
      const drawer = document.getElementById('drawer-container');
      const btnClose = document.getElementById('btn-close-drawer');
      const btnCancel = document.getElementById('btn-cancel-drawer');
      const btnSave = document.getElementById('btn-save-session');
      const btnQuickResolve = document.getElementById('btn-quick-resolve');
      const timeStart = document.getElementById('input-time-start');
      const timeEnd = document.getElementById('input-time-end');
      const togglePass = document.getElementById('btn-toggle-pass');
      const inputPass = document.getElementById('input-zoom-pass');
      const pasteBtn = document.getElementById('btn-paste-zoom');
      const zoomUrlInput = document.getElementById('input-zoom-url');

      function closeDrawer() {
        drawer.classList.add('translate-x-full');
        backdrop.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => {
          drawer.style.display = 'none';
          backdrop.style.display = 'none';
        }, 300);
      }

      if (btnClose) btnClose.addEventListener('click', closeDrawer);
      if (btnCancel) btnCancel.addEventListener('click', closeDrawer);
      if (backdrop) backdrop.addEventListener('click', closeDrawer);

      // Keyboard Esc to close
      window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          closeDrawer();
        }
      });

      // Quick resolve conflict warning handler
      if (btnQuickResolve && timeStart && timeEnd) {
        btnQuickResolve.addEventListener('click', function() {
          timeStart.value = '19:30';
          timeEnd.value = '21:00';
          btnQuickResolve.innerHTML = '<span class="material-symbols-outlined text-[15px]">check</span> Jadwal Terpasang (19:30)';
          btnQuickResolve.classList.remove('bg-amber-200', 'text-amber-950');
          btnQuickResolve.classList.add('bg-jk-green', 'text-white');
        });
      }

      // Password toggle visibility
      if (togglePass && inputPass) {
        togglePass.addEventListener('click', function() {
          if (inputPass.type === 'password') {
            inputPass.type = 'text';
            togglePass.innerHTML = '<span class="material-symbols-outlined text-[16px]">visibility_off</span>';
          } else {
            inputPass.type = 'password';
            togglePass.innerHTML = '<span class="material-symbols-outlined text-[16px]">visibility</span>';
          }
        });
      }

      // Quick Paste Zoom Link
      if (pasteBtn && zoomUrlInput) {
        pasteBtn.addEventListener('click', async function() {
          try {
            const text = await navigator.clipboard.readText();
            if (text) {
              zoomUrlInput.value = text;
            }
          } catch (err) {
            // fallback visual feedback
            zoomUrlInput.focus();
            zoomUrlInput.select();
          }
        });
      }

      // Save confirmation feedback
      if (btnSave) {
        btnSave.addEventListener('click', function() {
          const prevHtml = btnSave.innerHTML;
          btnSave.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">refresh</span><span>Menyimpan...</span>';
          btnSave.disabled = true;
          setTimeout(() => {
            btnSave.innerHTML = '<span class="material-symbols-outlined text-[20px]">check</span><span>Tersimpan!</span>';
            setTimeout(() => {
              closeDrawer();
            }, 600);
          }, 800);
        });
      }
    })();
  </script>
</div>
</div>
