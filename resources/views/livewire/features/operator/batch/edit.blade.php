<div class="flex flex-col w-full">
    <div class="w-full max-w-[960px] mx-auto flex flex-col gap-6">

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
            <span class="font-label-sm text-[13px] text-jk-blue font-semibold">Edit Batch</span>
        </nav>

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline-lg text-jk-blue tracking-tight">Edit Batch: {{ $batch->name }}</h1>
                <p class="font-body-md text-jk-navy text-[15px]">
                    Perbarui informasi jadwal, kuota, guru pengampu, atau link webinar Zoom untuk batch ini.
                </p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.show'), $batch) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                    <span>Lihat Detail</span>
                </a>
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.index')) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-[13px] font-semibold transition-all">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        {{-- Form Card --}}
        <form wire:submit="update" class="rounded-[24px] bg-surface-container-lowest shadow-sm p-6 sm:p-8 flex flex-col gap-6">
            @include('livewire.features.operator.batch.learning-fields')
            <div class="grid gap-4 md:grid-cols-3">
                <label>Operator teknis<select wire:model="operatorId" class="block w-full rounded-xl border p-2"><option value="">Belum ditugaskan</option>@foreach($this->operators as $operator)<option value="{{ $operator->id }}">{{ $operator->name }}</option>@endforeach</select></label>
                <label>Harga khusus batch (Rp)<input wire:model="price" type="number" min="0" placeholder="Ikuti harga program" class="block w-full rounded-xl border p-2"></label>
                <label>Tautan grup siswa<input wire:model="groupUrl" type="url" class="block w-full rounded-xl border p-2"></label>
            </div>
            @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif


            {{-- Section 1: Kelas & Identitas Batch --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2 pb-2 border-b border-surface-container">
                    <span class="material-symbols-outlined text-jk-blue text-[20px]">layers</span>
                    <h2 class="font-title-md text-jk-navy font-bold text-[16px]">Program Kelas & Identitas Batch</h2>
                </div>

                {{-- Pilih Kelas --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Program Kelas (Course) <span class="text-error">*</span>
                    </label>
                    <select wire:model="courseId"
                            class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('courseId') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                        <option value="">— Pilih Program Kelas —</option>
                        @foreach ($this->courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }} · {{ $c->serviceLabel() }}</option>
                        @endforeach
                    </select>
                    @error('courseId')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px] flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">error</span>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Nama Batch & Kode Batch (2 columns) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Nama Batch <span class="text-error">*</span>
                        </label>
                        <input wire:model="name"
                               type="text"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('name') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('name')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Kode Batch <span class="text-on-surface-variant font-normal">(Opsional)</span>
                        </label>
                        <input wire:model="batchCode"
                               type="text"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('batchCode')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Status & Guru Pengampu (2 columns) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Status Batch <span class="text-error">*</span>
                        </label>
                        <select wire:model="status"
                                class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('status') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                            <option value="upcoming">Akan Datang (Persiapan)</option>
                            <option value="active">Berjalan (Aktif)</option>
                            <option value="completed">Selesai (Diarsipkan)</option>
                        </select>
                        @error('status')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Guru Pengampu Batch <span class="text-on-surface-variant font-normal">(Opsional)</span>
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
                </div>
            </div>

            {{-- Section 2: Jadwal & Kuota --}}
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-2 pb-2 border-b border-surface-container">
                    <span class="material-symbols-outlined text-jk-blue text-[20px]">calendar_month</span>
                    <h2 class="font-title-md text-jk-navy font-bold text-[16px]">Jadwal & Kuota Peserta</h2>
                </div>

                {{-- Tanggal Mulai & Tanggal Selesai (2 columns) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Tanggal Mulai Kelas
                        </label>
                        <input wire:model="startDate"
                               type="date"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('startDate') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('startDate')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Tanggal Selesai Kelas
                        </label>
                        <input wire:model="endDate"
                               type="date"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('endDate') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('endDate')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Kuota & Info Jadwal Rutin (2 columns) --}}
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
                            Jadwal Rutin <span class="text-on-surface-variant font-normal">(Hari & Waktu)</span>
                        </label>
                        <input wire:model="scheduleInfo"
                               type="text"
                               placeholder="Contoh: Senin & Rabu, 19:30 - 21:00 WIB"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('scheduleInfo')
                            <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Tautan Zoom Webinar --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Link Zoom / Google Meet Webinar <span class="text-on-surface-variant font-normal">(Dapat diisi nanti)</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px]">videocam</span>
                        <input wire:model="zoomLink"
                               type="url"
                               placeholder="https://zoom.us/j/1234567890"
                               class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                    </div>
                    @error('zoomLink')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Catatan Batch --}}
                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface font-semibold text-[13px]">
                        Catatan Operasional Batch <span class="text-on-surface-variant font-normal">(Opsional)</span>
                    </label>
                    <textarea wire:model="description"
                              rows="3"
                              class="px-4 py-3 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all resize-none"></textarea>
                    @error('description')
                        <span data-swal-validation hidden style="display: none" class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Form Footer Actions --}}
            <div class="pt-4 border-t border-surface-container flex items-center justify-end gap-3">
                <a wire:navigate href="{{ route(auth()->user()->managementRoute('batch.index')) }}"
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
