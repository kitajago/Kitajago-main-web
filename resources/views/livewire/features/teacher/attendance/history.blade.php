<div>
    <div class="flex flex-col w-full gap-space-lg pb-16">
        <!-- BREADCRUMB & HEADER -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
                    <a wire:navigate href="{{ route('teacher.dashboard') }}" class="hover:text-jk-blue transition-colors no-underline text-on-surface-variant">Beranda</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <a wire:navigate href="{{ route('teacher.attendance.index') }}" class="hover:text-jk-blue transition-colors no-underline text-on-surface-variant">Absensi</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-jk-blue font-semibold">Riwayat Absensi Batch</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight mt-1">
                    Riwayat &amp; Rekap Absensi Siswa
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
                    Matriks evaluasi kehadiran kumulatif peserta per batch dan per sesi pertemuan webinar.
                </p>
            </div>

            <!-- HEADER ACTIONS -->
            <div class="flex items-center gap-space-sm flex-wrap">
                <a wire:navigate href="{{ route('teacher.attendance.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy hover:bg-surface-container-high transition-all font-label-md text-label-md shadow-sm no-underline">
                    <span class="material-symbols-outlined text-[18px]">list</span>
                    <span>Daftar Sesi</span>
                </a>
                <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest text-jk-navy hover:bg-surface-container-high transition-all font-label-md text-label-md shadow-sm" onclick="window.print()">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span>Cetak Presensi</span>
                </button>
            </div>
        </div>

        <!-- SELECTOR & QUICK FILTERS -->
        <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
            <!-- Active Batch Details Selector -->
            <div class="flex items-center gap-space-md flex-1 min-w-0">
                <div class="w-12 h-12 rounded-xl bg-jk-blue-08 flex items-center justify-center shrink-0 text-jk-blue">
                    <span class="material-symbols-outlined text-[26px]">school</span>
                </div>
                <div class="flex flex-col min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <div class="relative w-full max-w-md">
                            <select wire:model.live="selectedBatchId" class="w-full appearance-none bg-surface-container-low text-primary font-title-md text-sm font-bold px-3 py-2 pr-8 rounded-xl outline-none focus:ring-2 focus:ring-jk-blue/20 cursor-pointer">
                                @foreach($batches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-2.5 text-on-surface-variant text-[18px]">expand_more</span>
                        </div>
                        @if($selectedBatch)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full {{ $selectedBatch->statusBadgeClasses() }} font-label-sm text-xs">
                                {{ $selectedBatch->statusLabel() }}
                            </span>
                        @endif
                    </div>
                    @if($selectedBatch)
                        <div class="flex items-center gap-3 text-on-surface-variant font-label-sm text-xs flex-wrap mt-1">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">group</span> {{ $totalStudentsCount }} Siswa</span>
                            <span>•</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">calendar_today</span> {{ $sessions->count() }} Sesi</span>
                            <span>•</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">task_alt</span> {{ $completedSessionsCount }} Selesai</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Filter Tools -->
            <div class="flex items-center gap-space-sm flex-wrap justify-end">
                <!-- Search Input -->
                <div class="relative flex items-center min-w-[220px]">
                    <span class="material-symbols-outlined absolute left-3 text-outline text-[18px]">search</span>
                    <input wire:model.live.debounce.250ms="searchStudent" class="w-full bg-surface-container-low pl-9 pr-3 py-2 rounded-xl font-body-sm text-xs text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-jk-blue/20" placeholder="Cari nama / NIS siswa..." type="text"/>
                </div>

                <!-- Eligibility Threshold Filter -->
                <select wire:model.live="thresholdFilter" class="bg-surface-container-low px-3 py-2 rounded-xl font-label-sm text-xs text-on-surface font-medium focus:outline-none focus:ring-2 focus:ring-jk-blue/20">
                    <option value="all">Semua Status (100%)</option>
                    <option value="eligible">Memenuhi Syarat (≥80%)</option>
                    <option value="warning">Butuh Perhatian (&lt;80%)</option>
                </select>
            </div>
        </div>

        <!-- STAT METRIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col justify-between">
                <span class="font-label-sm text-xs text-on-surface-variant font-medium">Rata-rata Kehadiran</span>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="font-display-lg text-2xl font-bold text-jk-blue">{{ $overallAverageRate === null ? '—' : $overallAverageRate.'%' }}</span>
                </div>
                <span class="font-body-sm text-[11px] text-on-surface-variant mt-1">Akumulasi seluruh sesi yang terlaksana</span>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col justify-between">
                <span class="font-label-sm text-xs text-on-surface-variant font-medium">Total Peserta Terdaftar</span>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="font-display-lg text-2xl font-bold text-on-surface">{{ $totalStudentsCount }}</span>
                    <span class="font-label-sm text-xs text-on-surface-variant">Siswa</span>
                </div>
                <span class="font-body-sm text-[11px] text-on-surface-variant mt-1">Kohort aktif di batch terpilih</span>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col justify-between">
                <span class="font-label-sm text-xs text-on-surface-variant font-medium">Siswa Butuh Perhatian</span>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="font-display-lg text-2xl font-bold {{ $warningStudentsCount > 0 ? 'text-error' : 'text-jk-green' }}">{{ $warningStudentsCount }}</span>
                    <span class="font-label-sm text-xs text-on-surface-variant">Siswa (&lt;80%)</span>
                </div>
                <span class="font-body-sm text-[11px] text-on-surface-variant mt-1">Perlu didorong agar memenuhi syarat kelulusan</span>
            </div>

            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col justify-between">
                <span class="font-label-sm text-xs text-on-surface-variant font-medium">Sesi Selesai / Terjadwal</span>
                <div class="flex items-baseline gap-2 mt-2">
                    <span class="font-display-lg text-2xl font-bold text-jk-navy">{{ $completedSessionsCount }} / {{ $sessions->count() }}</span>
                    <span class="font-label-sm text-xs text-on-surface-variant">Sesi</span>
                </div>
                <span class="font-body-sm text-[11px] text-on-surface-variant mt-1">Progres kurikulum batch</span>
            </div>
        </div>

        <!-- ATTENDANCE MATRIX TABLE -->
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-surface-container-high">
            <!-- Table Header Legend -->
            <div class="p-space-md flex flex-wrap items-center justify-between gap-3 bg-surface-container-low/40 border-b border-surface-container-high">
                <div class="flex items-center gap-2">
                    <span class="font-title-md text-sm font-bold text-jk-navy">Tabel Matriks Presensi Lengkap</span>
                </div>
                <!-- Legend -->
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-2 py-0.5 rounded bg-[#ecfdf5] text-[#047857] font-bold border border-[#a7f3d0]">H = Hadir</span>
                    <span class="px-2 py-0.5 rounded bg-[#fef3c7] text-[#b45309] font-bold border border-[#fde68a]">I = Izin</span>
                    <span class="px-2 py-0.5 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold border border-[#bfdbfe]">S = Sakit</span>
                    <span class="px-2 py-0.5 rounded bg-[#fef2f2] text-[#b91c1c] font-bold border border-[#fecaca]">A = Alpa</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant">- = Belum Diabsen</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container text-outline">• = Mendatang</span>
                </div>
            </div>

            <!-- Scrollable Table -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface font-label-sm text-xs border-b border-surface-container-high">
                            <th class="sticky left-0 z-20 bg-surface-container-low px-4 py-3.5 min-w-[240px] shadow-[2px_0_6px_rgba(0,0,0,0.03)]">
                                PESERTA (NAMA &amp; NIS)
                            </th>
                            @foreach($sessions as $session)
                                <th class="px-3 py-3 text-center min-w-[90px]">
                                    <div class="font-bold text-on-surface">Sesi {{ $session->session_number }}</div>
                                    <div class="text-[10px] text-on-surface-variant">{{ $session->date ? $session->date->format('d M') : '-' }}</div>
                                    @if($session->attendance_status === 'filled')
                                        <span class="inline-block mt-0.5 text-[9px] text-jk-green font-bold">Diabsen</span>
                                    @elseif($session->status === 'completed')
                                        <span class="inline-block mt-0.5 text-[9px] text-error font-bold">Belum</span>
                                    @else
                                        <span class="inline-block mt-0.5 text-[9px] text-outline font-medium">Jadwal</span>
                                    @endif
                                </th>
                            @endforeach
                            <th class="sticky right-0 z-20 bg-surface-container-low px-4 py-3 text-right min-w-[140px] shadow-[-2px_0_6px_rgba(0,0,0,0.03)]">
                                KEHADIRAN
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low font-body-sm text-xs">
                        @forelse($students as $student)
                            @php
                                $stats = $studentStats[$student->id] ?? ['hadir' => 0, 'rate' => null];
                                $initials = strtoupper(substr($student->name, 0, 2));
                                $rate = $stats['rate'];
                            @endphp
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="sticky left-0 z-10 bg-surface-container-lowest px-4 py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ $initials }}
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-on-surface truncate">{{ $student->name }}</span>
                                            <span class="text-[11px] text-on-surface-variant">{{ $student->pivot->student_id_number ?? ('STU-'.$student->id) }}</span>
                                        </div>
                                    </div>
                                </td>
                                @foreach($sessions as $session)
                                    @php
                                        $att = $attendanceMap["{$session->id}_{$student->id}"] ?? null;
                                    @endphp
                                    <td class="px-2 py-3 text-center">
                                        @if($att)
                                            <span class="inline-block w-7 py-0.5 rounded text-center font-bold text-xs {{ $att->statusBadgeClasses() }}">
                                                {{ $att->statusShortCode() }}
                                            </span>
                                        @elseif($session->status === 'completed')
                                            <span class="inline-block w-7 py-0.5 rounded bg-surface-container text-error text-center font-bold text-xs" title="Belum Diabsen">-</span>
                                        @else
                                            <span class="inline-block w-7 py-0.5 text-outline text-center text-xs">•</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="sticky right-0 z-10 bg-surface-container-lowest px-4 py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <span class="font-bold {{ $rate >= 80 ? 'text-jk-navy' : 'text-error' }}">{{ $rate === null ? '—' : $rate.'%' }}</span>
                                        <span class="text-[10px] text-on-surface-variant">({{ $stats['hadir'] }} Sesi)</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $sessions->count() + 2 }}" class="py-8 text-center text-on-surface-variant text-xs">
                                    Tidak ada data siswa ditemukan untuk batch ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
