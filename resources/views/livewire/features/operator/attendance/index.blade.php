<div>
<div class="flex flex-col w-full">
<!-- Interactive View Script -->
<script>
    function filterStudents() {
      const q = document.getElementById('student-search').value.toLowerCase();
      const rows = document.querySelectorAll('.student-row');
      rows.forEach(r => {
        const text = r.getAttribute('data-search') || '';
        if (text.toLowerCase().includes(q)) {
          r.style.display = '';
        } else {
          r.style.display = 'none';
        }
      });
    }

    function sendWhatsappReminder() {
      const toast = document.getElementById('operator-toast');
      toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
      toast.classList.add('opacity-100', 'translate-y-0');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
        toast.classList.remove('opacity-100', 'translate-y-0');
      }, 4000);
    }
  </script>
<!-- Notification Toast -->
<div class="fixed bottom-6 right-6 z-50 transition-all duration-300 transform opacity-0 pointer-events-none translate-y-4 bg-tertiary text-on-tertiary px-space-lg py-space-md rounded-xl shadow-2xl flex items-center gap-space-sm border border-tertiary-fixed-dim/20" id="operator-toast">
<span class="material-symbols-outlined text-secondary-fixed">check_circle</span>
<div>
<div class="font-label-md text-label-md font-bold text-jk-white">Pengingat WhatsApp Terkirim!</div>
<div class="font-body-sm text-body-sm text-tertiary-fixed">Format SLA 1x24 jam berhasil diteruskan ke Guru Budi Santoso, M.Kom (+62 812-9844-3112)</div>
</div>
</div>
<div class="px-space-xl py-space-lg flex flex-col gap-space-lg max-w-[1240px] mx-auto w-full">
<!-- 1. Header & Actions Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div>
<div class="flex items-center gap-space-xs font-label-sm text-label-sm text-outline mb-1">
<span>Beranda</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="font-bold text-primary">Kehadiran</span>
</div>
<h1 class="font-headline-md text-headline-md text-primary tracking-tight">Monitoring Kehadiran Siswa</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
          Pantau rekap absensi peserta per sesi dan kepatuhan pengisian presensi oleh guru pengampu.
        </p>
</div>
<!-- Action Buttons -->
<div class="flex items-center gap-space-sm shrink-0">
<button class="px-space-md h-11 bg-surface-container-lowest hover:bg-surface-container-low text-on-surface font-label-md text-label-md rounded-xl shadow-sm transition-colors flex items-center gap-2" style="border: 1px solid rgba(27, 70, 109, 0.14);" type="button">
<span class="material-symbols-outlined text-jk-navy text-[20px]">table_view</span>
<span>Export Laporan Kehadiran</span>
</button>
<button class="px-space-md h-11 bg-surface-container-lowest hover:bg-secondary-container/20 text-on-surface font-label-md text-label-md rounded-xl shadow-sm transition-colors flex items-center gap-2 group" onclick="sendWhatsappReminder()" style="border: 1px solid rgba(27, 70, 109, 0.14);" type="button">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-container group-hover:scale-125 transition-transform"></span>
<span class="material-symbols-outlined text-secondary text-[20px]">chat</span>
<span>Hubungi Guru Pengampu</span>
</button>
</div>
</div>
<!-- 2. Info Banner (Read-Only Mode & SLA Info) -->
<div class="rounded-xl p-space-md flex flex-col lg:flex-row lg:items-center justify-between gap-space-md" style="background-color: rgba(3, 53, 154, 0.06); border: 1px solid rgba(3, 53, 154, 0.18);">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-jk-blue text-[24px] mt-0.5 shrink-0" style="font-variation-settings: 'FILL' 1;">info</span>
<div>
<div class="font-label-md text-label-md font-bold text-jk-navy">SOP Pengisian Presensi Guru &amp; Pengawasan Operator</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Absensi diisi secara mandiri oleh guru pengampu setelah sesi selesai. Operator bertugas melakukan monitoring berkala dan mengingatkan guru jika terdapat sesi selesai yang belum diabsen (SLA 1x24 jam).
          </p>
