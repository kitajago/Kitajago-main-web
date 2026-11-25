<div>
    <div class="flex flex-col w-full">
        <div class="max-w-[1160px] w-full mx-auto flex flex-col gap-space-xl">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-space-lg">
                <div class="flex flex-col max-w-2xl">
                    <div class="flex items-center gap-space-sm mb-space-xs">
                        <span class="px-space-sm py-0.5 rounded-full bg-primary/10 text-jk-blue font-label-sm text-label-sm font-semibold tracking-wide uppercase">
                            PORTAL GURU • PRESENSI
                        </span>
                        <span class="inline-flex items-center gap-1 text-jk-navy/70 font-label-sm text-label-sm font-medium">
                            <span class="material-symbols-outlined text-[14px] text-jk-green">verified</span>
                            SOP Terintegrasi v2.4
                        </span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-jk-blue tracking-tight leading-tight">
                        Absensi &amp; Presensi Sesi Mengajar
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
                        Kelola pencatatan kehadiran peserta setiap sesi webinar. Pastikan presensi diisi tepat waktu maksimal 1x24 jam setelah sesi selesai sebelum terkunci otomatis oleh sistem.
                    </p>
                </div>

                <!-- Header Quick Actions -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm">
                    <a wire:navigate href="{{ route('teacher.attendance.history') }}" class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl bg-surface-container text-jk-navy hover:bg-surface-variant transition-colors font-label-md text-label-md font-semibold no-underline">
                        <span class="material-symbols-outlined text-[18px]">table_chart</span>
                        <span>Riwayat Matriks</span>
                    </a>
                    @if($urgentSession)
                        <a wire:navigate href="{{ route('teacher.attendance.create', $urgentSession) }}" class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl bg-jk-lime text-jk-blue hover:opacity-90 font-label-md text-label-md font-bold shadow-sm transition-all no-underline">
                            <span class="material-symbols-outlined text-[18px]">bolt</span>
                            <span>Isi Sesi {{ $urgentSession->session_number }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Alert Banner Peringatan Tenggat (Deadline Warning) -->
            @if($urgentSession)
                <div class="rounded-[20px] bg-error-container/40 p-space-md shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md" id="urgent-alert">
                    <div class="flex items-start gap-space-md">
                        <div class="w-10 h-10 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[24px]">timer_off</span>
                        </div>
                        <div class="flex flex-col">
                            <div class="flex items-center gap-2">
                                <span class="font-headline-sm text-headline-sm text-on-error-container text-[16px] leading-tight font-bold">
                                    Sesi Selesai Menunggu Input Presensi
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-error text-on-error text-[10px] font-bold tracking-wider uppercase">
                                    Darurat
                                </span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                <strong>Sesi {{ $urgentSession->session_number }}: {{ $urgentSession->title }}</strong> ({{ $urgentSession->batch->name }}) telah selesai. Segera input kehadiran peserta agar rekap wali murid dan monitoring operator terupdate.
                            </p>
                        </div>
                    </div>
                    <a wire:navigate href="{{ route('teacher.attendance.create', $urgentSession) }}" class="shrink-0 px-space-md py-space-xs rounded-xl bg-jk-lime text-jk-blue hover:opacity-90 font-label-md text-label-md font-bold shadow-sm inline-flex items-center gap-1.5 transition-transform active:scale-95 no-underline">
                        <span>Isi Sesi {{ $urgentSession->session_number }} Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            @endif

            <!-- Metric Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <!-- Card: Perlu Tindakan -->
                <div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-error/5 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between">
                        <span class="font-label-md text-label-md text-on-surface-variant font-medium">Perlu Tindakan</span>
                        <span class="w-9 h-9 rounded-xl bg-error-container text-error flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                        </span>
                    </div>
                    <div class="mt-space-md">
                        <div class="flex items-baseline gap-2">
                            <span class="font-display-lg text-display-lg text-error">{{ $unfilledCount }}</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
                        </div>
                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-error-container/60 text-error font-label-sm text-label-sm font-semibold mt-1">
                            @if($unfilledCount > 0)
                                <span class="w-1.5 h-1.5 rounded-full bg-error animate-ping"></span>
                            @endif
                            <span>Belum Diisi Guru</span>
                        </div>
                    </div>
                </div>

                <!-- Card: Sudah Diisi -->
                <div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-jk-lime/10 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between">
                        <span class="font-label-md text-label-md text-on-surface-variant font-medium">Sudah Diisi (Lengkap)</span>
                        <span class="w-9 h-9 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">task_alt</span>
                        </span>
                    </div>
                    <div class="mt-space-md">
                        <div class="flex items-baseline gap-2">
                            <span class="font-display-lg text-display-lg text-jk-navy">{{ $filledCount }}</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
                        </div>
                        <div class="flex items-center gap-2 mt-1 text-on-secondary-container font-label-sm text-label-sm font-medium">
                            <span class="material-symbols-outlined text-[16px] text-jk-green">trending_up</span>
                            <span>Rata-rata: <strong>{{ $averageAttendanceRate }}%</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Card: Terkunci (Final) -->
                <div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-primary/5 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between">
                        <span class="font-label-md text-label-md text-on-surface-variant font-medium">Terkunci (Final)</span>
                        <span class="w-9 h-9 rounded-xl bg-surface-container-high text-on-surface-variant flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">lock</span>
                        </span>
                    </div>
                    <div class="mt-space-md">
                        <div class="flex items-baseline gap-2">
                            <span class="font-display-lg text-display-lg text-on-surface-variant">{{ $lockedCount }}</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">Sesi</span>
                        </div>
                        <div class="flex items-center gap-1.5 mt-1 text-on-surface-variant font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[14px]">archive</span>
                            <span>Arsip Sistem Selesai</span>
                        </div>
                    </div>
                </div>

                <!-- Card: Total Terjadwal -->
                <div class="rounded-[20px] bg-surface-container-lowest p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-jk-blue/5 group-hover:scale-110 transition-transform"></div>
                    <div class="flex items-center justify-between">
                        <span class="font-label-md text-label-md text-on-surface-variant font-medium">Total Sesi Terjadwal</span>
                        <span class="w-9 h-9 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">event_available</span>
                        </span>
                    </div>
                    <div class="mt-space-md">
                        <div class="flex items-baseline gap-2">
                            <span class="font-display-lg text-display-lg text-jk-blue">{{ $totalSessionsCount }}</span>
                            <span class="font-label-md text-label-md text-on-surface-variant">Sesi Mengajar</span>
                        </div>
                        <div class="flex items-center gap-1 mt-1 text-jk-navy font-label-sm text-label-sm">
                            <span>{{ $batches->count() }} Batch Ditugaskan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Integrated Filter & Search Toolbar -->
            <div class="rounded-[20px] bg-surface-container-lowest p-space-md shadow-sm flex flex-col gap-space-md">
                <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
                    <!-- Batch Selector Dropdown -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-sm">
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wider">Batch:</span>
                        <div class="relative w-full sm:w-auto min-w-[280px]">
                            <select wire:model.live="selectedBatch" class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 pr-10 rounded-xl outline-none focus:bg-surface-container focus:ring-2 focus:ring-jk-blue/20 transition-all cursor-pointer">
                                <option value="all">Semua Batch ({{ $batches->count() }} Batch)</option>
                                @foreach($batches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-3 top-2.5 text-on-surface-variant text-[20px]">expand_more</span>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative flex-1 max-w-md">
                        <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[20px]">search</span>
                        <input wire:model.live.debounce.300ms="search" class="w-full bg-surface-container-low pl-10 pr-space-md py-2.5 rounded-xl text-on-surface placeholder:text-outline font-body-sm text-body-sm outline-none focus:bg-surface-container focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Cari sesi, topik, batch..." type="text"/>
                    </div>
                </div>

                <!-- Filter Tabs Status Absensi -->
                <div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
                    <button wire:click="setTab('all')" class="px-space-md py-1.5 rounded-full font-label-md text-label-md font-semibold transition-all {{ $activeTab === 'all' ? 'bg-jk-blue text-jk-white shadow-sm' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        Semua ({{ $totalSessionsCount }})
                    </button>
                    <button wire:click="setTab('unfilled')" class="px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium transition-all flex items-center gap-1.5 {{ $activeTab === 'unfilled' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        <span class="w-2 h-2 rounded-full bg-error"></span>
                        <span>Belum Diisi ({{ $unfilledCount }})</span>
                    </button>
                    <button wire:click="setTab('filled')" class="px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium transition-all flex items-center gap-1.5 {{ $activeTab === 'filled' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        <span class="w-2 h-2 rounded-full bg-jk-green"></span>
                        <span>Sudah Diisi ({{ $filledCount }})</span>
                    </button>
                    <button wire:click="setTab('locked')" class="px-space-md py-1.5 rounded-full font-label-md text-label-md font-medium transition-all flex items-center gap-1.5 {{ $activeTab === 'locked' ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        <span class="material-symbols-outlined text-[14px]">lock</span>
                        <span>Terkunci ({{ $lockedCount }})</span>
                    </button>
                </div>
            </div>

            <!-- Main Table Container -->
            <div class="rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col" id="table-container">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/70 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                                <th class="py-space-md px-space-lg">Sesi &amp; Topik</th>
                                <th class="py-space-md px-space-md">Batch Kelas</th>
                                <th class="py-space-md px-space-md">Jadwal &amp; Waktu</th>
                                <th class="py-space-md px-space-md">Status Sesi</th>
                                <th class="py-space-md px-space-md">Status Absensi</th>
                                <th class="py-space-md px-space-md">Kehadiran</th>
                                <th class="py-space-md px-space-lg text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm text-body-sm text-on-surface divide-y divide-surface-container" id="attendance-tbody">
                            @forelse($sessions as $session)
                                @php
                                    $isFilled = $session->attendance_status === 'filled';
                                    $isLocked = $session->isAttendanceLocked();
                                    $hadirCount = $session->attendances->where('status', 'hadir')->count();
                                    $totalStudents = $session->batch->students->count() ?: $session->attendances->count();
                                    $rate = $session->attendances->count() > 0 ? (int) round(($hadirCount / $session->attendances->count()) * 100) : 0;
                                @endphp
                                <tr class="hover:bg-surface-container-low/50 transition-colors {{ ! $isFilled && $session->status === 'completed' ? 'bg-error-container/10' : '' }}">
                                    <td class="py-space-md px-space-lg">
                                        <div class="flex items-center gap-space-sm">
                                            <div class="w-9 h-9 rounded-xl {{ ! $isFilled && $session->status === 'completed' ? 'bg-error/10 text-error' : 'bg-primary/10 text-jk-blue' }} font-headline-sm text-[15px] flex items-center justify-center font-bold shrink-0">
                                                {{ sprintf('%02d', $session->session_number) }}
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-label-lg text-label-lg font-bold text-jk-blue leading-tight">{{ $session->title }}</span>
                                                <span class="font-body-sm text-body-sm text-on-surface-variant">Sesi Pertemuan {{ $session->session_number }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-label-md font-semibold text-on-surface">{{ $session->batch->name }}</span>
                                            @if($session->zoom_link)
                                                <span class="text-xs text-on-surface-variant flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                                    <span>Tersedia Link Zoom</span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-label-md font-semibold text-on-surface">{{ $session->date ? $session->date->isoFormat('D MMM Y') : '-' }}</span>
                                            <span class="text-xs text-on-surface-variant">{{ $session->formattedTime() }}</span>
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md">
                                        <span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full {{ $session->statusBadgeClasses() }} font-label-sm text-label-sm font-semibold">
                                            <span>{{ $session->statusLabel() }}</span>
                                        </span>
                                    </td>
                                    <td class="py-space-md px-space-md">
                                        <div class="flex flex-col items-start gap-1">
                                            @if($isLocked)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
                                                    <span class="material-symbols-outlined text-[13px]">lock</span>
                                                    <span>Terkunci</span>
                                                </span>
                                            @elseif($isFilled)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">
                                                    <span class="material-symbols-outlined text-[13px] text-jk-green">check_circle</span>
                                                    <span>Sudah Diisi</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm font-bold {{ $session->status === 'completed' ? 'animate-pulse' : '' }}">
                                                    <span class="material-symbols-outlined text-[13px]">warning</span>
                                                    <span>Belum Diisi</span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-md">
                                        <div class="flex flex-col">
                                            @if($isFilled)
                                                <span class="font-label-sm text-label-sm font-semibold text-jk-navy">{{ $hadirCount }} / {{ $totalStudents }} Siswa Hadir</span>
                                                <div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
                                                    <div class="h-full bg-jk-green rounded-full" style="width: {{ $rate }}%"></div>
                                                </div>
                                            @else
                                                <span class="font-label-sm text-label-sm text-outline italic">0 / {{ $totalStudents }} Siswa</span>
                                                <div class="w-24 h-1.5 rounded-full bg-surface-container-high mt-1 overflow-hidden">
                                                    <div class="h-full bg-transparent w-0"></div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-space-md px-space-lg text-right">
                                        @if($isFilled)
                                            <a wire:navigate href="{{ route('teacher.attendance.create', $session) }}" class="inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-md text-label-md font-semibold transition-all no-underline">
                                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                                <span>Ubah / Detail</span>
                                            </a>
                                        @else
                                            <a wire:navigate href="{{ route('teacher.attendance.create', $session) }}" class="inline-flex items-center gap-1 px-space-md py-2 rounded-xl bg-jk-lime text-jk-blue font-label-md text-label-md font-bold shadow-sm hover:opacity-90 active:scale-95 transition-all no-underline">
                                                <span>Isi Absensi</span>
                                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-on-surface-variant">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-[40px] text-on-surface-variant">calendar_today</span>
                                            <h4 class="font-title-md text-on-surface font-semibold text-base">Tidak Ada Sesi Ditemukan</h4>
                                            <p class="font-body-sm text-xs text-on-surface-variant max-w-sm">
                                                Silakan ubah filter batch atau kata kunci pencarian Anda.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
