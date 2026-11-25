<div>
    <div class="flex flex-col w-full">
        <!-- Page Hero / Overview Banner -->
        <div class="relative overflow-hidden rounded-[20px] bg-gradient-to-r from-jk-navy via-primary-container to-jk-blue text-on-primary p-space-lg mb-space-lg shadow-sm">
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-jk-lime/10 blur-2xl pointer-events-none"></div>
            <div class="absolute right-40 -bottom-20 w-72 h-72 rounded-full bg-white/5 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-primary-fixed text-label-sm font-label-sm backdrop-blur-md mb-space-xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-jk-lime animate-pulse"></span>
                        Pengajar: {{ auth()->user()->name }}
                    </div>
                    <h1 class="font-headline-lg text-headline-lg tracking-tight text-white mb-space-xs">Batch Saya</h1>
                    <p class="font-body-md text-body-md text-surface-variant font-body-md max-w-xl">
                        Daftar batch kelas yang ditugaskan kepada Anda oleh operator. Pantau progres kurikulum, jadwal sesi webinar, dan absensi peserta secara real-time.
                    </p>
                </div>
                <!-- Quick Stat Summary Chips -->
                <div class="flex flex-wrap items-center gap-space-sm bg-surface-container-lowest/10 backdrop-blur-md p-space-sm rounded-xl border-none">
                    <div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
                        <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Total Diampu</span>
                        <span class="font-headline-sm text-headline-sm text-white">{{ $totalCount }} <span class="font-label-md text-label-md text-surface-variant">Batch</span></span>
                    </div>
                    <div class="h-8 w-px bg-white/10 hidden sm:block"></div>
                    <div class="px-space-md py-space-xs rounded-lg bg-jk-lime/15 flex flex-col">
                        <span class="font-label-sm text-label-sm text-secondary-fixed uppercase tracking-wider">Berjalan</span>
                        <span class="font-headline-sm text-headline-sm text-jk-lime font-bold">{{ $activeCount }} <span class="font-label-md text-label-md text-secondary-fixed">Kelas</span></span>
                    </div>
                    <div class="h-8 w-px bg-white/10 hidden sm:block"></div>
                    <div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
                        <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Mendatang</span>
                        <span class="font-headline-sm text-headline-sm text-white">{{ $upcomingCount }}</span>
                    </div>
                    <div class="h-8 w-px bg-white/10 hidden sm:block"></div>
                    <div class="px-space-md py-space-xs rounded-lg bg-white/10 flex flex-col">
                        <span class="font-label-sm text-label-sm text-primary-fixed-dim uppercase tracking-wider">Selesai</span>
                        <span class="font-headline-sm text-headline-sm text-white">{{ $completedCount }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search, Filter Tabs & Toolbar -->
        <div class="flex flex-col gap-space-md mb-space-lg">
            <!-- Row 1: Search and Sort Toolbar -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
                <!-- Search Input -->
                <div class="relative w-full sm:w-96">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px] pointer-events-none">search</span>
                    <input wire:model.live.debounce.300ms="search" class="w-full h-12 pl-11 pr-4 bg-surface-container-lowest text-on-surface rounded-xl font-body-sm text-body-sm placeholder:text-outline shadow-sm focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Cari nama program, batch, atau jadwal..." type="text"/>
                </div>

                <!-- Right controls: Sort Dropdown & Reset -->
                <div class="flex items-center gap-space-sm flex-wrap sm:flex-nowrap">
                    <!-- Sort Control -->
                    <div class="relative flex items-center bg-surface-container-lowest rounded-xl px-3 h-12 shadow-sm">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant mr-2">sort</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mr-1.5">Urutkan:</span>
                        <select wire:model.live="sortBy" class="bg-transparent text-on-surface font-label-md text-label-md font-semibold cursor-pointer outline-none pr-1">
                            <option value="terbaru">Terbaru</option>
                            <option value="progres">Progres Terbanyak</option>
                            <option value="jadwal">Jadwal Terdekat</option>
                        </select>
                    </div>

                    @if($search !== '' || $statusFilter !== 'all' || $sortBy !== 'terbaru')
                        <button wire:click="resetFilters" type="button" class="h-12 px-4 rounded-xl bg-surface-container-lowest hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface font-label-md text-xs font-semibold shadow-sm transition-all flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                            <span>Reset</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Row 2: Status Category Tabs -->
            <div class="flex items-center justify-between overflow-x-auto pb-1 no-scrollbar border-b-0">
                <div class="flex items-center gap-2">
                    <button wire:click="setFilter('all')" type="button" class="px-4 py-2 rounded-full font-label-md text-label-md font-semibold transition-all {{ $statusFilter === 'all' ? 'bg-jk-blue text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                        Semua ({{ $totalCount }})
                    </button>
                    <button wire:click="setFilter('berjalan')" type="button" class="px-4 py-2 rounded-full font-label-md text-label-md font-medium transition-all flex items-center gap-1.5 {{ in_array($statusFilter, ['berjalan', 'active'], true) ? 'bg-jk-blue text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                        <span>Berjalan ({{ $activeCount }})</span>
                        <span class="w-2 h-2 rounded-full bg-jk-green"></span>
                    </button>
                    <button wire:click="setFilter('akan-datang')" type="button" class="px-4 py-2 rounded-full font-label-md text-label-md font-medium transition-all {{ in_array($statusFilter, ['akan-datang', 'upcoming'], true) ? 'bg-jk-blue text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                        Akan Datang ({{ $upcomingCount }})
                    </button>
                    <button wire:click="setFilter('selesai')" type="button" class="px-4 py-2 rounded-full font-label-md text-label-md font-medium transition-all {{ in_array($statusFilter, ['selesai', 'completed'], true) ? 'bg-jk-blue text-on-primary shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                        Selesai ({{ $completedCount }})
                    </button>
                </div>
                <div class="hidden lg:flex items-center gap-2 text-label-sm font-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px] text-jk-blue">info</span>
                    <span>Data tersinkronisasi otomatis dari sistem operasional.</span>
                </div>
            </div>
        </div>

        <!-- Grid of Batch Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
            @forelse($batches as $batch)
                @php
                    $totalSessions = $batch->sessions->count();
                    $completedSessions = $batch->sessions->where('status', 'completed')->count();
                    $pct = $batch->progressPercentage();
                    $next = $batch->nextSession();
                @endphp

                <div class="group bg-surface-container-lowest rounded-[20px] p-space-lg flex flex-col justify-between shadow-[0_4px_20px_rgba(3,53,154,0.04)] hover:shadow-[0_12px_32px_rgba(3,53,154,0.10)] transition-all duration-300 hover:-translate-y-1">
                    <div>
                        <!-- Card Top: Visual banner & Badge -->
                        <div class="relative w-full h-36 rounded-xl overflow-hidden mb-space-md bg-gradient-to-tr from-primary via-jk-navy to-jk-blue p-4 flex flex-col justify-between text-white">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-jk-blue font-label-sm text-[11px] font-semibold tracking-wide">
                                    {{ $batch->course?->category ?? 'Akademik' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $batch->statusBadgeClasses() }} font-label-sm text-[11px] shadow-sm">
                                    @if($batch->status === 'active')
                                        <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-ping"></span>
                                    @endif
                                    {{ $batch->statusLabel() }}
                                </span>
                            </div>
                            <div>
                                <span class="font-label-sm text-[11px] text-primary-fixed-dim uppercase tracking-wider block">
                                    ID: {{ $batch->batch_code ?: 'BATCH-'.$batch->id }}
                                </span>
                                <h3 class="font-title-md text-base font-bold text-white leading-tight truncate">
                                    {{ $batch->course?->name ?? 'Program Belajar' }}
                                </h3>
                            </div>
                        </div>

                        <!-- Meta Details -->
                        <div class="mb-space-md">
                            <div class="flex items-center justify-between mb-space-xs">
                                <span class="font-headline-sm text-[16px] font-bold text-on-surface truncate pr-2">
                                    {{ $batch->name }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-semibold shrink-0">
                                    Live Webinar
                                </span>
                            </div>
                            <div class="space-y-1.5 pt-1">
                                <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-xs">
                                    <span class="material-symbols-outlined text-[17px] text-jk-navy">calendar_month</span>
                                    <span>{{ $batch->formattedPeriod() }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-xs">
                                    <span class="material-symbols-outlined text-[17px] text-jk-navy">group</span>
                                    <span>{{ $batch->quota }} Kuota Siswa Terdaftar</span>
                                </div>
                                <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-xs">
                                    <span class="material-symbols-outlined text-[17px] text-jk-navy">schedule</span>
                                    <span class="truncate">{{ $batch->schedule_info ?: 'Jadwal fleksibel' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Tracker -->
                        <div class="mb-space-md p-3 rounded-xl bg-surface-container-low">
                            <div class="flex justify-between items-center mb-1.5">
                                <span class="font-label-sm text-xs text-on-surface-variant font-medium">Progres Sesi</span>
                                <span class="font-label-sm text-xs font-bold text-jk-blue">{{ $completedSessions }} dari {{ $totalSessions }} Sesi ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
                                <div class="h-full bg-jk-blue rounded-full transition-all duration-500" style="width: {{ $pct }}%;"></div>
                            </div>
                            <div class="flex items-center justify-between mt-2 text-on-surface-variant font-body-sm text-[12px]">
                                @if($next)
                                    <span class="flex items-center gap-1 text-jk-navy font-medium">
                                        <span class="material-symbols-outlined text-[15px] text-jk-lime">radio_button_checked</span>
                                        Sesi {{ $next->session_number }}: {{ $next->date ? $next->date->format('d M') : '' }} ({{ substr((string)$next->start_time, 0, 5) }} WIB)
                                    </span>
                                @elseif($batch->status === 'completed')
                                    <span class="flex items-center gap-1 text-jk-green font-medium">
                                        <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                        Semua Sesi Selesai
                                    </span>
                                @else
                                    <span class="text-on-surface-variant">Belum ada jadwal sesi aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-space-xs">
                        <a wire:navigate href="{{ route('teacher.batch.show', $batch) }}" class="w-full py-2.5 px-4 rounded-xl bg-jk-blue hover:bg-jk-navy text-on-primary font-label-md text-sm font-semibold flex items-center justify-center gap-2 transition-colors shadow-sm group-hover:shadow no-underline">
                            <span>Lihat Batch</span>
                            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 p-12 rounded-[20px] bg-surface-container-lowest text-center flex flex-col items-center justify-center gap-3 shadow-sm">
                    <div class="w-16 h-16 rounded-full bg-surface-container-low flex items-center justify-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px]">school</span>
                    </div>
                    <div class="flex flex-col gap-1 max-w-md">
                        <h3 class="font-title-md text-on-surface font-bold text-base">Tidak Ada Batch Ditugaskan</h3>
                        <p class="font-body-sm text-on-surface-variant text-xs leading-relaxed">
                            @if($search !== '' || $statusFilter !== 'all')
                                Tidak ada batch kelas yang cocok dengan filter atau kata kunci pencarian Anda.
                            @else
                                Anda belum ditugaskan untuk mengampu batch kelas oleh operator. Silakan hubungi operator akademik untuk informasi penugasan kelas.
                            @endif
                        </p>
                    </div>
                    @if($search !== '' || $statusFilter !== 'all')
                        <button wire:click="resetFilters" type="button" class="mt-2 px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold transition-colors">
                            Reset Filter Pencarian
                        </button>
                    @endif
                </div>
            @endforelse
        </div>
    </div>
</div>