</div>
</div>
<div class="shrink-0 flex items-center gap-space-sm">
<span class="px-3 py-1 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm font-bold shadow-sm flex items-center gap-1.5" style="border: 1px solid rgba(3, 53, 154, 0.12);">
<span class="material-symbols-outlined text-[16px] text-primary">visibility</span>
<span>Mode Hanya Baca (Read-Only)</span>
</span>
</div>
</div>
<!-- 3. Batch Selector & Quick Filter Bar -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm" style="border: 1px solid rgba(27, 70, 109, 0.14);">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
<!-- Batch details selector -->
<div class="flex-1">
<div class="flex items-center justify-between mb-2">
<label class="font-label-sm text-label-sm uppercase font-bold tracking-wider text-outline">PILIH BATCH PEMBELAJARAN</label>
<span class="text-label-sm font-label-sm text-jk-navy font-semibold">Tahun Ajaran 2024/2025 Genap</span>
</div>
<div class="flex flex-col sm:flex-row sm:items-center gap-space-sm">
<div class="relative flex-1">
<select class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-lowest text-on-surface font-label-md text-label-md appearance-none focus:outline-none cursor-pointer" style="border: 1px solid rgba(27, 70, 109, 0.22);">
<option selected="">Web Development Dasar — Batch 3 (Reguler Sore)</option>
<option>Robotika &amp; IoT IoT-Core — Batch 1 (Akhir Pekan)</option>
<option>Matematika Logika &amp; Olympiad — Batch 4 (Intensif)</option>
<option>Computational Thinking Junior — Batch 2</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<span class="px-3 py-1.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">code</span> IT &amp; Coding
              </span>
<div class="px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-outline">school</span>
<span>Guru: <strong class="text-on-surface">Budi Santoso, M.Kom</strong></span>
</div>
</div>
</div>
</div>
<!-- Search Participant -->
<div class="w-full lg:w-80">
<label class="font-label-sm text-label-sm uppercase font-bold tracking-wider text-outline block mb-2">CARI PESERTA</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
<input class="w-full h-12 pl-10 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-jk-blue-08" id="student-search" oninput="filterStudents()" placeholder="Cari nama siswa atau NIS..." style="border: 1px solid rgba(27, 70, 109, 0.22);" type="text"/>
</div>
</div>
</div>
</div>
<!-- 4. Summary Metric Cards (4 Columns) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Metric 1: Rata-rata Kehadiran -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between" style="border: 1px solid rgba(27, 70, 109, 0.14);">
<div>
<div class="flex items-center justify-between text-outline mb-2">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Rata-rata Kehadiran</span>
<span class="material-symbols-outlined text-jk-blue text-[20px]">percent</span>
</div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg-mobile text-display-lg-mobile font-extrabold text-jk-blue tracking-tight">89.4%</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">↑ +2.1%</span>
</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Dibandingkan Batch 2 (87.3%)</div>
</div>
<div class="mt-4">
<div class="w-full h-2 rounded-full bg-jk-blue-08 overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 89.4%;"></div>
</div>
</div>
</div>
<!-- Metric 2: Sesi Sudah Diabsen -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between" style="border: 1px solid rgba(27, 70, 109, 0.14);">
<div>
<div class="flex items-center justify-between text-outline mb-2">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Sesi Sudah Diabsen</span>
<span class="material-symbols-outlined text-jk-green text-[20px]">task_alt</span>
</div>
<div class="font-display-lg-mobile text-display-lg-mobile font-extrabold text-primary tracking-tight">4 / 8 <span class="font-title-md text-title-md text-outline font-normal">Sesi</span></div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Sesi 1, 2, 3, 4 terverifikasi lengkap</div>
</div>
<div class="mt-4 flex items-center gap-1.5">
<span class="h-2 flex-1 rounded-full bg-jk-green"></span>
<span class="h-2 flex-1 rounded-full bg-jk-green"></span>
<span class="h-2 flex-1 rounded-full bg-jk-green"></span>
<span class="h-2 flex-1 rounded-full bg-jk-green"></span>
<span class="h-2 flex-1 rounded-full bg-error animate-pulse"></span>
<span class="h-2 flex-1 rounded-full bg-surface-container-high"></span>
<span class="h-2 flex-1 rounded-full bg-surface-container-high"></span>
<span class="h-2 flex-1 rounded-full bg-surface-container-high"></span>
</div>
</div>
<!-- Metric 3: Sesi Selesai Belum Diabsen (Warning) -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden" style="border: 2px solid #ef4444;">
<div class="absolute -right-6 -top-6 w-20 h-20 bg-error-container/40 rounded-full blur-xl pointer-events-none"></div>
<div>
<div class="flex items-center justify-between text-error mb-2">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">warning</span> Belum Diabsen
            </span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">Butuh Follow-up</span>
