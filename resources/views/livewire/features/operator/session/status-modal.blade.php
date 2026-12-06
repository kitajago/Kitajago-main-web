<div class="max-w-2xl mx-auto py-6">
    @if($errors->any())<p role="alert" class="bg-error-container p-3">{{ $errors->first() }}</p>@endif
    <div class="relative w-full bg-surface-container-lowest rounded-[24px] shadow-[0_24px_50px_rgba(3,53,154,0.18)] overflow-hidden flex flex-col border border-surface-container-high">
        <!-- Top Decorative Color Stripe -->
        <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

        <!-- Header -->
        <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest">
            <div class="flex flex-col gap-1.5 pr-4">
                <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-jk-blue-08 text-jk-blue">
                    <span class="material-symbols-outlined text-[14px]">videocam</span>
                    <span class="font-label-sm text-label-sm font-bold tracking-wider uppercase">Operasional Webinar • Kontrol Status</span>
                </div>
                <h2 class="font-headline-sm text-headline-sm text-jk-blue tracking-tight">Update Status Sesi</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui status pelaksanaan webinar sesuai kondisi sesi riil saat ini.</p>
            </div>
            <a wire:navigate href="{{ route(auth()->user()->managementRoute('session.index')) }}" class="group flex items-center gap-1.5 p-2 rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container hover:text-jk-navy transition-all no-underline" title="Tutup">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </a>
        </div>

        @if($session)
            <!-- Body Content -->
            <div class="px-7 py-3 flex flex-col gap-5">
                <!-- Session Summary Card -->
                <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-label-sm text-label-sm font-bold text-jk-navy uppercase tracking-wider bg-jk-blue-08 px-2.5 py-0.5 rounded-md">
                            {{ $session->batch?->name ?? 'Batch' }}
                        </span>
                        <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full {{ $session->statusBadgeClasses() }} font-label-sm text-label-sm font-bold">
                            <span>Status Saat Ini: {{ $session->statusLabel() }}</span>
                        </div>
                    </div>
                    <div class="font-title-md text-body-lg font-bold text-jk-blue">
                        {{ $session->title }}
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                            <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                <span class="material-symbols-outlined text-[18px]">schedule</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Waktu &amp; Jam</span>
                                <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $session->formattedTime() }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                            <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                <span class="material-symbols-outlined text-[18px]">school</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Guru Pengampu</span>
                                <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $session->teacher?->name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 bg-surface-container-lowest p-2.5 rounded-xl">
                            <div class="w-8 h-8 rounded-lg bg-jk-blue-08 flex items-center justify-center flex-shrink-0 text-jk-blue">
                                <span class="material-symbols-outlined text-[18px]">meeting_room</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-[11px] text-outline uppercase font-semibold">Ruang &amp; Zoom ID</span>
                                <span class="font-label-md text-label-md font-bold text-jk-navy truncate">{{ $session->zoom_meeting_id ?: 'Tautan tersedia' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stepper Selection -->
                <div class="flex flex-col gap-3">
                    <span class="font-label-md text-label-md font-bold text-jk-navy uppercase tracking-wider">Pilih Status Target</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button wire:click="selectTargetStatus('scheduled')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'scheduled' ? 'border-primary bg-primary/10 text-primary font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                            <span class="block text-xs uppercase font-semibold">1. Dijadwalkan</span>
                        </button>
                        <button wire:click="selectTargetStatus('ongoing')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'ongoing' ? 'border-secondary bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                            <span class="block text-xs uppercase font-semibold">2. Berlangsung</span>
                        </button>
                        <button wire:click="selectTargetStatus('completed')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'completed' ? 'border-jk-green bg-jk-lime-20 text-jk-navy font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                            <span class="block text-xs uppercase font-semibold">3. Selesai</span>
                        </button>
                        <button wire:click="selectTargetStatus('cancelled')" type="button" class="p-3 rounded-xl border-2 text-center transition-all {{ $targetStatus === 'cancelled' ? 'border-error bg-error-container text-on-error-container font-bold shadow-sm' : 'border-surface-container-high bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
                            <span class="block text-xs uppercase font-semibold">4. Dibatalkan</span>
                        </button>
                    </div>
                </div>

                <!-- SOP Notice -->
                <div class="p-3.5 rounded-xl bg-jk-blue-08 flex items-start gap-3">
                    <span class="material-symbols-outlined text-jk-blue text-[22px] flex-shrink-0 mt-0.5">info</span>
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-bold text-jk-blue">Catatan Penting SOP Absensi Murid</span>
                        <p class="font-body-sm text-body-sm text-jk-navy leading-snug mt-0.5 text-xs">
                            Absensi siswa diisi secara mandiri oleh guru setelah sesi dimulai. Operator memverifikasi kelancaran teknis koneksi dan kesesuaian status kelas di portal.
                        </p>
                    </div>
                </div>

                <!-- Catatan Operasional Input -->
                <div class="flex flex-col gap-1.5">
                    <label for="statusNotes" class="font-label-md text-label-md font-bold text-jk-navy">
                        Catatan Sesi Operasional <span class="font-normal text-outline text-xs">(Opsional)</span>
                    </label>
                    <textarea wire:model="statusNote" id="statusNotes" rows="2" placeholder="Contoh: Sesi berjalan tertib, tuntas tepat waktu tanpa kendala koneksi..." class="w-full p-3.5 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-xs focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-jk-blue/20 transition-all resize-none"></textarea>
                </div>

                <!-- Completion Checklist when target is Selesai -->
                @if($targetStatus === 'completed')
                    <div class="p-4 rounded-2xl bg-amber-500/10 flex flex-col gap-3">
                        <div class="flex items-center gap-2 text-amber-900">
                            <span class="material-symbols-outlined text-[20px] text-amber-700">fact_check</span>
                            <span class="font-label-md text-label-md font-bold text-amber-950 uppercase tracking-wide">Konfirmasi Penyelesaian Sesi</span>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                <input wire:model="confirmHostClosed" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                <span>Zoom meeting room telah ditutup oleh Host / Co-host</span>
                            </label>
                            <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                <input wire:model="confirmMaterialFinished" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                <span>Guru telah menyelesaikan seluruh materi pemaparan</span>
                            </label>
                            <label class="flex items-center gap-2.5 cursor-pointer text-xs font-medium text-on-surface">
                                <input wire:model="confirmAttendanceNotified" type="checkbox" class="w-4 h-4 rounded text-jk-blue focus:ring-0 accent-jk-blue"/>
                                <span>Guru diingatkan untuk melengkapi form verifikasi absensi murid</span>
                            </label>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Footer Actions -->
            <div class="px-7 py-4 bg-surface-container-low flex items-center justify-between gap-3">
                <span class="text-xs text-outline font-label-sm">Operator ID: OP-{{ auth()->id() ?? '1' }}</span>
                <div class="flex items-center gap-3">
                    <button wire:click="cancel" type="button" class="px-6 py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy font-label-md text-xs font-semibold hover:bg-surface-container transition-all">
                        Batal
                    </button>
                    <button wire:click="confirmUpdate" type="button" class="px-7 py-2.5 rounded-xl bg-jk-lime text-jk-blue font-headline-sm text-xs font-bold shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">task_alt</span>
                        <span>Konfirmasi &amp; Update Status</span>
                    </button>
                </div>
            </div>
        @else
            <div class="p-8 text-center text-on-surface-variant font-body-sm">
                Tidak ada sesi aktif yang dipilih. Silakan kembali ke daftar sesi.
            </div>
        @endif
    </div>
</div>
