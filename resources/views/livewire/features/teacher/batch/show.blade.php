<div>
    <div class="flex flex-col w-full">
        @if($feedbackMessage)<span data-swal-notification hidden>{{ $feedbackMessage }}</span>@endif


        <!-- Back Navigation & Breadcrumb -->
        <div class="flex items-center justify-between pb-5">
            <div class="flex items-center gap-3">
                <a wire:navigate href="{{ route('teacher.batch.index') }}" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors no-underline flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm uppercase tracking-wider text-[11px] font-bold">Portal Guru</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                        <span class="font-label-sm text-on-surface-variant text-[12px]">Detail Penugasan Batch</span>
                    </div>
                    <h2 class="font-headline-sm text-primary font-bold tracking-tight">
                        {{ $batch->name }}
                    </h2>
                </div>
            </div>
            <a wire:navigate href="{{ route('teacher.batch.index') }}" class="px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold transition-colors no-underline">
                Kembali ke Daftar Batch
            </a>
        </div>

        <!-- Top Context Header Card -->
        <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm mb-space-lg relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-jk-blue-08 rounded-full pointer-events-none blur-2xl"></div>
            <div class="absolute right-48 -bottom-20 w-44 h-44 bg-jk-lime-20 rounded-full pointer-events-none blur-xl"></div>
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-space-lg relative z-10">
                <!-- Title & Badges -->
                <div class="flex flex-col max-w-2xl min-w-0">
                    <div class="flex flex-wrap items-center gap-space-sm mb-space-xs">
                        <span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-xs font-semibold tracking-wide">
                            {{ $course?->category ?? 'Akademik' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full {{ $batch->statusBadgeClasses() }} font-label-sm text-xs font-semibold">
                            @if($batch->status === 'active')
                                <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                            @endif
                            {{ $batch->statusLabel() }}
                        </span>
                        <span class="font-label-sm text-xs text-on-surface-variant flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-outline">verified</span>
                            ID: {{ $batch->batch_code ?: 'BATCH-'.$batch->id }}
                        </span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight leading-tight">
                        {{ $course?->name ?? 'Program Belajar' }}
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                        {{ $course?->description ?? $batch->description ?? 'Kurikulum pelatihan terstruktur dengan sesi interaktif bersama mentor pengajar.' }}
                    </p>

                    <!-- Metadata Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md mt-space-md pt-space-md bg-surface-container-low/70 rounded-xl p-space-md">
                        <div class="flex items-start gap-space-xs">
                            <span class="material-symbols-outlined text-[20px] text-jk-navy mt-0.5">calendar_month</span>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-xs text-on-surface-variant">Periode Pelaksanaan</span>
                                <span class="font-label-md text-sm text-on-surface font-semibold">{{ $batch->formattedPeriod() }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-xs">
                            <span class="material-symbols-outlined text-[20px] text-jk-navy mt-0.5">schedule</span>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-xs text-on-surface-variant">Jadwal Rutin</span>
                                <span class="font-label-md text-sm text-on-surface font-semibold">{{ $batch->schedule_info ?: 'Jadwal fleksibel' }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-xs">
                            <span class="material-symbols-outlined text-[20px] text-jk-navy mt-0.5">group</span>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-xs text-on-surface-variant">Total Peserta</span>
                                <span class="font-label-md text-sm text-on-surface font-semibold">{{ $batch->students->count() }} dari {{ $batch->quota }} kursi</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-space-xs">
                            <span class="material-symbols-outlined text-[20px] text-jk-green mt-0.5">support_agent</span>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-xs text-on-surface-variant">Operator Pembuat</span>
                                <span class="font-label-md text-sm text-jk-blue font-semibold">{{ $batch->creator?->name ?? 'Operator Akademik' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons & Next Room Alert -->
                <div class="flex flex-col sm:items-end gap-space-sm shrink-0">
                    @php
                        $activeZoom = $nextSession?->zoom_link ?? $batch->zoom_link;
                    @endphp

                    @if($activeZoom)
                        <div class="flex flex-col items-end">
                            <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-sm px-space-lg py-3 rounded-xl bg-jk-lime text-primary font-headline-sm text-sm font-bold hover:bg-secondary-fixed transition-all shadow-md group no-underline"
                               href="{{ $activeZoom }}" target="_blank" rel="noopener">
                                <span class="material-symbols-outlined text-[22px] text-primary group-hover:scale-110 transition-transform">videocam</span>
                                <span>Masuk Zoom Mengajar</span>
                            </a>
                            <span class="font-label-sm text-xs text-on-surface-variant mt-1.5 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span>
                                @if($nextSession)
                                    Sesi {{ $nextSession->session_number }}: {{ $nextSession->date ? $nextSession->date->format('d M') : '' }} ({{ substr((string)$nextSession->start_time, 0, 5) }} WIB)
                                @else
                                    Tautan Zoom tersedia
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center gap-space-xs w-full sm:w-auto justify-end">
                            <button type="button"
                                    x-data
                                    @click="navigator.clipboard.writeText('{{ $activeZoom }}').then(() => $dispatch('show-toast', { message: 'Tautan Zoom berhasil disalin ke clipboard!' }))"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-jk-blue font-label-md text-xs transition-colors shadow-sm"
                                    title="Salin Tautan Zoom">
                                <span class="material-symbols-outlined text-[16px]">content_copy</span>
                                <span>Salin Tautan Ruang Virtual</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Interactive Navigation Tabs -->
        <div class="flex items-center gap-space-xs bg-surface-container-lowest p-1.5 rounded-xl shadow-sm mb-space-lg overflow-x-auto">
            <button wire:click="switchTab('tab-ringkasan')" type="button" class="px-space-md py-2 rounded-lg font-label-md text-xs font-semibold transition-all whitespace-nowrap flex items-center gap-space-xs {{ $activeTab === 'tab-ringkasan' ? 'bg-jk-blue text-jk-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                <span>Ringkasan</span>
            </button>
            <button wire:click="switchTab('tab-jadwal')" type="button" class="px-space-md py-2 rounded-lg font-label-md text-xs font-medium transition-all whitespace-nowrap flex items-center gap-space-xs {{ $activeTab === 'tab-jadwal' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined text-[18px]">event_note</span>
                <span>Jadwal &amp; Sesi</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'tab-jadwal' ? 'bg-white/20 text-white' : 'bg-surface-container-high text-on-surface' }}">{{ $totalSessions }}</span>
            </button>
            <button wire:click="switchTab('tab-materi')" type="button" class="px-space-md py-2 rounded-lg font-label-md text-xs font-medium transition-all whitespace-nowrap flex items-center gap-space-xs {{ $activeTab === 'tab-materi' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined text-[18px]">menu_book</span>
                <span>Materi &amp; Modul</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'tab-materi' ? 'bg-white/20 text-white' : 'bg-surface-container-high text-on-surface' }}">{{ $materials->count() }}</span>
            </button>
            <button wire:click="switchTab('tab-peserta')" type="button" class="px-space-md py-2 rounded-lg font-label-md text-xs font-medium transition-all whitespace-nowrap flex items-center gap-space-xs {{ $activeTab === 'tab-peserta' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined text-[18px]">school</span>
                <span>Peserta</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'tab-peserta' ? 'bg-white/20 text-white' : 'bg-surface-container-high text-on-surface' }}">{{ $batch->students->count() }}</span>
            </button>
        </div>

        @if($activeTab === 'tab-ringkasan')
            <!-- TAB 1: RINGKASAN CONTENT -->
            <div class="flex flex-col gap-space-lg">
                <!-- Stat Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                    <div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface-variant">Kuota Peserta</span>
                            <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-jk-blue">
                                <span class="material-symbols-outlined text-[20px]">people</span>
                            </div>
                        </div>
                        <div class="mt-space-md">
                            <div class="flex items-baseline gap-space-xs">
                                <span class="font-display-lg text-2xl font-bold text-on-surface">{{ $batch->quota }}</span>
                                <span class="font-label-sm text-xs text-on-surface-variant">Siswa Terdaftar</span>
                            </div>
                            <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-space-xs overflow-hidden">
                                <div class="bg-jk-blue h-full rounded-full" style="width: {{ min(100, round($batch->students->count() * 100 / max(1, $batch->quota))) }}%"></div>
                            </div>
                            <span class="font-label-sm text-[11px] text-jk-green font-semibold mt-1.5 inline-block">{{ $batch->students->count() }} kursi terisi</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface-variant">Progres Pertemuan</span>
                            <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-jk-navy">
                                <span class="material-symbols-outlined text-[20px]">view_timeline</span>
                            </div>
                        </div>
                        <div class="mt-space-md">
                            <div class="flex items-baseline gap-space-xs">
                                <span class="font-display-lg text-2xl font-bold text-on-surface">{{ $completedSessions }}</span>
                                <span class="font-label-sm text-xs text-on-surface-variant">/ {{ $totalSessions }} Sesi Tuntas</span>
                            </div>
                            <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-space-xs overflow-hidden">
                                <div class="bg-jk-lime h-full rounded-full" style="width: {{ $progressPct }}%"></div>
                            </div>
                            <span class="font-label-sm text-[11px] text-on-surface-variant font-medium mt-1.5 inline-block">{{ $progressPct }}% Kurikulum Selesai</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface-variant">Modul &amp; Materi Ajar</span>
                            <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-jk-blue">
                                <span class="material-symbols-outlined text-[20px]">library_books</span>
                            </div>
                        </div>
                        <div class="mt-space-md">
                            <div class="flex items-baseline gap-space-xs">
                                <span class="font-display-lg text-2xl font-bold text-jk-blue">{{ $materials->count() }}</span>
                                <span class="font-label-sm text-xs text-on-surface-variant">Berkas Materi</span>
                            </div>
                            <button wire:click="switchTab('tab-materi')" type="button" class="text-xs font-semibold text-jk-blue hover:underline mt-2 inline-block">
                                Kelola Modul Kelas →
                            </button>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-[20px] p-space-md shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs text-on-surface-variant">Status Batch</span>
                            <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-jk-green">
                                <span class="material-symbols-outlined text-[20px]">verified</span>
                            </div>
                        </div>
                        <div class="mt-space-md">
                            <span class="inline-block px-3 py-1 rounded-full {{ $batch->statusBadgeClasses() }} text-xs font-bold">
                                {{ $batch->statusLabel() }}
                            </span>
                            <p class="font-body-sm text-[11px] text-on-surface-variant mt-2">
                                PIC: {{ $batch->creator?->name ?? 'Operator' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Spotlight: Next Session Spotlight -->
                @if($nextSession)
                    <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden border border-surface-container-high">
                        <div class="flex flex-col gap-2">
                            <div class="flex flex-wrap items-center justify-between gap-space-sm mb-1">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-xs font-bold uppercase tracking-wider">
                                    <span class="w-2 h-2 rounded-full bg-secondary"></span>
                                    Sesi Mengajar Berikutnya
                                </span>
                                <span class="font-label-sm text-xs text-jk-blue font-semibold flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                                    {{ $nextSession->formattedTime() }}
                                </span>
                            </div>
                            <span class="font-label-sm text-xs text-on-surface-variant font-medium">
                                Pertemuan #{{ $nextSession->session_number }} • {{ $nextSession->date ? $nextSession->date->isoFormat('dddd, D MMMM Y') : '-' }}
                            </span>
                            <h2 class="font-headline-md text-lg text-on-surface font-bold">
                                {{ $nextSession->title }}
                            </h2>
                            @if($nextSession->description)
                                <p class="font-body-md text-xs text-on-surface-variant max-w-2xl mt-1">
                                    {{ $nextSession->description }}
                                </p>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-space-md mt-4 pt-3 border-t border-surface-container-high">
                            @if($nextSession->zoom_link)
                                <a class="inline-flex items-center justify-center gap-space-sm px-5 py-2.5 rounded-xl bg-jk-blue hover:bg-primary text-jk-white font-label-md text-xs font-semibold transition-all shadow-sm no-underline"
                                   href="{{ $nextSession->zoom_link }}" target="_blank" rel="noopener">
                                    <span class="material-symbols-outlined text-[18px]">login</span>
                                    <span>Masuk Zoom Sesi Ini</span>
                                </a>
                            @endif
                            <button wire:click="openEditSessionModal({{ $nextSession->id }})" type="button" class="inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-xs font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                <span>Edit Sesi Ini</span>
                            </button>
                            <button wire:click="switchTab('tab-jadwal')" type="button" class="inline-flex items-center justify-center gap-space-sm px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-xs font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">format_list_bulleted</span>
                                <span>Lihat Seluruh Sesi</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        @elseif($activeTab === 'tab-jadwal')
            <!-- TAB 2: JADWAL & SESI PEMBELAJARAN (Teacher can add/edit sessions) -->
            <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-surface-container-high">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-headline-sm text-base font-bold text-jk-blue">Jadwal &amp; Sesi Pembelajaran</h3>
                            <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold">Akses Penuh Guru</span>
                        </div>
                        <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                            Sebagai guru pengampu, Anda dapat menambahkan sesi baru, mengatur materi apa saja yang diajarkan, menentukan jam dan tanggal pertemuan.
                        </p>
                    </div>
                    <button wire:click="openCreateSessionModal" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-xs font-bold shadow-sm transition-all shrink-0">
                        <span class="material-symbols-outlined text-[18px]">add_circle</span>
                        <span>+ Tambah Sesi</span>
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low font-label-sm text-jk-navy text-xs uppercase tracking-wider">
                                <th class="py-3 px-4 font-semibold">Sesi</th>
                                <th class="py-3 px-4 font-semibold">Materi / Topik Pembelajaran</th>
                                <th class="py-3 px-4 font-semibold">Jadwal &amp; Jam (WIB)</th>
                                <th class="py-3 px-4 font-semibold">Tautan Zoom</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 text-right font-semibold">Aksi Guru</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-high font-body-sm text-on-surface text-xs">
                            @forelse($sessions as $session)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-4 px-4 font-bold text-jk-navy">
                                        <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary font-headline-sm text-xs font-bold flex items-center justify-center">
                                            #{{ $session->session_number }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-on-surface text-sm">{{ $session->title }}</span>
                                            @if($session->description)
                                                <span class="text-on-surface-variant text-xs line-clamp-1 mt-0.5">{{ $session->description }}</span>
                                            @endif
                                            @if($session->materials->isNotEmpty())
                                                <div class="flex items-center gap-1 text-[11px] text-jk-blue font-semibold mt-1">
                                                    <span class="material-symbols-outlined text-[14px]">attachment</span>
                                                    <span>{{ $session->materials->count() }} Berkas Materi Terlampir</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-jk-navy">{{ $session->date ? $session->date->isoFormat('dddd, D MMM Y') : '-' }}</span>
                                            <span class="text-on-surface-variant">{{ $session->formattedTime() }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if($session->zoom_link)
                                            <a href="{{ $session->zoom_link }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm font-semibold hover:bg-secondary-fixed transition-colors no-underline">
                                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                <span>Buka Zoom</span>
                                            </a>
                                        @else
                                            <span class="text-on-surface-variant italic">Belum ada link</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $session->statusBadgeClasses() }} font-label-sm">
                                            {{ $session->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            <a wire:navigate href="{{ route('teacher.attendance.create', $session) }}" class="p-1.5 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-blue transition-colors no-underline" title="Presensi Sesi">
                                                <span class="material-symbols-outlined text-[18px]">checklist</span>
                                            </a>
                                            <button wire:click="openEditSessionModal({{ $session->id }})" type="button" class="p-1.5 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors" title="Edit Sesi &amp; Jam">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                            </button>
                                            <button wire:click="confirmDeleteSession({{ $session->id }})" type="button" class="p-1.5 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error transition-colors" title="Hapus Sesi">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-on-surface-variant">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-[32px] text-on-surface-variant">calendar_today</span>
                                            <p class="font-title-md text-on-surface font-semibold text-sm">Belum ada sesi di batch ini</p>
                                            <p class="font-body-sm text-xs text-on-surface-variant max-w-sm">
                                                Klik tombol "+ Tambah Sesi" di atas untuk mulai mengisi materi ajar, nomor sesi, dan jam pelaksanaan.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif($activeTab === 'tab-materi')
            <!-- TAB 3: MATERI & MODUL AJAR (Teacher can add materials for this batch) -->
            <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-surface-container-high">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-headline-sm text-base font-bold text-jk-blue">Materi &amp; Modul Ajar Batch Ini</h3>
                            <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">Distribusi Siswa</span>
                        </div>
                        <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                            Unggah slide presentasi, panduan belajar, video materi, atau starter code yang dapat diakses oleh siswa di batch ini.
                        </p>
                    </div>
                    <button wire:click="openCreateMaterialModal" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-jk-blue hover:bg-primary text-white font-label-md text-xs font-semibold shadow-sm transition-all shrink-0">
                        <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
                        <span>+ Unggah Materi Baru</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($materials as $material)
                        <div class="p-4 rounded-xl border border-surface-container-high bg-surface-container-low/40 flex flex-col justify-between gap-3 hover:border-jk-blue/40 transition-all">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container-lowest text-jk-blue font-label-sm text-[11px] font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">{{ $material->typeIcon() }}</span>
                                        <span>{{ $material->typeLabel() }}</span>
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full {{ $material->statusBadgeClasses() }} font-label-sm text-[10px]">
                                        {{ $material->statusLabel() }}
                                    </span>
                                </div>
                                <h4 class="font-title-md text-on-surface font-bold text-sm leading-snug">
                                    {{ $material->title }}
                                </h4>
                                @if($material->session)
                                    <span class="font-label-sm text-[11px] text-primary font-semibold">
                                        Terkait: Sesi #{{ $material->session->session_number }} ({{ $material->session->title }})
                                    </span>
                                @else
                                    <span class="font-label-sm text-[11px] text-on-surface-variant">
                                        Modul Umum Batch
                                    </span>
                                @endif
                                @if($material->description)
                                    <p class="font-body-sm text-xs text-on-surface-variant line-clamp-2">
                                        {{ $material->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-surface-container-high text-xs">
                                <span class="text-on-surface-variant font-medium text-[11px]">
                                    {{ $material->hasStoredFile() ? $material->file_size : ($material->external_link ? 'Tautan eksternal' : 'Perlu unggah ulang') }}
                                </span>
                                <div class="flex items-center gap-1">
                                    @if($material->hasStoredFile())<a href="{{ route('learning.material', $material) }}">Unduh</a>@endif
                                    @if($material->external_link)
                                        <a href="{{ $material->external_link }}" target="_blank" rel="noopener" class="p-1 rounded hover:bg-surface-container text-jk-blue no-underline" title="Buka Tautan">
                                            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                        </a>
                                    @endif
                                    <button wire:click="confirmDeleteMaterial({{ $material->id }})" type="button" class="p-1 rounded hover:bg-error/10 text-error" title="Hapus Materi">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 p-8 text-center text-on-surface-variant flex flex-col items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[32px]">menu_book</span>
                            <p class="font-title-md text-on-surface font-semibold text-sm">Belum Ada Berkas Materi</p>
                            <p class="font-body-sm text-xs max-w-sm">
                                Tambahkan slide, lembar kerja, atau modul materi untuk batch ini dengan menekan tombol "+ Unggah Materi Baru".
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        @elseif($activeTab === 'tab-peserta')
            <!-- TAB 4: PESERTA -->
            <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col gap-4">
                <div class="flex items-center justify-between pb-3 border-b border-surface-container-high">
                    <div>
                        <h3 class="font-headline-sm text-base font-bold text-jk-blue">Informasi Peserta Batch</h3>
                        <p class="font-body-sm text-xs text-on-surface-variant">Informasi kapasitas kelas dan kohort siswa.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-xs font-bold">
                        Kuota: {{ $batch->quota }} Siswa
                    </span>
                </div>

                <div class="p-6 rounded-xl bg-surface-container-low flex flex-col items-center justify-center gap-2 text-center">
                    <span class="material-symbols-outlined text-[36px] text-jk-blue">groups</span>
                    <h4 class="font-title-md text-on-surface font-semibold text-sm">Kohort Kelas {{ $batch->name }}</h4>
                    <p class="font-body-sm text-on-surface-variant text-xs max-w-md">
                        Batch ini memiliki kuota sebesar {{ $batch->quota }} siswa. Presensi dan pencatatan kehadiran dikelola pada menu Absensi.
                    </p>
                    <a wire:navigate href="{{ route('teacher.attendance.index') }}" class="mt-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-jk-blue text-white font-label-md text-xs font-semibold no-underline shadow-sm hover:bg-primary transition-all">
                        <span class="material-symbols-outlined text-[16px]">checklist</span>
                        <span>Buka Rekap Absensi Kelas</span>
                    </a>
                </div>
            </div>
            <section class="rounded-xl bg-white p-5"><h3 class="font-bold">Daftar peserta</h3>
        @forelse($batch->students as $student)<form class="flex flex-wrap items-center gap-3 py-2" wire:key="student-{{ $student->id }}" wire:submit="saveScore({{ $student->id }})"><span>{{ $student->name }} · {{ $student->email }} · Nilai: {{ $student->pivot->final_score ?? 'Belum dinilai' }}</span>
        <label>Nilai akhir<input class="ml-2 w-20 rounded border p-1" type="number" min="0" max="100" wire:model="scores.{{ $student->id }}" required></label><button class="text-jk-blue">Simpan</button></form>@empty <p>Belum ada peserta terdaftar.</p>@endforelse
    </section>
    <livewire:batch-news :batch="$batch"/>
    @endif

        <!-- MODAL: TAMBAH / EDIT SESI PEMBELAJARAN (Teacher) -->
        @if($showSessionModal)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
                <div class="relative w-full max-w-2xl bg-surface-container-lowest rounded-[24px] shadow-2xl my-auto overflow-hidden flex flex-col border border-surface-container-high">
                    <!-- Top Stripe -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

                    <!-- Header -->
                    <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest">
                        <div class="flex flex-col gap-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold uppercase tracking-wider self-start">
                                {{ $editingSessionId ? 'Edit Jadwal & Materi' : 'Tambah Sesi Baru' }}
                            </span>
                            <h3 class="font-headline-sm text-lg font-bold text-jk-blue">
                                {{ $editingSessionId ? 'Perbarui Sesi Pembelajaran' : 'Atur Jadwal & Materi Sesi' }}
                            </h3>
                            <p class="font-body-sm text-xs text-on-surface-variant">Batch: {{ $batch->name }}</p>
                        </div>
                        <button wire:click="closeSessionModal" type="button" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <!-- Body Form -->
                    <form wire:submit="saveSession" class="px-7 py-4 flex flex-col gap-4 max-h-[70vh] overflow-y-auto">
                        <!-- Sesi Number & Title -->
                        <div class="grid grid-cols-12 gap-3">
                            <div class="col-span-12 sm:col-span-3 flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Sesi Ke- *</label>
                                <input wire:model="sessionNumber" type="number" min="1" max="99" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface font-bold text-sm focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionNumber') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-span-12 sm:col-span-9 flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Topik / Materi Pembelajaran *</label>
                                <input wire:model="sessionTitle" type="text" placeholder="Contoh: CSS Flexbox & Responsive Layout" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionTitle') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Date, Start Time, End Time -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Tanggal Pertemuan *</label>
                                <input wire:model="sessionDate" type="date" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionDate') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Jam Mulai (WIB) *</label>
                                <input wire:model="sessionStartTime" type="time" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionStartTime') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Jam Selesai (WIB) *</label>
                                <input wire:model="sessionEndTime" type="time" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionEndTime') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Zoom URL & Meeting ID -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Tautan Zoom (Opsional)</label>
                                <input wire:model="sessionZoomLink" type="text" placeholder="https://zoom.us/j/..." class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                                @error('sessionZoomLink') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Meeting ID (Opsional)</label>
                                <input wire:model="sessionMeetingId" type="text" placeholder="882 1920 4410" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-xs font-semibold text-jk-navy">Ringkasan Materi / Instruksi Sesi (Opsional)</label>
                            <textarea wire:model="sessionDescription" rows="2" placeholder="Tuliskan persiapan murid, modul yang akan dibahas..." class="w-full p-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue resize-none"></textarea>
                        </div>

                        <!-- Footer -->
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high">
                            <button wire:click="closeSessionModal" type="button" class="px-5 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2 rounded-xl bg-jk-lime text-primary font-headline-sm text-xs font-bold shadow-sm hover:shadow-md transition-all">
                                {{ $editingSessionId ? 'Simpan Perubahan' : 'Tambahkan Sesi' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- MODAL: UNGGAH / TAMBAH MATERI AJAR (Teacher) -->
        @if($showMaterialModal)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
                <div class="relative w-full max-w-xl bg-surface-container-lowest rounded-[24px] shadow-2xl my-auto overflow-hidden flex flex-col border border-surface-container-high">
                    <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

                    <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest">
                        <div class="flex flex-col gap-1">
                            <span class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-bold uppercase tracking-wider self-start">
                                Modul &amp; Bahan Belajar
                            </span>
                            <h3 class="font-headline-sm text-lg font-bold text-jk-blue">Unggah Materi untuk {{ $batch->name }}</h3>
                        </div>
                        <button wire:click="closeMaterialModal" type="button" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <form wire:submit="saveMaterial" class="px-7 py-4 flex flex-col gap-4 max-h-[70vh] overflow-y-auto">
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-xs font-semibold text-jk-navy">Judul Modul / Materi *</label>
                            <input wire:model="materialTitle" type="text" placeholder="Contoh: Slide Presentasi Modul 3: CSS Grid Cheatsheet" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-sm focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                            @error('materialTitle') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Tipe Format *</label>
                                <select wire:model="materialType" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue cursor-pointer">
                                    <option value="document">Dokumen Panduan (PDF/DOCX)</option>
                                    <option value="slide">Slide Presentasi (PPTX/PDF)</option>
                                    <option value="video">Video Tutorial (MP4/Link)</option>
                                    <option value="code">Starter Code / Repo (ZIP/Git)</option>
                                    <option value="worksheet">Lembar Kerja (Worksheet)</option>
                                </select>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-xs font-semibold text-jk-navy">Sesi Terkait (Opsional)</label>
                                <select wire:model="materialSessionId" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue cursor-pointer">
                                    <option value="">-- Materi Umum Batch --</option>
                                    @foreach($sessions as $sess)
                                        <option value="{{ $sess->id }}">Sesi #{{ $sess->session_number }}: {{ $sess->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="block font-semibold">Berkas materi (maks. 12 MB)<input wire:model="file" type="file" class="block w-full py-2"></label>
            @error('file')<span role="alert">{{ $message }}</span>@enderror
            <label class="font-label-md text-xs font-semibold text-jk-navy">Tautan / Link Berkas Eksternal (Opsional)</label>
                            <input wire:model="materialLink" type="text" placeholder="https://drive.google.com/... atau tautan materi" class="w-full h-11 px-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
                            @error('materialLink') <span data-swal-validation hidden style="display: none" class="text-error text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-xs font-semibold text-jk-navy">Deskripsi Singkat Materi</label>
                            <textarea wire:model="materialDescription" rows="2" placeholder="Tuliskan tujuan materi ini dan petunjuk untuk siswa..." class="w-full p-3 rounded-xl bg-surface-container-low text-on-surface text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue resize-none"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high">
                            <button wire:click="closeMaterialModal" type="button" class="px-5 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2 rounded-xl bg-jk-blue text-white font-label-md text-xs font-bold shadow-sm hover:bg-primary transition-all">
                                Simpan Materi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- MODAL: KONFIRMASI HAPUS SESI -->
        @if($showDeleteSessionModal)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4">
                <div class="w-full max-w-md bg-surface-container-lowest rounded-2xl p-6 shadow-2xl flex flex-col gap-4">
                    <div class="w-12 h-12 rounded-xl bg-error/10 text-error flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">delete_forever</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-headline-sm text-on-surface font-bold text-base">Hapus Sesi Pembelajaran?</h3>
                        <p class="font-body-sm text-on-surface-variant text-xs">
                            Sesi ini akan dihapus dari kurikulum batch. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high">
                        <button wire:click="cancelDeleteSession" type="button" class="px-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-label-md text-xs font-semibold">
                            Batal
                        </button>
                        <button wire:click="deleteSession" type="button" class="px-5 py-2 rounded-xl bg-error text-white font-headline-sm text-xs font-bold">
                            Ya, Hapus Sesi
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- MODAL: KONFIRMASI HAPUS MATERI -->
        @if($showDeleteMaterialModal)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4">
                <div class="w-full max-w-md bg-surface-container-lowest rounded-2xl p-6 shadow-2xl flex flex-col gap-4">
                    <div class="w-12 h-12 rounded-xl bg-error/10 text-error flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">delete_forever</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-headline-sm text-on-surface font-bold text-base">Hapus Berkas Materi?</h3>
                        <p class="font-body-sm text-on-surface-variant text-xs">
                            Materi ajar ini akan dihapus dari batch siswa.
                        </p>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high">
                        <button wire:click="cancelDeleteMaterial" type="button" class="px-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-label-md text-xs font-semibold">
                            Batal
                        </button>
                        <button wire:click="deleteMaterial" type="button" class="px-5 py-2 rounded-xl bg-error text-white font-headline-sm text-xs font-bold">
                            Ya, Hapus Materi
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
