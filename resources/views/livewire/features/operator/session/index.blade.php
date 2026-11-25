<div>
    <div class="flex flex-col w-full">
        <!-- Toast Feedback Notifikasi -->
        <div x-data="{ show: false, message: '' }"
             x-on:show-toast.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3500)"
             x-init="@if($feedbackMessage) message = '{{ addslashes($feedbackMessage) }}'; show = true; setTimeout(() => show = false, 3500); @endif"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-6"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-6"
             class="fixed bottom-8 right-8 z-50 flex items-center gap-3 px-5 py-3.5 rounded-xl bg-primary text-on-primary shadow-xl"
             style="display: none;">
            <span class="material-symbols-outlined text-[20px] text-jk-lime">check_circle</span>
            <span class="font-label-md text-on-primary" x-text="message"></span>
        </div>

        <!-- Header & Primary Action Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-6">
            <div class="flex flex-col gap-1 max-w-2xl">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm uppercase tracking-wider text-[11px] font-bold">Portal Operasional</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                    <span class="font-label-sm text-on-surface-variant text-[12px]">Pekan Pembelajaran Aktif</span>
                </div>
                <h1 class="font-headline-lg text-primary tracking-tight">Sesi &amp; Jadwal Pembelajaran</h1>
                <p class="font-body-md text-on-surface-variant">
                    Kelola agenda pertemuan webinar, periksa kesiapan link Zoom room, dan pantau status kelancaran sesi kelas secara real-time.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <button wire:click="syncCalendar" type="button" class="flex items-center gap-2 px-4 py-3 rounded-xl bg-surface-container-lowest text-jk-navy hover:bg-surface-container transition-all shadow-sm font-label-md">
                    <span class="material-symbols-outlined text-[18px]">sync</span>
                    <span>Sinkronkan Kalender</span>
                </button>
                <a wire:navigate href="{{ route('operator.session.create') }}" class="flex items-center gap-2 px-5 py-3 rounded-xl bg-jk-lime hover:bg-secondary-fixed transition-all shadow-sm font-headline-sm text-primary text-[15px] font-bold no-underline">
                    <span class="material-symbols-outlined text-[20px] font-bold">add</span>
                    <span>+ Tambah Sesi</span>
                </a>
            </div>
        </div>

        <!-- Operational Highlight: Sesi Hari Ini / Prioritas -->
        <div class="mb-8 rounded-2xl bg-surface-container-lowest p-6 shadow-sm relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-primary/5 rounded-full pointer-events-none blur-3xl"></div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-surface-container-high">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-jk-lime shadow-inner">
                        <span class="material-symbols-outlined text-[22px]">emergency_recording</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-title-md text-jk-navy font-bold">Prioritas Operasional Hari Ini</span>
                            <span class="px-2 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-[11px] font-bold">{{ $todaySessions->count() }} Sesi Terjadwal</span>
                        </div>
                        <p class="font-body-sm text-on-surface-variant">{{ now()->isoFormat('dddd, D MMMM Y') }} • Operator Aktif: {{ auth()->user()?->name ?? 'Operator' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <span class="w-2.5 h-2.5 rounded-full bg-jk-green animate-ping"></span>
                    <span class="font-label-sm text-jk-green font-semibold">Webinar Engine Standby</span>
                </div>
            </div>

            <!-- Priority Sessions Cards -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                @forelse($todaySessions as $todaySession)
                    <div class="p-5 rounded-xl bg-surface-container-low hover:bg-surface-container-highest/60 transition-all flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-[11px] font-semibold">
                                    {{ $todaySession->batch?->name ?? 'Batch Umum' }}
                                </span>
                                @if($todaySession->zoom_link)
                                    <div class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container-lowest text-jk-green font-label-sm text-[11px] font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                        <span>Zoom Siap</span>
                                    </div>
                                @else
                                    <button wire:click="generateZoomLink({{ $todaySession->id }})" class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-label-sm text-[11px] font-semibold hover:bg-amber-200 transition-colors">
                                        <span class="material-symbols-outlined text-[14px]">add_link</span>
                                        <span>Generate Zoom</span>
                                    </button>
                                @endif
                            </div>
                            <h3 class="font-title-md text-on-surface font-bold leading-snug">{{ $todaySession->title }}</h3>
                            <div class="flex flex-wrap items-center gap-y-1 gap-x-4 font-body-sm text-on-surface-variant text-[13px] pt-1">
                                <span class="flex items-center gap-1 text-jk-navy font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                                    {{ $todaySession->formattedTime() }} ({{ $todaySession->durationMinutes() }} Menit)
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-primary">person</span>
                                    {{ $todaySession->teacher?->name ?? 'Belum Ditugaskan' }}
                                </span>
                                @if($todaySession->zoom_meeting_id)
                                    <span class="flex items-center gap-1 font-mono text-[12px] text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[15px]">meeting_room</span>
                                        ID: {{ $todaySession->zoom_meeting_id }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-surface-container-high">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full {{ $todaySession->statusBadgeClasses() }} font-label-sm text-[11px]">
                                    {{ $todaySession->statusLabel() }}
                                </span>
                                <span class="font-label-sm text-on-surface-variant text-[12px]">Kuota: {{ $todaySession->batch?->quota ?? 30 }} Peserta</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($todaySession->zoom_link)
                                    <button type="button"
                                            x-data
                                            @click="navigator.clipboard.writeText('{{ $todaySession->zoom_link }}').then(() => $dispatch('show-toast', { message: 'Tautan Zoom sesi berhasil disalin ke clipboard!' }))"
                                            class="px-3 py-2 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-jk-navy font-label-md text-[13px] transition-colors flex items-center gap-1.5 shadow-sm">
                                        <span class="material-symbols-outlined text-[16px]">content_copy</span>
                                        <span>Salin Link</span>
                                    </button>
                                    <a class="px-4 py-2 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-[13px] font-bold transition-all shadow-sm flex items-center gap-1.5 no-underline"
                                       href="{{ $todaySession->zoom_link }}" target="_blank" rel="noopener">
                                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                        <span>Buka Zoom Host</span>
                                    </a>
                                @endif
                                <button wire:click="openStatusModal({{ $todaySession->id }})" type="button" class="px-3 py-2 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-jk-navy font-label-md text-[13px] transition-colors flex items-center gap-1 shadow-sm" title="Ubah Status">
                                    <span class="material-symbols-outlined text-[16px]">task_alt</span>
                                    <span>Status</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 p-8 rounded-xl bg-surface-container-low text-center flex flex-col items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[36px] text-on-surface-variant">calendar_today</span>
                        <p class="font-title-md text-on-surface font-semibold">Tidak ada jadwal sesi hari ini</p>
                        <p class="font-body-sm text-on-surface-variant text-xs">Gunakan tombol "+ Tambah Sesi" di atas untuk menambahkan jadwal kelas baru.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Filter Toolbar & View Toggle -->
        <div class="rounded-2xl bg-surface-container-lowest p-4 mb-6 shadow-sm flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-4">
            <!-- Filters on the left -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Filter Batch -->
                <div class="relative min-w-[220px]">
                    <select wire:model.live="batchFilter" class="w-full h-11 pl-3 pr-8 rounded-xl bg-surface-container-low font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer">
                        <option value="all">Semua Program &amp; Batch</option>
                        @foreach($batches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-2.5 top-3 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>

                <!-- Filter Status -->
                <div class="relative min-w-[170px]">
                    <select wire:model.live="statusFilter" class="w-full h-11 pl-3 pr-8 rounded-xl bg-surface-container-low font-body-sm text-on-surface appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer">
                        <option value="all">Semua Status</option>
                        <option value="scheduled">Dijadwalkan</option>
                        <option value="ongoing">Berlangsung</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2.5 top-3 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>

                <!-- Quick Search input -->
                <div class="relative flex-1 min-w-[240px]">
                    <span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant text-[18px]">search</span>
                    <input wire:model.live.debounce.300ms="search" class="w-full h-11 pl-9 pr-3 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Cari sesi, batch, atau nama guru..." type="text"/>
                </div>

                @if($search !== '' || $batchFilter !== 'all' || $statusFilter !== 'all')
                    <button wire:click="resetFilters" type="button" class="h-11 px-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-[13px] transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>

            <!-- Right Segmented View Toggle -->
            <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 pt-2 xl:pt-0 border-t xl:border-t-0 border-surface-container-high">
                <span class="text-xs font-label-sm text-on-surface-variant">
                    Total: <strong class="text-primary font-bold">{{ $sessions->count() }}</strong> Sesi
                </span>
                <div class="flex items-center p-1 rounded-xl bg-surface-container-low">
                    <button wire:click="setViewMode('list')" type="button" class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg {{ $viewMode === 'list' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }} font-label-md text-[13px] transition-all">
                        <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
                        <span>List View</span>
                    </button>
                    <button wire:click="setViewMode('calendar')" type="button" class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg {{ $viewMode === 'calendar' ? 'bg-surface-container-lowest text-primary shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }} font-label-md text-[13px] transition-all">
                        <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                        <span>Calendar View</span>
                    </button>
                </div>
            </div>
        </div>

        @if($viewMode === 'list')
            <!-- Content Container 1: LIST VIEW -->
            <div class="flex flex-col gap-4">
                <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low font-label-sm text-jk-navy text-[12px] uppercase tracking-wider">
                                    <th class="py-4 px-6 font-semibold">Sesi Pembelajaran</th>
                                    <th class="py-4 px-4 font-semibold">Batch &amp; Program</th>
                                    <th class="py-4 px-4 font-semibold">Jadwal (WIB)</th>
                                    <th class="py-4 px-4 font-semibold">Guru Pengampu</th>
                                    <th class="py-4 px-4 font-semibold">Kesiapan Link Zoom</th>
                                    <th class="py-4 px-4 font-semibold">Status</th>
                                    <th class="py-4 px-6 text-right font-semibold">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-container-high font-body-sm text-on-surface">
                                @forelse($sessions as $session)
                                    <tr class="hover:bg-surface-container-low/50 transition-colors group">
                                        <td class="py-4 px-6">
                                            <div class="flex items-start gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary font-headline-sm text-[13px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                                                    #{{ $session->session_number }}
                                                </div>
                                                <div class="flex flex-col min-w-0">
                                                    <span class="font-title-md text-on-surface font-bold text-[14px] leading-tight">{{ $session->title }}</span>
                                                    @if($session->description)
                                                        <span class="font-body-sm text-on-surface-variant text-[12px] mt-0.5 line-clamp-1">{{ $session->description }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex flex-col gap-1 items-start">
                                                <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-semibold">
                                                    {{ $session->batch?->name ?? '-' }}
                                                </span>
                                                <span class="font-label-sm text-on-surface-variant text-[11px]">
                                                    {{ $session->batch?->course?->name ?? 'Program Belajar' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex flex-col">
                                                <span class="font-label-md text-jk-navy font-semibold text-[13px]">
                                                    {{ $session->date ? $session->date->isoFormat('dddd, D MMM Y') : '-' }}
                                                </span>
                                                <span class="font-body-sm text-on-surface-variant text-[12px]">
                                                    {{ $session->formattedTime() }} ({{ $session->durationMinutes() }}m)
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center text-[11px] font-bold">
                                                    {{ $session->teacher ? strtoupper(substr($session->teacher->name, 0, 2)) : 'NA' }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="font-label-md text-on-surface font-medium text-[13px] leading-none">
                                                        {{ $session->teacher?->name ?? 'Belum Ditugaskan' }}
                                                    </span>
                                                    <span class="font-body-sm text-on-surface-variant text-[11px] mt-0.5">Guru Pengampu</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($session->zoom_link)
                                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-jk-lime-20 text-secondary font-label-sm text-[12px] font-semibold">
                                                    <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                                    <span>Siap ({{ $session->zoom_meeting_id ?: 'Terkoneksi' }})</span>
                                                </div>
                                            @else
                                                <button wire:click="generateZoomLink({{ $session->id }})" type="button" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-surface-container text-on-surface-variant font-label-sm text-[11px] transition-colors">
                                                    <span class="material-symbols-outlined text-[14px]">link</span>
                                                    <span>+ Buat Link</span>
                                                </button>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <button wire:click="openStatusModal({{ $session->id }})" type="button" class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $session->statusBadgeClasses() }} font-label-sm text-[12px] hover:ring-2 hover:ring-primary/20 transition-all cursor-pointer" title="Klik untuk ubah status">
                                                {{ $session->statusLabel() }}
                                            </button>
                                        </td>
                                        <td class="py-4 px-6 text-right">
                                            <div class="inline-flex items-center gap-1">
                                                @if($session->zoom_link)
                                                    <button type="button"
                                                            x-data
                                                            @click="navigator.clipboard.writeText('{{ $session->zoom_link }}').then(() => $dispatch('show-toast', { message: 'Tautan Zoom sesi berhasil disalin ke clipboard!' }))"
                                                            class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors"
                                                            title="Salin Tautan Zoom">
                                                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                                                    </button>
                                                @endif
                                                <a wire:navigate href="{{ route('operator.session.edit', $session) }}" class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors no-underline inline-flex items-center" title="Edit Jadwal">
                                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                                </a>
                                                <button wire:click="openStatusModal({{ $session->id }})" type="button" class="p-2 rounded-lg hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors" title="Ganti Status">
                                                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                                                </button>
                                                <button wire:click="confirmDelete({{ $session->id }})" type="button" class="p-2 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error transition-colors" title="Hapus Sesi">
                                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-12 px-6 text-center">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div class="w-12 h-12 rounded-full bg-surface-container-low flex items-center justify-center text-on-surface-variant">
                                                    <span class="material-symbols-outlined text-[24px]">event_busy</span>
                                                </div>
                                                <div class="flex flex-col gap-1">
                                                    <span class="font-title-md text-on-surface font-semibold">Tidak Ada Sesi Pembelajaran Ditemukan</span>
                                                    <span class="font-body-sm text-on-surface-variant text-xs">Coba sesuaikan kata kunci pencarian atau ubah opsi filter Anda.</span>
                                                </div>
                                                <button wire:click="resetFilters" type="button" class="mt-2 px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold transition-colors">
                                                    Reset Semua Filter
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <!-- Content Container 2: CALENDAR VIEW -->
            <div class="flex flex-col gap-4">
                <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm flex flex-col gap-6">
                    <!-- Calendar Header Navigation -->
                    <div class="flex items-center justify-between pb-4 border-b border-surface-container-high">
                        <div class="flex items-center gap-3">
                            <span class="font-headline-sm text-jk-navy font-bold text-lg">
                                {{ $targetMonthDate->isoFormat('MMMM Y') }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold">
                                {{ $sessions->whereBetween('date', [$targetMonthDate->copy()->startOfMonth()->toDateString(), $targetMonthDate->copy()->endOfMonth()->toDateString()])->count() }} Sesi Terjadwal
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button wire:click="goToTodayMonth" type="button" class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container font-label-md text-[13px] text-on-surface transition-colors">
                                Bulan Ini
                            </button>
                            <button wire:click="navigateMonth(-1)" type="button" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface transition-colors" title="Bulan Sebelumnya">
                                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                            </button>
                            <button wire:click="navigateMonth(1)" type="button" class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface transition-colors" title="Bulan Berikutnya">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </button>
                        </div>
                    </div>

                    <!-- Calendar Grid of Sesi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @php
                            $monthSessions = $sessions->whereBetween('date', [
                                $targetMonthDate->copy()->startOfMonth()->toDateString(),
                                $targetMonthDate->copy()->endOfMonth()->toDateString()
                            ])->sortBy('date');
                        @endphp

                        @forelse($monthSessions as $cSession)
                            <div class="p-4 rounded-xl border border-surface-container-high bg-surface-container-lowest hover:border-primary/40 hover:shadow-sm transition-all flex flex-col justify-between gap-3">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-label-sm text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-surface-container-low text-jk-navy">
                                            {{ $cSession->date ? $cSession->date->isoFormat('dddd, D MMM') : '-' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full {{ $cSession->statusBadgeClasses() }} font-label-sm text-[10px]">
                                            {{ $cSession->statusLabel() }}
                                        </span>
                                    </div>
                                    <h4 class="font-title-md text-on-surface font-bold text-sm leading-snug">{{ $cSession->title }}</h4>
                                    <p class="font-body-sm text-on-surface-variant text-xs line-clamp-1">{{ $cSession->batch?->name }} • {{ $cSession->teacher?->name }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-surface-container-high text-xs">
                                    <span class="font-medium text-jk-navy">{{ $cSession->formattedTime() }}</span>
                                    <div class="flex items-center gap-1">
                                        <a wire:navigate href="{{ route('operator.session.edit', $cSession) }}" class="p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-primary transition-colors no-underline">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </a>
                                        <button wire:click="openStatusModal({{ $cSession->id }})" type="button" class="p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-jk-green transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">task_alt</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 p-8 text-center text-on-surface-variant font-body-sm text-xs">
                                Tidak ada jadwal sesi pada bulan {{ $targetMonthDate->isoFormat('MMMM Y') }}.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Status Update Modal Dialog -->
        @if($showStatusModal && $selectedSession)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
                <div class="relative w-full max-w-[670px] bg-surface-container-lowest rounded-[24px] shadow-[0_24px_50px_rgba(3,53,154,0.22)] my-auto overflow-hidden flex flex-col">
                    <!-- Top Stripe -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

                    <!-- Header -->
                    <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest">
                        <div class="flex flex-col gap-1.5 pr-4">
                            <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue">
                                <span class="material-symbols-outlined text-[14px]">videocam</span>
                                <span class="font-label-sm text-label-sm font-bold tracking-wider uppercase">Operasional Webinar • Kontrol Status</span>
                            </div>
                            <h2 class="font-headline-sm text-headline-sm text-jk-blue tracking-tight">Update Status Sesi</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui status pelaksanaan webinar sesuai kondisi sesi riil saat ini.</p>
                        </div>
                        <button wire:click="closeStatusModal" type="button" class="group flex items-center gap-1.5 p-2 rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-jk-navy transition-all" title="Tutup modal">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="px-7 py-3 flex flex-col gap-5 max-h-[70vh] overflow-y-auto">
                        <!-- Ringkasan Sesi -->
                        <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-label-sm text-label-sm font-bold text-jk-navy uppercase tracking-wider bg-jk-blue-08 px-2.5 py-0.5 rounded-md">
                                    {{ $selectedSession->batch?->name ?? 'Batch' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full {{ $selectedSession->statusBadgeClasses() }} font-label-sm text-[12px] font-bold">
                                    {{ $selectedSession->statusLabel() }}
                                </span>
                            </div>
                            <div class="font-title-md text-body-lg font-bold text-jk-blue">
                                {{ $selectedSession->title }}
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                                <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                                    <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                        <span class="material-symbols-outlined text-[18px]">schedule</span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Waktu</span>
                                        <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $selectedSession->formattedTime() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                                    <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                        <span class="material-symbols-outlined text-[18px]">school</span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Guru Pengampu</span>
                                        <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $selectedSession->teacher?->name ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                                    <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                        <span class="material-symbols-outlined text-[18px]">meeting_room</span>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Meeting ID</span>
                                        <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $selectedSession->zoom_meeting_id ?: 'Auto' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Status Target -->
                        <div class="flex flex-col gap-3">
                            <span class="font-label-md text-label-md font-bold text-jk-navy uppercase tracking-wider">Pilih Status Baru</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <button wire:click="$set('targetStatus', 'scheduled')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'scheduled' ? 'border-primary bg-primary/10 text-primary font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                                    <span class="block text-xs uppercase font-semibold">Dijadwalkan</span>
                                </button>
                                <button wire:click="$set('targetStatus', 'ongoing')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'ongoing' ? 'border-secondary bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                                    <span class="block text-xs uppercase font-semibold">Berlangsung</span>
                                </button>
                                <button wire:click="$set('targetStatus', 'completed')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'completed' ? 'border-jk-green bg-jk-lime-20 text-jk-navy font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                                    <span class="block text-xs uppercase font-semibold">Selesai</span>
                                </button>
                                <button wire:click="$set('targetStatus', 'cancelled')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'cancelled' ? 'border-error bg-error-container text-on-error-container font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                                    <span class="block text-xs uppercase font-semibold">Dibatalkan</span>
                                </button>
                            </div>
                        </div>

                        <!-- Catatan Operasional -->
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-label-md font-bold text-jk-navy">
                                Catatan Tambahan Operasional <span class="font-normal text-outline">(Opsional)</span>
                            </label>
                            <textarea wire:model="statusNote" rows="2" class="w-full p-3.5 rounded-xl bg-surface-container-low text-on-surface font-body-sm placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all resize-none" placeholder="Tuliskan catatan jika terjadi kendala teknis, delay durasi, atau pertanyaan komplain kelas..."></textarea>
                        </div>

                        <!-- SOP Confirmation Checklist -->
                        @if($targetStatus === 'completed')
                            <div class="p-4 rounded-2xl bg-amber-500/10 flex flex-col gap-2.5">
                                <div class="flex items-center gap-2 text-amber-900">
                                    <span class="material-symbols-outlined text-[20px] text-amber-700">fact_check</span>
                                    <span class="font-label-md text-label-md font-bold text-amber-950 uppercase tracking-wide">Konfirmasi Penyelesaian Sesi</span>
                                </div>
                                <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                    <input wire:model="confirmHostClosed" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                    <span>Zoom meeting room telah ditutup oleh Host / Co-host</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                    <input wire:model="confirmMaterialFinished" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                    <span>Guru telah menyelesaikan seluruh materi pemaparan</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                    <input wire:model="confirmAttendanceNotified" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                    <span>Guru diingatkan untuk melengkapi form verifikasi absensi murid</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Actions -->
                    <div class="px-7 py-4 bg-surface-container-low flex items-center justify-end gap-3">
                        <button wire:click="closeStatusModal" type="button" class="px-6 py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy font-label-md text-[13px] font-semibold hover:bg-surface-container transition-all">
                            Batal
                        </button>
                        <button wire:click="updateSessionStatus" type="button" class="px-7 py-2.5 rounded-xl bg-jk-lime text-jk-blue font-headline-sm text-[13px] font-bold shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">task_alt</span>
                            <span>Konfirmasi &amp; Update Status</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Delete Confirmation Modal Dialog -->
        @if($showDeleteModal)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4">
                <div class="w-full max-w-md bg-surface-container-lowest rounded-2xl p-6 shadow-2xl flex flex-col gap-4">
                    <div class="w-12 h-12 rounded-xl bg-error/10 text-error flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">delete_forever</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-headline-sm text-on-surface font-bold text-lg">Hapus Sesi Pembelajaran?</h3>
                        <p class="font-body-sm text-on-surface-variant text-xs leading-relaxed">
                            Tindakan ini akan menghapus sesi dari jadwal pembelajaran secara permanen. Apakah Anda yakin ingin melanjutkan?
                        </p>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-surface-container-high">
                        <button wire:click="cancelDelete" type="button" class="px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container font-label-md text-xs font-semibold text-on-surface transition-colors">
                            Batal
                        </button>
                        <button wire:click="deleteSession" type="button" class="px-5 py-2 rounded-xl bg-error hover:bg-error/90 text-white font-headline-sm text-xs font-bold transition-all shadow-sm">
                            Ya, Hapus Sesi
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
