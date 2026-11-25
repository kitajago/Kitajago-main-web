<div>
  <div class="flex flex-col w-full">
    <div class="px-space-xl py-space-lg flex flex-col gap-space-lg max-w-[1360px] mx-auto w-full">
      <!-- Header Section -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
        <div>
          <div class="flex items-center gap-space-xs mb-1">
            <span
              class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-primary font-label-sm text-label-sm font-semibold tracking-wide uppercase">Operator
              Moderasi</span>
            <span class="text-outline-variant">•</span>
            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Batch Q1 2025</span>
          </div>
          <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Review Materi &amp; Modul Ajar</h1>
          <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
            Kurasi dan validasi kelayakan materi pembelajaran, slide presentasi, dan lembar kerja yang diunggah oleh
            guru pengampu sebelum dapat diakses oleh siswa.
          </p>
        </div>
        <div class="flex items-center gap-space-sm flex-wrap">
          <button
            class="px-4 py-2.5 rounded-xl bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container-highest transition-all flex items-center gap-1.5 shadow-sm"
            id="toggle-empty-btn" onclick="toggleEmptyState()">
            <span class="material-symbols-outlined text-[18px]">developer_mode</span>
            <span id="btn-toggle-text">Simulasi Empty State</span>
          </button>
          <button
            class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-[0_4px_14px_rgba(3,53,154,0.22)] hover:bg-primary-container transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">rule_folder</span>
            <span>Pedoman Kurasi (SOP)</span>
          </button>
        </div>
      </div>
      <!-- SLA Warning Alert Banner -->
      <div
        class="p-space-md rounded-2xl bg-error-container text-on-error-container shadow-[0_2px_12px_rgba(186,26,26,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
        <div class="flex items-center gap-space-md">
          <div class="w-10 h-10 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">timer_off</span>
          </div>
          <div>
            <div class="font-title-md text-title-md font-bold leading-snug">2 materi telah menunggu lebih dari 2 hari
              (&gt;48 jam SLA)</div>
            <div class="font-body-sm text-body-sm opacity-90">SLA batas moderasi adalah 1x24 jam sejak diajukan oleh
              guru. Prioritaskan item terlama di bawah ini.</div>
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button
            class="px-3.5 py-1.5 rounded-xl bg-on-error-container text-on-error font-label-sm text-label-sm font-bold hover:opacity-90 transition-all flex items-center gap-1"
            onclick="filterOldestSLA()">
            <span>Fokuskan 2 Materi SLA</span>
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
          </button>
        </div>
      </div>
      <!-- Quick Filter Cards / Metrics -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
        <!-- Card 1 -->
        <button
          class="p-space-md rounded-2xl bg-surface-container-lowest text-left shadow-[0_2px_12px_rgba(27,70,109,0.05)] hover:shadow-[0_8px_24px_rgba(3,53,154,0.08)] transition-all cursor-pointer relative overflow-hidden group"
          id="metric-card-all" onclick="setActiveFilter('all')">
          <div class="flex items-center justify-between mb-2">
            <span
              class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">Semua
              Pengajuan</span>
            <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
              <span class="material-symbols-outlined text-[18px]">folder_copy</span>
            </div>
          </div>
          <div class="font-headline-md text-headline-md font-bold text-on-surface">12 <span
              class="font-body-sm text-body-sm text-on-surface-variant font-normal">Berkas</span></div>
          <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Total masuk kurasi modul semester ini
          </div>
          <div class="h-1 w-full bg-surface-container-high rounded-full mt-3 overflow-hidden">
            <div class="h-full bg-primary rounded-full w-full"></div>
          </div>
        </button>
        <!-- Card 2: Active / Primary -->
        <button
          class="p-space-md rounded-2xl bg-surface-container-lowest text-left shadow-[0_4px_16px_rgba(3,53,154,0.1)] transition-all cursor-pointer relative overflow-hidden group bg-gradient-to-br from-surface-container-lowest via-surface-container-lowest to-jk-blue-08"
          id="metric-card-waiting" onclick="setActiveFilter('waiting')">
          <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-1.5">
              <span class="font-label-sm text-label-sm text-primary font-bold uppercase tracking-wider">Menunggu
                Review</span>
              <span class="w-2 h-2 rounded-full bg-error animate-ping"></span>
            </div>
            <div class="w-8 h-8 rounded-lg bg-primary text-on-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">pending_actions</span>
            </div>
          </div>
          <div class="font-headline-md text-headline-md font-bold text-primary">4 <span
              class="font-body-sm text-body-sm text-primary font-medium">Berkas Aktif</span></div>
          <div class="font-label-sm text-label-sm text-error font-semibold mt-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[14px]">warning</span>
            <span>2 butuh tindakan segera (Overdue)</span>
          </div>
          <div class="h-1 w-full bg-surface-container-high rounded-full mt-3 overflow-hidden">
            <div class="h-full bg-secondary-container rounded-full w-2/3"></div>
          </div>
        </button>
        <!-- Card 3 -->
        <button
          class="p-space-md rounded-2xl bg-surface-container-lowest text-left shadow-[0_2px_12px_rgba(27,70,109,0.05)] hover:shadow-[0_8px_24px_rgba(3,53,154,0.08)] transition-all cursor-pointer relative overflow-hidden group"
          id="metric-card-revision" onclick="setActiveFilter('revision')">
          <div class="flex items-center justify-between mb-2">
            <span
              class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">Perlu
              Revisi</span>
            <div class="w-8 h-8 rounded-lg bg-error-container text-on-error-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">edit_note</span>
            </div>
          </div>
          <div class="font-headline-md text-headline-md font-bold text-on-surface">2 <span
              class="font-body-sm text-body-sm text-on-surface-variant font-normal">Berkas</span></div>
          <div class="font-label-sm text-label-sm text-on-surface-variant mt-1">Catatan koreksi terkirim ke pengampu
          </div>
          <div class="h-1 w-full bg-surface-container-high rounded-full mt-3 overflow-hidden">
            <div class="h-full bg-error rounded-full w-1/4"></div>
          </div>
        </button>
        <!-- Card 4 -->
        <button
          class="p-space-md rounded-2xl bg-surface-container-lowest text-left shadow-[0_2px_12px_rgba(27,70,109,0.05)] hover:shadow-[0_8px_24px_rgba(3,53,154,0.08)] transition-all cursor-pointer relative overflow-hidden group"
          id="metric-card-published" onclick="setActiveFilter('published')">
          <div class="flex items-center justify-between mb-2">
            <span
              class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">Published
              / Disetujui</span>
            <div
              class="w-8 h-8 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">verified</span>
            </div>
          </div>
          <div class="font-headline-md text-headline-md font-bold text-on-surface">6 <span
              class="font-body-sm text-body-sm text-on-surface-variant font-normal">Berkas</span></div>
          <div class="font-label-sm text-label-sm text-secondary font-semibold mt-1">Telah sinkron ke portal siswa</div>
          <div class="h-1 w-full bg-surface-container-high rounded-full mt-3 overflow-hidden">
            <div class="h-full bg-secondary rounded-full w-4/5"></div>
          </div>
        </button>
      </div>
      <!-- Filters & Search Toolbar -->
      <div
        class="p-space-md rounded-2xl bg-surface-container-lowest shadow-[0_2px_12px_rgba(27,70,109,0.04)] flex flex-col gap-space-md">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
          <!-- Search bar -->
          <div class="relative flex-1 min-w-[260px]">
            <span
              class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
            <input
              class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-low transition-colors"
              id="search-input" onkeyup="handleSearch(this.value)"
              placeholder="Cari judul materi, topik, atau kata kunci..." type="text" />
          </div>
          <!-- Filter Dropdowns -->
          <div class="flex items-center gap-space-sm flex-wrap">
            <!-- Filter Batch -->
            <div class="relative">
              <select
                class="h-11 px-3.5 pr-8 rounded-xl bg-surface text-on-surface font-label-sm text-label-sm font-medium appearance-none cursor-pointer focus:outline-none"
                id="filter-batch" onchange="applyFilters()">
                <option value="all">Semua Batch</option>
                <option value="Robotik &amp; IoT Starter — Batch 2">Robotik &amp; IoT — B2</option>
                <option value="Matematika &amp; Numerasi — Batch 1">Matematika &amp; Numerasi — B1</option>
                <option value="Web Development Dasar — Batch 3">Web Development Dasar — B3</option>
              </select>
              <span
                class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-outline">expand_more</span>
            </div>
            <!-- Filter Guru -->
            <div class="relative">
              <select
                class="h-11 px-3.5 pr-8 rounded-xl bg-surface text-on-surface font-label-sm text-label-sm font-medium appearance-none cursor-pointer focus:outline-none"
                id="filter-teacher" onchange="applyFilters()">
                <option value="all">Semua Guru</option>
                <option value="Hendra Wijaya, S.T">Hendra Wijaya, S.T</option>
                <option value="Ratna Sari, M.Pd">Ratna Sari, M.Pd</option>
                <option value="Budi Santoso, M.Kom">Budi Santoso, M.Kom</option>
              </select>
              <span
                class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-outline">expand_more</span>
            </div>
            <!-- Filter Format File -->
            <div class="relative">
              <select
                class="h-11 px-3.5 pr-8 rounded-xl bg-surface text-on-surface font-label-sm text-label-sm font-medium appearance-none cursor-pointer focus:outline-none"
                id="filter-type" onchange="applyFilters()">
                <option value="all">Semua Format</option>
                <option value="PDF">PDF / Modul</option>
                <option value="PPTX">Slide Presentasi</option>
                <option value="MP4">Video Tutorial</option>
                <option value="Quiz">Lembar Quiz</option>
              </select>
              <span
                class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-outline">expand_more</span>
            </div>
            <!-- Sort Select -->
            <div class="relative">
              <select
                class="h-11 px-3.5 pr-8 rounded-xl bg-surface-container text-primary font-label-sm text-label-sm font-bold appearance-none cursor-pointer focus:outline-none"
                id="filter-sort" onchange="applySorting()">
                <option value="oldest">Urutkan: Pengajuan Terlama (FIFO)</option>
                <option value="newest">Urutkan: Pengajuan Terbaru</option>
                <option value="sla">Urutkan: Waktu Tunggu Kritis</option>
              </select>
              <span
                class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-primary">swap_vert</span>
            </div>
            <!-- Reset Filter -->
            <button
              class="h-11 w-11 rounded-xl bg-surface text-on-surface-variant flex items-center justify-center hover:bg-surface-container transition-all"
              onclick="resetFilters()" title="Reset Filter">
              <span class="material-symbols-outlined text-[18px]">restart_alt</span>
            </button>
          </div>
        </div>
        <!-- Quick status tags active view -->
        <div class="flex items-center gap-2 pt-1 border-t-0 flex-wrap">
          <span class="font-label-sm text-label-sm text-outline font-medium">Filter Aktif:</span>
          <span
            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-medium"
            id="active-tag-status">
            Status: Menunggu Review
            <span class="material-symbols-outlined text-[14px] cursor-pointer"
              onclick="setActiveFilter('all')">close</span>
          </span>
          <span
            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm">
            SLA Sort: Prioritas Antrean Terlama
          </span>
        </div>
      </div>
      <!-- Main Table Container -->
      <div class="rounded-2xl bg-surface-container-lowest shadow-[0_2px_14px_rgba(27,70,109,0.05)] overflow-hidden"
        id="table-wrapper">
        <!-- Table content -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr
                class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase font-bold tracking-wider">
                <th class="py-4 px-space-md">Judul Materi &amp; Topik</th>
                <th class="py-4 px-space-md">Guru Pengampu</th>
                <th class="py-4 px-space-md">Batch &amp; Program</th>
                <th class="py-4 px-space-md">Tipe Berkas</th>
                <th class="py-4 px-space-md">Tanggal &amp; Antrean</th>
                <th class="py-4 px-space-md">Status</th>
                <th class="py-4 px-space-md text-right">Aksi Operator</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-transparent font-body-sm text-body-sm text-on-surface" id="material-tbody">
              <!-- Row 1: CRITICAL SLA OVERDUE -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low bg-error-container/20"
                data-batch="Robotik &amp; IoT Starter — Batch 2" data-sla="critical" data-status="waiting"
                data-teacher="Hendra Wijaya, S.T" data-type="PDF">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
                    </div>
                    <div>
                      <div
                        class="font-title-md text-[15px] font-bold text-primary group-hover:text-primary-container leading-snug">
                        Modul 04: Hardware Prototyping &amp; Sensor Ultrasonik Arduino</div>
                      <div class="font-body-sm text-[13px] text-on-surface-variant mt-0.5 line-clamp-1">Kode Sumber C++
                        &amp; Skema Rangkaian Fritzing</div>
                      <div class="flex items-center gap-2 mt-1.5">
                        <span
                          class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-sm text-[11px] font-bold flex items-center gap-1">
                          <span class="material-symbols-outlined text-[12px]">schedule</span> Menunggu 3 Hari (&gt;48
                          Jam SLA)
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm font-bold text-[12px]">
                      HW</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Hendra Wijaya, S.T</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Mentor Robotik &amp; IoT</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Robotik
                    &amp; IoT Starter — B2</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-error">description</span>
                    <span class="font-semibold">PDF</span>
                    <span class="text-outline text-[11px]">8.4 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">23 Feb 2025 • 09:15 WIB</div>
                  <div class="font-label-sm text-[11px] text-error font-bold">72 jam yang lalu</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Review
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-jk-lime text-primary font-label-sm text-label-sm font-bold hover:brightness-105 shadow-sm transition-all flex items-center gap-1"
                      onclick="openReviewModal('Modul 04: Hardware Prototyping &amp; Sensor Ultrasonik Arduino', 'Hendra Wijaya, S.T', 'PDF', '8.4 MB', 'https://kitajago.id/cdn/docs/modul-04-robotik.pdf')">
                      <span class="material-symbols-outlined text-[16px]">rate_review</span>
                      <span>Review</span>
                    </button>
                    <button
                      class="w-9 h-9 rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors"
                      onclick="quickPreview('Modul 04: Hardware Prototyping')" title="Quick Preview Berkas">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Row 2: CRITICAL SLA OVERDUE -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low bg-error-container/10"
                data-batch="Matematika &amp; Numerasi — Batch 1" data-sla="critical" data-status="waiting"
                data-teacher="Ratna Sari, M.Pd" data-type="PPTX">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                      <span class="material-symbols-outlined text-[20px]">slideshow</span>
                    </div>
                    <div>
                      <div
                        class="font-title-md text-[15px] font-bold text-primary group-hover:text-primary-container leading-snug">
                        Slide Sesi 3: Persamaan Linear Dua Variabel &amp; Metode Eliminasi</div>
                      <div class="font-body-sm text-[13px] text-on-surface-variant mt-0.5 line-clamp-1">Slide Presentasi
                        interaktif 34 Halaman dengan Animasi Grafik</div>
                      <div class="flex items-center gap-2 mt-1.5">
                        <span
                          class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-sm text-[11px] font-bold flex items-center gap-1">
                          <span class="material-symbols-outlined text-[12px]">schedule</span> Menunggu 2 Hari (&gt;48
                          Jam SLA)
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm font-bold text-[12px]">
                      RS</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Ratna Sari, M.Pd</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Pengampu Utama Matematika</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Matematika
                    &amp; Numerasi — B1</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-primary">co_present</span>
                    <span class="font-semibold">PPTX</span>
                    <span class="text-outline text-[11px]">14.2 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">24 Feb 2025 • 11:30 WIB</div>
                  <div class="font-label-sm text-[11px] text-error font-bold">48 jam yang lalu</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Review
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-jk-lime text-primary font-label-sm text-label-sm font-bold hover:brightness-105 shadow-sm transition-all flex items-center gap-1"
                      onclick="openReviewModal('Slide Sesi 3: Persamaan Linear Dua Variabel &amp; Metode Eliminasi', 'Ratna Sari, M.Pd', 'PPTX', '14.2 MB', 'https://kitajago.id/cdn/slides/sesi-3-linear.pptx')">
                      <span class="material-symbols-outlined text-[16px]">rate_review</span>
                      <span>Review</span>
                    </button>
                    <button
                      class="w-9 h-9 rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors"
                      onclick="quickPreview('Slide Sesi 3')" title="Quick Preview Berkas">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Row 3: Recent waiting -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low"
                data-batch="Web Development Dasar — Batch 3" data-sla="normal" data-status="waiting"
                data-teacher="Budi Santoso, M.Kom" data-type="PDF">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-surface-container text-primary flex items-center justify-center shrink-0 mt-0.5">
                      <span class="material-symbols-outlined text-[20px]">terminal</span>
                    </div>
                    <div>
                      <div
                        class="font-title-md text-[15px] font-bold text-primary group-hover:text-primary-container leading-snug">
                        Lab Sheet 06: Mini Project Interactive Quiz App &amp; API Integration</div>
                      <div class="font-body-sm text-[13px] text-on-surface-variant mt-0.5 line-clamp-1">Panduan Hands-on
                        Coding JavaScript &amp; Checklist Evaluasi Siswa</div>
                      <div class="flex items-center gap-2 mt-1.5">
                        <span
                          class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[11px] font-medium flex items-center gap-1">
                          <span class="material-symbols-outlined text-[12px]">schedule</span> Menunggu 18 Jam
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-sm font-bold text-[12px]">
                      BS</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Budi Santoso, M.Kom</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Lead Mentor Web Dev</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Web
                    Development Dasar — B3</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-error">description</span>
                    <span class="font-semibold">PDF</span>
                    <span class="text-outline text-[11px]">3.8 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">Kemarin, 25 Feb • 16:45 WIB</div>
                  <div class="font-label-sm text-[11px] text-on-surface-variant">18 jam lalu (Dalam SLA)</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Review
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container shadow-sm transition-all flex items-center gap-1"
                      onclick="openReviewModal('Lab Sheet 06: Mini Project Interactive Quiz App', 'Budi Santoso, M.Kom', 'PDF', '3.8 MB', 'https://kitajago.id/cdn/labs/quiz-app.pdf')">
                      <span class="material-symbols-outlined text-[16px]">rate_review</span>
                      <span>Review</span>
                    </button>
                    <button
                      class="w-9 h-9 rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors"
                      onclick="quickPreview('Lab Sheet 06')" title="Quick Preview Berkas">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Row 4: Recent waiting -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low"
                data-batch="Robotik &amp; IoT Starter — Batch 2" data-sla="normal" data-status="waiting"
                data-teacher="Hendra Wijaya, S.T" data-type="MP4">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 mt-0.5">
                      <span class="material-symbols-outlined text-[20px]">smart_display</span>
                    </div>
                    <div>
                      <div
                        class="font-title-md text-[15px] font-bold text-primary group-hover:text-primary-container leading-snug">
                        Video Penjelasan: Pengenalan Komponen Mikrokontroler ESP32</div>
                      <div class="font-body-sm text-[13px] text-on-surface-variant mt-0.5 line-clamp-1">Video Tutorial
                        Pra-Sesi Durasi 12 Menit dengan Subtitle ID</div>
                      <div class="flex items-center gap-2 mt-1.5">
                        <span
                          class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[11px] font-medium flex items-center gap-1">
                          <span class="material-symbols-outlined text-[12px]">schedule</span> Menunggu 6 Jam
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm font-bold text-[12px]">
                      HW</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Hendra Wijaya, S.T</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Mentor Robotik &amp; IoT</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Robotik
                    &amp; IoT Starter — B2</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-secondary">movie</span>
                    <span class="font-semibold">MP4</span>
                    <span class="text-outline text-[11px]">120 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">Hari Ini • 08:20 WIB</div>
                  <div class="font-label-sm text-[11px] text-on-surface-variant">6 jam lalu (Baru)</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu Review
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary-container shadow-sm transition-all flex items-center gap-1"
                      onclick="openReviewModal('Video Penjelasan: Pengenalan Komponen Mikrokontroler ESP32', 'Hendra Wijaya, S.T', 'MP4', '120 MB', 'https://kitajago.id/cdn/videos/esp32-intro.mp4')">
                      <span class="material-symbols-outlined text-[16px]">rate_review</span>
                      <span>Review</span>
                    </button>
                    <button
                      class="w-9 h-9 rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors"
                      onclick="quickPreview('Video ESP32')" title="Quick Preview Berkas">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Row 5: Perlu Revisi -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low"
                data-batch="Matematika &amp; Numerasi — Batch 1" data-sla="none" data-status="revision"
                data-teacher="Ratna Sari, M.Pd" data-type="Quiz">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-error-container text-on-error-container flex items-center justify-center shrink-0 mt-0.5">
                      <span class="material-symbols-outlined text-[20px]">quiz</span>
                    </div>
                    <div>
                      <div class="font-title-md text-[15px] font-bold text-on-surface leading-snug">Quiz Modul 02:
                        Logika Pemecahan Masalah Aljabar</div>
                      <div
                        class="p-2 rounded-lg bg-surface-container-high text-error font-body-sm text-[12px] mt-1 flex items-start gap-1.5">
                        <span class="material-symbols-outlined text-[14px] shrink-0 mt-0.5">info</span>
                        <span>Catatan Operator: Format kunci jawaban terpotong pada soal nomor 7 &amp; diagram pecahan
                          kabur.</span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm font-bold text-[12px]">
                      RS</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Ratna Sari, M.Pd</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Pengampu Utama Matematika</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Matematika
                    &amp; Numerasi — B1</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-error">assignment</span>
                    <span class="font-semibold">Quiz (PDF)</span>
                    <span class="text-outline text-[11px]">1.2 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">22 Feb 2025</div>
                  <div class="font-label-sm text-[11px] text-on-surface-variant">Revisi diminta 23 Feb</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Perlu Revisi
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-surface-container-high text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container-highest transition-all flex items-center gap-1"
                      onclick="alert('Membuka catatan riwayat revisi modul untuk Bu Ratna Sari.')">
                      <span class="material-symbols-outlined text-[16px]">notes</span>
                      <span>Lihat Catatan</span>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Row 6: Published -->
              <tr class="material-row group transition-colors hover:bg-surface-container-low"
                data-batch="Web Development Dasar — Batch 3" data-sla="none" data-status="published"
                data-teacher="Budi Santoso, M.Kom" data-type="PPTX">
                <td class="py-4 px-space-md min-w-[320px]">
                  <div class="flex items-start gap-space-sm">
                    <div
                      class="w-9 h-9 rounded-xl bg-surface-container text-secondary flex items-center justify-center shrink-0 mt-0.5">
                      <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    </div>
                    <div>
                      <div class="font-title-md text-[15px] font-bold text-on-surface leading-snug">Slide Sesi 5:
                        Responsive Web Layout dengan CSS Grid &amp; Flexbox</div>
                      <div class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">Materi visual + link
                        repositori contoh GitHub Starter</div>
                      <div class="flex items-center gap-2 mt-1.5">
                        <span
                          class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-semibold flex items-center gap-1">
                          <span class="material-symbols-outlined text-[12px]">done_all</span> Disetujui Operator: Sari
                          H.
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <div
                      class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-sm font-bold text-[12px]">
                      BS</div>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-surface">Budi Santoso, M.Kom</div>
                      <div class="font-label-sm text-[11px] text-on-surface-variant">Lead Mentor Web Dev</div>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-2.5 py-1 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-label-sm font-medium">Web
                    Development Dasar — B3</span>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px] text-primary">co_present</span>
                    <span class="font-semibold">PDF</span>
                    <span class="text-outline text-[11px]">18.5 MB</span>
                  </div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <div class="font-label-sm text-label-sm font-medium text-on-surface">20 Feb 2025</div>
                  <div class="font-label-sm text-[11px] text-secondary font-bold">Disetujui 21 Feb 2025</div>
                </td>
                <td class="py-4 px-space-md whitespace-nowrap">
                  <span
                    class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Published
                  </span>
                </td>
                <td class="py-4 px-space-md text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-1.5">
                    <button
                      class="px-3.5 py-2 rounded-xl bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold hover:bg-surface-container-high transition-all flex items-center gap-1"
                      onclick="alert('Membuka materi live di LMS Siswa.')">
                      <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                      <span>Lihat Modul</span>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Pagination & Summary -->
        <div
          class="p-space-md bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-md">
          <div class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
            <span>Menampilkan <span class="font-bold text-on-surface">1–6</span> dari <span
                class="font-bold text-on-surface">12</span> berkas diajukan</span>
            <span class="text-outline-variant">•</span>
            <div class="flex items-center gap-1">
              <span>Per halaman:</span>
              <select class="bg-surface rounded-lg px-2 py-0.5 text-on-surface font-medium focus:outline-none">
                <option>10</option>
                <option>20</option>
                <option>50</option>
              </select>
            </div>
          </div>
          <div class="flex items-center gap-1">
            <button
              class="w-8 h-8 rounded-lg bg-surface flex items-center justify-center text-outline hover:text-on-surface disabled:opacity-40 transition-colors"
              disabled="">
              <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>
            <button
              class="w-8 h-8 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-bold shadow-sm">1</button>
            <button
              class="w-8 h-8 rounded-lg bg-surface text-on-surface-variant hover:bg-surface-container font-label-sm text-label-sm font-medium transition-colors">2</button>
            <button
              class="w-8 h-8 rounded-lg bg-surface flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors">
              <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </button>
          </div>
        </div>
      </div>
      <!-- Empty State Container (Hidden by default, toggleable via button) -->
      <div
        class="hidden p-space-xl rounded-2xl bg-surface-container-lowest text-center shadow-[0_2px_14px_rgba(27,70,109,0.05)] flex-col items-center justify-center py-16"
        id="empty-state-view">
        <div class="w-20 h-20 rounded-2xl bg-jk-blue-08 text-primary flex items-center justify-center mb-4">
          <span class="material-symbols-outlined text-[44px]">task_alt</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Tidak ada materi yang menunggu review</h3>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto mb-6">
          Luar biasa! Semua pengajuan materi modul ajar telah dikurasi dan disetujui untuk dapat diakses oleh peserta
          kelas.
        </p>
        <div class="flex items-center gap-space-sm justify-center">
          <button
            class="px-5 py-2.5 rounded-xl bg-surface-container text-on-surface font-label-md text-label-md font-semibold hover:bg-surface-container-high transition-all flex items-center gap-2"
            onclick="setActiveFilter('published')">
            <span class="material-symbols-outlined text-[18px]">history_edu</span>
            <span>Lihat Riwayat Modul Disetujui</span>
          </button>
          <button
            class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary-container transition-all"
            onclick="toggleEmptyState()">
            Kembali ke Antrean
          </button>
        </div>
      </div>
      <!-- SOP Guidance & Review Checklist Banner -->
      <div
        class="p-space-lg rounded-2xl bg-surface-container-low shadow-[0_1px_8px_rgba(27,70,109,0.03)] grid grid-cols-1 lg:grid-cols-3 gap-space-lg items-center">
        <div class="lg:col-span-2">
          <div
            class="flex items-center gap-2 text-primary font-label-sm text-label-sm font-bold uppercase tracking-wider mb-1">
            <span class="material-symbols-outlined text-[18px]">verified_user</span>
            <span>Standar Operasional Prosedur (SOP) Moderasi Modul</span>
          </div>
          <h4 class="font-title-md text-title-md text-on-surface font-bold">Kriteria Kelayakan Konten Sebelum
            Diterbitkan ke Siswa</h4>
          <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 mb-4">
            Maksimal SLA review berkas adalah 1x24 jam sejak waktu pengajuan. Pastikan setiap poin di samping
            terverifikasi dengan cermat.
          </p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-on-surface-variant font-label-sm text-label-sm">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
              <span>Bebas hak cipta pihak ketiga / watermark non-lisensi</span>
            </div>
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
              <span>Resolusi teks tajam, font terbaca jelas di layar HP</span>
            </div>
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
              <span>Kunci jawaban soal latihan lengkap &amp; terpisah di rubrik</span>
            </div>
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">check_circle</span>
              <span>Tautan eksternal (GitHub/Figma/Drive) dapat diakses publik</span>
            </div>
          </div>
        </div>
        <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between h-full">
          <div class="flex items-center justify-between mb-3">
            <span class="font-label-sm text-label-sm font-bold text-on-surface">Statistik Kecepatan Operator</span>
            <span
              class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Bagus</span>
          </div>
          <div class="space-y-3">
            <div>
              <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant mb-1">
                <span>Rata-rata Waktu Tanggap</span>
                <span class="font-bold text-primary">14.2 Jam</span>
              </div>
              <div class="h-2 w-full bg-surface-container rounded-full overflow-hidden">
                <div class="h-full bg-secondary rounded-full" style="width: 78%;"></div>
              </div>
            </div>
            <div
              class="flex items-center justify-between pt-2 border-t-0 text-on-surface-variant font-label-sm text-label-sm">
              <span>Kepatuhan SLA Minggu Ini</span>
              <span class="font-bold text-on-surface">88.5% (Target 95%)</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Review Modal / Drawer (Hidden by default, triggered on Review button) -->
    <div class="fixed inset-0 z-50 hidden items-center justify-center bg-inverse-surface/60 backdrop-blur-sm p-4"
      id="review-modal">
      <div
        class="w-full max-w-2xl bg-surface-container-lowest rounded-2xl shadow-[0_20px_50px_rgba(3,53,154,0.2)] overflow-hidden flex flex-col max-h-[921px]">
        <!-- Modal Header -->
        <div class="p-space-lg bg-surface-container-low flex items-start justify-between gap-4">
          <div>
            <div class="flex items-center gap-2 mb-1">
              <span
                class="px-2 py-0.5 rounded-md bg-primary text-on-primary font-label-sm text-[11px] font-bold uppercase"
                id="modal-type-badge">PDF</span>
              <span class="font-label-sm text-label-sm text-outline" id="modal-size-badge">8.4 MB</span>
            </div>
            <h3 class="font-title-md text-title-md font-bold text-primary leading-tight" id="modal-title">Judul Materi
              Pengajuan</h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5" id="modal-teacher">Pengampu: Hendra
              Wijaya, S.T</p>
          </div>
          <button
            class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors"
            onclick="closeReviewModal()">
            <span class="material-symbols-outlined text-[20px]">close</span>
          </button>
        </div>
        <!-- Modal Body -->
        <div class="p-space-lg overflow-y-auto space-y-4">
          <!-- Checklist Moderasi Form -->
          <div class="p-4 rounded-xl bg-surface-container-low space-y-2.5">
            <div class="font-label-md text-label-md font-bold text-on-surface mb-1">Checklist Kelayakan Konten:</div>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input checked="" class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" id="check-copyright"
                type="checkbox" />
              <span class="font-body-sm text-body-sm text-on-surface">Materi original / tidak melanggar hak cipta</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input checked="" class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" id="check-format"
                type="checkbox" />
              <span class="font-body-sm text-body-sm text-on-surface">Format berkas sesuai standar kurikulum
                Kitajago</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input class="w-4 h-4 rounded text-primary focus:ring-0 accent-primary" id="check-answer"
                type="checkbox" />
              <span class="font-body-sm text-body-sm text-on-surface">Kunci evaluasi / lembar jawaban tersedia
                lengkap</span>
            </label>
          </div>
          <!-- Feedback notes to teacher -->
          <div>
            <label class="block font-label-md text-label-md font-bold text-on-surface mb-1.5" for="review-feedback">
              Catatan Review untuk Guru Pengampu:
            </label>
            <textarea
              class="w-full p-3 rounded-xl bg-surface text-on-surface font-body-sm text-body-sm placeholder:text-outline focus:outline-none"
              id="review-feedback"
              placeholder="Tulis catatan jika ada koreksi atau instruksi revisi (opsional bila disetujui langsung)..."
              rows="3"></textarea>
          </div>
        </div>
        <!-- Modal Footer -->
        <div
          class="p-space-lg bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-md">
          <button
            class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-error-container text-on-error-container font-label-md text-label-md font-bold hover:brightness-95 transition-all flex items-center justify-center gap-1.5"
            onclick="requestRevisionAction()">
            <span class="material-symbols-outlined text-[18px]">edit_note</span>
            <span>Minta Revisi ke Guru</span>
          </button>
          <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <button
              class="px-4 py-2.5 rounded-xl bg-surface-container-high text-on-surface font-label-md text-label-md font-medium hover:bg-surface-container-highest transition-colors"
              onclick="closeReviewModal()">
              Batal
            </button>
            <button
              class="px-5 py-2.5 rounded-xl bg-jk-lime text-primary font-label-md text-label-md font-bold hover:brightness-105 shadow-[0_4px_14px_rgba(151,222,46,0.3)] transition-all flex items-center justify-center gap-1.5"
              onclick="approveMaterialAction()">
              <span class="material-symbols-outlined text-[18px]">verified</span>
              <span>Setujui &amp; Publish Materi</span>
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Toast Notification Template -->
    <div
      class="fixed bottom-6 right-6 z-50 hidden px-5 py-3 rounded-xl bg-inverse-surface text-inverse-on-surface shadow-[0_12px_32px_rgba(0,0,0,0.18)] items-center gap-3"
      id="toast-notif">
      <span class="material-symbols-outlined text-secondary-container" id="toast-icon">check_circle</span>
      <span class="font-label-md text-label-md font-medium" id="toast-text">Materi berhasil diperbarui.</span>
    </div>
  </div>
  <script>
    let isSimulatedEmpty = false;
    let currentActiveFilter = 'waiting';

    function showToast(message, isError = false) {
      const toast = document.getElementById('toast-notif');
      const toastText = document.getElementById('toast-text');
      const toastIcon = document.getElementById('toast-icon');

      toastText.innerText = message;
      if (isError) {
        toastIcon.innerText = 'warning';
        toastIcon.className = 'material-symbols-outlined text-error';
      } else {
        toastIcon.innerText = 'check_circle';
        toastIcon.className = 'material-symbols-outlined text-secondary-container';
      }

      toast.classList.remove('hidden');
      toast.classList.add('flex');

      setTimeout(() => {
        toast.classList.add('hidden');
        toast.classList.remove('flex');
      }, 3200);
    }

    function toggleEmptyState() {
      isSimulatedEmpty = !isSimulatedEmpty;
      const tableWrapper = document.getElementById('table-wrapper');
      const emptyStateView = document.getElementById('empty-state-view');
      const toggleBtnText = document.getElementById('btn-toggle-text');

      if (isSimulatedEmpty) {
        tableWrapper.classList.add('hidden');
        emptyStateView.classList.remove('hidden');
        emptyStateView.classList.add('flex');
        toggleBtnText.innerText = 'Tampilkan Berkas Normal';
        showToast('Mode simulasi status kosong aktif.');
      } else {
        tableWrapper.classList.remove('hidden');
        emptyStateView.classList.add('hidden');
        emptyStateView.classList.remove('flex');
        toggleBtnText.innerText = 'Simulasi Empty State';
        showToast('Daftar antrean materi ditampilkan.');
      }
    }

    function setActiveFilter(filterType) {
      currentActiveFilter = filterType;
      const rows = document.querySelectorAll('.material-row');
      const activeTagStatus = document.getElementById('active-tag-status');

      // Reset card highlight outlines
      ['all', 'waiting', 'revision', 'published'].forEach(id => {
        const card = document.getElementById('metric-card-' + id);
        if (card) {
          if (id === filterType) {
            card.classList.add('ring-2', 'ring-primary');
          } else {
            card.classList.remove('ring-2', 'ring-primary');
          }
        }
      });

      // Update active filter pill tag text
      const labels = {
        'all': 'Status: Semua Pengajuan (12)',
        'waiting': 'Status: Menunggu Review (4)',
        'revision': 'Status: Perlu Revisi (2)',
        'published': 'Status: Published / Disetujui (6)'
      };
      activeTagStatus.innerHTML = (labels[filterType] || filterType) + ' <span class="material-symbols-outlined text-[14px] cursor-pointer" onclick="setActiveFilter(\'all\')">close</span>';

      // Show or hide rows
      rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (filterType === 'all' || rowStatus === filterType) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });

      if (isSimulatedEmpty) {
        toggleEmptyState();
      }
    }

    function filterOldestSLA() {
      setActiveFilter('waiting');
      const rows = document.querySelectorAll('.material-row');
      rows.forEach(row => {
        const isSLA = row.getAttribute('data-sla') === 'critical';
        row.style.display = isSLA ? '' : 'none';
      });
      document.getElementById('active-tag-status').innerHTML = 'Status: Kritis Overdue SLA (>48 Jam) <span class="material-symbols-outlined text-[14px] cursor-pointer" onclick="setActiveFilter(\'waiting\')">close</span>';
      showToast('Menampilkan 2 berkas yang melebihi batas waktu SLA.');
    }

    function applyFilters() {
      const batchVal = document.getElementById('filter-batch').value;
      const teacherVal = document.getElementById('filter-teacher').value;
      const typeVal = document.getElementById('filter-type').value;
      const rows = document.querySelectorAll('.material-row');

      rows.forEach(row => {
        const rowBatch = row.getAttribute('data-batch') || '';
        const rowTeacher = row.getAttribute('data-teacher') || '';
        const rowType = row.getAttribute('data-type') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchBatch = (batchVal === 'all' || rowBatch.includes(batchVal));
        const matchTeacher = (teacherVal === 'all' || rowTeacher.includes(teacherVal));
        const matchType = (typeVal === 'all' || rowType.includes(typeVal));
        const matchStatus = (currentActiveFilter === 'all' || rowStatus === currentActiveFilter);

        if (matchBatch && matchTeacher && matchType && matchStatus) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    function handleSearch(query) {
      const q = query.toLowerCase();
      const rows = document.querySelectorAll('.material-row');
      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    }

    function applySorting() {
      const sortVal = document.getElementById('filter-sort').value;
      const tbody = document.getElementById('material-tbody');
      const rows = Array.from(tbody.querySelectorAll('.material-row'));

      if (sortVal === 'oldest' || sortVal === 'sla') {
        rows.sort((a, b) => {
          const aCrit = a.getAttribute('data-sla') === 'critical' ? -1 : 1;
          const bCrit = b.getAttribute('data-sla') === 'critical' ? -1 : 1;
          return aCrit - bCrit;
        });
      } else {
        rows.reverse();
      }

      rows.forEach(r => tbody.appendChild(r));
      showToast('Urutan tabel diperbarui.');
    }

    function resetFilters() {
      document.getElementById('filter-batch').value = 'all';
      document.getElementById('filter-teacher').value = 'all';
      document.getElementById('filter-type').value = 'all';
      document.getElementById('filter-sort').value = 'oldest';
      document.getElementById('search-input').value = '';
      setActiveFilter('waiting');
      showToast('Semua parameter filter telah dikembalikan.');
    }

    function openReviewModal(title, teacher, type, size, fileUrl) {
      document.getElementById('modal-title').innerText = title;
      document.getElementById('modal-teacher').innerText = 'Pengampu: ' + teacher;
      document.getElementById('modal-type-badge').innerText = type;
      document.getElementById('modal-size-badge').innerText = size;
      document.getElementById('review-feedback').value = '';

      const modal = document.getElementById('review-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeReviewModal() {
      const modal = document.getElementById('review-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function approveMaterialAction() {
      closeReviewModal();
      showToast('Materi telah berhasil diverifikasi dan dipublikasikan ke siswa!');
    }

    function requestRevisionAction() {
      const notes = document.getElementById('review-feedback').value.trim();
      if (!notes) {
        alert('Silakan tuliskan catatan koreksi untuk guru pengampu sebelum meminta revisi.');
        return;
      }
      closeReviewModal();
      showToast('Catatan revisi telah dikirimkan ke guru pengampu.', true);
    }

    function quickPreview(title) {
      showToast('Membuka pratinjau dokumen: ' + title);
    }

    // Initial Filter State
    document.addEventListener('DOMContentLoaded', () => {
      setActiveFilter('waiting');
    });
  </script>
</div>