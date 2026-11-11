<div>
<div class="flex flex-col w-full relative min-h-full">
<!-- BACKGROUND BEHIND SCRIM: Operator Portal "Sesi & Jadwal" View -->
<div aria-hidden="true" class="w-full px-8 py-6 flex flex-col gap-6 select-none opacity-40 pointer-events-none filter blur-[5px]">
<!-- Top Stats & Controls row -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-jk-navy">Sesi &amp; Jadwal Aktif</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Monitoring pelaksanaan kelas interaktif, status ruang Zoom, dan kesiapan pengajar.</span>
</div>
<div class="flex items-center gap-3">
<div class="flex items-center gap-2 bg-surface-container-lowest px-4 py-2 rounded-xl shadow-sm">
<span class="material-symbols-outlined text-jk-navy text-[20px]">tune</span>
<span class="font-label-md text-label-md text-on-surface">Filter Jadwal</span>
</div>
<div class="bg-primary text-on-primary font-label-md text-label-md px-5 py-2.5 rounded-xl shadow-sm flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">add</span>
<span>Tambah Sesi Manual</span>
</div>
</div>
</div>
<!-- Background Mocked Session Table Card -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 flex flex-col gap-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<span class="font-title-md text-title-md text-jk-navy">Daftar Sesi Hari Ini (26 Feb 2025)</span>
<span class="bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm px-3 py-1 rounded-full font-bold">14 Sesi Terjadwal</span>
</div>
<span class="text-outline font-label-sm text-label-sm">Diperbarui: 16:42 WIB</span>
</div>
<!-- Table Skeleton / Mock Items -->
<div class="flex flex-col gap-3">
<!-- Row 1: Sesi 5 -->
<div class="bg-jk-blue-08/40 p-4 rounded-xl flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="w-10 h-10 rounded-xl bg-jk-blue text-on-primary flex items-center justify-center font-bold">05</div>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-navy">Sesi 5: Responsive Web Layout dengan CSS Grid &amp; Flexbox</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Web Dev Dasar — Batch 3 • Budi Santoso, M.Kom</span>
</div>
</div>
<div class="flex items-center gap-4">
<span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">Berlangsung</span>
<span class="font-body-sm text-body-sm text-outline">16:00 - 17:30</span>
</div>
</div>
<!-- Row 2: Sesi 3 -->
<div class="bg-surface-container-low p-4 rounded-xl flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="w-10 h-10 rounded-xl bg-surface-container-highest text-outline flex items-center justify-center font-bold">03</div>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-navy">Sesi 3: Sistem Persamaan Linear &amp; Matriks Elementer</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Matematika &amp; Logika — Batch 8 • Dr. Siti Sarah</span>
</div>
</div>
<div class="flex items-center gap-4">
<span class="px-3 py-1 rounded-full bg-surface-container text-outline font-label-sm text-label-sm font-bold">Dijadwalkan</span>
<span class="font-body-sm text-body-sm text-outline">18:30 - 20:00</span>
</div>
</div>
<!-- Row 3: Sesi 4 -->
<div class="bg-surface-container-low p-4 rounded-xl flex items-center justify-between">
<div class="flex items-center gap-4">
<div class="w-10 h-10 rounded-xl bg-surface-container-highest text-outline flex items-center justify-center font-bold">04</div>
<div class="flex flex-col">
<span class="font-title-md text-body-md font-bold text-jk-navy">Sesi 4: Microcontroller ESP32 &amp; IoT Sensor Calibration</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Robotika Pemula — Batch 2 • Irfan Pratama, S.T</span>
</div>
</div>
<div class="flex items-center gap-4">
<span class="px-3 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-label-sm font-bold">Selesai</span>
<span class="font-body-sm text-body-sm text-outline">13:30 - 15:00</span>
</div>
</div>
</div>
</div>
</div>
<!-- SCRIM OVERLAY (Dark translucent + backdrop blur) -->
<div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto transition-opacity duration-200" id="modalOverlay">
<!-- MODAL CONTAINER (Centered, ~660px, rounded-3xl, crisp elevation) -->
<div aria-labelledby="modalTitle" aria-modal="true" class="relative w-full max-w-[670px] bg-surface-container-lowest rounded-[24px] shadow-[0_24px_50px_rgba(3,53,154,0.22)] my-auto overflow-hidden flex flex-col" role="dialog">
<!-- Top Decorative Color Stripe (Deep Academic Blue to Electric Lime) -->
<div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>
<!-- MODAL HEADER -->
<div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest">
<div class="flex flex-col gap-1.5 pr-4">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue">
<span class="material-symbols-outlined text-[14px]">videocam</span>
<span class="font-label-sm text-label-sm font-bold tracking-wider uppercase">Operasional Webinar • Kontrol Status</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-jk-blue tracking-tight" id="modalTitle">Update Status Sesi</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui status pelaksanaan webinar sesuai kondisi sesi riil saat ini.</p>
</div>
<!-- Close Button with ESC badge hint -->
<button aria-label="Tutup dialog (Esc)" class="group flex items-center gap-1.5 p-2 rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-jk-navy transition-all" id="closeModalBtn" type="button">
<kbd class="hidden sm:inline-block font-label-sm text-[11px] px-1.5 py-0.5 rounded bg-surface-container-lowest text-outline font-semibold">ESC</kbd>
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:rotate-90">close</span>
</button>
</div>
<!-- SCROLLABLE BODY CONTENT -->
<div class="px-7 py-3 flex flex-col gap-5 max-h-[737px] overflow-y-auto">
<!-- 2. RINGKASAN SESI (SESSION SUMMARY CARD) -->
<div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-3">
<div class="flex flex-wrap items-center justify-between gap-2">
<span class="font-label-sm text-label-sm font-bold text-jk-navy uppercase tracking-wider bg-jk-blue-08 px-2.5 py-0.5 rounded-md">
              Web Development Dasar — Batch 3 (Reguler Sore)
            </span>
