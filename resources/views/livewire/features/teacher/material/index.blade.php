<div>
    <div class="flex flex-col w-full max-w-[1160px] mx-auto pb-space-xl">
        <!-- Toast Feedback Notifikasi -->
        @if(session()->has('message') || $feedbackMessage)
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 3500)"
                 x-show="show"
                 x-transition
                 class="fixed bottom-8 right-8 z-50 flex items-center gap-3 px-5 py-3.5 rounded-xl bg-primary text-on-primary shadow-xl">
                <span class="material-symbols-outlined text-[20px] text-jk-lime">check_circle</span>
                <span class="font-label-md text-on-primary">{{ session('message') ?? $feedbackMessage }}</span>
            </div>
        @endif

        <!-- Section 1: Page Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg mb-space-xl">
            <div class="flex flex-col max-w-2xl">
                <div class="flex items-center gap-space-xs mb-1">
                    <span class="font-label-sm text-label-sm text-jk-blue font-bold tracking-widest uppercase">Kurikulum &amp; Bahan Belajar</span>
                    <span class="w-1 h-1 rounded-full bg-outline"></span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Portal Guru</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight leading-tight">
                    Materi &amp; Modul Ajar
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs leading-relaxed">
                    Kelola seluruh slide presentasi, berkas modul panduan, video tutorial, dan lembar kerja untuk batch kelas yang Anda ampu.
                </p>
            </div>
            <!-- Action CTA -->
            <div class="flex flex-wrap items-center gap-space-md">
                <a wire:navigate href="{{ route('teacher.material.create') }}" class="inline-flex items-center gap-space-xs px-space-lg py-3 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-sm font-bold shadow-md hover:shadow-lg transition-all no-underline">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span>
                    <span>+ Unggah Materi Baru</span>
                </a>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm mb-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
            <!-- Search -->
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-3 text-[18px] text-on-surface-variant">search</span>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari judul materi, topik, atau nama batch..." class="w-full h-11 pl-9 pr-3 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue/20"/>
            </div>

            <!-- Filter Status Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <button wire:click="setFilter('all')" type="button" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $statusFilter === 'all' ? 'bg-jk-blue text-white shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    Semua ({{ $totalCount }})
                </button>
                <button wire:click="setFilter('approved')" type="button" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $statusFilter === 'approved' ? 'bg-jk-blue text-white shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    Disetujui ({{ $approvedCount }})
                </button>
                <button wire:click="setFilter('pending')" type="button" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $statusFilter === 'pending' ? 'bg-jk-blue text-white shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    Menunggu ({{ $pendingCount }})
                </button>
                <button wire:click="setFilter('revision')" type="button" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $statusFilter === 'revision' ? 'bg-jk-blue text-white shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                    Perlu Revisi ({{ $revisionCount }})
                </button>
            </div>
        </div>

        <!-- Materials Table Container -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low font-label-sm text-jk-navy text-xs uppercase tracking-wider">
                            <th class="py-4 px-6 font-semibold">Materi &amp; Tipe Format</th>
                            <th class="py-4 px-4 font-semibold">Batch Kelas</th>
                            <th class="py-4 px-4 font-semibold">Sesi Terkait</th>
                            <th class="py-4 px-4 font-semibold">Ukuran / Berkas</th>
                            <th class="py-4 px-4 font-semibold">Status Kurasi</th>
                            <th class="py-4 px-6 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-high font-body-sm text-on-surface text-xs">
                        @forelse($materials as $item)
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-jk-blue/10 text-jk-blue flex items-center justify-center shrink-0 mt-0.5">
                                            <span class="material-symbols-outlined text-[20px]">{{ $item->typeIcon() }}</span>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-on-surface text-sm leading-tight">{{ $item->title }}</span>
                                            <span class="text-[11px] text-on-surface-variant mt-0.5">{{ $item->typeLabel() }}</span>
                                            @if($item->description)
                                                <span class="text-[11px] text-on-surface-variant/80 line-clamp-1 mt-0.5">{{ $item->description }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-jk-navy">{{ $item->batch?->name ?? '-' }}</span>
                                        <span class="text-[11px] text-on-surface-variant">{{ $item->batch?->course?->name ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($item->session)
                                        <span class="font-medium text-jk-blue">Sesi #{{ $item->session->session_number }}: {{ $item->session->title }}</span>
                                    @else
                                        <span class="text-on-surface-variant italic">Modul Umum Batch</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-mono text-on-surface-variant">{{ $item->file_size ?: 'Eksternal' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $item->statusBadgeClasses() }} text-[11px]">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        @if($item->external_link)
                                            <a href="{{ $item->external_link }}" target="_blank" rel="noopener" class="p-2 rounded-lg hover:bg-surface-container text-jk-blue no-underline" title="Buka Tautan">
                                                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                                            </a>
                                        @endif
                                        <button wire:click="deleteMaterial({{ $item->id }})" wire:confirm="Yakin ingin menghapus materi ini?" type="button" class="p-2 rounded-lg hover:bg-error/10 text-on-surface-variant hover:text-error transition-colors" title="Hapus Materi">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-on-surface-variant">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-[36px]">menu_book</span>
                                        <p class="font-title-md text-on-surface font-semibold text-sm">Tidak Ada Modul / Materi Ajar</p>
                                        <p class="font-body-sm text-xs max-w-sm">
                                            Anda belum mengunggah materi untuk batch kelas yang Anda ampu. Klik tombol "+ Unggah Materi Baru" di atas untuk menambahkan.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
