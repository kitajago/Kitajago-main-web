<div>
<div class="flex flex-col w-full max-w-[1160px] mx-auto pb-space-xl">
<!-- Interactive State Controller & Data Store (Pure Vanilla Micro-state) -->
<script>
        });

    function toggleViewMode(mode) {
      const tableView = document.getElementById('table-view-container');
      const emptyView = document.getElementById('empty-state-container');
      const paginationView = document.getElementById('pagination-container');
      const btnData = document.getElementById('btn-mode-data');
      const btnEmpty = document.getElementById('btn-mode-empty');

      if (mode === 'empty') {
        tableView.classList.add('hidden');
        emptyView.classList.remove('hidden');
        paginationView.classList.add('hidden');
        btnEmpty.classList.add('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        btnEmpty.classList.remove('text-on-surface-variant');
        btnData.classList.remove('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        btnData.classList.add('text-on-surface-variant');
      } else {
        tableView.classList.remove('hidden');
        emptyView.classList.add('hidden');
        paginationView.classList.remove('hidden');
        btnData.classList.add('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        btnData.classList.remove('text-on-surface-variant');
        btnEmpty.classList.remove('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        btnEmpty.classList.add('text-on-surface-variant');
      }
    }

    function toggleRevisionRow(id) {
      const row = document.getElementById(id);
      if (row) {
        row.classList.toggle('hidden');
      }
    }

    function openUploadModal() {
      const modal = document.getElementById('upload-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeUploadModal() {
      const modal = document.getElementById('upload-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function filterByStatus(statusName, element) {
      const tabs = document.querySelectorAll('.status-filter-tab');
      tabs.forEach(tab => {
        tab.classList.remove('bg-jk-blue', 'text-jk-white', 'shadow-sm');
        tab.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
      });
      element.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');
      element.classList.add('bg-jk-blue', 'text-jk-white', 'shadow-sm');

      const rows = document.querySelectorAll('.materi-data-row');
      rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (statusName === 'semua' || rowStatus === statusName) {
          row.classList.remove('hidden');
        } else {
          row.classList.add('hidden');
        }
      });
    }
  </script>
<!-- Section 1: Page Header with Asymmetrical Layout -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg mb-space-xl">
<div class="flex flex-col max-w-2xl">
<div class="flex items-center gap-space-xs mb-1">
<span class="font-label-sm text-label-sm text-jk-blue font-bold tracking-widest uppercase">Kurikulum &amp; Verifikasi</span>
<span class="w-1 h-1 rounded-full bg-outline"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tahun Ajaran 2024/2025</span>
</div>
<h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight leading-tight">
        Materi &amp; Modul Ajar
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs leading-relaxed">
        Kelola seluruh dokumen presentasi, video penunjang, dan lembar kerja yang diunggah untuk ditinjau oleh tim kurator &amp; operator Kitajago sebelum otomatis terdistribusi ke siswa.
      </p>
</div>
<!-- Action CTA & View Toggle -->
<div class="flex flex-wrap items-center gap-space-md">
<!-- Quick Mode Switcher Simulator -->
<div class="flex items-center p-1 bg-surface-container-low rounded-xl">
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md font-semibold bg-jk-blue text-jk-white shadow-sm transition-all" id="btn-mode-data" onclick="toggleViewMode('data')">
          Data (12)
        </button>
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md font-semibold text-on-surface-variant hover:text-on-surface transition-all" id="btn-mode-empty" onclick="toggleViewMode('empty')">
          Simulasi Kosong
        </button>
</div>
<!-- Primary CTA: Lime Button with JK-Blue Label -->
<button class="inline-flex items-center gap-space-xs px-space-lg py-3 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold shadow-md hover:shadow-lg hover:brightness-105 active:scale-95 transition-all" onclick="openUploadModal()">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">add_circle</span>
<span>+ Upload Materi</span>
</button>
</div>
</div>
<!-- Metric Badges / Quick Stat Tiles -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-md mb-space-xl">
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Total Terdaftar</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface">12</span>
</div>
<div class="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">folder_special</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Published</span>
</div>
<span class="font-headline-md text-headline-md font-bold text-on-surface">5</span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-container/40 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-surface-tint"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Menunggu Review</span>
</div>
<span class="font-headline-md text-headline-md font-bold text-on-surface">3</span>
</div>
<div class="w-10 h-10 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[22px]">schedule</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-error"></span>
<span class="font-label-sm text-label-sm text-error font-medium">Perlu Revisi</span>
</div>
<span class="font-headline-md text-headline-md font-bold text-error">2</span>
</div>
<div class="w-10 h-10 rounded-xl bg-error-container/60 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[22px]">notification_important</span>
</div>
</div>
</div>
<!-- Section 2: Toolbar (Filters, Search, Batch Selection) -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm mb-space-lg flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Search Bar -->
<div class="flex-1 relative">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input class="w-full pl-11 pr-4 py-2.5 bg-surface-container-low focus:bg-surface-container-lowest text-on-surface font-body-sm text-body-sm rounded-xl outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all placeholder:text-outline" placeholder="Cari judul materi, topik, atau kata kunci..." type="text"/>
</div>
<!-- Batch Dropdown Filter -->
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm">
<div class="relative min-w-[210px] w-full sm:w-auto">
<select class="w-full appearance-none bg-surface-container-low pl-3.5 pr-9 py-2.5 rounded-xl font-label-md text-label-md text-on-surface font-medium outline-none cursor-pointer hover:bg-surface-container transition-colors">
<option value="">Semua Batch Belajar</option>
<option selected="" value="b3">Web Dev Dasar (Batch 3)</option>
<option value="b2">Logika &amp; Scratch (Batch 2)</option>
<option value="b1">Robotik &amp; IoT Starter (Batch 1)</option>
<option value="py1">Python Sains Data (Batch 1)</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">expand_more</span>
</div>
<!-- Format Dropdown Filter -->
<div class="relative min-w-[160px] w-full sm:w-auto">
<select class="w-full appearance-none bg-surface-container-low pl-3.5 pr-9 py-2.5 rounded-xl font-label-md text-label-md text-on-surface font-medium outline-none cursor-pointer hover:bg-surface-container transition-colors">
<option value="">Semua Format</option>
<option value="pdf">Slide &amp; PDF</option>
<option value="video">Video Rekaman</option>
<option value="zip">Lembar Kerja (ZIP)</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">filter_list</span>
</div>
</div>
</div>
<!-- Quick Status Filter Pills -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-space-sm mb-space-md no-scrollbar">
<button class="status-filter-tab px-4 py-1.5 rounded-full font-label-md text-label-md font-semibold bg-jk-blue text-jk-white shadow-sm transition-all whitespace-nowrap" onclick="filterByStatus('semua', this)">
      Semua (12)
    </button>
<button class="status-filter-tab px-4 py-1.5 rounded-full font-label-md text-label-md font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low transition-all whitespace-nowrap inline-flex items-center gap-1.5" onclick="filterByStatus('published', this)">
<span class="w-2 h-2 rounded-full bg-secondary"></span> Published (5)
    </button>
<button class="status-filter-tab px-4 py-1.5 rounded-full font-label-md text-label-md font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low transition-all whitespace-nowrap inline-flex items-center gap-1.5" onclick="filterByStatus('review', this)">
<span class="w-2 h-2 rounded-full bg-surface-tint"></span> Menunggu Review (3)
    </button>
<button class="status-filter-tab px-4 py-1.5 rounded-full font-label-md text-label-md font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low transition-all whitespace-nowrap inline-flex items-center gap-1.5" onclick="filterByStatus('revisi', this)">
<span class="w-2 h-2 rounded-full bg-error"></span> Perlu Revisi (2)
    </button>
<button class="status-filter-tab px-4 py-1.5 rounded-full font-label-md text-label-md font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low transition-all whitespace-nowrap inline-flex items-center gap-1.5" onclick="filterByStatus('draft', this)">
<span class="w-2 h-2 rounded-full bg-outline"></span> Draft (2)
    </button>
</div>
<!-- Section 3: Materials Table Container -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden mb-space-lg" id="table-view-container">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<th class="py-3.5 px-space-lg font-semibold">Judul Materi &amp; Dokumen</th>
<th class="py-3.5 px-space-md font-semibold">Batch Terkait</th>
<th class="py-3.5 px-space-md font-semibold">Tipe Berkas</th>
<th class="py-3.5 px-space-md font-semibold">Status Kurasi</th>
<th class="py-3.5 px-space-md font-semibold">Pembaruan Terakhir</th>
<th class="py-3.5 px-space-lg font-semibold text-right">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1: Menunggu Review -->
<tr class="materi-data-row hover:bg-surface-container-lowest/80 transition-colors" data-status="review">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-primary-fixed/40 text-jk-blue flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">description</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-jk-blue cursor-pointer">
                    Modul 5: Layout Modern CSS Grid &amp; Subgrid
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">CSS-MOD-05.pdf</span>
<span>•</span>
<span>14.2 MB</span>
<span>•</span>
<span>32 Halaman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Development Dasar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 3</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-error">picture_as_pdf</span> Slide Presentasi
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">schedule</span> Menunggu Review
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">25 Feb 2025</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">10:15 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-sm text-label-sm font-semibold transition-colors">
                  Detail
                </button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/30 transition-colors" title="Tarik Kembali Pengajuan">
<span class="material-symbols-outlined text-[18px]">undo</span>
</button>
</div>
</td>
</tr>
<!-- Row 2: Perlu Revisi (Highlighted & Expanded) -->
<tr class="materi-data-row bg-error-container/10 hover:bg-error-container/20 transition-colors" data-status="revisi">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">assignment_late</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-error cursor-pointer">
                      Modul 4: Flexbox &amp; Grid Cheat Sheet
                    </span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm font-bold animate-pulse">
                      Tanggapi
                    </span>
</div>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">CheatSheet-v2.pdf</span>
<span>•</span>
<span>4.8 MB</span>
<span>•</span>
<span>8 Halaman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Development Dasar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 3</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-error">picture_as_pdf</span> PDF Ringkasan
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">error_outline</span> Perlu Revisi
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">24 Feb 2025</span>
<span class="font-label-sm text-label-sm text-error font-medium">09:30 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-lg bg-error text-on-error font-label-sm text-label-sm font-semibold hover:bg-error/90 shadow-sm transition-all inline-flex items-center gap-1" onclick="toggleRevisionRow('revision-banner-1')">
<span>Revisi Ulang</span>
<span class="material-symbols-outlined text-[16px]">expand_more</span>
</button>
</div>
</td>
</tr>
<!-- Expandable Operator Revision Note for Row 2 -->
<tr class="bg-error-container/20" id="revision-banner-1">
<td class="p-space-lg" colspan="6">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-error text-on-error flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">rate_review</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Catatan Operator Kurikulum</span>
<span class="text-on-surface-variant font-label-sm text-label-sm">(Kak Dinda • 24 Feb 2025, 09:30 WIB)</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1 italic">
                      “Mohon sesuaikan resolusi diagram layout pada halaman 4 dan 7 agar tidak pecah saat diproyeksikan di kelas tatap muka. Sertakan juga lembar kunci jawaban latihan formatif pada lampiran terakhir sebelum diajukan kembali ya, Pak.”
                    </p>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0 self-end md:self-center">
<button class="px-space-md py-2 rounded-xl bg-jk-blue text-jk-white font-label-md text-label-md font-semibold hover:bg-jk-blue/90 shadow-sm transition-all flex items-center gap-1" onclick="openUploadModal()">
<span class="material-symbols-outlined text-[18px]">upload_file</span>
<span>Upload Berkas Revisi</span>
</button>
<button class="px-space-md py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold transition-all">
                    Balas Pesan
                  </button>
</div>
</div>
</td>
</tr>
<!-- Row 3: Published (ZIP Starter Code) -->
<tr class="materi-data-row hover:bg-surface-container-lowest/80 transition-colors" data-status="published">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-secondary-container/40 text-on-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">folder_zip</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-jk-blue cursor-pointer">
                    Lembar Kerja Siswa: Praktik Layout 12 Kolom
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">CSS-Grid-Starter.zip</span>
<span>•</span>
<span>12.4 MB</span>
<span>•</span>
<span>Termasuk Aset Gambar</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Development Dasar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 3</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-tertiary">code</span> Starter Code ZIP
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Published
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">24 Feb 2025</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">14:00 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-surface-container transition-colors" title="Unduh Berkas">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold transition-colors">
                  Perbarui Versi
                </button>
</div>
</td>
</tr>
<!-- Row 4: Published (Video MP4) -->
<tr class="materi-data-row hover:bg-surface-container-lowest/80 transition-colors" data-status="published">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-secondary-container/40 text-on-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">play_circle</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-jk-blue cursor-pointer">
                    Rekaman Live Coding &amp; Solusi Latihan Sesi 3
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">Sesi-03-Rec-FullHD.mp4</span>
<span>•</span>
<span>450 MB</span>
<span>•</span>
<span>Durasi 58:20 Menit</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Development Dasar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 3</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-surface-tint">videocam</span> Video Rekaman
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Published
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">20 Feb 2025</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">18:30 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-sm text-label-sm font-semibold transition-colors">
                  Putar Video
                </button>
</div>
</td>
</tr>
<!-- Row 5: Perlu Revisi 2 -->
<tr class="materi-data-row bg-error-container/5 hover:bg-error-container/15 transition-colors" data-status="revisi">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">slideshow</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-error cursor-pointer">
                    Slide Sesi 6: CSS Transitions &amp; Keyframes
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">Anim-Sesi-06.pdf</span>
<span>•</span>
<span>18.1 MB</span>
<span>•</span>
<span>28 Halaman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Web Development Dasar</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 3</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-error">picture_as_pdf</span> Slide Presentasi
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">error_outline</span> Perlu Revisi
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">23 Feb 2025</span>
<span class="font-label-sm text-label-sm text-error font-medium">11:20 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-error font-label-sm text-label-sm font-semibold transition-colors inline-flex items-center gap-1" onclick="toggleRevisionRow('revision-banner-2')">
<span>Catatan</span>
<span class="material-symbols-outlined text-[16px]">chat_bubble_outline</span>
</button>
<button class="px-3 py-1.5 rounded-lg bg-error text-on-error font-label-sm text-label-sm font-semibold hover:bg-error/90 transition-colors" onclick="openUploadModal()">
                  Upload Ulang
                </button>
</div>
</td>
</tr>
<!-- Expandable Operator Revision Note for Row 5 -->
<tr class="hidden bg-error-container/20" id="revision-banner-2">
<td class="p-space-lg" colspan="6">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-start gap-3">
<div class="w-8 h-8 rounded-full bg-error text-on-error flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">rate_review</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">Catatan Operator Kurikulum</span>
<span class="text-on-surface-variant font-label-sm text-label-sm">(Kak Yoga • 23 Feb 2025, 11:20 WIB)</span>
</div>
<p class="font-body-md text-body-md text-on-surface mt-1 italic">
                      “Tambahkan tautan contoh CodePen interaktif di slide 14 agar siswa dapat langsung bereksperimen dengan cubic-bezier curve tanpa harus mengetik ulang dari awal.”
                    </p>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0">
<button class="px-space-md py-2 rounded-xl bg-jk-blue text-jk-white font-label-md text-label-md font-semibold hover:bg-jk-blue/90 shadow-sm transition-all" onclick="openUploadModal()">
                    Upload Revisi CodePen
                  </button>
</div>
</div>
</td>
</tr>
<!-- Row 6: Draft -->
<tr class="materi-data-row hover:bg-surface-container-lowest/80 transition-colors" data-status="draft">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">edit_note</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-jk-blue cursor-pointer">
                    Modul 3: Logika Percabangan &amp; Operator Kondisi
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">Logika-Percabangan-Draft.docx</span>
<span>•</span>
<span>2.1 MB</span>
<span>•</span>
<span>16 Halaman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Logika Pemrograman &amp; Scratch</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 2</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-jk-blue">article</span> Dokumen Interaktif
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">edit</span> Draft
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">22 Feb 2025</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">18:20 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="px-3 py-1.5 rounded-lg bg-jk-blue text-jk-white font-label-sm text-label-sm font-semibold hover:bg-jk-blue/90 shadow-sm transition-all">
                  Ajukan Review
                </button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors" title="Edit Draft">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/20 transition-colors" title="Hapus Draft">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</td>
</tr>
<!-- Row 7: Published (Robotics) -->
<tr class="materi-data-row hover:bg-surface-container-lowest/80 transition-colors" data-status="published">
<td class="py-4 px-space-lg">
<div class="flex items-start gap-3">
<div class="w-10 h-10 rounded-xl bg-secondary-container/40 text-on-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">smart_toy</span>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-on-surface font-semibold hover:text-jk-blue cursor-pointer">
                    Proyek Robotik 1: Wiring Sensor Ultrasonik Arduino
                  </span>
<div class="flex items-center gap-2 mt-0.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="font-mono">Wiring-Ultrasonik-HCSR04.pdf</span>
<span>•</span>
<span>8.5 MB</span>
<span>•</span>
<span>18 Halaman</span>
</div>
</div>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md font-semibold text-on-surface">Robotik &amp; IoT Starter</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Batch 1</span>
</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm font-medium text-jk-navy">
<span class="material-symbols-outlined text-[16px] text-error">picture_as_pdf</span> Panduan PDF
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Published
              </span>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">15 Feb 2025</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">16:45 WIB</span>
</div>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-2">
<button class="p-1.5 rounded-lg text-on-surface-variant hover:text-jk-blue hover:bg-surface-container transition-colors" title="Unduh Berkas">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold transition-colors">
                  Lihat Berkas
                </button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Section 4: Empty State (Initially Hidden, Toggleable via Simulator Switch) -->
<div class="hidden bg-surface-container-lowest rounded-2xl shadow-sm p-12 mb-space-lg text-center flex flex-col items-center justify-center" id="empty-state-container">
<div class="w-24 h-24 rounded-full bg-primary-fixed/40 flex items-center justify-center text-jk-blue mb-space-md">
<span class="material-symbols-outlined text-[48px]">library_books</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface max-w-md">
      Belum Ada Materi Pembelajaran
    </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-lg mt-space-xs leading-relaxed">
      Materi pembelajaran, modul ajar, dan rekaman kelas yang kamu unggah akan melewati tahap kurasi oleh tim kurator Kitajago sebelum otomatis tampil di portal siswa.
    </p>
<div class="mt-space-lg flex items-center gap-space-md">
<button class="inline-flex items-center gap-space-xs px-space-lg py-3 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold shadow-md hover:shadow-lg hover:brightness-105 transition-all" onclick="openUploadModal()">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">add_circle</span>
<span>+ Upload Materi Pertama</span>
</button>
<button class="px-space-md py-3 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold transition-all" onclick="toggleViewMode('data')">
        Kembali ke Data
      </button>
</div>
</div>
<!-- Section 5: Pagination & Footer Controls -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md font-label-md text-label-md text-on-surface-variant" id="pagination-container">
<div class="flex items-center gap-2">
<span>Menampilkan</span>
<span class="font-semibold text-on-surface">1 - 7</span>
<span>dari</span>
<span class="font-semibold text-on-surface">12</span>
<span>materi</span>
</div>
<div class="flex items-center gap-space-md">
<!-- Rows per page selector -->
<div class="flex items-center gap-2">
<span class="text-label-sm font-label-sm">Tampilkan:</span>
<div class="relative">
<select class="appearance-none bg-surface-container-lowest pl-3 pr-7 py-1 rounded-lg font-label-sm text-label-sm text-on-surface border border-outline-variant/30 outline-none">
<option selected="">10 per halaman</option>
<option>20 per halaman</option>
<option>50 per halaman</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-1.5 top-1/2 -translate-y-1/2 text-outline text-[16px]">expand_more</span>
</div>
</div>
<!-- Pagination Buttons -->
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant/50 cursor-not-allowed font-medium" disabled="">
          Sebelumnya
        </button>
<button class="w-8 h-8 rounded-lg bg-jk-blue text-jk-white font-bold flex items-center justify-center shadow-sm">
          1
        </button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-medium flex items-center justify-center transition-colors">
          2
        </button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-low font-medium transition-colors">
          Selanjutnya
        </button>
</div>
</div>
</div>
<!-- Section 6: Upload Materi Modal Simulation -->
<div class="fixed inset-0 z-50 hidden items-center justify-center bg-jk-navy/60 backdrop-blur-sm p-4 overflow-y-auto" id="upload-modal">
<div class="bg-surface-container-lowest w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden my-8 border border-outline-variant/20 flex flex-col">
<!-- Modal Header -->
<div class="p-space-lg bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-jk-blue text-jk-white flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">cloud_upload</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Upload Materi Baru</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Dokumen akan masuk ke antrean verifikasi tim kurasi.</p>
</div>
</div>
<button class="w-8 h-8 rounded-full bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors" onclick="closeUploadModal()">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Modal Body -->
<div class="p-space-lg flex flex-col gap-space-md">
<!-- Field 1: Judul Materi -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md font-semibold text-on-surface">Judul Materi Pembelajaran <span class="text-error">*</span></label>
<input class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-outline-variant/30 text-on-surface font-body-sm text-body-sm focus:border-jk-blue focus:bg-surface-container-lowest outline-none transition-all" placeholder="Contoh: Modul 6: CSS Animation &amp; Transitions" type="text"/>
</div>
<!-- Field 2: Target Batch Belajar -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md font-semibold text-on-surface">Pilih Batch Belajar <span class="text-error">*</span></label>
<div class="relative">
<select class="w-full appearance-none px-4 py-2.5 rounded-xl bg-surface-container-low border border-outline-variant/30 text-on-surface font-body-sm text-body-sm focus:border-jk-blue focus:bg-surface-container-lowest outline-none transition-all">
<option>Web Development Dasar (Batch 3)</option>
<option>Logika Pemrograman &amp; Scratch (Batch 2)</option>
<option>Robotik &amp; IoT Starter (Batch 1)</option>
<option>Python Sains Data (Batch 1)</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-outline text-[18px]">expand_more</span>
</div>
</div>
<!-- Field 3: Format / Tipe Berkas (Radio Selection) -->
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md font-semibold text-on-surface">Format / Kategori Konten <span class="text-error">*</span></label>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
<label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors border border-transparent has-[:checked]:border-jk-blue has-[:checked]:bg-primary-fixed/20">
<input checked="" class="accent-jk-blue w-4 h-4" name="format_type" type="radio"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Slide / PDF</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Presentasi materi</span>
</div>
</label>
<label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors border border-transparent has-[:checked]:border-jk-blue has-[:checked]:bg-primary-fixed/20">
<input class="accent-jk-blue w-4 h-4" name="format_type" type="radio"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Video Kelas</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">MP4 atau WebM</span>
</div>
</label>
<label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors border border-transparent has-[:checked]:border-jk-blue has-[:checked]:bg-primary-fixed/20">
<input class="accent-jk-blue w-4 h-4" name="format_type" type="radio"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Starter Code</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">ZIP / Berkas Proyek</span>
</div>
</label>
</div>
</div>
<!-- Field 4: Drag & Drop Dropzone Area -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md font-semibold text-on-surface">Berkas Dokumen <span class="text-error">*</span></label>
<div class="border-2 border-dashed border-outline-variant rounded-2xl p-6 text-center bg-surface-container-low/50 hover:bg-surface-container-low flex flex-col items-center justify-center cursor-pointer transition-all">
<div class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-jk-blue mb-2">
<span class="material-symbols-outlined text-[28px]">file_upload</span>
</div>
<span class="font-label-md text-label-md font-bold text-on-surface">Tarik &amp; lepas berkas ke sini, atau klik untuk telusuri</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Mendukung format PDF, PPTX, MP4, ZIP (Maksimal ukuran berkas: 50 MB)</span>
</div>
</div>
<!-- Field 5: Catatan Pengantar Guru -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md font-semibold text-on-surface">Catatan Tambahan untuk Operator Kurator (Opsional)</label>
<textarea class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-outline-variant/30 text-on-surface font-body-sm text-body-sm focus:border-jk-blue focus:bg-surface-container-lowest outline-none resize-none transition-all" placeholder="Tulis catatan jika ada instruksi khusus, contoh: 'Sudah menyertakan kunci jawaban di slide 25'..." rows="2"></textarea>
</div>
</div>
<!-- Modal Footer -->
<div class="p-space-lg bg-surface-container-low flex flex-wrap items-center justify-between gap-space-sm">
<button class="px-space-md py-2.5 rounded-xl text-on-surface-variant font-label-md text-label-md font-semibold hover:text-on-surface transition-colors" onclick="closeUploadModal()">
          Batal
        </button>
<div class="flex items-center gap-space-sm">
<button class="px-space-md py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container border border-outline-variant/30 text-on-surface font-label-md text-label-md font-semibold transition-colors" onclick="closeUploadModal()">
            Simpan Draft
          </button>
<button class="px-space-lg py-2.5 rounded-xl bg-jk-lime text-jk-blue font-label-md text-label-md font-bold hover:brightness-105 shadow-sm transition-all flex items-center gap-1.5" onclick="closeUploadModal()">
<span class="material-symbols-outlined text-[18px]">publish</span>
<span>Upload &amp; Ajukan Review</span>
</button>
</div>
</div>
</div>
</div>
</div>
</div>