<div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold shadow-xs">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
<span>Berlangsung Saat Ini</span>
</div>
</div>
<div class="font-title-md text-body-lg font-bold text-jk-blue">
            Sesi 5: Responsive Web Layout dengan CSS Grid &amp; Flexbox
          </div>
<!-- Key Details Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
<div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
<div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
<span class="material-symbols-outlined text-[18px]">schedule</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Waktu &amp; Jam</span>
<span class="font-label-md text-label-md font-bold text-jk-navy truncate">16:00 - 17:30 WIB</span>
</div>
</div>
<div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
<div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
<span class="material-symbols-outlined text-[18px]">school</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Guru Pengampu</span>
<span class="font-label-md text-label-md font-bold text-jk-navy truncate">Budi Santoso, M.Kom</span>
</div>
</div>
<div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
<div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
<span class="material-symbols-outlined text-[18px]">meeting_room</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Ruang &amp; Zoom ID</span>
<span class="font-label-md text-label-md font-bold text-jk-navy truncate">Main Hall A • 882-1920</span>
</div>
</div>
</div>
</div>
<!-- 3. STEPPER STATUS BERTAHAP (3 TAHAPAN STATUS) -->
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-bold text-jk-navy uppercase tracking-wider">Tahapan Status Pelaksanaan</span>
<span class="font-label-sm text-label-sm text-outline">Alur Sequential Terkunci</span>
</div>
<!-- Stepper Visualizer Bar -->
<div class="grid grid-cols-3 gap-2 relative">
<!-- Step 1: Dijadwalkan (Past) -->
<div class="p-3 rounded-xl bg-surface-container-low flex flex-col gap-1.5 opacity-70">
<div class="flex items-center justify-between">
<span class="w-6 h-6 rounded-full bg-jk-navy text-on-primary flex items-center justify-center text-[12px] font-bold">
<span class="material-symbols-outlined text-[14px]">check</span>
</span>
<span class="font-label-sm text-[11px] text-outline font-semibold">Selesai Lewat</span>
</div>
<span class="font-label-md text-label-md font-bold text-jk-navy">1. Dijadwalkan</span>
<span class="font-label-sm text-[12px] text-outline line-clamp-1">Jadwal dibuka sistem</span>
</div>
<!-- Step 2: Berlangsung (Current active) -->
<div class="p-3 rounded-xl bg-jk-blue-08 ring-2 ring-jk-blue flex flex-col gap-1.5 relative shadow-sm">
<div class="flex items-center justify-between">
<span class="w-6 h-6 rounded-full bg-jk-blue text-on-primary flex items-center justify-center text-[12px] font-bold">2</span>
<span class="font-label-sm text-[11px] text-jk-blue font-bold uppercase tracking-wider">Status Riil</span>
</div>
<span class="font-label-md text-label-md font-bold text-jk-blue">2. Berlangsung</span>
<span class="font-label-sm text-[12px] text-on-surface-variant line-clamp-1">Room aktif • Live</span>
</div>
<!-- Step 3: Selesai (Next Valid Target) -->
<div class="p-3 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col gap-1.5 bg-gradient-to-br from-jk-lime-20/40 to-transparent">
<div class="flex items-center justify-between">
<span class="w-6 h-6 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center text-[12px] font-bold">3</span>
<span class="font-label-sm text-[11px] text-secondary font-bold uppercase tracking-wider">Target Baru</span>
</div>
<span class="font-label-md text-label-md font-bold text-jk-navy">3. Selesai</span>
<span class="font-label-sm text-[12px] text-on-surface-variant line-clamp-1">Kunci &amp; arsip kelas</span>
</div>
</div>
<!-- Interactive Selectable Card for "Selesai" -->
<div class="mt-1 p-4 rounded-2xl bg-surface-container-lowest bg-jk-lime-20/15 shadow-sm flex items-start justify-between gap-4 cursor-pointer hover:bg-jk-lime-20/30 transition-all group" id="targetStateCard">
<div class="flex items-start gap-3.5">
<div class="mt-0.5 w-6 h-6 rounded-full bg-jk-blue text-on-primary flex items-center justify-center flex-shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-title-md text-body-md font-bold text-jk-blue">Tandai Sesi Ini sebagai Selesai</span>
<span class="px-2 py-0.5 rounded-full bg-jk-lime text-jk-blue font-label-sm text-[11px] font-bold">Valid • Siap Simpan</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  Sesi webinar telah rampung secara operasional, interaksi murid tuntas, dan rekaman cloud Zoom akan diproses secara otomatis oleh sistem Kitajago.
                </p>
