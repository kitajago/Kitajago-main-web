<div class="flex flex-col w-full">
    {{-- Main Container --}}
    <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">

        {{-- Flash Success Alert --}}
        @if (session()->has('success'))
            <div class="flex items-center justify-between px-5 py-3.5 rounded-2xl bg-secondary-container/30 border border-secondary/20 text-jk-navy shadow-sm transition-all">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-secondary-container text-secondary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    </span>
                    <span class="font-label-md text-[13px] font-semibold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-on-surface-variant hover:text-on-surface transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pt-2">
            <div class="flex flex-col gap-1.5 max-w-2xl">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm font-semibold tracking-wide uppercase text-[11px]">
                        Tugas Aktif Operasional
                    </span>
                    <span class="text-on-surface-variant font-label-sm text-[12px] flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Sinkronisasi Real-Time
                    </span>
                </div>
                <h1 class="font-headline-lg text-jk-blue tracking-tight">Batch Ditugaskan</h1>
                <p class="font-body-md text-jk-navy text-[15px] leading-relaxed">
                    Kelola dan pantau seluruh batch pembelajaran aktif. Pastikan tautan webinar, jadwal, dan guru pengampu siap tepat waktu.
                </p>
            </div>
            <div class="flex items-center gap-3 self-start md:self-auto">
                <a wire:navigate
                   href="{{ route('operator.batch.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-semibold text-[14px] transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    <span>Tambah Batch</span>
                </a>
            </div>
        </div>

        {{-- Quick Stats Summary Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Total Ditugaskan</span>
                    <span class="w-8 h-8 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">layers</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-jk-blue leading-none">{{ $stats['total'] }}</span>
                    <span class="font-label-sm text-jk-navy">Batch</span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Berjalan Aktif</span>
                    <span class="w-8 h-8 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">play_circle</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-secondary leading-none">{{ $stats['active'] }}</span>
                    <span class="font-label-sm text-jk-navy">Kelas Berlangsung</span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Akan Datang</span>
                    <span class="w-8 h-8 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">event_upcoming</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-jk-blue leading-none">{{ $stats['upcoming'] }}</span>
                    <span class="font-label-sm text-jk-navy">Mendatang</span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Selesai / Terarsip</span>
                    <span class="w-8 h-8 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">task_alt</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-on-surface-variant leading-none">{{ $stats['completed'] }}</span>
                    <span class="font-label-sm text-jk-navy">Batch Sukses</span>
                </div>
            </div>
        </div>

        {{-- Filter & Search Toolbar --}}
        <div class="p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            {{-- Search & Course Select --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                <div class="relative flex items-center flex-1 max-w-md">
                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">search</span>
                    <input wire:model.live.debounce.300ms="search"
                           type="text"
                           placeholder="Cari batch, kelas, atau kode..."
                           class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all text-[13px]" />
                </div>
                <div class="relative sm:w-56">
                    <select wire:model.live="filterCourseId"
                            class="w-full h-11 px-3.5 bg-surface-container-low rounded-xl font-label-md text-on-surface text-[13px] focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all appearance-none cursor-pointer">
                        <option value="">Semua Program Kelas</option>
                        @foreach ($this->courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
            </div>

            {{-- Filter Status Tabs --}}
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                @foreach ([''=>'Semua', 'active'=>'Berjalan', 'upcoming'=>'Akan Datang', 'completed'=>'Selesai'] as $val => $label)
                    <button wire:click="$set('filterStatus', '{{ $val }}')"
                            type="button"
                            class="px-4 py-2 rounded-xl font-label-md text-[13px] whitespace-nowrap transition-all
                                   {{ $filterStatus === $val ? 'bg-jk-blue text-jk-white font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Main Batch Cards Grid --}}
        @if ($batches->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 px-6 rounded-[20px] bg-surface-container-lowest shadow-sm text-center">
                <div class="w-16 h-16 rounded-2xl bg-jk-blue-08 text-jk-blue flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-[36px]">layers_clear</span>
                </div>
                <h3 class="font-headline-sm text-jk-navy text-[18px] font-bold">Tidak ada batch ditemukan</h3>
                <p class="font-body-sm text-on-surface-variant text-[13px] max-w-md mt-1 mb-5 leading-relaxed">
                    Belum ada batch pembelajaran dengan kriteria yang Anda cari. Anda dapat mereset filter atau membuat batch baru.
                </p>
                <a wire:navigate
                   href="{{ route('operator.batch.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-semibold text-[13px] transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Tambah Batch Baru</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
                @foreach ($batches as $batch)
                    <div class="flex flex-col justify-between bg-surface-container-lowest rounded-[20px] p-6 shadow-sm hover:shadow-[0_12px_32px_rgba(3,53,154,0.08)] transition-all relative group">
                        <div class="flex flex-col gap-4">

                            {{-- Badges Header --}}
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[11px] tracking-wide">
                                    {{ $batch->course?->name ?? 'Program Belajar' }}
                                </span>
                                @if ($batch->status === 'active')
                                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px]">
                                        <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                                        <span>Berjalan</span>
                                    </div>
                                @elseif ($batch->status === 'upcoming')
                                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[11px]">
                                        <span class="material-symbols-outlined text-[14px]">event_upcoming</span>
                                        <span>Akan Datang</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[11px]">
                                        <span class="material-symbols-outlined text-[14px]">done_all</span>
                                        <span>Selesai</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Title & Batch Code --}}
                            <div>
                                <h3 class="font-headline-sm text-jk-blue group-hover:text-primary transition-colors text-[20px] leading-tight">
                                    <a wire:navigate href="{{ route('operator.batch.show', $batch) }}">
                                        {{ $batch->name }}
                                    </a>
                                </h3>
                                @if ($batch->batch_code)
                                    <p class="font-label-sm text-on-surface-variant text-[12px] font-mono mt-1">
                                        ID: {{ $batch->batch_code }}
                                    </p>
                                @endif
                            </div>

                            {{-- Metadata: Period & Quota --}}
                            <div class="flex flex-col gap-2 pt-1 font-body-sm text-[13px] text-on-surface-variant">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-jk-blue">calendar_today</span>
                                    <span>{{ $batch->formattedPeriod() }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-jk-blue">group</span>
                                    <span class="font-medium text-on-surface">Kuota: {{ $batch->quota }} Siswa</span>
                                </div>
                                @if ($batch->schedule_info)
                                    <div class="flex items-center gap-2 text-[12px]">
                                        <span class="material-symbols-outlined text-[18px] text-jk-blue">schedule</span>
                                        <span>{{ $batch->schedule_info }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Teacher Cardlet --}}
                            <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-jk-blue text-jk-white flex items-center justify-center font-bold text-[13px]">
                                        {{ $batch->teacher ? strtoupper(substr($batch->teacher->name, 0, 2)) : '?' }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-on-surface font-semibold text-[13px] leading-tight">
                                            {{ $batch->teacher->name ?? 'Belum Ditugaskan' }}
                                        </span>
                                        <span class="font-label-sm text-on-surface-variant text-[11px]">Guru Pengampu</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Zoom Link Status Pill --}}
                            <div class="pt-1">
                                @if ($batch->zoom_link)
                                    <div class="p-2.5 rounded-xl bg-secondary-container/15 text-secondary flex items-center justify-between text-[12px] font-label-sm">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[18px]">videocam</span>
                                            <span>Link Webinar Siap</span>
                                        </div>
                                        <a href="{{ $batch->zoom_link }}" target="_blank" class="text-secondary font-semibold hover:underline inline-flex items-center gap-0.5">
                                            <span>Buka</span>
                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                        </a>
                                    </div>
                                @else
                                    <div class="p-2.5 rounded-xl bg-error-container/40 text-error flex items-center gap-2.5 text-[12px] font-label-sm">
                                        <span class="material-symbols-outlined text-[18px] flex-shrink-0">videocam_off</span>
                                        <span>Belum ada link Zoom webinar</span>
                                    </div>
                                @endif
                            </div>

                        </div>

                        {{-- Card Footer Actions --}}
                        <div class="flex items-center gap-2.5 pt-5 mt-4 border-t border-surface-container">
                            <a wire:navigate
                               href="{{ route('operator.batch.show', $batch) }}"
                               class="flex-1 h-11 rounded-xl bg-jk-blue hover:bg-jk-navy text-jk-white flex items-center justify-center font-label-md font-semibold text-[13px] transition-all shadow-sm">
                                <span>Lihat Batch</span>
                            </a>
                            <a wire:navigate
                               href="{{ route('operator.batch.edit', $batch) }}"
                               class="h-11 px-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue flex items-center justify-center transition-all"
                               title="Edit Batch">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <button wire:click="confirmDelete({{ $batch->id }})"
                                    type="button"
                                    class="h-11 px-3.5 rounded-xl bg-surface-container text-on-surface-variant hover:bg-error-container hover:text-error flex items-center justify-center transition-all"
                                    title="Hapus Batch">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($batches->hasPages())
                <div class="pt-2">
                    {{ $batches->links() }}
                </div>
            @endif
        @endif

    </div>

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" wire:click="cancelDelete"></div>
            <div class="relative z-10 w-full max-w-sm bg-jk-white rounded-[24px] shadow-2xl p-6 flex flex-col gap-5">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-error-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-error text-[28px]">delete_forever</span>
                    </div>
                    <h3 class="font-title-lg text-on-surface font-bold text-[17px]">Hapus Batch?</h3>
                    <p class="font-body-sm text-on-surface-variant text-[13px] leading-relaxed">
                        Batch ini akan dihapus permanen beserta data sesi dan peserta terkait.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button wire:click="cancelDelete"
                            type="button"
                            class="flex-1 py-2.5 rounded-xl bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-[13px] font-semibold transition-all">
                        Batal
                    </button>
                    <button wire:click="delete"
                            type="button"
                            wire:loading.attr="disabled"
                            class="flex-1 py-2.5 rounded-xl bg-error text-jk-white hover:bg-error/90 font-label-md text-[13px] font-semibold transition-all disabled:opacity-60 flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="delete">Ya, Hapus</span>
                        <span wire:loading wire:target="delete" class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
