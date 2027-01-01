<div class="flex flex-col w-full">
    @if(session('error'))<p role="alert" class="rounded-xl bg-error-container p-3">{{ session('error') }}</p>@endif
    <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">
        @if($course->level || $course->study_format)<p class="rounded-xl bg-white p-4">{{ collect([$course->level, $course->study_format])->filter()->join(' · ') }}</p>@endif


        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 pt-2">
            <a wire:navigate href="{{ route(auth()->user()->managementRoute('dashboard')) }}" class="font-label-sm text-[13px] text-on-surface-variant hover:text-jk-blue transition-colors">
                Beranda
            </a>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant">chevron_right</span>
            <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.index')) }}" class="font-label-sm text-[13px] text-on-surface-variant hover:text-jk-blue transition-colors">
                Kelola Kelas
            </a>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant">chevron_right</span>
            <span class="font-label-sm text-[13px] text-jk-blue font-semibold">Detail Kelas</span>
        </nav>

        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm font-semibold text-[12px]">
                        {{ $course->category }}
                    </span>
                    @if ($course->status === 'active')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[12px]">
                            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                            Aktif
                        </span>
                    @elseif ($course->status === 'draft')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[12px]">
                            <span class="material-symbols-outlined text-[14px]">edit_note</span>
                            Draft
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[12px]">
                            <span class="material-symbols-outlined text-[14px]">done_all</span>
                            Selesai
                        </span>
                    @endif
                </div>
                <h1 class="font-headline-lg text-jk-blue tracking-tight">{{ $course->name }}</h1>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.index')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali</span>
                </a>
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.edit'), $course) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    <span>Edit Kelas</span>
                </a>
                <button wire:click="confirmDelete"
                        type="button"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-error-container/40 hover:bg-error-container text-error font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    <span>Hapus</span>
                </button>
            </div>
        </div>

        {{-- Bento Grid Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left 2 Columns: Description & Details --}}
            <div class="lg:col-span-2 flex flex-col gap-6">

                {{-- Deskripsi Program --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface-container">
                        <span class="material-symbols-outlined text-jk-blue text-[22px]">description</span>
                        <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Deskripsi & Kurikulum</h2>
                    </div>
                    @if ($course->description)
                        <div class="font-body-md text-on-surface-variant text-[14px] leading-relaxed whitespace-pre-line">
                            {{ $course->description }}
                        </div>
                    @else
                        <p class="font-body-sm text-on-surface-variant/60 text-[13px] italic">
                            Belum ada deskripsi untuk program kelas ini.
                        </p>
                    @endif
                </div>

                {{-- Informasi Operasional Kelas --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-5">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface-container">
                        <span class="material-symbols-outlined text-jk-blue text-[22px]">tune</span>
                        <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Pengaturan Operasional</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">group</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Kuota Maksimal</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $course->quota }} Peserta</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">payments</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Biaya Kursus</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $course->formattedPrice() }}</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-jk-lime-20 text-jk-navy flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">category</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Kategori Program</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $course->category }}</span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-surface-container-low flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-[22px]">verified</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider">Status Kursus</span>
                                <span class="font-title-md text-jk-navy font-bold text-[16px]">{{ $course->statusLabel() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Materi & Modul Ajar Kelas (Operator Input) --}}
                <div class="p-6 sm:p-8 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-5">
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-surface-container">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-jk-blue text-[22px]">menu_book</span>
                            <h2 class="font-title-md text-jk-navy font-bold text-[17px]">Materi &amp; Modul Ajar Kelas</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-semibold">
                            Otomatis tampil ke semua batch
                        </span>
                    </div>

                    @if (session('success'))
                        <p role="status" class="rounded-xl bg-jk-lime-20 px-4 py-2.5 text-sm font-medium text-jk-navy">{{ session('success') }}</p>
                    @endif

                    <form wire:submit="addMaterial" class="space-y-4 rounded-2xl bg-surface-container-low p-4 sm:p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex flex-col gap-1 text-xs font-semibold text-jk-navy">
                                Judul Materi *
                                <input wire:model="materialTitle" type="text" placeholder="Contoh: Modul 1 / PPT Pembahasan" class="h-10 rounded-xl border border-jk-line bg-white px-3 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-jk-blue">
                                @error('materialTitle') <span class="text-error font-normal">{{ $message }}</span> @enderror
                            </label>
                            <label class="flex flex-col gap-1 text-xs font-semibold text-jk-navy">
                                Jenis Materi *
                                <select wire:model="materialType" class="h-10 rounded-xl border border-jk-line bg-white px-3 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-jk-blue">
                                    <option value="document">Dokumen / Modul Ajar</option>
                                    <option value="slide">Slide / PPT</option>
                                    <option value="video">Video (Link YouTube / Berkas)</option>
                                    <option value="code">Starter Code / Arsip</option>
                                    <option value="worksheet">Lembar Kerja / Soal</option>
                                </select>
                                @error('materialType') <span class="text-error font-normal">{{ $message }}</span> @enderror
                            </label>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-jk-navy cursor-pointer">
                            <input wire:model="materialIsAnnotated" type="checkbox" class="rounded border-jk-line text-jk-blue focus:ring-jk-blue">
                            Tandai sebagai PPT / materi yang sudah dicoret (anotasi)
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex flex-col gap-1 text-xs font-semibold text-jk-navy">
                                Unggah Berkas (semua format, maks. 25 MB)
                                <input wire:model="materialFile" type="file" class="block w-full rounded-xl border border-jk-line bg-white px-3 py-1.5 text-xs font-normal">
                                @error('materialFile') <span class="text-error font-normal">{{ $message }}</span> @enderror
                            </label>
                            <label class="flex flex-col gap-1 text-xs font-semibold text-jk-navy">
                                Tautan Eksternal / Link YouTube
                                <input wire:model="materialExternalLink" type="text" placeholder="https://youtu.be/... atau link Drive" class="h-10 rounded-xl border border-jk-line bg-white px-3 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-jk-blue">
                                @error('materialExternalLink') <span class="text-error font-normal">{{ $message }}</span> @enderror
                            </label>
                        </div>

                        <label class="flex flex-col gap-1 text-xs font-semibold text-jk-navy">
                            Catatan / Deskripsi (Opsional)
                            <textarea wire:model="materialDescription" rows="2" placeholder="Ringkasan materi yang akan dibahas di kelas ini..." class="rounded-xl border border-jk-line bg-white p-3 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-jk-blue"></textarea>
                            @error('materialDescription') <span class="text-error font-normal">{{ $message }}</span> @enderror
                        </label>

                        <div class="flex justify-end">
                            <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center gap-2 rounded-xl bg-jk-blue px-5 py-2.5 text-xs font-semibold text-white hover:bg-jk-navy disabled:opacity-60">
                                <span class="material-symbols-outlined text-[16px]">upload_file</span>
                                <span>Tambahkan Materi Kelas</span>
                            </button>
                        </div>
                    </form>

                    <div class="divide-y divide-surface-container">
                        @forelse ($course->materials as $material)
                            <div wire:key="course-material-{{ $material->id }}" class="py-3.5 flex flex-wrap items-start justify-between gap-3">
                                <div class="space-y-1 min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="material-symbols-outlined text-jk-blue text-[18px]">{{ $material->typeIcon() }}</span>
                                        <strong class="text-sm text-jk-navy">{{ $material->title }}</strong>
                                        <span class="rounded-full bg-surface-container px-2 py-0.5 text-[11px] font-medium text-on-surface-variant">{{ $material->typeLabel() }}</span>
                                        <span class="rounded-full bg-jk-blue-08 px-2 py-0.5 text-[11px] font-semibold text-jk-blue">{{ $material->sourceLabel() }}</span>
                                        @if ($material->is_annotated)
                                            <span class="rounded-full bg-jk-lime-20 px-2 py-0.5 text-[11px] font-semibold text-jk-navy">PPT Dicoret</span>
                                        @endif
                                    </div>
                                    @if ($material->description)
                                        <p class="text-xs text-on-surface-variant">{{ $material->description }}</p>
                                    @endif
                                    <x-material-links :material="$material" embed />
                                </div>
                                <button type="button" wire:click="deleteMaterial({{ $material->id }})" wire:confirm="Hapus materi ini dari kelas?" class="rounded-lg bg-error-container/50 px-3 py-1.5 text-xs font-semibold text-error hover:bg-error-container">
                                    Hapus
                                </button>
                            </div>
                        @empty
                            <p class="py-3 text-sm text-on-surface-variant italic">Belum ada materi yang diinput untuk kelas ini.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Right 1 Column: Teacher & Metadata Cardlets --}}
            <div class="flex flex-col gap-6">

                {{-- Guru Pengampu Cardlet --}}
                @php($assignedTeachers = $course->assignedTeachers())
                <div class="p-6 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-4">
                    <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider font-semibold">
                        Guru Pengampu ({{ $assignedTeachers->count() }})
                    </span>
                    @forelse ($assignedTeachers as $idx => $assignedTeacher)
                        <div wire:key="assigned-teacher-{{ $assignedTeacher->id }}" class="flex items-center gap-3.5 pt-1">
                            <div class="w-12 h-12 rounded-2xl bg-jk-blue text-jk-white flex items-center justify-center font-bold text-[16px] shadow-sm flex-shrink-0">
                                {{ strtoupper(substr($assignedTeacher->name, 0, 2)) }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-title-md text-jk-navy font-bold text-[15px] truncate">
                                    {{ $assignedTeacher->name }}
                                </span>
                                <span class="font-body-sm text-on-surface-variant text-[12px] truncate">
                                    {{ $assignedTeacher->email }}
                                </span>
                                <span class="text-[11px] font-semibold text-jk-blue">{{ $idx === 0 ? 'Instruktur Utama' : 'Instruktur Pendamping' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 rounded-xl bg-surface-container-low text-center flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-[28px] text-on-surface-variant/50">person_off</span>
                            <span class="font-body-sm text-on-surface-variant text-[13px]">Belum ada guru yang ditugaskan</span>
                            <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.edit'), $course) }}"
                               class="text-jk-blue hover:underline font-label-sm text-[12px] font-semibold mt-1">
                                Tugaskan Guru Sekarang
                            </a>
                        </div>
                    @endforelse
                </div>

                {{-- Metadata Riwayat --}}
                <div class="p-6 rounded-[24px] bg-surface-container-lowest shadow-sm flex flex-col gap-3.5">
                    <span class="font-label-sm text-on-surface-variant text-[11px] uppercase tracking-wider font-semibold">
                        Informasi Riwayat
                    </span>
                    <div class="flex flex-col divide-y divide-surface-container text-[13px]">
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Dibuat Oleh</span>
                            <span class="font-semibold text-jk-navy">{{ $course->creator?->name ?? 'Operator' }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Tanggal Dibuat</span>
                            <span class="font-semibold text-jk-navy">{{ $course->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <span class="text-on-surface-variant">Terakhir Diperbarui</span>
                            <span class="font-semibold text-jk-navy">{{ $course->updated_at?->format('d M Y, H:i') ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Action Cardlet --}}
                <div class="p-6 rounded-[24px] bg-jk-blue-08/60 border border-jk-blue/10 flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-jk-blue text-[20px]">layers</span>
                        <h3 class="font-title-md text-jk-blue font-bold text-[14px]">Operasional Terkait</h3>
                    </div>
                    <p class="font-body-sm text-jk-navy text-[13px] leading-relaxed">
                        Lanjutkan pengelolaan dengan membuka batch atau menjadwalkan sesi belajar untuk kelas ini.
                    </p>
                    <div class="flex flex-col gap-2 pt-1">
                        <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.index')) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm text-center">
                            Lihat Batch Terdaftar
                        </a>
                        <a wire:navigate href="{{ route(auth()->user()->managementRoute('session.create')) }}"
                           class="w-full py-2.5 px-4 rounded-xl bg-surface-container hover:bg-surface-container-high text-jk-navy font-label-md text-[13px] font-semibold transition-all text-center">
                            Jadwalkan Sesi Baru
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
                    <h3 class="font-title-lg text-on-surface font-bold text-[17px]">Hapus Kelas?</h3>
                    <p class="font-body-sm text-on-surface-variant text-[13px] leading-relaxed">
                        Kelas <strong>"{{ $course->name }}"</strong> akan dihapus permanen.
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
