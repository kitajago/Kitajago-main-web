<div>
    <div class="flex flex-col w-full max-w-[1160px] mx-auto pb-24">
        <!-- Toast Notification -->
        @if($showToast)
            <div class="fixed bottom-6 right-6 z-50 transition-all duration-300 bg-jk-blue text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border border-white/20">
                <span class="material-symbols-outlined text-jk-lime text-[22px]">check_circle</span>
                <span class="font-label-md text-sm font-semibold">{{ $toastMessage }}</span>
                <button wire:click="closeToast" type="button" class="ml-2 text-white/70 hover:text-white">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        @endif

        @if(! $session)
            <div class="p-12 text-center bg-surface-container-lowest rounded-2xl shadow-sm my-8">
                <span class="material-symbols-outlined text-[48px] text-on-surface-variant">warning</span>
                <h3 class="font-title-lg text-lg font-bold text-on-surface mt-2">Tidak Ada Sesi Terpilih</h3>
                <p class="font-body-md text-sm text-on-surface-variant max-w-md mx-auto mt-1">
                    Anda belum memilih sesi untuk diisi presensinya atau tidak ada sesi yang memerlukan pengisian absensi.
                </p>
                <a wire:navigate href="{{ route('teacher.attendance.index') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue text-white font-label-md text-sm font-semibold no-underline shadow-sm hover:bg-primary transition-all">
                    <span>Kembali ke Daftar Presensi</span>
                </a>
            </div>
        @else
            <!-- Top Navigation & Breadcrumb -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                        <a wire:navigate class="hover:text-jk-blue transition-colors no-underline text-on-surface-variant" href="{{ route('teacher.dashboard') }}">Beranda</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <a wire:navigate class="hover:text-jk-blue transition-colors no-underline text-on-surface-variant" href="{{ route('teacher.attendance.index') }}">Absensi</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-jk-blue font-semibold">Isi Presensi Sesi {{ $session->session_number }}</span>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                        <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                            Sesi {{ $session->session_number }}: {{ $session->title }}
                        </h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $session->statusBadgeClasses() }}">
                            {{ $session->statusLabel() }}
                        </span>
                    </div>
                </div>

                <!-- Mode Selector Toggle -->
                <div class="flex items-center bg-surface-container-low p-1.5 rounded-xl self-start md:self-auto shadow-sm">
                    <button wire:click="setMode('active')" type="button" class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $mode === 'active' ? 'bg-jk-white text-jk-blue shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span class="w-2 h-2 rounded-full bg-jk-lime"></span>
                        <span>Mode Pengisian Aktif</span>
                    </button>
                    <button wire:click="setMode('locked')" type="button" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ $mode === 'locked' ? 'bg-jk-white text-jk-blue shadow-sm font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[16px]">lock</span>
                        <span>Mode Terkunci (🔒)</span>
                    </button>
                </div>
            </div>

            <!-- Session Meta Card & Notice -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm mb-6 flex flex-col gap-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
                        <div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
                            <span class="material-symbols-outlined text-[20px]">layers</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Batch Pembelajaran</span>
                            <span class="font-label-md text-label-md font-bold text-on-surface truncate">{{ $session->batch->name }}</span>
                            <span class="text-[11px] text-on-surface-variant">{{ $session->batch->batch_code }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
                        <div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
                            <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Jadwal Sesi</span>
                            <span class="font-label-md text-label-md font-bold text-on-surface">{{ $session->date ? $session->date->isoFormat('dddd, D MMM Y') : '-' }}</span>
                            <span class="text-[11px] text-on-surface-variant">{{ $session->formattedTime() }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-surface-container-low">
                        <div class="w-10 h-10 rounded-xl bg-jk-blue-08 flex items-center justify-center text-jk-blue">
                            <span class="material-symbols-outlined text-[20px]">badge</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Guru Pengampu</span>
                            <span class="font-label-md text-label-md font-bold text-on-surface">{{ $session->teacher?->name ?? $session->batch->teacher?->name }}</span>
                            <span class="text-[11px] text-on-surface-variant">Instruktur Kelas</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-3 rounded-xl bg-jk-lime-20">
                        <div class="w-10 h-10 rounded-xl bg-jk-white flex items-center justify-center text-on-secondary-container">
                            <span class="material-symbols-outlined text-[20px]">groups</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm text-on-secondary-container font-medium">Total Peserta Terdaftar</span>
                            <span class="font-headline-sm text-headline-sm text-on-secondary-container font-bold leading-tight">{{ $totalStudents }} Siswa</span>
                            <span class="text-[11px] text-on-secondary-container font-medium">Kelengkapan: {{ $completionRate }}%</span>
                        </div>
                    </div>
                </div>

                @if($mode === 'locked')
                    <!-- Locked Banner -->
                    <div class="flex items-start sm:items-center gap-3.5 p-4 rounded-xl bg-surface-container-high text-on-surface">
                        <div class="w-8 h-8 rounded-lg bg-surface-variant flex items-center justify-center text-on-surface-variant shrink-0">
                            <span class="material-symbols-outlined text-[20px]">lock</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md font-bold text-on-surface">Presensi Sesi Ini Telah Terkunci (Final)</span>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                                Seluruh data presensi berada dalam mode hanya-baca (<em>read-only</em>). Ubah ke "Mode Pengisian Aktif" jika ingin memperbarui.
                            </p>
                        </div>
                    </div>
                @else
                    <!-- Editable Info Banner -->
                    <div class="flex items-start sm:items-center gap-3 p-3.5 rounded-xl bg-surface-container-low text-on-surface">
                        <span class="material-symbols-outlined text-jk-blue text-[20px] shrink-0 mt-0.5 sm:mt-0">info</span>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 text-xs">
                            <span class="font-semibold text-jk-navy">Pemberitahuan Sistem:</span>
                            <span class="text-on-surface-variant">Pencatatan presensi dapat disimpan berkala. Pastikan data akurat sebelum sesi selesai.</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Metrics & Live Counter Summary Section -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
                <!-- Hadir -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Hadir</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $hadirCount }}</span>
                        <span class="w-3 h-3 rounded-full bg-secondary-container"></span>
                    </div>
                    <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-secondary-fixed-dim h-full rounded-full" style="width: {{ $totalStudents > 0 ? round(($hadirCount / $totalStudents) * 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Izin -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Izin</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $izinCount }}</span>
                        <span class="w-3 h-3 rounded-full bg-tertiary-fixed"></span>
                    </div>
                    <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-tertiary-fixed-dim h-full rounded-full" style="width: {{ $totalStudents > 0 ? round(($izinCount / $totalStudents) * 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Sakit -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Sakit</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $sakitCount }}</span>
                        <span class="w-3 h-3 rounded-full bg-primary-fixed"></span>
                    </div>
                    <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-primary-fixed-dim h-full rounded-full" style="width: {{ $totalStudents > 0 ? round(($sakitCount / $totalStudents) * 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Alpa -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Alpa</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $alpaCount }}</span>
                        <span class="w-3 h-3 rounded-full bg-error-container"></span>
                    </div>
                    <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-error h-full rounded-full" style="width: {{ $totalStudents > 0 ? round(($alpaCount / $totalStudents) * 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Belum Terisi -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Belum Terisi</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $unfilledCount }}</span>
                        <span class="w-3 h-3 rounded-full bg-surface-variant"></span>
                    </div>
                    <div class="w-full bg-surface-container-low h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-surface-variant h-full rounded-full" style="width: {{ $totalStudents > 0 ? round(($unfilledCount / $totalStudents) * 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Kelengkapan -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl flex flex-col justify-between shadow-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Kelengkapan</span>
                    <div class="flex items-baseline justify-between mt-2">
                        <span class="font-headline-md text-headline-md text-jk-blue font-bold">{{ $completionRate }}%</span>
                        <span class="material-symbols-outlined text-jk-green text-[18px]">verified</span>
                    </div>
                    <span class="font-label-sm text-xs text-on-surface-variant mt-3 text-right">
                        {{ $totalStudents - $unfilledCount }} / {{ $totalStudents }} Selesai
                    </span>
                </div>
            </div>

            <!-- Interactive Search & Action Toolbar -->
            <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="relative w-full sm:w-80">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
                    <input wire:model.live.debounce.250ms="searchStudent" class="w-full h-11 pl-10 pr-4 rounded-xl bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all placeholder:text-outline" placeholder="Cari nama atau email siswa..." type="text"/>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    @if($mode !== 'locked')
                        <button wire:click="markAllPresent" type="button" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-all">
                            <span class="material-symbols-outlined text-[18px] text-jk-blue">bolt</span>
                            <span>Tandai Semua Hadir</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Main Attendance Table Container -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden mb-12">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm tracking-wider uppercase">
                                <th class="py-4 px-4 w-12 text-center">No</th>
                                <th class="py-4 px-6 min-w-[240px]">Nama Peserta</th>
                                <th class="py-4 px-6 min-w-[200px]">Email Siswa</th>
                                <th class="py-4 px-6 min-w-[320px]">Status Kehadiran</th>
                                <th class="py-4 px-6 min-w-[260px]">Catatan / Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-md text-body-md divide-y divide-surface-container-low">
                            @forelse($students as $index => $student)
                                @php
                                    $currentStatus = $attendances[$student->id]['status'] ?? 'hadir';
                                    $studentNis = $student->pivot->student_id_number ?? ('STU-'.$student->id);
                                    $initials = strtoupper(substr($student->name, 0, 2));
                                @endphp
                                <tr class="hover:bg-surface-container-low/60 transition-colors">
                                    <td class="py-4 px-4 text-center font-label-sm text-label-sm text-on-surface-variant">
                                        {{ sprintf('%02d', $loop->iteration) }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-headline-sm text-sm text-primary font-bold shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <span class="font-label-lg text-sm font-bold text-on-surface truncate">{{ $student->name }}</span>
                                                <span class="font-label-sm text-xs text-on-surface-variant">{{ $studentNis }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-body-sm text-xs text-on-surface-variant">
                                        {{ $student->email }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1">
                                            <button wire:click="setStatus({{ $student->id }}, 'hadir')" type="button" @disabled($mode === 'locked') class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all {{ $currentStatus === 'hadir' ? 'bg-secondary-container text-on-secondary-container shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Hadir
                                            </button>
                                            <button wire:click="setStatus({{ $student->id }}, 'izin')" type="button" @disabled($mode === 'locked') class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ $currentStatus === 'izin' ? 'bg-[#fef3c7] text-[#b45309] shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Izin
                                            </button>
                                            <button wire:click="setStatus({{ $student->id }}, 'sakit')" type="button" @disabled($mode === 'locked') class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ $currentStatus === 'sakit' ? 'bg-[#eff6ff] text-[#1d4ed8] shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Sakit
                                            </button>
                                            <button wire:click="setStatus({{ $student->id }}, 'alpa')" type="button" @disabled($mode === 'locked') class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all {{ $currentStatus === 'alpa' ? 'bg-[#fef2f2] text-[#b91c1c] shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Alpa
                                            </button>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <input wire:model="attendances.{{ $student->id }}.notes" type="text" @disabled($mode === 'locked') placeholder="Tambahkan catatan / alasan..." class="bg-surface-container-low rounded-xl px-3 py-2 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full max-w-[240px] disabled:opacity-60"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-on-surface-variant text-sm">
                                        Tidak ada siswa yang sesuai dengan kriteria pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Sticky Bottom Action Bar -->
            <div class="fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-surface-container-high py-4 px-6 shadow-2xl">
                <div class="max-w-[1160px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full {{ $mode === 'locked' ? 'bg-outline' : 'bg-jk-green animate-pulse' }}"></span>
                        <div class="flex flex-col">
                            <span class="font-label-md text-xs font-bold text-jk-navy">
                                {{ $mode === 'locked' ? 'Status: Terkunci (Read-Only)' : 'Status: Siap Disimpan' }}
                            </span>
                            <span class="font-body-sm text-[11px] text-on-surface-variant">
                                Sesi {{ $session->session_number }} • Total Peserta: {{ $totalStudents }} Siswa
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        <a wire:navigate href="{{ route('teacher.attendance.index') }}" class="px-5 py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-xs font-semibold no-underline transition-all">
                            Kembali
                        </a>

                        @if($mode !== 'locked')
                            <button wire:click="saveAttendance" type="button" class="flex items-center gap-2 px-6 py-2.5 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-xs font-bold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                <span>Simpan Presensi</span>
                            </button>

                            <button wire:click="saveAndLockAttendance" type="button" class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue hover:bg-primary text-white font-label-md text-xs font-semibold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[18px]">lock</span>
                                <span>Simpan &amp; Kunci Sesi</span>
                            </button>
                        @else
                            <button wire:click="setMode('active')" type="button" class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-jk-blue hover:bg-primary text-white font-label-md text-xs font-semibold shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[18px]">lock_open</span>
                                <span>Buka Mode Edit</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
