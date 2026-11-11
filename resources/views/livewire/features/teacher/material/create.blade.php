<div>
<div class="flex flex-col w-full">
<!-- Interactive Script for Tab/Pill Selection and Feedback -->
<script>
    function selectMaterialType(element) {
      document.querySelectorAll('.material-type-pill').forEach(pill => {
        pill.classList.remove('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        pill.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        const icon = pill.querySelector('.material-type-icon');
        if (icon) {
          icon.classList.remove('text-jk-white');
          icon.classList.add('text-jk-blue');
        }
      });
      element.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
      element.classList.add('bg-jk-blue', 'text-jk-white', 'shadow-sm');
      const activeIcon = element.querySelector('.material-type-icon');
      if (activeIcon) {
        activeIcon.classList.remove('text-jk-blue');
        activeIcon.classList.add('text-jk-white');
      }
    }

    function toggleRevisionMode() {
      const banner = document.getElementById('revisionBanner');
      const toggleLabel = document.getElementById('modeLabelText');
      if (banner.classList.contains('hidden')) {
        banner.classList.remove('hidden');
        toggleLabel.textContent = 'Mode: Revisi Materi #MOD-04';
      } else {
        banner.classList.add('hidden');
        toggleLabel.textContent = 'Mode: Unggah Baru';
      }
    }

    function updateCharCounter(textarea) {
      const counter = document.getElementById('charCounter');
      counter.textContent = `${textarea.value.length}/500 karakter`;
    }
  </script>
<!-- Page Header & Action Controls -->
<div class="w-full flex flex-col md:flex-row md:items-end justify-between gap-space-lg mb-space-xl">
<div class="flex flex-col max-w-2xl">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm mb-space-xs">
<span class="hover:text-jk-blue cursor-pointer transition-colors">Beranda</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="hover:text-jk-blue cursor-pointer transition-colors">Materi</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-semibold">Upload &amp; Edit Materi Baru</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight leading-tight">Unggah &amp; Kelola Modul Ajar</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs leading-relaxed">
        Lengkapi detail berkas modul, tautan pendukung, dan pilih batch serta sesi pertemuan agar dapat ditinjau oleh tim kurator kurikulum sebelum dipublikasikan ke siswa.
      </p>
</div>
<!-- Right Header CTA & Mode Toggles -->
<div class="flex flex-wrap items-center gap-space-md self-start md:self-auto">
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md rounded-xl shadow-sm transition-all duration-200">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
        Kembali ke Daftar Materi
      </button>
<button class="flex items-center gap-space-xs px-space-md py-space-sm bg-jk-blue-08 hover:bg-jk-blue/15 text-jk-blue font-label-md text-label-md rounded-xl transition-all duration-200 shadow-sm" onclick="toggleRevisionMode()">
<span class="w-2 h-2 rounded-full bg-error animate-ping"></span>
<span class="font-semibold" id="modeLabelText">Mode: Revisi Materi #MOD-04</span>
<span class="material-symbols-outlined text-[16px] text-jk-blue">swap_horiz</span>
</button>
</div>
</div>
<!-- Main Content 2-Column Bento Layout -->
<div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Left Column: Upload Form Card (8 Columns) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Revision Banner (Operator / Curator Feedback) -->
<div class="p-space-lg rounded-2xl bg-error-container/40 text-on-error-container relative overflow-hidden shadow-sm transition-all" id="revisionBanner">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-error/15 text-error flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[24px]">assignment_late</span>
</div>
<div class="flex flex-col flex-1 min-w-0">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm font-bold uppercase tracking-wider">Perlu Revisi</span>
<span class="font-label-md text-label-md font-semibold text-error">Catatan Kurator Kurikulum: Kak Dinda (Lead Akademik)</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 24 Feb 2025, 09:30 WIB
              </span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-space-sm leading-relaxed bg-surface-container-lowest/80 p-space-md rounded-xl shadow-sm">
              “Mohon sesuaikan resolusi diagram layout pada halaman 4 dan 7 agar tidak pecah saat diproyeksikan di kelas tatap muka. Sertakan juga lembar kunci jawaban latihan formatif pada lampiran terakhir sebelum diajukan kembali ya, Pak Budi.”
            </p>
<div class="flex items-center gap-space-sm mt-space-sm text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-error">history</span>
<span>Versi berkas sebelumnya:</span>
<span class="font-semibold text-on-surface underline">CSS-Mod-04-Flexbox-v1.pdf (4.8 MB)</span>
<span class="px-2 py-0.5 rounded-md bg-error/10 text-error font-medium text-[11px]">Ditolak pada kurasi tahap 2</span>
</div>
</div>
</div>
</div>
<!-- Main Form Container -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-xl flex flex-col gap-space-xl">
<!-- Field 1 & 2: Batch & Sesi Pertemuan (Grid 2 Kolom) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<!-- Dropdown Batch -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-semibold text-on-surface flex items-center gap-1">
              Pilih Batch Kelas <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-12 pl-space-md pr-10 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all cursor-pointer">
<option selected="">Web Development Dasar — Batch 3 (Reguler Sore)</option>
<option>Robotika Junior — Batch 12 (Kelas Akhir Pekan)</option>
<option>Dasar Pemrograman Python — Batch 5 (Reguler Pagi)</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-on-surface-variant text-[20px]">unfold_more</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-jk-green">group</span>
<span>Kelas terdaftar: <strong>48 Siswa aktif</strong> (Tingkat Pemula)</span>
</div>
</div>
<!-- Dropdown Pertemuan / Sesi -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-semibold text-on-surface flex items-center gap-1">
              Pertemuan / Sesi Terkait <span class="text-error">*</span>
</label>
<div class="relative">
<select class="w-full h-12 pl-space-md pr-10 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all cursor-pointer">
<option selected="">Sesi 4: Praktik Layout Modern CSS Grid &amp; Flexbox</option>
<option>Sesi 5: Responsive Design &amp; CSS Media Queries</option>
<option>Sesi 6: Mini Proyek Landing Page Portfolio</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-on-surface-variant text-[20px]">unfold_more</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
                Jadwal: 19 Feb 2025 (16:00 - 18:00 WIB)
              </span>
<span class="px-space-xs py-0.5 rounded bg-jk-lime-20 text-on-secondary-container font-semibold text-[11px]">[Sesi Berjalan]</span>
</div>
</div>
</div>
<!-- Field 3: Judul Materi -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-semibold text-on-surface flex items-center justify-between">
<span>Judul Materi Pembelajaran <span class="text-error">*</span></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Maksimal 90 Karakter</span>
</label>
<div class="relative">
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Contoh: Modul 1: Pengenalan HTML Semantik &amp; Struktur Web" type="text" value="Modul 4: Flexbox &amp; Grid Modern Cheat Sheet &amp; Lab Guide"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-jk-green text-[22px]">check_circle</span>
</div>
<div class="flex items-center gap-1 text-jk-green font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">done_all</span>
<span>Judul jelas dan sesuai standar silabus Kitajago.</span>
</div>
</div>
<!-- Field 4: Tipe Materi (Selectable Cards/Pills) -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-semibold text-on-surface">
            Tipe Format Materi <span class="text-error">*</span>
</label>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-space-sm pt-space-xs">
<button class="material-type-pill flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all text-center gap-space-xs group" onclick="selectMaterialType(this)" type="button">
<span class="material-symbols-outlined text-[24px] text-jk-blue material-type-icon">slideshow</span>
<span class="font-label-sm text-label-sm font-semibold leading-tight">Slide Presentasi</span>
<span class="text-[11px] opacity-70">PPTX, PDF</span>
</button>
<button class="material-type-pill flex flex-col items-center justify-center p-space-md rounded-xl bg-jk-blue text-jk-white shadow-sm transition-all text-center gap-space-xs group" onclick="selectMaterialType(this)" type="button">
<span class="material-symbols-outlined text-[24px] text-jk-white material-type-icon">menu_book</span>
<span class="font-label-sm text-label-sm font-semibold leading-tight">Dokumen Panduan</span>
<span class="text-[11px] opacity-80">E-Book, PDF</span>
</button>
<button class="material-type-pill flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all text-center gap-space-xs group" onclick="selectMaterialType(this)" type="button">
<span class="material-symbols-outlined text-[24px] text-jk-blue material-type-icon">videocam</span>
<span class="font-label-sm text-label-sm font-semibold leading-tight">Video Tutorial</span>
<span class="text-[11px] opacity-70">MP4, WebM</span>
</button>
<button class="material-type-pill flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all text-center gap-space-xs group" onclick="selectMaterialType(this)" type="button">
<span class="material-symbols-outlined text-[24px] text-jk-blue material-type-icon">folder_zip</span>
<span class="font-label-sm text-label-sm font-semibold leading-tight">Starter Code</span>
<span class="text-[11px] opacity-70">ZIP, Repository</span>
</button>
<button class="material-type-pill flex flex-col items-center justify-center p-space-md rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all text-center gap-space-xs group" onclick="selectMaterialType(this)" type="button">
<span class="material-symbols-outlined text-[24px] text-jk-blue material-type-icon">assignment</span>
<span class="font-label-sm text-label-sm font-semibold leading-tight">Lembar Kerja</span>
<span class="text-[11px] opacity-70">DOCX, PDF Form</span>
</button>
</div>
</div>
<!-- Field 5: Deskripsi Materi -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md font-semibold text-on-surface">
              Deskripsi Singkat &amp; Sasaran Belajar
            </label>
<span class="font-label-sm text-label-sm text-on-surface-variant" id="charCounter">184/500 karakter</span>
</div>
<textarea class="w-full p-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all resize-none leading-relaxed" oninput="updateCharCounter(this)" placeholder="Jelaskan ringkasan materi atau tujuan yang diharapkan dicapai siswa setelah mempelajari berkas ini..." rows="3">Rangkuman komprehensif sintaks CSS Flexbox dan Grid dua dimensi dilengkapi diagram visual alignment, shorthand cheatsheet, dan 3 latihan mandiri untuk studi kasus pembuatan layout dashboard responsif.</textarea>
<span class="font-label-sm text-label-sm text-on-surface-variant">
            Teks ini akan dibaca langsung oleh siswa di portal aplikasi Kitajago sebelum mengunduh modul.
          </span>
</div>
<!-- Field 6: File Upload Dropzone & Progress State -->
<div class="flex flex-col gap-space-sm">
<label class="font-label-md text-label-md font-semibold text-on-surface flex items-center justify-between">
<span>Unggah Berkas Modul Utama <span class="text-error">*</span></span>
<span class="font-label-sm text-label-sm text-jk-blue font-semibold cursor-pointer hover:underline">Ketentuan Berkas</span>
</label>
<!-- Dropzone Card -->
<div class="w-full p-space-xl rounded-2xl bg-surface-container-low/60 hover:bg-surface-container-low transition-colors flex flex-col items-center justify-center text-center cursor-pointer group shadow-inner">
<div class="w-14 h-14 rounded-2xl bg-jk-blue-08 group-hover:scale-110 group-hover:bg-jk-blue-08/80 transition-all flex items-center justify-center text-jk-blue mb-space-sm">
<span class="material-symbols-outlined text-[32px]">cloud_upload</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">
              Tarik &amp; jatuhkan berkas materi ke sini
            </span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              atau <span class="text-jk-blue font-semibold underline decoration-2 decoration-jk-blue">Jelajahi Berkas</span> langsung dari komputer Anda
            </p>
<span class="font-label-sm text-label-sm text-outline mt-space-sm">
              Mendukung format PDF, PPTX, MP4, ZIP hingga maksimal 50 MB per berkas.
            </span>
</div>
<!-- Uploaded File State with Progress Bar -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs mt-space-xs shadow-sm">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-lg bg-jk-blue text-jk-white flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">picture_as_pdf</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">
                    CSS-Mod-04-Flexbox-CheatSheet-v2-revisi.pdf
                  </span>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span>6.4 MB</span>
<span>•</span>
<span class="text-jk-green font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Siap diajukan
                    </span>
</div>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<button class="text-on-surface-variant hover:text-error transition-colors p-1.5 rounded-lg hover:bg-surface-container" type="button">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
<button class="px-space-sm py-1 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-jk-blue font-label-sm text-label-sm font-semibold shadow-sm transition-all" type="button">
                  Ganti Berkas
                </button>
</div>
</div>
<!-- Custom Interactive Styled Progress Track -->
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden mt-space-xs">
<div class="bg-jk-lime h-full rounded-full transition-all duration-500 w-full"></div>
</div>
</div>
<!-- Add Secondary Attachment -->
<button class="self-start flex items-center gap-space-xs font-label-sm text-label-sm text-jk-blue font-semibold hover:underline mt-1" type="button">
<span class="material-symbols-outlined text-[16px]">add_circle</span>
            Tambah Lampiran Tambahan (Contoh Soal / Aset Praktik)
          </button>
</div>
<!-- Field 7: Tautan Eksternal Opsional -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-semibold text-on-surface">
            Tautan Eksternal Pendukung (Opsional)
          </label>
<div class="grid grid-cols-1 md:grid-cols-12 gap-space-sm">
<div class="md:col-span-7 relative">
<span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">link</span>
<input class="w-full h-12 pl-11 pr-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all font-mono text-[14px]" placeholder="https://codepen.io/..., https://github.com/..." type="url" value="https://codepen.io/kitajago/pen/flexbox-grid-starter"/>
</div>
<div class="md:col-span-5 relative">
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Label tautan eksternal" type="text" value="Starter Template CodePen (Praktik Mandiri)"/>
</div>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">
            Tautan interaktif seperti Google Drive, Figma, CodePen, atau GitHub untuk melengkapi berkas materi pokok.
          </span>
</div>
<!-- Field 8: Validasi & Kesepakatan Kurikulum (Checkboxes) -->
<div class="p-space-lg rounded-xl bg-surface-container-low/50 flex flex-col gap-space-md">
<span class="font-label-md text-label-md font-bold text-jk-navy uppercase tracking-wider text-[12px]">Pernyataan Integritas Pengajar</span>
<label class="flex items-start gap-space-sm cursor-pointer group">
<input checked="" class="mt-1 w-4 h-4 rounded text-jk-blue focus:ring-jk-blue cursor-pointer accent-jk-blue" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface leading-snug group-hover:text-jk-blue transition-colors">
              Saya menyatakan materi ini orisinal, bebas hak cipta terlarang, dan disusun sesuai dengan standar kurikulum resmi Kitajago.
            </span>
</label>
<label class="flex items-start gap-space-sm cursor-pointer group">
<input checked="" class="mt-1 w-4 h-4 rounded text-jk-blue focus:ring-jk-blue cursor-pointer accent-jk-blue" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface leading-snug group-hover:text-jk-blue transition-colors">
              Kunci jawaban latihan mandiri dan rubrik evaluasi instruktur sudah disertakan pada halaman lampiran berkas.
            </span>
</label>
</div>
<!-- Action Buttons Footer -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-sm border-none">
<button class="w-full sm:w-auto px-space-lg py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high transition-colors font-label-md text-label-md font-semibold" type="button">
            Batal &amp; Kembali
          </button>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<button class="px-space-md py-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold flex items-center gap-space-xs transition-all shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
              Simpan sebagai Draft
            </button>
<button class="px-space-lg py-space-sm rounded-xl bg-jk-lime hover:brightness-105 active:scale-95 text-jk-blue font-headline-sm text-headline-sm font-bold flex items-center gap-space-xs shadow-md transition-all" type="button">
<span>Simpan &amp; Ajukan Review</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
<!-- Right Column: Guidelines & Curation Flow Sidebar (4 Columns) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Curation Workflow Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-jk-blue">
<span class="material-symbols-outlined text-[22px]">timeline</span>
<span class="font-headline-sm text-headline-sm font-bold text-jk-blue">Alur Peninjauan</span>
</div>
<span class="font-label-sm text-label-sm px-space-xs py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-semibold">SLA 1x24 Jam</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          Setiap modul ajar yang diunggah melewati 3 pos verifikasi sebelum otomatis terbit pada jadwal batch siswa:
        </p>
<!-- Vertical Flow Steps -->
<div class="flex flex-col gap-space-md relative pl-2">
<!-- Step 1 -->
<div class="flex items-start gap-space-sm relative">
<div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm">
              1
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Pengajar Unggah Modul</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Status draft diverifikasi kelengkapan format &amp; file size.</span>
</div>
</div>
<!-- Step 2 -->
<div class="flex items-start gap-space-sm relative">
<div class="w-7 h-7 rounded-full bg-jk-lime text-jk-blue flex items-center justify-center text-xs font-bold shrink-0 mt-0.5 shadow-sm ring-4 ring-jk-lime-20">
              2
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-jk-blue">Review Kurator Kurikulum</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pemeriksaan materi, silabus, dan kelayakan visual (Maks 24 jam).</span>
</div>
</div>
<!-- Step 3 -->
<div class="flex items-start gap-space-sm relative">
<div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">
              3
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Terbit ke Aplikasi Siswa</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Materi otomatis dapat diakses siswa pada sesi batch yang dipilih.</span>
</div>
</div>
</div>
</div>
<!-- Module Quality Standards -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs text-jk-navy">
<span class="material-symbols-outlined text-[22px] text-jk-blue">verified</span>
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">Standar Kualitas Modul</span>
</div>
<ul class="flex flex-col gap-space-sm">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-jk-green text-[18px] shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">
<strong>Resolusi Grafis:</strong> Minimal 1080p (Full HD) untuk tangkapan layar, bagan alur, dan diagram arsitektur.
            </span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-jk-green text-[18px] shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">
<strong>Font Ramah Anak:</strong> Menggunakan tipografi berlisensi bebas dengan ukuran minimum 14pt agar terbaca jelas.
            </span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-jk-green text-[18px] shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">
<strong>Kunci Jawaban &amp; Rubrik:</strong> Wajib melampirkan lembar instruktur di halaman terpisah khusus guru.
            </span>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-jk-green text-[18px] shrink-0 mt-0.5">check_circle</span>
<span class="font-body-sm text-body-sm text-on-surface">
<strong>Bebas Plagiasi:</strong> Kutip referensi open-source secara etis dengan menyertakan tautan sumber asli.
            </span>
</li>
</ul>
<div class="p-space-md rounded-xl bg-jk-blue-08 flex items-center justify-between text-jk-blue">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px]">download</span>
<span class="font-label-sm text-label-sm font-semibold">Unduh Template PPT Resmi</span>
</div>
<span class="material-symbols-outlined text-[18px]">open_in_new</span>
</div>
</div>
<!-- Quick Teacher Stats Widget -->
<div class="p-space-lg rounded-2xl bg-gradient-to-br from-jk-blue to-primary text-on-primary flex flex-col gap-space-md shadow-md">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-jk-lime font-bold">Ringkasan Modul Guru</span>
<span class="material-symbols-outlined text-[20px] text-jk-lime">analytics</span>
</div>
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg font-bold text-jk-white">28</span>
<span class="font-label-sm text-label-sm text-surface-container-high opacity-90">Modul Terbit</span>
</div>
<div class="flex flex-col">
<span class="font-headline-lg text-headline-lg font-bold text-jk-lime">98.4%</span>
<span class="font-label-sm text-label-sm text-surface-container-high opacity-90">Tingkat Kurasi Lolos</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-surface-container-high opacity-80 pt-space-xs border-none leading-relaxed">
          Pak Budi telah mengajar 4 modul pada semester berjalan ini. Terima kasih atas dedikasi Anda!
        </p>
</div>
</div>
</div>
</div>
</div>
