<div class="max-w-4xl mx-auto py-4">
    <!-- Header Back Navigation -->
    <div class="flex items-center justify-between pb-6">
        <div class="flex items-center gap-3">
            <a wire:navigate href="{{ route('operator.session.index') }}" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors no-underline flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="flex flex-col">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm uppercase tracking-wider text-[11px] font-bold">
                        {{ $isEdit ? 'Mode Edit Sesi' : 'Mode Tambah Sesi' }}
                    </span>
                    <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                    <span class="font-label-sm text-on-surface-variant text-[12px]">Portal Operator</span>
                </div>
                <h1 class="font-headline-lg text-primary tracking-tight">
                    {{ $isEdit ? 'Edit Jadwal & Detail Sesi' : 'Tambah Sesi Pembelajaran Baru' }}
                </h1>
            </div>
        </div>
        <a wire:navigate href="{{ route('operator.session.index') }}" class="px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold transition-colors no-underline">
            Kembali ke Daftar
        </a>
    </div>

    <!-- Main Card Form -->
    <form wire:submit="save" class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-8 flex flex-col gap-6">
        <!-- Field 1: Batch Pelatihan -->
        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
                <label for="batchId" class="font-label-md text-jk-navy font-semibold text-sm flex items-center gap-1.5">
                    Batch Pelatihan <span class="text-error font-bold">*</span>
                </label>
                @if($selectedBatch)
                    <span class="font-label-sm text-xs text-on-surface-variant">
                        Program: <strong class="text-primary font-bold">{{ $selectedBatch->course?->name ?? '-' }}</strong>
                    </span>
                @endif
            </div>
            <div class="relative">
                <select wire:model.live="batchId" id="batchId" class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm appearance-none cursor-pointer">
                    <option value="">-- Pilih Batch Pelatihan --</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">
                            {{ $batch->name }} ({{ $batch->course?->name ?? 'Kursus' }})
                        </option>
                    @endforeach
                </select>
                <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
            </div>
            @error('batchId') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Field 2: Guru Pengampu -->
        <div class="flex flex-col gap-2">
            <label for="teacherId" class="font-label-md text-jk-navy font-semibold text-sm flex items-center justify-between">
                <span>Guru Pengampu (Mentor Utama)</span>
                <span class="font-label-sm text-xs text-on-surface-variant">Otomatis sinkron dengan penugasan batch</span>
            </label>
            <div class="relative">
                <select wire:model.live="teacherId" id="teacherId" class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm appearance-none cursor-pointer">
                    <option value="">-- Tanpa Guru Ditugaskan --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }} ({{ $teacher->email }})</option>
                    @endforeach
                </select>
                <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
            </div>
            @error('teacherId') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Field 3: Nomor Pertemuan & Judul Sesi -->
        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 sm:col-span-3 flex flex-col gap-2">
                <label for="sessionNumber" class="font-label-md text-jk-navy font-semibold text-sm">
                    Pertemuan Ke- <span class="text-error font-bold">*</span>
                </label>
                <div class="relative">
                    <input wire:model="sessionNumber" id="sessionNumber" type="number" min="1" max="99" class="w-full h-12 px-4 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm font-bold"/>
                </div>
                @error('sessionNumber') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="col-span-12 sm:col-span-9 flex flex-col gap-2">
                <label for="title" class="font-label-md text-jk-navy font-semibold text-sm">
                    Judul &amp; Topik Materi Sesi <span class="text-error font-bold">*</span>
                </label>
                <input wire:model="title" id="title" type="text" placeholder="Contoh: Sesi 5: Responsive Web Layout dengan CSS Grid & Flexbox" class="w-full h-12 px-4 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm"/>
                @error('title') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Field 4: Jadwal & Jam Pelaksanaan -->
        <div class="flex flex-col gap-3">
            <label class="font-label-md text-jk-navy font-semibold text-sm flex items-center justify-between">
                <span>Jadwal &amp; Jam Pelaksanaan (WIB) <span class="text-error font-bold">*</span></span>
                <span class="px-2.5 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-xs font-bold">WIB (Waktu Indonesia Barat)</span>
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <!-- Tanggal -->
                <div class="flex flex-col gap-1.5">
                    <span class="font-label-sm text-xs text-on-surface-variant font-medium">Tanggal Sesi</span>
                    <input wire:model.live="date" type="date" class="w-full h-12 px-4 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm"/>
                    @error('date') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
                </div>
                <!-- Jam Mulai -->
                <div class="flex flex-col gap-1.5">
                    <span class="font-label-sm text-xs text-on-surface-variant font-medium">Jam Mulai</span>
                    <input wire:model.live="startTime" type="time" class="w-full h-12 px-4 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm font-semibold"/>
                    @error('startTime') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
                </div>
                <!-- Jam Selesai -->
                <div class="flex flex-col gap-1.5">
                    <span class="font-label-sm text-xs text-on-surface-variant font-medium">Jam Selesai</span>
                    <input wire:model.live="endTime" type="time" class="w-full h-12 px-4 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-sm font-semibold"/>
                    @error('endTime') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Field 5: Schedule Conflict Warning Banner -->
        @if($conflictWarning)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 shadow-sm flex flex-col gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-amber-700">
                        <span class="material-symbols-outlined text-[22px]">warning</span>
                    </div>
                    <div class="flex flex-col gap-1 flex-1">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-amber-900 text-sm font-bold tracking-tight">
                                Peringatan Bentrok Jadwal Terdeteksi!
                            </span>
                            <span class="px-2 py-0.5 rounded bg-amber-200 text-amber-900 font-label-sm text-[10px] font-bold uppercase">
                                Perhatian
                            </span>
                        </div>
                        <p class="font-body-sm text-amber-800 text-xs leading-relaxed">
                            {{ $conflictWarning }}
                        </p>
                    </div>
                </div>
                <div class="pl-12 flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-amber-200/60">
                    <span class="font-body-sm text-amber-800 text-xs">
                        Disarankan memilih slot malam atau jam berbeda.
                    </span>
                    <button wire:click="applyRecommendationTime('19:30', '21:00')" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-200 hover:bg-amber-300 text-amber-950 font-label-md text-xs font-bold transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[15px]">auto_fix_high</span>
                        Gunakan rekomendasi: 19:30 – 21:00 WIB
                    </button>
                </div>
            </div>
        @endif

        <!-- Field 6: Konfigurasi Zoom Webinar -->
        <div class="flex flex-col gap-4 p-5 rounded-2xl bg-surface-container-low border border-surface-container-high">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-jk-blue text-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">videocam</span>
                    </div>
                    <span class="font-headline-sm text-jk-navy font-bold text-sm">Konfigurasi Zoom Webinar</span>
                </div>
                <button wire:click="generateZoomCredentials" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-jk-lime text-jk-blue hover:bg-secondary-fixed font-label-sm text-xs font-bold shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[16px]">magic_button</span>
                    <span>Generate Otomatis</span>
                </button>
            </div>

            <!-- Zoom URL Field -->
            <div class="flex flex-col gap-1.5">
                <label for="zoomLink" class="font-label-sm text-xs text-on-surface-variant font-medium">
                    Tautan Zoom Meeting / Webinar URL
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px]">link</span>
                    <input wire:model="zoomLink" id="zoomLink" type="text" placeholder="https://zoom.us/j/1234567890?pwd=..." class="w-full h-12 pl-10 pr-4 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono"/>
                </div>
                @error('zoomLink') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Zoom ID & Passcode Dual Input -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="zoomMeetingId" class="font-label-sm text-xs text-on-surface-variant font-medium">Meeting ID</label>
                    <input wire:model="zoomMeetingId" id="zoomMeetingId" type="text" placeholder="882 1920 4410" class="w-full h-11 px-3.5 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono font-bold"/>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="zoomPasscode" class="font-label-sm text-xs text-on-surface-variant font-medium">Passcode / Sandi</label>
                    <input wire:model="zoomPasscode" id="zoomPasscode" type="text" placeholder="jago2026" class="w-full h-11 px-3.5 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs font-mono font-bold tracking-wider"/>
                </div>
            </div>
        </div>

        <!-- Field 7: Status & Rekaman -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label for="status" class="font-label-md text-jk-navy font-semibold text-sm">
                    Status Sesi <span class="text-error font-bold">*</span>
                </label>
                <div class="relative">
                    <select wire:model="status" id="status" class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-low font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm appearance-none cursor-pointer">
                        <option value="scheduled">Dijadwalkan</option>
                        <option value="ongoing">Berlangsung</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
                </div>
                @error('status') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-col gap-2">
                <label for="recordingLink" class="font-label-md text-jk-navy font-semibold text-sm">
                    Tautan Rekaman Sesi <span class="text-on-surface-variant font-normal text-xs">(Opsional)</span>
                </label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px]">play_circle</span>
                    <input wire:model="recordingLink" id="recordingLink" type="text" placeholder="https://youtube.com/... atau tautan cloud" class="w-full h-12 pl-10 pr-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm text-xs"/>
                </div>
                @error('recordingLink') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Field 8: Deskripsi Materi Sesi -->
        <div class="flex flex-col gap-2">
            <label for="description" class="font-label-md text-jk-navy font-semibold text-sm">
                Deskripsi Materi / Modul Pembelajaran <span class="text-on-surface-variant font-normal text-xs">(Opsional)</span>
            </label>
            <textarea wire:model="description" id="description" rows="3" placeholder="Tuliskan ringkasan materi, modul yang dibahas, atau persiapan sebelum sesi kelas..." class="w-full p-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm resize-none text-xs leading-relaxed"></textarea>
            @error('description') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Field 9: Catatan Internal Operator -->
        <div class="flex flex-col gap-2">
            <label for="internalNotes" class="font-label-md text-jk-navy font-semibold text-sm flex items-center justify-between">
                <span>Catatan Khusus Koordinasi Operator</span>
                <span class="font-label-sm text-xs text-on-surface-variant font-normal">Hanya terlihat oleh tim internal Kitajago</span>
            </label>
            <textarea wire:model="internalNotes" id="internalNotes" rows="2" placeholder="Tuliskan catatan briefing teknis, kendala device, instruksi co-host..." class="w-full p-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-jk-blue shadow-sm resize-none text-xs leading-relaxed"></textarea>
            @error('internalNotes') <span data-swal-validation hidden style="display: none" class="text-error font-label-sm text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button Row -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-high">
            <a wire:navigate href="{{ route('operator.session.index') }}" class="px-6 py-3 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-sm font-semibold transition-all no-underline">
                Batal
            </a>
            <button type="submit" class="px-7 py-3 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-[20px]">bookmark_add</span>
                <span wire:loading wire:target="save" class="material-symbols-outlined text-[20px] animate-spin">refresh</span>
                <span>{{ $isEdit ? 'Perbarui Sesi' : 'Simpan Jadwal Sesi' }}</span>
            </button>
        </div>
    </form>
</div>
