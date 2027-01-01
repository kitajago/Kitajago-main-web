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
            @if (session('option_notice'))
                <p role="status" class="rounded-xl bg-jk-lime-20 px-4 py-2.5 text-sm font-medium text-jk-navy">{{ session('option_notice') }}</p>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block font-semibold">Layanan / Program
                        <select wire:model.live="serviceType" class="mt-1 block w-full rounded-xl border border-jk-line p-2">
                            <option value="">Kelas historis</option>
                            @foreach ($this->services as $key => $service)
                                <option wire:key="class-service-{{ $key }}" value="{{ $key }}">
                                    {{ $service['label'] }}@if ($service['capacity']) ({{ $service['capacity'][0] === $service['capacity'][1] ? $service['capacity'][0] : $service['capacity'][0].'–'.$service['capacity'][1] }} org)@endif
                                </option>
                            @endforeach
                        </select>
                        @error('serviceType') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </label>
                    @if (auth()->user()->hasRole('admin'))
                        <button type="button" wire:click="$toggle('showAddService')" class="text-xs font-semibold text-jk-blue hover:underline">+ Tambah layanan / program baru</button>
                        @if ($showAddService)
                            <div class="space-y-2 rounded-xl bg-surface-container-low p-3">
                                <input wire:model="newServiceLabel" type="text" placeholder="Nama layanan (mis. KitaJago Semi-Private)" class="block w-full rounded-lg border border-jk-line bg-white px-3 py-1.5 text-xs">
                                @error('newServiceLabel') <span class="text-error text-xs">{{ $message }}</span> @enderror
                                <div class="grid grid-cols-2 gap-2">
                                    <input wire:model="newServiceMinQuota" type="number" min="1" max="200" placeholder="Min org (opsional)" class="block w-full rounded-lg border border-jk-line bg-white px-3 py-1.5 text-xs">
                                    <input wire:model="newServiceMaxQuota" type="number" min="1" max="200" placeholder="Maks org (opsional)" class="block w-full rounded-lg border border-jk-line bg-white px-3 py-1.5 text-xs">
                                </div>
                                <button type="button" wire:click="addService" class="rounded-lg bg-jk-blue px-3 py-1.5 text-xs font-semibold text-white">Simpan Layanan</button>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="space-y-2">
                    <label class="block font-semibold">Tingkat / Jenjang
                        <select wire:model="level" class="mt-1 block w-full rounded-xl border border-jk-line p-2">
                            <option value="">Pilih tingkat / jenjang</option>
                            @foreach ($this->levels as $lvl)
                                <option wire:key="class-level-{{ $lvl }}" value="{{ $lvl }}">{{ $lvl }}</option>
                            @endforeach
                        </select>
                        @error('level') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </label>
                    @if (auth()->user()->hasRole('admin'))
                        <button type="button" wire:click="$toggle('showAddLevel')" class="text-xs font-semibold text-jk-blue hover:underline">+ Tambah tingkat / jenjang baru</button>
                        @if ($showAddLevel)
                            <div class="flex gap-2 rounded-xl bg-surface-container-low p-3">
                                <input wire:model="newLevelName" type="text" placeholder="Contoh: UTBK / TK / Alumni" class="flex-1 rounded-lg border border-jk-line bg-white px-3 py-1.5 text-xs">
                                <button type="button" wire:click="addLevel" class="rounded-lg bg-jk-blue px-3 py-1.5 text-xs font-semibold text-white">Simpan</button>
                            </div>
                            @error('newLevelName') <span class="text-error text-xs">{{ $message }}</span> @enderror
                        @endif
                    @endif
                </div>
            </div>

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

                {{-- Guru Pengampu (1 atau lebih) --}}
                <div class="flex flex-col gap-2">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Guru Pengampu <span class="text-on-surface-variant font-normal">(Bisa pilih 1 atau lebih guru)</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 rounded-xl bg-surface-container-low p-3 max-h-48 overflow-y-auto">
                        @forelse ($this->teachers as $teacher)
                            <label wire:key="class-teacher-{{ $teacher->id }}" class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-[13px] cursor-pointer border border-transparent hover:border-jk-blue/30">
                                <input type="checkbox" wire:model="teacherIds" value="{{ $teacher->id }}" class="rounded border-jk-line text-jk-blue focus:ring-jk-blue">
                                <span class="truncate">{{ $teacher->name }}</span>
                            </label>
                        @empty
                            <p class="text-xs text-on-surface-variant col-span-full">Belum ada akun guru terdaftar.</p>
                        @endforelse
                    </div>
                    @error('teacherIds')
                        <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                    @enderror
                    @error('teacherIds.*')
                        <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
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
                        @if ($selectedCap = $this->services[$serviceType]['capacity'] ?? null)
                            <span class="text-[11px] text-jk-blue font-medium">
                                Menyesuaikan program: {{ $selectedCap[0] === $selectedCap[1] ? "otomatis {$selectedCap[0]} orang" : "rentang {$selectedCap[0]}–{$selectedCap[1]} orang" }}.
                            </span>
                        @endif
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