</div>
<div class="font-display-lg-mobile text-display-lg-mobile font-extrabold text-error tracking-tight">1 Sesi</div>
<div class="font-body-sm text-body-sm text-error font-medium mt-1">
            ⚠️ Sesi 5 telah selesai 18 jam lalu namun guru belum mengisi presensi.
          </div>
</div>
<div class="mt-3 pt-2 flex items-center justify-between border-t border-error/10">
<span class="font-label-sm text-label-sm text-outline">SLA tersisa: <strong>6 Jam</strong></span>
<button class="font-label-sm text-label-sm text-primary font-bold hover:underline" onclick="sendWhatsappReminder()" type="button">Kirim Notif &gt;</button>
</div>
</div>
<!-- Metric 4: Kehadiran Rendah -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between" style="border: 1px solid rgba(27, 70, 109, 0.14);">
<div>
<div class="flex items-center justify-between text-outline mb-2">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Tingkat Kehadiran Rendah (&lt;75%)</span>
<span class="material-symbols-outlined text-outline text-[20px]">person_alert</span>
</div>
<div class="font-display-lg-mobile text-display-lg-mobile font-extrabold text-jk-navy tracking-tight">3 Siswa</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">Perlu perhatian operator &amp; konselor kelas</div>
</div>
<div class="mt-4 flex -space-x-2 overflow-hidden">
<div class="inline-block h-7 w-7 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-label-sm text-[10px] font-bold ring-2 ring-surface-container-lowest">FA</div>
<div class="inline-block h-7 w-7 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-label-sm text-[10px] font-bold ring-2 ring-surface-container-lowest">RH</div>
<div class="inline-block h-7 w-7 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-label-sm text-[10px] font-bold ring-2 ring-surface-container-lowest">DM</div>
<div class="inline-block h-7 px-2 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-label-sm text-[11px] font-semibold ring-2 ring-surface-container-lowest">Rekap Detail</div>
</div>
</div>
</div>
<!-- 5. Active Session Alert Chip / Banner -->
<div class="p-space-md rounded-2xl bg-amber-50 text-amber-900 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md" style="border: 1px solid rgba(217, 119, 6, 0.3);">
<div class="flex items-center gap-space-sm">
<span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">crisis_alert</span>
</span>
<div>
<span class="font-label-md text-label-md font-bold text-amber-950 block">Perhatian Operator — Keterlambatan Presensi Kelas</span>
<span class="font-body-sm text-body-sm text-amber-800">
            Sesi 5 (Responsive Web Layout — Rabu, 26 Feb 2025) berstatus <strong>Selesai</strong>, tetapi absensi belum diverifikasi oleh Guru Budi Santoso.
          </span>
