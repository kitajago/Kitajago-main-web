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
                        Manajemen Kelas
                    </span>
                    <span class="text-on-surface-variant font-label-sm text-[12px] flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Sinkronisasi Real-Time
                    </span>
                </div>
                <h1 class="font-headline-lg text-jk-blue tracking-tight">Kelola Kelas</h1>
                <p class="font-body-md text-jk-navy text-[15px] leading-relaxed">
                    Daftar seluruh kelas pembelajaran. Atur katalog kursus, jadwal kuota, harga, dan guru pengampu.
                </p>
            </div>
            <div class="flex items-center gap-3 self-start md:self-auto">
                <a wire:navigate
                   href="{{ route('operator.class.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-semibold text-[14px] transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    <span>Tambah Kelas</span>
                </a>
            </div>
        </div>

        {{-- Stats Cards --}}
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
                    <span class="font-label-sm text-jk-navy">Program</span>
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

        {{-- Search & Filter Toolbar --}}
        <div class="p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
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
                            type="button"
                            class="px-4 py-2 rounded-xl font-label-md text-[13px] transition-all
                                   {{ $filterStatus === $val ? 'bg-jk-blue text-jk-white shadow-sm font-semibold' : 'text-on-surface-variant hover:bg-surface-container' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Table Container --}}
        <div class="rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden flex flex-col">
            @if ($courses->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 px-6 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-jk-blue-08 text-jk-blue flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-[36px]">school</span>
                    </div>
                    <h3 class="font-headline-sm text-jk-navy text-[18px] font-bold">Tidak ada kelas ditemukan</h3>
                    <p class="font-body-sm text-on-surface-variant text-[13px] max-w-md mt-1 mb-5">
                        Belum ada kelas yang terdaftar sesuai filter atau pencarian Anda. Silakan tambah kelas baru untuk memulai.
                    </p>
                    <a wire:navigate
                       href="{{ route('operator.class.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-jk-white hover:bg-jk-navy font-label-md font-semibold text-[13px] transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        <span>Tambah Kelas Baru</span>
                    </a>
                </div>
            @else
                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="border-b border-surface-container bg-surface-container-low/50">
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Nama Kelas</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Guru Pengampu</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Kuota</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container font-body-sm text-on-surface">
                            @foreach ($courses as $course)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col gap-0.5">
                                            <a wire:navigate
                                               href="{{ route('operator.class.show', $course) }}"
                                               class="font-label-md text-on-surface hover:text-jk-blue font-semibold text-[14px] transition-colors leading-tight">
                                                {{ $course->name }}
                                            </a>
                                            @if ($course->description)
                                                <span class="text-on-surface-variant text-[12px] line-clamp-1 mt-0.5">{{ $course->description }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-semibold">
                                            {{ $course->category }}
                                        </span>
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
                                            <span class="text-on-surface-variant/60 text-[13px] italic">Belum ditugaskan</span>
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
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span>
                                                Aktif
                                            </span>
                                        @elseif ($course->status === 'draft')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm font-semibold text-[11px]">
                                                <span class="material-symbols-outlined text-[13px]">edit_note</span>
                                                Draft
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm font-semibold text-[11px]">
                                                <span class="material-symbols-outlined text-[13px]">done_all</span>
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a wire:navigate
                                               href="{{ route('operator.class.show', $course) }}"
                                               class="h-8 px-2.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-jk-blue hover:text-jk-white font-label-sm text-[12px] font-semibold transition-all inline-flex items-center gap-1"
                                               title="Lihat Detail">
                                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                                <span class="hidden sm:inline">Detail</span>
                                            </a>
                                            <a wire:navigate
                                               href="{{ route('operator.class.edit', $course) }}"
                                               class="h-8 px-2.5 rounded-lg bg-jk-blue-08 text-jk-blue hover:bg-jk-blue hover:text-jk-white font-label-sm text-[12px] font-semibold transition-all inline-flex items-center gap-1"
                                               title="Edit Kelas">
                                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                                <span class="hidden sm:inline">Edit</span>
                                            </a>
                                            <button wire:click="confirmDelete({{ $course->id }})"
                                                    type="button"
                                                    class="h-8 px-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-error-container hover:text-error font-label-sm text-[12px] transition-all inline-flex items-center"
                                                    title="Hapus Kelas">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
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
                        Kelas ini akan dihapus permanen beserta data terkait dan tidak dapat dikembalikan.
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
