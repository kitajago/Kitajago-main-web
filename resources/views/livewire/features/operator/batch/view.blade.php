<div class="flex flex-col w-full">
    @if(session('error'))<p role="alert" class="rounded-xl bg-error-container p-3">{{ session('error') }}</p>@endif
    <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">
        <div class="flex flex-wrap gap-4 rounded-xl bg-white p-4"><span>Operator teknis: {{ $batch->operator?->name ?? 'Belum ditugaskan' }}</span>
        <span>{{ $batch->course->serviceLabel() }} @if ($batch->batch_number) · Batch {{ $batch->batch_number }} @endif</span>
        @if ($batch->course->service_type !== 'visit') <strong>Rp {{ number_format($batch->fee(), 0, ',', '.') }}</strong> @endif
        @if($batch->group_url)<a class="text-jk-blue" href="{{ $batch->group_url }}" target="_blank" rel="noopener">Grup siswa</a>@endif</div>


        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 pt-2">
            <a wire:navigate href="{{ route(auth()->user()->managementRoute('dashboard')) }}" class="font-label-sm text-[13px] text-on-surface-variant hover:text-jk-blue transition-colors">
                Beranda
            </a>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant">chevron_right</span>
            <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.index')) }}" class="font-label-sm text-[13px] text-on-surface-variant hover:text-jk-blue transition-colors">
                Batch Ditugaskan
            </a>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant">chevron_right</span>
            <span class="font-label-sm text-[13px] text-jk-blue font-semibold">Detail Batch</span>
        </nav>

        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[12px]">
                        {{ $batch->course?->name ?? 'Program Kelas' }}
                    </span>
                    @if ($batch->status === 'active')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[12px]">
                            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                            Berjalan Aktif
                        </span>
                    @elseif ($batch->status === 'upcoming')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[12px]">
                            <span class="material-symbols-outlined text-[14px]">event_upcoming</span>
                            Akan Datang
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[12px]">
                            <span class="material-symbols-outlined text-[14px]">done_all</span>
                            Selesai
                        </span>
                    @endif
                    @if ($batch->batch_code)
                        <span class="px-2.5 py-1 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-[11px] font-mono">
                            ID: {{ $batch->batch_code }}
                        </span>
                    @endif
                </div>
                <h1 class="font-headline-lg text-jk-blue tracking-tight">{{ $batch->name }}</h1>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.index')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali</span>
                </a>
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.edit'), $batch) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    <span>Edit Batch</span>
                </a>
                <button wire:click="confirmDelete"
                        type="button"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-error-container/40 hover:bg-error-container text-error font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    <span>Hapus</span>
                </button>
            </div>
        </div>

        <section class="space-y-4 rounded-2xl bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold text-jk-navy">Peserta batch <span class="text-base">{{ $enrolled->count() }}/{{ $batch->quota }}</span></h2>
            @if(session('success')) <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('success') }}</p> @endif
            @error('studentId') <p role="alert" class="text-error">{{ $message }}</p> @enderror
            <ul class="flex flex-wrap gap-2">
                @forelse ($enrolled as $student)
                    <li wire:key="enrolled-{{ $student->id }}" class="rounded-full bg-jk-bg px-3 py-1">{{ $student->name }}</li>
                @empty <li>Belum ada peserta.</li> @endforelse
            </ul>
            @if ($availableStudents->isNotEmpty())
                <form wire:submit="enroll" class="flex flex-wrap items-end gap-2">
                    <label class="block">Tambahkan siswa
                        <select wire:model="studentId" required class="mt-1 block max-w-full rounded-xl border border-jk-line p-2">
                            <option value="">Pilih akun siswa</option>
                            @foreach ($availableStudents as $student)
                                <option wire:key="available-{{ $student->id }}" value="{{ $student->id }}">{{ $student->name }} · {{ $student->email }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Tambahkan peserta</button>
                </form>
            @endif
        </section>

        {{-- Bento Grid Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left 2 Columns: Main Info & Operational Cards --}}
            <div class="lg:col-span-2 flex flex-col gap-6">

                {{-- Card 1: Periode & Parameter Operasional --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-5">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface-container">
                        <span class="material-symbols-outlined text-jk-blue text-[22px]">tune</span>
                        <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Parameter Operasional Batch</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">calendar_today</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Periode Kelas</span>
                                <span class="font-title-md text-jk-navy font-bold text-[15px] truncate">{{ $batch->formattedPeriod() }}</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">group</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Kapasitas Kuota</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $batch->quota }} Siswa</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-jk-lime-20 text-jk-navy flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">schedule</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Jadwal Rutin</span>
                                <span class="font-title-md text-jk-navy font-bold text-[15px] truncate">
                                    {{ $batch->schedule_info ?: 'Belum diatur' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">verified</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Status Batch</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $batch->statusLabel() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Webinar & Link Zoom --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface-container">
                        <span class="material-symbols-outlined text-jk-blue text-[22px]">videocam</span>
                        <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Tautan Webinar Pembelajaran</h2>
                    </div>

                    @if ($batch->zoom_link)
                        <div class="p-5 rounded-2xl bg-secondary-container/15 border border-secondary/20 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-secondary-container text-secondary flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">video_camera_front</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label-md text-jk-navy font-semibold text-[14px]">Link Zoom / Google Meet Aktif</span>
                                    <span class="font-body-sm text-on-surface-variant text-[13px] truncate font-mono mt-0.5">
                                        {{ $batch->zoom_link }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end sm:self-auto flex-shrink-0">
                                <a href="{{ $batch->zoom_link }}" target="_blank"
                                   class="px-4 py-2 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm inline-flex items-center gap-1.5">
                                    <span>Buka Ruang Sesi</span>
                                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="p-5 rounded-2xl bg-error-container/30 border border-error/20 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-error text-[28px] flex-shrink-0">videocam_off</span>
                                <div class="flex flex-col">
                                    <span class="font-label-md text-error font-semibold text-[14px]">Tautan webinar belum diinput</span>
                                    <span class="font-body-sm text-on-surface-variant text-[13px]">
                                        Masukkan link Zoom atau Google Meet agar siswa dan guru dapat mengakses ruang belajar.
                                    </span>
                                </div>
                            </div>
                            <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.edit'), $batch) }}"
                               class="px-4 py-2 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all self-end sm:self-auto flex-shrink-0">
                                Input Link Zoom
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Card 3: Catatan / Deskripsi Batch --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface-container">
                        <span class="material-symbols-outlined text-jk-blue text-[22px]">notes</span>
                        <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Catatan Operasional</h2>
                    </div>
                    @if ($batch->description)
                        <div class="font-body-md text-on-surface-variant text-[14px] leading-relaxed whitespace-pre-line">
                            {{ $batch->description }}
                        </div>
                    @else
                        <p class="font-body-sm text-on-surface-variant/60 text-[13px] italic">
                            Belum ada catatan operasional khusus untuk batch ini.
                        </p>
                    @endif
                </div>

            </div>

            {{-- Right 1 Column: Class, Teacher & Metadata Cardlets --}}
            <div class="flex flex-col gap-6">

                {{-- Program Kelas Cardlet --}}
                <div class="p-6 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider font-semibold">
                        Program Belajar Terkait
                    </span>
                    @if ($batch->course)
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-jk-blue-08 text-jk-blue flex items-center justify-center font-bold text-[18px] shadow-sm flex-shrink-0">
                                <span class="material-symbols-outlined text-[24px]">school</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.show'), $batch->course) }}"
                                   class="font-title-md text-jk-navy hover:text-jk-blue font-bold text-[15px] truncate transition-colors">
                                    {{ $batch->course->name }}
                                </a>
                                <span class="font-body-sm text-on-surface-variant text-[12px] truncate">
                                    Kategori: {{ $batch->course->category }}
                                </span>
                            </div>
                        </div>
                        <div class="pt-2 flex items-center justify-between text-on-surface-variant text-[12px] border-t border-surface-container">
                            <span>Biaya Kursus</span>
                            <span class="font-semibold text-jk-blue">{{ $batch->course->formattedPrice() }}</span>
                        </div>
                    @else
                        <p class="font-body-sm text-on-surface-variant/60 text-[13px] italic">Data kelas tidak tersedia</p>
                    @endif
                </div>

                {{-- Guru Pengampu Cardlet --}}
                <div class="p-6 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider font-semibold">
                        Guru Pengampu Batch
                    </span>
                    @if ($batch->teacher)
                        <div class="flex items-center gap-3.5 pt-1">
                            <div class="w-12 h-12 rounded-2xl bg-jk-blue text-jk-white flex items-center justify-center font-bold text-[16px] shadow-sm flex-shrink-0">
                                {{ strtoupper(substr($batch->teacher->name, 0, 2)) }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-title-md text-jk-navy font-bold text-[15px] truncate">
                                    {{ $batch->teacher->name }}
                                </span>
                                <span class="font-body-sm text-on-surface-variant text-[12px] truncate">
                                    {{ $batch->teacher->email }}
                                </span>
                            </div>
                        </div>
                        <div class="pt-2 flex items-center justify-between text-on-surface-variant text-[12px] border-t border-surface-container">
                            <span>Peran</span>
                            <span class="font-semibold text-jk-navy">Instruktur Utama</span>
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-surface-container-low text-center flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant/50">person_off</span>
                            <span class="font-body-sm text-on-surface-variant text-[13px]">Belum ada instruktur ditugaskan</span>
                            <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.edit'), $batch) }}"
                               class="text-jk-blue hover:underline font-label-sm text-[12px] font-semibold mt-1">
                                Tugaskan Guru Sekarang
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Metadata Riwayat --}}
                <div class="p-6 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-3.5">
                    <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider font-semibold">
                        Informasi Riwayat
                    </span>
                    <div class="flex flex-col divide-y divide-surface-container text-[13px]">
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Dibuat Oleh</span>
                            <span class="font-semibold text-jk-navy">{{ $batch->creator?->name ?? 'Operator' }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Tanggal Dibuat</span>
                            <span class="font-semibold text-jk-navy">{{ $batch->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Terakhir Diperbarui</span>
                            <span class="font-semibold text-jk-navy">{{ $batch->updated_at?->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Aksi Operasional Cepat --}}
                <div class="p-6 rounded-[24px] bg-jk-blue-08/60 border border-jk-blue/10 flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-jk-blue text-[20px]">calendar_month</span>
                        <h3 class="font-title-md text-jk-blue font-bold text-[14px]">Operasional Terkait</h3>
                    </div>
                    <p class="font-body-sm text-jk-navy text-[13px] leading-relaxed">
                        Atur sesi jadwal belajar atau tinjau materi modul untuk batch ini.
                    </p>
                    <div class="flex flex-col gap-2 pt-1">
                        <a wire:navigate href="{{ route(auth()->user()->managementRoute('session.create'), ['batch_id' => $batch->id]) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm text-center">
                            Tambah Sesi Baru
                        </a>
                        <a wire:navigate href="{{ route(auth()->user()->managementRoute('material.index'), ['batch_id' => $batch->id]) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-md text-[13px] font-semibold transition-all text-center">
                            Review Materi Modul
                        </a>
                    </div>
                </div>

            </div>

        </div>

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
                        Batch <strong>"{{ $batch->name }}"</strong> akan dihapus permanen.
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
