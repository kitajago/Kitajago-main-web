<div x-data="{}" @notify.window="(() => { const msg = $event.detail.message; const el = document.getElementById('toast-notify'); if (el) { el.textContent = msg; el.classList.remove('opacity-0', 'translate-y-2'); el.classList.add('opacity-100', 'translate-y-0'); setTimeout(() => { el.classList.add('opacity-0', 'translate-y-2'); el.classList.remove('opacity-100', 'translate-y-0'); }, 3000); } })()">

    {{-- Toast notification --}}
    <div id="toast-notify"
         class="fixed bottom-6 right-6 z-[9999] px-5 py-3 rounded-xl bg-jk-blue text-jk-white font-label-md shadow-lg transition-all duration-300 opacity-0 translate-y-2 pointer-events-none">
    </div>

    <div class="flex flex-col w-full">
        <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">

            {{-- Page Header --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pt-2">
                <div class="flex flex-col gap-1.5 max-w-2xl">
                    <span class="px-2.5 py-1 w-fit rounded-full bg-jk-lime-20 text-jk-navy font-label-sm font-semibold tracking-wide uppercase text-[11px]">
                        Manajemen Kelas
                    </span>
                    <h1 class="font-headline-lg text-jk-blue tracking-tight">Kelola Kelas (Course)</h1>
                    <p class="font-body-md text-jk-navy text-[15px] leading-relaxed">
                        Buat dan kelola kelas pembelajaran. Atur kuota, harga, guru pengampu, dan status kelas.
                    </p>
                </div>
                <button wire:click="create"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-medium transition-all shadow-sm self-start md:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Tambah Kelas</span>
                </button>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
                <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-on-surface-variant">Total Kelas</span>
                        <span class="w-8 h-8 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">school</span>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="font-headline-md text-jk-blue leading-none">{{ $stats['total'] }}</span>
                        <span class="font-label-sm text-jk-navy">Kelas</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-on-surface-variant">Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">play_circle</span>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="font-headline-md text-secondary leading-none">{{ $stats['active'] }}</span>
                        <span class="font-label-sm text-jk-navy">Berjalan</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-on-surface-variant">Draft</span>
                        <span class="w-8 h-8 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">edit_note</span>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="font-headline-md text-jk-blue leading-none">{{ $stats['draft'] }}</span>
                        <span class="font-label-sm text-jk-navy">Persiapan</span>
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between hover:shadow-md transition-all">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-on-surface-variant">Selesai</span>
                        <span class="w-8 h-8 rounded-xl bg-surface-container text-on-surface-variant flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">task_alt</span>
                        </span>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="font-headline-md text-on-surface-variant leading-none">{{ $stats['completed'] }}</span>
                        <span class="font-label-sm text-jk-navy">Arsip</span>
                    </div>
                </div>
            </div>

            {{-- Search & Filter --}}
            <div class="p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center gap-4">
                <div class="relative flex items-center flex-1 max-w-md">
                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">search</span>
                    <input wire:model.live.debounce.300ms="search"
                           type="text"
                           placeholder="Cari nama kelas atau kategori..."
                           class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all text-[13px]" />
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @foreach ([''=>'Semua', 'active'=>'Aktif', 'draft'=>'Draft', 'completed'=>'Selesai'] as $val => $label)
                        <button wire:click="$set('filterStatus', '{{ $val }}')"
                                class="px-4 py-2 rounded-xl font-label-md text-[13px] transition-all
                                       {{ $filterStatus === $val ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Table --}}
            <div class="rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden">
                @if ($courses->isEmpty())
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <span class="material-symbols-outlined text-[52px] text-on-surface-variant/40 mb-3">school</span>
                        <p class="font-title-md text-on-surface-variant text-[16px]">Belum ada kelas</p>
                        <p class="font-body-sm text-on-surface-variant/70 text-[13px] mt-1">Klik "Tambah Kelas" untuk membuat kelas pertama.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-surface-container">
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Nama Kelas</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Guru Pengampu</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Kuota</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Harga</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-container">
                                @foreach ($courses as $course)
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col gap-0.5">
                                                <span class="font-label-md text-on-surface font-semibold text-[14px]">{{ $course->name }}</span>
                                                @if ($course->description)
                                                    <span class="font-body-sm text-on-surface-variant text-[12px] line-clamp-1">{{ $course->description }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-semibold">{{ $course->category }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($course->teacher)
                                                <div class="flex items-center gap-2">
                                                    <div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center font-bold text-[11px] flex-shrink-0">
                                                        {{ strtoupper(substr($course->teacher->name, 0, 2)) }}
                                                    </div>
                                                    <span class="font-body-sm text-on-surface text-[13px]">{{ $course->teacher->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-on-surface-variant/50 text-[13px] italic">Belum ditugaskan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-body-sm text-on-surface text-[13px]">{{ $course->quota }} orang</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-label-md text-jk-blue font-semibold text-[13px]">{{ $course->formattedPrice() }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($course->status === 'active')
                                                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px] w-fit">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                                    Aktif
                                                </span>
                                            @elseif ($course->status === 'draft')
                                                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[11px] w-fit">
                                                    <span class="material-symbols-outlined text-[13px]">edit_note</span>
                                                    Draft
                                                </span>
                                            @else
                                                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[11px] w-fit">
                                                    <span class="material-symbols-outlined text-[13px]">done_all</span>
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <button wire:click="edit({{ $course->id }})"
                                                        class="h-8 px-3 rounded-lg bg-jk-blue-08 text-jk-blue hover:bg-jk-blue hover:text-jk-white font-label-sm text-[12px] font-semibold transition-all flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[15px]">edit</span>
                                                    <span>Edit</span>
                                                </button>
                                                <button wire:click="confirmDelete({{ $course->id }})"
                                                        class="h-8 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-error-container hover:text-error font-label-sm text-[12px] transition-all flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[15px]">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($courses->hasPages())
                        <div class="px-6 py-4 border-t border-surface-container">
                            {{ $courses->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>

    {{-- ─── Create / Edit Modal ─── --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-data x-init="$el.querySelector('[data-modal]').focus()">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" wire:click="closeModal"></div>

            {{-- Panel --}}
            <div data-modal tabindex="-1"
                 class="relative z-10 w-full max-w-xl bg-jk-white rounded-[24px] shadow-2xl flex flex-col max-h-[90vh] overflow-hidden outline-none">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 pt-6 pb-4 border-b border-surface-container">
                    <div class="flex flex-col gap-0.5">
                        <h2 class="font-title-lg text-jk-blue font-bold text-[18px]">
                            {{ $editingId ? 'Edit Kelas' : 'Tambah Kelas Baru' }}
                        </h2>
                        <p class="font-body-sm text-on-surface-variant text-[13px]">
                            {{ $editingId ? 'Perbarui informasi kelas di bawah ini.' : 'Isi detail kelas yang akan dibuat.' }}
                        </p>
                    </div>
                    <button wire:click="closeModal"
                            class="w-9 h-9 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center transition-all">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="flex-1 overflow-y-auto px-6 py-5 flex flex-col gap-4">

                    {{-- Nama Kelas --}}
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Nama Kelas <span class="text-error">*</span>
                        </label>
                        <input wire:model="name"
                               type="text"
                               placeholder="Contoh: Web Development Dasar"
                               class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('name') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                        @error('name')
                            <span class="font-label-sm text-error text-[12px] flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">error</span>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Kategori & Status (2-col) --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-on-surface font-semibold text-[13px]">
                                Kategori <span class="text-error">*</span>
                            </label>
                            <select wire:model="category"
                                    class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('category') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                                <option value="">Pilih kategori</option>
                                @foreach (['Teknologi', 'Sains', 'Matematika', 'Komputer', 'Bahasa', 'Lainnya'] as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-on-surface font-semibold text-[13px]">
                                Status <span class="text-error">*</span>
                            </label>
                            <select wire:model="status"
                                    class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('status') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                                <option value="draft">Draft</option>
                                <option value="active">Aktif</option>
                                <option value="completed">Selesai</option>
                            </select>
                            @error('status')
                                <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Guru Pengampu --}}
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Guru Pengampu <span class="text-on-surface-variant font-normal">(Opsional)</span>
                        </label>
                        <select wire:model="teacherId"
                                class="h-11 px-4 rounded-xl bg-surface-container-low border border-transparent focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all">
                            <option value="">— Belum ditugaskan —</option>
                            @foreach ($this->teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kuota & Harga (2-col) --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-on-surface font-semibold text-[13px]">
                                Kuota Peserta <span class="text-error">*</span>
                            </label>
                            <input wire:model="quota"
                                   type="number" min="1" max="200"
                                   class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('quota') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                            @error('quota')
                                <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="font-label-md text-on-surface font-semibold text-[13px]">
                                Harga (Rp) <span class="text-error">*</span>
                            </label>
                            <input wire:model="price"
                                   type="number" min="0" step="1000"
                                   class="h-11 px-4 rounded-xl bg-surface-container-low border {{ $errors->has('price') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all" />
                            @error('price')
                                <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-md text-on-surface font-semibold text-[13px]">
                            Deskripsi <span class="text-on-surface-variant font-normal">(Opsional)</span>
                        </label>
                        <textarea wire:model="description"
                                  rows="3"
                                  placeholder="Deskripsi singkat mengenai kelas ini..."
                                  class="px-4 py-3 rounded-xl bg-surface-container-low border {{ $errors->has('description') ? 'border-error' : 'border-transparent' }} focus:outline-none focus:ring-2 focus:ring-jk-blue/25 font-body-sm text-on-surface text-[14px] transition-all resize-none"></textarea>
                        @error('description')
                            <span class="font-label-sm text-error text-[12px]">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 border-t border-surface-container flex items-center justify-end gap-3">
                    <button wire:click="closeModal"
                            class="px-5 py-2.5 rounded-xl bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-[13px] font-semibold transition-all">
                        Batal
                    </button>
                    <button wire:click="save" wire:loading.attr="disabled"
                            class="px-6 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md text-[13px] font-semibold transition-all shadow-sm flex items-center gap-2 disabled:opacity-60">
                        <span wire:loading.remove wire:target="save" class="material-symbols-outlined text-[16px]">{{ $editingId ? 'save' : 'add' }}</span>
                        <span wire:loading wire:target="save" class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
                        <span>{{ $editingId ? 'Simpan Perubahan' : 'Tambah Kelas' }}</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ─── Delete Confirm Modal ─── --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" wire:click="closeModal"></div>
            <div class="relative z-10 w-full max-w-sm bg-jk-white rounded-[24px] shadow-2xl p-6 flex flex-col gap-5">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-error-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-error text-[28px]">delete_forever</span>
                    </div>
                    <h3 class="font-title-lg text-on-surface font-bold text-[17px]">Hapus Kelas?</h3>
                    <p class="font-body-sm text-on-surface-variant text-[13px] leading-relaxed">
                        Kelas ini akan dihapus permanen dan tidak dapat dikembalikan.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button wire:click="closeModal"
                            class="flex-1 py-2.5 rounded-xl bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-md text-[13px] font-semibold transition-all">
                        Batal
                    </button>
                    <button wire:click="delete" wire:loading.attr="disabled"
                            class="flex-1 py-2.5 rounded-xl bg-error text-jk-white hover:bg-error/90 font-label-md text-[13px] font-semibold transition-all disabled:opacity-60 flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="delete">Ya, Hapus</span>
                        <span wire:loading wire:target="delete" class="material-symbols-outlined text-[16px] animate-spin">progress_activity</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