</div>
</div>
<button class="shrink-0 px-space-md py-2.5 bg-jk-blue text-jk-white hover:bg-primary font-label-md text-label-md font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2" onclick="sendWhatsappReminder()" type="button">
<span class="material-symbols-outlined text-[18px]">send</span>
<span>Kirim Pengingat WhatsApp Guru</span>
</button>
</div>
<!-- 6. Main Attendance Matrix Table -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden" style="border: 1px solid rgba(27, 70, 109, 0.14);">
<!-- Toolbar & Legend -->
<div class="p-space-lg flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-surface-container-lowest" style="border-bottom: 1px solid rgba(27, 70, 109, 0.08);">
<div>
<div class="font-title-md text-title-md text-primary font-bold">Matriks Kehadiran Siswa — Batch 3 (Web Development Dasar)</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Data terarsip otomatis, disinkronisasi setiap 10 menit. Tampilan hanya baca.</div>
</div>
<!-- Legend Pill Badges -->
<div class="flex flex-wrap items-center gap-2 text-label-sm font-label-sm">
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#ecfdf5] text-[#047857]" style="border: 1px solid #a7f3d0;">
<span class="w-2 h-2 rounded-full bg-[#10b981]"></span>
<span class="font-bold">Hadir (H)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#fef3c7] text-[#b45309]" style="border: 1px solid #fde68a;">
<span class="w-2 h-2 rounded-full bg-[#f59e0b]"></span>
<span class="font-bold">Izin (I)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#eff6ff] text-[#1d4ed8]" style="border: 1px solid #bfdbfe;">
<span class="w-2 h-2 rounded-full bg-[#3b82f6]"></span>
<span class="font-bold">Sakit (S)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#fef2f2] text-[#b91c1c]" style="border: 1px solid #fecaca;">
<span class="w-2 h-2 rounded-full bg-[#ef4444]"></span>
<span class="font-bold">Alpa (A)</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant" style="border: 1px dashed rgba(27, 70, 109, 0.3);">
<span class="font-bold">-</span>
<span>Belum Terisi</span>
</div>
<div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-outline">
<span>•</span>
<span>Belum Dimulai</span>
</div>
</div>
</div>
<!-- Matrix Table Scrollable Area -->
<div class="relative overflow-x-auto w-full">
<table class="w-full text-left border-collapse min-w-[1100px]">
<thead>
<tr class="bg-surface-container-low text-on-surface font-label-sm text-label-sm border-b border-jk-line/20">
<!-- Sticky Left: Student Name -->
<th class="sticky left-0 z-20 bg-surface-container-low px-space-md py-3.5 min-w-[240px] shadow-[2px_0_6px_rgba(0,0,0,0.03)]" scope="col">
<span class="font-bold text-jk-navy uppercase tracking-wider">PESERTA (NAMA &amp; NIS)</span>
</th>
<!-- Session 1 -->
<th class="px-3 py-3.5 text-center min-w-[100px]" scope="col">
<div class="font-bold text-on-surface">Sesi 1</div>
<div class="text-[11px] text-on-surface-variant font-normal">12 Feb • Selesai</div>
<div class="mt-1 inline-flex items-center gap-0.5 text-[10px] text-jk-green font-bold">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Diabsen
                </div>
</th>
<!-- Session 2 -->
<th class="px-3 py-3.5 text-center min-w-[100px]" scope="col">
<div class="font-bold text-on-surface">Sesi 2</div>
<div class="text-[11px] text-on-surface-variant font-normal">16 Feb • Selesai</div>
<div class="mt-1 inline-flex items-center gap-0.5 text-[10px] text-jk-green font-bold">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Diabsen
                </div>
</th>
<!-- Session 3 -->
<th class="px-3 py-3.5 text-center min-w-[100px]" scope="col">
<div class="font-bold text-on-surface">Sesi 3</div>
<div class="text-[11px] text-on-surface-variant font-normal">19 Feb • Selesai</div>
<div class="mt-1 inline-flex items-center gap-0.5 text-[10px] text-jk-green font-bold">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Diabsen
                </div>
</th>
<!-- Session 4 -->
<th class="px-3 py-3.5 text-center min-w-[100px]" scope="col">
<div class="font-bold text-on-surface">Sesi 4</div>
<div class="text-[11px] text-on-surface-variant font-normal">23 Feb • Selesai</div>
<div class="mt-1 inline-flex items-center gap-0.5 text-[10px] text-jk-green font-bold">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Diabsen
                </div>
</th>
<!-- Session 5: WARNING COLUMN -->
<th class="px-3 py-3.5 text-center min-w-[130px] bg-error-container/20" scope="col">
<div class="font-bold text-error">Sesi 5</div>
<div class="text-[11px] text-error font-semibold">26 Feb • Selesai</div>
<div class="mt-1 inline-flex items-center px-1.5 py-0.5 rounded bg-error-container text-on-error-container text-[10px] font-bold">
                  ⚠️ Belum Diabsen
                </div>
