<div class="flex flex-col w-full">
    <div class="w-full max-w-[960px] mx-auto flex flex-col gap-6">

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
            <span class="font-label-sm text-[13px] text-jk-blue font-semibold">Edit Kelas</span>
        </nav>

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline-lg text-jk-blue tracking-tight">Edit Kelas: {{ $course->name }}</h1>
                <p class="font-body-md text-jk-navy text-[15px]">
                    Perbarui informasi, harga, kuota, atau status program kelas ini.
                </p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.show'), $course) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                    <span>Lihat Detail</span>
                </a>
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.index')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <form wire:submit="update" class="rounded-[24px] bg-surface-container-lowest shadow-sm p-6 sm:p-8 flex flex-col gap-6">
            <div class="grid gap-4 md:grid-cols-2"><label class="block font-semibold">Layanan privat
                <select wire:model.live="serviceType" class="mt-1 block w-full rounded-xl border border-jk-line p-2" >
                    <option value="">Kelas historis</option>
                    @foreach (\App\Models\Course::PrivateServices as $key => $service)
                        <option wire:key="class-service-{{ $key }}" value="{{ $key }}">{{ $service['label'] }}</option>
                    @endforeach
                </select>
                @error('serviceType') <span class="text-error">{{ $message }}</span> @enderror
            </label>
            <label>Tingkat / jenjang<input wire:model="level" class="block w-full rounded-xl border p-2" maxlength="100"></label></div>

            {{-- Section 1: Informasi Dasar --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2 pb-2 border-b border-surface-container">
                    <span class="material-symbols-outlined text-jk-blue text-[20px]">school</span>
                    <h2 class="font-title-md text-jk-navy font-bold text-[16px]">Informasi Dasar Kelas</h2>
                </div>

                {{-- Nama Kelas --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Nama Kelas <span class="text-error">*</span>
                    </label>
                    <input wire:model="name"
                           type="text"
                           class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('name') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                    @error('name')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px] flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">error</span>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Kategori & Status (2 columns) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Kategori Program <span class="text-error">*</span>
                        </label>
                        <select wire:model="category"
                                class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('category') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                            <option value="">Pilih kategori program</option>
                            @foreach (['Teknologi', 'Sains', 'Matematika', 'Komputer', 'Bahasa', 'Bisnis & Karir', 'Desain & Kreatif', 'Lainnya'] as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Status Kelas <span class="text-error">*</span>
                        </label>
                        <select wire:model="status"
                                class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('status') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                            <option value="draft">Draft (Persiapan)</option>
                            <option value="active">Aktif (Sedang Berjalan / Dibuka)</option>
                            <option value="completed">Selesai (Diarsipkan)</option>
                        </select>
                        @error('status')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Deskripsi & Kurikulum Singkat <span class="text-on-surface-variant font-normal">(Opsional)</span>
                    </label>
                    <textarea wire:model="description"
                              rows="4"
                              class="px-4 py-3 rounded-xl bg-surface-container-low border {{ $errors->has('description') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all resize-none"></textarea>
                    @error('description')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Section 2: Operasional & Pengajar --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2 pb-2 border-b border-surface-container">
                    <span class="material-symbols-outlined text-jk-blue text-[20px]">person_pin</span>
                    <h2 class="font-title-md text-jk-navy font-bold text-[16px]">Penugasan Guru & Kuota</h2>
                </div>

                {{-- Guru Pengampu --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Guru Pengampu Utama <span class="text-on-surface-variant font-normal">(Dapat ditentukan nanti)</span>
                    </label>
                    <select wire:model="teacherId"
                            class="h-11 px-4 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                        <option value="">— Belum Ditugaskan —</option>
                        @foreach ($this->teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                    @error('teacherId')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kuota & Harga (2 columns) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Kuota Maksimal Peserta <span class="text-error">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <input wire:model="quota"
                                   type="number" min="1" max="200"
                                   class="w-full h-11 pl-4 pr-16 rounded-xl bg-surface-container-low border {{ $errors->has('quota') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                            <span class="absolute right-4 text-on-surface-variant text-[13px] font-label-sm pointer-events-none">Orang</span>
                        </div>
                        @error('quota')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Harga Pendaftaran (Rp) <span class="text-error">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <span class="absolute left-4 text-on-surface-variant text-[13px] font-label-sm font-semibold pointer-events-none">Rp</span>
                            <input wire:model="price"
                                   type="number" min="0" step="1000"
                                   class="w-full h-11 pl-12 pr-4 rounded-xl bg-surface-container-low border {{ $errors->has('price') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        </div>
                        @error('price')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Form Footer Actions --}}
            <div class="pt-4 border-t border-surface-container flex items-center justify-end gap-3">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('class.index')) }}"
                   class="px-6 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-[14px] font-semibold transition-all">
                    Batal
                </a>
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="px-6 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[14px] font-semibold transition-all shadow-sm flex items-center gap-2 disabled:opacity-60">
                    <span wire:loading.remove wire:target="update" class="material-symbols-outlined text-[18px]">save</span>
                    <span wire:loading wire:target="update" class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>

    </div>
</div>