</div>
</div>
<div class="flex-shrink-0 self-center hidden sm:block">
<span class="material-symbols-outlined text-jk-blue text-[24px]">radio_button_checked</span>
</div>
</div>
<!-- Non-sequential state explanation cue -->
<div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface-container-low text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">lock</span>
<span>Status tidak dapat dikembalikan ke <strong>Dijadwalkan</strong> atau dilewati secara sepihak tanpa tiket approval supervisor.</span>
</div>
</div>
<!-- 4. SHORT NOTE / PENGINGAT SOP ABSENSI -->
<div class="p-3.5 rounded-xl bg-jk-blue-08 flex items-start gap-3">
<span class="material-symbols-outlined text-jk-blue text-[22px] flex-shrink-0 mt-0.5">info</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-blue">Catatan Penting SOP Absensi Murid</span>
<p class="font-body-sm text-body-sm text-jk-navy leading-snug mt-0.5">
              Absensi siswa diisi secara mandiri oleh guru setelah sesi dimulai. Operator hanya memverifikasi kelancaran teknis koneksi dan kesesuaian status kelas di portal.
            </p>
</div>
</div>
<!-- 5. CATATAN INTERNAL / OPSIONAL (OPTIONAL NOTES) -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md font-bold text-jk-navy" for="sessionNotes">
              Catatan Sesi Operasional <span class="font-normal text-outline">(Opsional)</span>
