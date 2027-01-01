<div class="max-w-4xl mx-auto py-4">
    <!-- Header Back Navigation -->
    <div class="flex items-center justify-between pb-6">
        <div class="flex items-center gap-3">
            <a wire:navigate href="{{ route('teacher.material.index') }}" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors no-underline flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="flex flex-col">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm uppercase tracking-wider text-[11px] font-bold">Portal Guru</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                    <span class="font-label-sm text-on-surface-variant text-[12px]">Bahan Ajar &amp; Kurikulum</span>
                </div>
                <h1 class="font-headline-lg text-primary tracking-tight">Unggah &amp; Kelola Modul Ajar</h1>
            </div>
        </div>
        <a wire:navigate href="{{ route('teacher.material.index') }}" class="px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-xs font-semibold transition-colors no-underline">
            Kembali ke Daftar Materi
        </a>
    </div>

    <!-- Main Card Form -->
    <form wire:submit="save" class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-8 flex flex-col gap-6">
        <!-- Field 1 & 2: Batch & Sesi Pertemuan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Dropdown Batch -->
            <div class="flex flex-col gap-1.5">
                <label for="batchSelect" class="font-label-md text-sm font-semibold text-jk-navy flex items-center gap-1">
                    Pilih Batch Kelas yang Anda Ampu <span class="text-error">*</span>
                </label>
                <div class="relative">
                    <select wire:model.live="batchId" id="batchSelect" class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-low text-on-surface font-body-md text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-jk-blue cursor-pointer">
                        <option value="">-- Pilih Batch Kelas --</option>
                        @foreach($batches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->course?->name }})</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-3.5 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
                </div>
                @error('batchId') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Dropdown Pertemuan / Sesi -->
            <div class="flex flex-col gap-1.5">
                <label for="sessionSelect" class="font-label-md text-sm font-semibold text-jk-navy flex items-center gap-1">
                    Sesi Pertemuan Terkait (Opsional)
                </label>
                <div class="relative">
                    <select wire:model="sessionId" id="sessionSelect" class="w-full h-12 pl-4 pr-10 rounded-xl bg-surface-container-low text-on-surface font-body-md text-sm appearance-none focus:outline-none focus:ring-2 focus:ring-jk-blue cursor-pointer">
                        <option value="">-- Modul Umum Seluruh Batch --</option>
                        @foreach($sessions as $sess)
                            <option value="{{ $sess->id }}">Sesi #{{ $sess->session_number }}: {{ $sess->title }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-3.5 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
                </div>
                @error('sessionId') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Field 3: Judul Materi -->
        <div class="flex flex-col gap-1.5">
            <label for="materialTitle" class="font-label-md text-sm font-semibold text-jk-navy flex items-center justify-between">
                <span>Judul Modul / Bahan Pembelajaran <span class="text-error">*</span></span>
                <span class="font-label-sm text-xs text-on-surface-variant">Maks. 255 karakter</span>
            </label>
            <input wire:model="title" id="materialTitle" type="text" placeholder="Contoh: Modul 4: Flexbox & Grid Modern Cheat Sheet & Lab Guide" class="w-full h-12 px-4 rounded-xl bg-surface-container-low text-on-surface font-body-md text-sm focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
            @error('title') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Field 4: Tipe Format Materi -->
        <div class="flex flex-col gap-2">
            <label class="font-label-md text-sm font-semibold text-jk-navy">
                Tipe Format Berkas Materi <span class="text-error">*</span>
            </label>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <button wire:click="selectType('document')" type="button" class="p-3.5 rounded-xl border-2 flex flex-col items-center justify-center gap-1 transition-all {{ $type === 'document' ? 'border-jk-blue bg-jk-blue/10 text-jk-blue font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[24px]">menu_book</span>
                    <span class="font-label-sm text-xs leading-tight">Dokumen Panduan</span>
                    <span class="text-[10px] opacity-70">PDF / DOCX</span>
                </button>
                <button wire:click="selectType('slide')" type="button" class="p-3.5 rounded-xl border-2 flex flex-col items-center justify-center gap-1 transition-all {{ $type === 'slide' ? 'border-jk-blue bg-jk-blue/10 text-jk-blue font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[24px]">slideshow</span>
                    <span class="font-label-sm text-xs leading-tight">Slide Presentasi</span>
                    <span class="text-[10px] opacity-70">PPTX / PDF</span>
                </button>
                <button wire:click="selectType('video')" type="button" class="p-3.5 rounded-xl border-2 flex flex-col items-center justify-center gap-1 transition-all {{ $type === 'video' ? 'border-jk-blue bg-jk-blue/10 text-jk-blue font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[24px]">videocam</span>
                    <span class="font-label-sm text-xs leading-tight">Video Tutorial</span>
                    <span class="text-[10px] opacity-70">MP4 / Link</span>
                </button>
                <button wire:click="selectType('code')" type="button" class="p-3.5 rounded-xl border-2 flex flex-col items-center justify-center gap-1 transition-all {{ $type === 'code' ? 'border-jk-blue bg-jk-blue/10 text-jk-blue font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[24px]">folder_zip</span>
                    <span class="font-label-sm text-xs leading-tight">Starter Code</span>
                    <span class="text-[10px] opacity-70">ZIP / Git</span>
                </button>
                <button wire:click="selectType('worksheet')" type="button" class="p-3.5 rounded-xl border-2 flex flex-col items-center justify-center gap-1 transition-all {{ $type === 'worksheet' ? 'border-jk-blue bg-jk-blue/10 text-jk-blue font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[24px]">assignment</span>
                    <span class="font-label-sm text-xs leading-tight">Lembar Kerja</span>
                    <span class="text-[10px] opacity-70">Latihan Soal</span>
                </button>
            </div>
            @error('type') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Field 5: Tautan Eksternal / YouTube / Google Drive -->
        <label class="inline-flex items-center gap-2 text-sm font-semibold text-jk-navy cursor-pointer">
            <input wire:model="isAnnotated" type="checkbox" class="rounded border-jk-line text-jk-blue focus:ring-jk-blue">
            Tandai sebagai PPT / materi yang sudah dicoret (anotasi)
        </label>

        <div class="flex flex-col gap-1.5">
            <label for="externalLink" class="font-label-md text-sm font-semibold text-jk-navy flex items-center justify-between">
                <span>Tautan Video YouTube / Google Drive / GitHub <span class="font-normal text-xs text-on-surface-variant">(Opsional jika unggah berkas)</span></span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-[18px] text-on-surface-variant">link</span>
                <input wire:model="externalLink" id="externalLink" type="text" placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..." class="w-full h-12 pl-10 pr-4 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue"/>
            </div>
            @error('externalLink') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
        </div>

        <label class="block font-semibold">Berkas tambahan (segala jenis file, maks. 25 MB)<input wire:model="file" type="file" class="block w-full py-2"></label>
            @error('file')<span role="alert">{{ $message }}</span>@enderror
            <!-- Field 6: Deskripsi Materi -->
        <div class="flex flex-col gap-1.5">
            <label for="materialDesc" class="font-label-md text-sm font-semibold text-jk-navy">
                Deskripsi Singkat &amp; Sasaran Belajar
            </label>
            <textarea wire:model="description" id="materialDesc" rows="3" placeholder="Jelaskan ringkasan materi atau tujuan yang diharapkan dicapai siswa setelah mempelajari berkas ini..." class="w-full p-4 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue resize-none leading-relaxed"></textarea>
            @error('description') <span data-swal-validation hidden style="display: none" class="text-error text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button Row -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface-container-high">
            <a wire:navigate href="{{ route('teacher.material.index') }}" class="px-6 py-3 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-sm font-semibold transition-all no-underline">
                Batal
            </a>
            <button type="submit" class="px-7 py-3 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-[20px]">cloud_upload</span>
                <span wire:loading wire:target="save" class="material-symbols-outlined text-[20px] animate-spin">refresh</span>
                <span>Unggah &amp; Simpan Materi</span>
            </button>
        </div>
    </form>
</div>