</th>
<!-- Session 6: Upcoming -->
<th class="px-3 py-3.5 text-center min-w-[90px] text-outline opacity-80" scope="col">
<div class="font-bold text-on-surface-variant">Sesi 6</div>
<div class="text-[11px]">01 Mar</div>
<div class="mt-1 text-[10px]">Mendatang</div>
</th>
<!-- Session 7: Upcoming -->
<th class="px-3 py-3.5 text-center min-w-[90px] text-outline opacity-80" scope="col">
<div class="font-bold text-on-surface-variant">Sesi 7</div>
<div class="text-[11px]">05 Mar</div>
<div class="mt-1 text-[10px]">Mendatang</div>
</th>
<!-- Session 8: Upcoming -->
<th class="px-3 py-3.5 text-center min-w-[90px] text-outline opacity-80" scope="col">
<div class="font-bold text-on-surface-variant">Sesi 8</div>
<div class="text-[11px]">08 Mar</div>
<div class="mt-1 text-[10px]">Mendatang</div>
</th>
<!-- Sticky Right: Total Kehadiran -->
<th class="sticky right-0 z-20 bg-surface-container-low px-space-md py-3.5 text-right min-w-[170px] shadow-[-2px_0_6px_rgba(0,0,0,0.03)]" scope="col">
<span class="font-bold text-jk-navy uppercase tracking-wider">TOTAL KEHADIRAN</span>
</th>
</tr>
</thead>
<tbody class="divide-y divide-jk-line/10 font-body-sm text-body-sm">
<!-- Student Row 1 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Aditya Pratama JK-2025-081">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-jk-blue text-on-primary flex items-center justify-center font-bold text-label-sm shrink-0">AP</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Aditya Pratama</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-081</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">100%</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Aman</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 100%;"></div>
</div>
</td>
</tr>
<!-- Student Row 2 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Nadia Syahrini JK-2025-082">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-label-sm shrink-0">NS</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Nadia Syahrini</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-082</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef3c7] text-[#b45309] font-bold text-label-sm" style="border: 1px solid #fde68a;">I</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">75%</span>
<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-[11px] font-bold">Perhatian</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-amber-500 rounded-full" style="width: 75%;"></div>
</div>
</td>
</tr>
<!-- Student Row 3: KRITIS (<75%) -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors bg-red-50/20" data-search="Farhan Alamsyah JK-2025-083">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-bold text-label-sm shrink-0">FA</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Farhan Alamsyah</div>
<div class="font-label-sm text-label-sm text-error font-medium">#JK-2025-083 • 2 Alpa</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef2f2] text-[#b91c1c] font-bold text-label-sm" style="border: 1px solid #fecaca;">A</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef2f2] text-[#b91c1c] font-bold text-label-sm" style="border: 1px solid #fecaca;">A</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-error">50%</span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-bold">Kritis</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-error rounded-full" style="width: 50%;"></div>
</div>
</td>
</tr>
<!-- Student Row 4 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Citra Kirana JK-2025-084">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed text-tertiary flex items-center justify-center font-bold text-label-sm shrink-0">CK</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Citra Kirana</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-084</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold text-label-sm" style="border: 1px solid #bfdbfe;">S</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">75%</span>
<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-[11px] font-bold">Perhatian</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-amber-500 rounded-full" style="width: 75%;"></div>
</div>
</td>
</tr>
<!-- Student Row 5: KRITIS (<75%) -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors bg-red-50/20" data-search="Rian Hidayat JK-2025-085">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-bold text-label-sm shrink-0">RH</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Rian Hidayat</div>
<div class="font-label-sm text-label-sm text-error font-medium">#JK-2025-085 • Sakit berulang</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold text-label-sm" style="border: 1px solid #bfdbfe;">S</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold text-label-sm" style="border: 1px solid #bfdbfe;">S</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef2f2] text-[#b91c1c] font-bold text-label-sm" style="border: 1px solid #fecaca;">A</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-error">25%</span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-bold">Kritis</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-error rounded-full" style="width: 25%;"></div>
</div>
</td>
</tr>
<!-- Student Row 6 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Zahra Amalia JK-2025-086">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-sm shrink-0">ZA</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Zahra Amalia</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-086</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">100%</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Aman</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 100%;"></div>
</div>
</td>
</tr>
<!-- Student Row 7 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Bagas Saputra JK-2025-087">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface flex items-center justify-center font-bold text-label-sm shrink-0">BS</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Bagas Saputra</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-087</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef3c7] text-[#b45309] font-bold text-label-sm" style="border: 1px solid #fde68a;">I</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">75%</span>
<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-[11px] font-bold">Perhatian</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-amber-500 rounded-full" style="width: 75%;"></div>
</div>
</td>
</tr>
<!-- Student Row 8: KRITIS (<75%) -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors bg-red-50/20" data-search="Dinda Maharani JK-2025-088">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-error-container text-on-error-container flex items-center justify-center font-bold text-label-sm shrink-0">DM</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Dinda Maharani</div>
<div class="font-label-sm text-label-sm text-error font-medium">#JK-2025-088 • 2 Izin 1 Alpa</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef3c7] text-[#b45309] font-bold text-label-sm" style="border: 1px solid #fde68a;">I</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef3c7] text-[#b45309] font-bold text-label-sm" style="border: 1px solid #fde68a;">I</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#fef2f2] text-[#b91c1c] font-bold text-label-sm" style="border: 1px solid #fecaca;">A</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-error">25%</span>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-bold">Kritis</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-error rounded-full" style="width: 25%;"></div>
</div>
</td>
</tr>
<!-- Student Row 9 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Eko Prasetyo JK-2025-089">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-label-sm shrink-0">EP</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Eko Prasetyo</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-089</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">100%</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Aman</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-secondary-fixed-dim rounded-full" style="width: 100%;"></div>
</div>
</td>
</tr>
<!-- Student Row 10 -->
<tr class="student-row hover:bg-surface-container-low/60 transition-colors" data-search="Gita Permata JK-2025-090">
<td class="sticky left-0 z-10 bg-surface-container-lowest px-space-md py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-jk-blue-08 text-jk-blue flex items-center justify-center font-bold text-label-sm shrink-0">GP</div>
<div>
<div class="font-label-md text-label-md font-bold text-on-surface leading-snug">Gita Permata</div>
<div class="font-label-sm text-label-sm text-outline">#JK-2025-090</div>
</div>
</div>
</td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold text-label-sm" style="border: 1px solid #bfdbfe;">S</span></td>
<td class="px-3 py-3 text-center"><span class="inline-block w-8 py-1 rounded bg-[#ecfdf5] text-[#047857] font-bold text-label-sm" style="border: 1px solid #a7f3d0;">H</span></td>
<td class="px-3 py-3 text-center bg-error-container/10"><span class="inline-block w-8 py-1 rounded bg-surface-container-high text-outline font-bold text-label-sm" style="border: 1px dashed rgba(27, 70, 109, 0.3);">-</span></td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="px-3 py-3 text-center text-outline">•</td>
<td class="sticky right-0 z-10 bg-surface-container-lowest px-space-md py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
<div class="flex items-center justify-end gap-2">
<span class="font-label-md text-label-md font-bold text-jk-navy">75%</span>
<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-[11px] font-bold">Perhatian</span>
</div>
<div class="w-24 ml-auto h-1.5 rounded-full bg-surface-container-high mt-1.5 overflow-hidden">
<div class="h-full bg-amber-500 rounded-full" style="width: 75%;"></div>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- 7. Bottom Summary & Pagination -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md" style="border-top: 1px solid rgba(27, 70, 109, 0.1);">
<div class="flex items-center gap-2 text-label-sm font-label-sm text-on-surface-variant flex-wrap">
<span class="font-semibold text-jk-navy">Total Siswa: 28 Siswa Terdaftar</span>
<span>•</span>
<span>Kehadiran Tertinggi: <strong class="text-jk-green">Sesi 2 (96.4%)</strong></span>
<span>•</span>
<span>Kehadiran Terendah: <strong class="text-error">Sesi 4 (82.1%)</strong></span>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-body-sm text-body-sm text-outline">Menampilkan 1-10 dari 28 siswa</span>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container-high text-outline cursor-not-allowed" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-jk-blue text-on-primary font-bold text-label-sm" type="button">1</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm" type="button">2</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm" type="button">3</button>
<button class="w-8 h-8 rounded-lg flex items-center justify-center bg-surface-container hover:bg-surface-container-high text-on-surface" type="button">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