</label>
<span class="font-label-sm text-label-sm text-outline">Maks. 250 karakter</span>
</div>
<div class="relative">
<textarea class="w-full p-3.5 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all resize-none" id="sessionNotes" placeholder="Contoh: Sesi sempat mundur 10 menit karena kendala audio, selesai pukul 17:40 WIB tanpa isu lainnya..." rows="2"></textarea>
</div>
<span class="font-label-sm text-[12px] text-outline">Tuliskan catatan jika terjadi kendala bandwidth, device pengajar, delay durasi, atau pertanyaan komplain kelas.</span>
</div>
<!-- 6. CONFIRMATION CALLOUT / STATE (WHEN MARKING AS SELESAI) -->
<div class="p-4 rounded-2xl bg-amber-500/10 flex flex-col gap-3">
<div class="flex items-center gap-2 text-amber-900">
<span class="material-symbols-outlined text-[20px] text-amber-700">fact_check</span>
<span class="font-label-md text-label-md font-bold text-amber-950 uppercase tracking-wide">Konfirmasi Penyelesaian Sesi</span>
</div>
<!-- Checklist items -->
<div class="flex flex-col gap-2">
<label class="flex items-center gap-2.5 cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Zoom meeting room telah ditutup oleh Host / Co-host</span>
</label>
<label class="flex items-center gap-2.5 cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Guru telah menyelesaikan seluruh materi pemaparan</span>
</label>
<label class="flex items-center gap-2.5 cursor-pointer select-none">
<input checked="" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface font-medium">Guru diingatkan untuk melengkapi form verifikasi absensi murid</span>
</label>
</div>
<!-- Alert Note -->
<div class="pt-2 flex items-start gap-2 text-outline">
<span class="material-symbols-outlined text-[16px] text-error flex-shrink-0 mt-0.5">warning</span>
<span class="font-label-sm text-[12px] leading-tight text-on-surface-variant">
              Status <strong>"Selesai"</strong> akan mengunci jadwal dan memicu konversi rekaman cloud ke arsip batch. Tindakan ini tidak dapat dibatalkan otomatis oleh operator.
            </span>
</div>
</div>
</div>
<!-- 7. MODAL FOOTER ACTIONS -->
<div class="px-7 py-4 bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-3">
<div class="hidden sm:flex items-center gap-2 text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">verified_user</span>
<span>Operator ID: OP-JKT-8821</span>
</div>
<div class="flex items-center gap-3 w-full sm:w-auto justify-end">
<button class="w-1/2 sm:w-auto px-6 py-3 rounded-xl bg-surface-container-lowest text-jk-navy font-label-lg text-label-lg font-semibold hover:bg-surface-container transition-all active:scale-[0.98]" id="cancelBtn" type="button">
            Batal
          </button>
<button class="w-1/2 sm:w-auto px-7 py-3 rounded-xl bg-jk-lime text-jk-blue font-headline-sm text-label-lg font-bold shadow-[0_4px_16px_rgba(151,222,46,0.35)] hover:shadow-[0_6px_20px_rgba(151,222,46,0.5)] hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-2" id="confirmBtn" type="button">
<span class="material-symbols-outlined text-[18px]">task_alt</span>
<span>Konfirmasi &amp; Update Status</span>
</button>
</div>
</div>
</div>
</div>
</div>
<script>
  (function initModalInteraction() {
    const overlay = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const confirmBtn = document.getElementById('confirmBtn');

    function closeModal() {
      if (!overlay) return;
      overlay.classList.add('opacity-0');
      overlay.classList.add('pointer-events-none');
      setTimeout(() => {
        overlay.style.display = 'none';
      }, 200);
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

    // Keyboard ESC to close modal
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.style.display !== 'none') {
        closeModal();
      }
    });

    if (confirmBtn) {
      confirmBtn.addEventListener('click', () => {
        confirmBtn.innerHTML = `
          <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-jk-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span>Menyimpan...</span>
        `;
        confirmBtn.disabled = true;
        setTimeout(() => {
          confirmBtn.innerHTML = `
            <span class="material-symbols-outlined text-[18px]">done_all</span>
            <span>Status Berhasil Diperbarui</span>
          `;
          setTimeout(closeModal, 600);
        }, 800);
      });
    }
  })();
</script>
</div>
