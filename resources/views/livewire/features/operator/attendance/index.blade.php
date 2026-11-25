<div>
    <div class="flex flex-col w-full">
        <!-- Notification Toast -->
        @if($showToast)
            <div class="fixed bottom-6 right-6 z-50 transition-all duration-300 bg-jk-navy text-on-tertiary px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 border border-jk-lime/30">
                <span class="material-symbols-outlined text-jk-lime text-[24px]">check_circle</span>
                <div class="flex flex-col">
                    <span class="font-label-md text-sm font-bold text-white">{{ $toastMessage }}</span>
                </div>
                <button wire:click="closeToast" type="button" class="ml-2 text-white/70 hover:text-white">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        @endif

        <div class="px-space-xl py-space-lg flex flex-col gap-space-lg max-w-[1240px] mx-auto w-full">
            <!-- 1. Header & Actions Bar -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                <div>
                    <div class="flex items-center gap-space-xs font-label-sm text-label-sm text-outline mb-1">
                        <a wire:navigate href="{{ route('operator.dashboard') }}" class="hover:text-primary transition-colors text-outline no-underline">Beranda</a>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="font-bold text-primary">Kehadiran</span>
                    </div>
                    <h1 class="font-headline-md text-headline-md text-primary tracking-tight">Monitoring &amp; Kelola Kehadiran Siswa</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        Pantau rekap absensi peserta per sesi dan input atau verifikasi kehadiran sebagai operator operasional.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-space-sm shrink-0 flex-wrap">
                    <button wire:click="sendWhatsappReminder" type="button" class="px-space-md h-11 bg-surface-container-lowest hover:bg-secondary-container/20 text-on-surface font-label-md text-label-md rounded-xl shadow-sm transition-colors flex items-center gap-2 group border border-outline/20">
                        <span class="w-2.5 h-2.5 rounded-full bg-secondary-container group-hover:scale-125 transition-transform"></span>
                        <span class="material-symbols-outlined text-secondary text-[20px]">chat</span>
                        <span>Hubungi Guru Pengampu</span>
                    </button>
                </div>
            </div>

            <!-- 2. Info Banner (SLA Info) -->
            <div class="rounded-xl p-space-md flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-primary/5 border border-primary/20">
                <div class="flex items-start gap-space-sm">
                    <span class="material-symbols-outlined text-jk-blue text-[24px] mt-0.5 shrink-0">info</span>
                    <div>
                        <div class="font-label-md text-label-md font-bold text-jk-navy">SOP Pengawasan &amp; Kontrol Akses Presensi</div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Presensi diisi mandiri oleh guru pengampu setelah sesi selesai (SLA 1x24 jam). Sebagai Operator, Anda memiliki wewenang untuk memantau, mengingatkan guru, mengunci/membuka kunci sesi, serta mengisi/mengoreksi presensi secara langsung.
                        </p>
                    </div>
                </div>
                <div class="shrink-0 flex items-center gap-space-sm">
                    <span class="px-3 py-1 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm font-bold shadow-sm flex items-center gap-1.5 border border-primary/10">
                        <span class="material-symbols-outlined text-[16px] text-jk-green">admin_panel_settings</span>
                        <span>Akses Kontrol Operator</span>
                    </span>
                </div>
            </div>

            <!-- 3. PILIHAN KELAS / BATCH BERBENTUK CARD (CARD SELECTOR) -->
            <div class="flex flex-col gap-3.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-jk-blue text-[24px]">view_module</span>
                        <div class="flex items-center gap-2">
                            <h3 class="font-title-md text-base text-primary font-bold">Pilih Kelas / Batch Pembelajaran</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-xs font-semibold">
                                {{ $batches->count() }} Kelas
                            </span>
                        </div>
                    </div>

                    <!-- Search Batch Input -->
                    <div class="relative w-full sm:w-80">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
                        <input wire:model.live.debounce.250ms="searchBatch"
                               type="text"
                               placeholder="Cari nama kelas atau kode batch..."
                               class="w-full h-10 pl-9 pr-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-sm text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue border border-outline/25"/>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @forelse($batches as $batch)
                        @php
                            $isSelected = $selectedBatch && $selectedBatch->id === $batch->id;
                            $unfilledCount = $batch->unfilledCompletedSessionsCount();
                            $avgRate = $batch->averageAttendanceRate();
                            $studentsCount = $batch->students->count() ?: $batch->quota;
                            $sessionsCount = $batch->sessions->count();
                        @endphp
                        <div wire:click="selectBatch({{ $batch->id }})"
                             class="group cursor-pointer rounded-2xl p-4 transition-all flex flex-col justify-between gap-3 relative text-left {{ $isSelected ? 'bg-primary/5 border-2 border-primary shadow-md ring-2 ring-primary/20' : 'bg-surface-container-lowest border border-outline/20 hover:border-jk-blue hover:shadow-sm' }}">
                            <!-- Card Top: Category & Status -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-[11px] font-bold truncate max-w-[150px]">
                                    {{ $batch->course?->name ?? 'Kelas' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full {{ $batch->statusBadgeClasses() }} font-label-sm text-[10px]">
                                    {{ $batch->statusLabel() }}
                                </span>
                            </div>

                            <!-- Card Body: Name, Code & Teacher -->
                            <div class="flex flex-col gap-1">
                                <h4 class="font-headline-sm text-sm font-bold text-jk-blue group-hover:text-primary transition-colors line-clamp-1">
                                    {{ $batch->name }}
                                </h4>
                                <span class="text-[11px] font-mono text-outline font-medium">
                                    {{ $batch->batch_code }}
                                </span>
                                <div class="flex items-center gap-1.5 text-xs text-on-surface-variant mt-1">
                                    <span class="material-symbols-outlined text-[15px] text-outline">school</span>
                                    <span class="truncate">{{ $batch->teacher?->name ?? 'Belum Ditugaskan' }}</span>
                                </div>
                            </div>

                            <!-- Card Stats Pills -->
                            <div class="pt-2 border-t border-outline/10 flex flex-col gap-2">
                                <div class="flex items-center justify-between text-xs font-semibold text-jk-navy">
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px] text-outline">group</span>
                                        {{ $studentsCount }} Siswa
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px] text-outline">calendar_month</span>
                                        {{ $sessionsCount }} Sesi
                                    </span>
                                    <span class="text-jk-blue font-bold">
                                        {{ $avgRate }}% Hadir
                                    </span>
                                </div>

                                @if($unfilledCount > 0)
                                    <div class="px-2 py-1 rounded-lg bg-error-container text-on-error-container text-[11px] font-bold flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">warning</span>
                                        <span>{{ $unfilledCount }} Sesi Belum Diabsen</span>
                                    </div>
                                @endif

                                <!-- Selected Indicator -->
                                <div class="pt-1 flex items-center justify-between text-[11px]">
                                    @if($isSelected)
                                        <span class="inline-flex items-center gap-1 font-bold text-primary">
                                            <span class="material-symbols-outlined text-[15px] text-jk-green">check_circle</span>
                                            <span>Sedang Dilihat</span>
                                        </span>
                                    @else
                                        <span class="text-outline group-hover:text-jk-blue font-medium flex items-center gap-1">
                                            <span>Pilih Batch Ini</span>
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-8 text-center bg-surface-container-lowest rounded-2xl border border-outline/15 text-on-surface-variant text-sm">
                            Tidak ada kelas atau batch yang sesuai dengan kata kunci pencarian.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 4. Summary Metric Cards (4 Columns) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <!-- Metric 1: Rata-rata Kehadiran -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between border border-outline/15">
                    <div>
                        <div class="flex items-center justify-between text-outline mb-2">
                            <span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Rata-rata Kehadiran</span>
                            <span class="material-symbols-outlined text-jk-blue text-[20px]">percent</span>
                        </div>
                        <div class="flex items-baseline gap-space-xs">
                            <span class="font-display-lg text-2xl font-extrabold text-jk-blue tracking-tight">{{ $overallAverageRate }}%</span>
                        </div>
                        <div class="font-body-sm text-xs text-on-surface-variant mt-1">Akumulasi tingkat kehadiran batch terpilih</div>
                    </div>
                    <div class="mt-4">
                        <div class="w-full h-2 rounded-full bg-surface-container-low overflow-hidden">
                            <div class="h-full bg-secondary-fixed-dim rounded-full" style="width: {{ $overallAverageRate }}%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Metric 2: Sesi Sudah Diabsen -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between border border-outline/15">
                    <div>
                        <div class="flex items-center justify-between text-outline mb-2">
                            <span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Sesi Sudah Diabsen</span>
                            <span class="material-symbols-outlined text-jk-green text-[20px]">task_alt</span>
                        </div>
                        <div class="font-display-lg text-2xl font-extrabold text-primary tracking-tight">
                            {{ $filledSessionsCount }} / {{ $sessions->count() }} <span class="font-title-md text-base text-outline font-normal">Sesi</span>
                        </div>
                        <div class="font-body-sm text-xs text-on-surface-variant mt-1">Presensi terverifikasi lengkap</div>
                    </div>
                    <div class="mt-4 flex items-center gap-1">
                        @foreach($sessions as $s)
                            <span class="h-2 flex-1 rounded-full {{ $s->attendance_status === 'filled' ? 'bg-jk-green' : ($s->status === 'completed' ? 'bg-error' : 'bg-surface-container-high') }}"></span>
                        @endforeach
                    </div>
                </div>

                <!-- Metric 3: Sesi Selesai Belum Diabsen (Warning) -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between relative overflow-hidden border {{ $unfilledCompletedCount > 0 ? 'border-error' : 'border-outline/15' }}">
                    <div>
                        <div class="flex items-center justify-between {{ $unfilledCompletedCount > 0 ? 'text-error' : 'text-on-surface-variant' }} mb-2">
                            <span class="font-label-sm text-label-sm font-bold uppercase tracking-wider flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">warning</span> Belum Diabsen
                            </span>
                            @if($unfilledCompletedCount > 0)
                                <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[10px] font-bold">Butuh Follow-up</span>
                            @endif
                        </div>
                        <div class="font-display-lg text-2xl font-extrabold {{ $unfilledCompletedCount > 0 ? 'text-error' : 'text-on-surface' }} tracking-tight">
                            {{ $unfilledCompletedCount }} Sesi
                        </div>
                        <div class="font-body-sm text-xs {{ $unfilledCompletedCount > 0 ? 'text-error' : 'text-on-surface-variant' }} font-medium mt-1">
                            @if($unfilledCompletedSession)
                                Sesi {{ $unfilledCompletedSession->session_number }} selesai namun belum diinput.
                            @else
                                Semua sesi selesai telah diabsen lengkap.
                            @endif
                        </div>
                    </div>
                    @if($unfilledCompletedSession)
                        <div class="mt-3 pt-2 flex items-center justify-between border-t border-error/15">
                            <span class="font-label-sm text-[11px] text-outline">SLA Kepatuhan: <strong>1x24 Jam</strong></span>
                            <button wire:click="sendWhatsappReminder({{ $unfilledCompletedSession->id }})" class="font-label-sm text-xs text-primary font-bold hover:underline" type="button">
                                Kirim Pengingat →
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Metric 4: Kehadiran Rendah -->
                <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between border border-outline/15">
                    <div>
                        <div class="flex items-center justify-between text-outline mb-2">
                            <span class="font-label-sm text-label-sm font-bold uppercase tracking-wider">Kehadiran Rendah (&lt;75%)</span>
                            <span class="material-symbols-outlined text-outline text-[20px]">person_alert</span>
                        </div>
                        <div class="font-display-lg text-2xl font-extrabold {{ $lowAttendanceCount > 0 ? 'text-error' : 'text-jk-navy' }} tracking-tight">
                            {{ $lowAttendanceCount }} Siswa
                        </div>
                        <div class="font-body-sm text-xs text-on-surface-variant mt-1">Perlu pemantauan konseling kelas</div>
                    </div>
                    <div class="mt-4 text-xs font-semibold text-jk-blue">
                        Total Peserta: {{ $students->count() }} Siswa
                    </div>
                </div>
            </div>

            <!-- 5. Active Session Alert if Any Unfilled Completed Session -->
            @if($unfilledCompletedSession)
                <div class="p-space-md rounded-2xl bg-amber-50 text-amber-900 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md border border-amber-300">
                    <div class="flex items-center gap-space-sm">
                        <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[24px]">crisis_alert</span>
                        </span>
                        <div>
                            <span class="font-label-md text-sm font-bold text-amber-950 block">Pemberitahuan Operator — Keterlambatan Presensi Kelas</span>
                            <span class="font-body-sm text-xs text-amber-800">
                                Sesi {{ $unfilledCompletedSession->session_number }} ({{ $unfilledCompletedSession->title }}) berstatus <strong>Selesai</strong>, tetapi absensi belum diverifikasi.
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button wire:click="openEditModal({{ $unfilledCompletedSession->id }})" type="button" class="px-4 py-2 bg-jk-lime text-jk-blue font-label-md text-xs font-bold rounded-xl shadow-sm hover:opacity-95 transition-all">
                            Input Presensi Sekarang
                        </button>
                        <button wire:click="sendWhatsappReminder({{ $unfilledCompletedSession->id }})" type="button" class="px-4 py-2 bg-jk-blue text-white font-label-md text-xs font-bold rounded-xl shadow-sm hover:bg-primary transition-all flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">send</span>
                            <span>Kirim WA Guru</span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- 6. Main Attendance Matrix Table -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden border border-outline/15">
                <!-- Toolbar & Legend -->
                <div class="p-space-md flex flex-col lg:flex-row lg:items-center justify-between gap-space-md border-b border-outline/10">
                    <div>
                        <div class="font-title-md text-base text-primary font-bold">
                            Matriks Kehadiran Siswa — {{ $selectedBatch ? $selectedBatch->name : 'Pilih Batch' }}
                        </div>
                        <div class="font-body-sm text-xs text-on-surface-variant">
                            Klik tombol "Kelola" pada header sesi di bawah untuk mengubah atau menginput presensi siswa.
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <!-- Search Participant within Matrix -->
                        <div class="relative w-full sm:w-64">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[16px]">search</span>
                            <input wire:model.live.debounce.250ms="searchStudent"
                                   type="text"
                                   placeholder="Cari nama siswa atau NIS..."
                                   class="w-full h-9 pl-8 pr-3 rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-xs focus:outline-none focus:ring-2 focus:ring-jk-blue border border-outline/20"/>
                        </div>

                        <!-- Legend Badges -->
                        <div class="flex flex-wrap items-center gap-1.5 text-xs">
                            <span class="px-2 py-0.5 rounded bg-[#ecfdf5] text-[#047857] font-bold border border-[#a7f3d0]">H = Hadir</span>
                            <span class="px-2 py-0.5 rounded bg-[#fef3c7] text-[#b45309] font-bold border border-[#fde68a]">I = Izin</span>
                            <span class="px-2 py-0.5 rounded bg-[#eff6ff] text-[#1d4ed8] font-bold border border-[#bfdbfe]">S = Sakit</span>
                            <span class="px-2 py-0.5 rounded bg-[#fef2f2] text-[#b91c1c] font-bold border border-[#fecaca]">A = Alpa</span>
                            <span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant border border-outline/30">- = Belum Terisi</span>
                            <span class="px-2 py-0.5 rounded bg-surface-container text-outline">• = Mendatang</span>
                        </div>
                    </div>
                </div>

                <!-- Matrix Table Scrollable Area -->
                <div class="relative overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse min-w-[950px]">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface font-label-sm text-xs border-b border-outline/15">
                                <th class="sticky left-0 z-20 bg-surface-container-low px-4 py-3.5 min-w-[240px] shadow-[2px_0_6px_rgba(0,0,0,0.03)]" scope="col">
                                    <span class="font-bold text-jk-navy uppercase tracking-wider">PESERTA (NAMA &amp; NIS)</span>
                                </th>
                                @foreach($sessions as $session)
                                    <th class="px-3 py-3.5 text-center min-w-[120px] {{ $session->status === 'completed' && $session->attendance_status !== 'filled' ? 'bg-error-container/20' : '' }}" scope="col">
                                        <div class="font-bold text-on-surface">Sesi {{ $session->session_number }}</div>
                                        <div class="text-[10px] text-on-surface-variant">{{ $session->date ? $session->date->format('d M') : '-' }}</div>
                                        <div class="mt-1 flex items-center justify-center gap-1">
                                            @if($session->attendance_status === 'filled')
                                                <span class="inline-flex items-center gap-0.5 text-[10px] text-jk-green font-bold">
                                                    <span class="material-symbols-outlined text-[12px]">check_circle</span> Diabsen
                                                </span>
                                            @elseif($session->status === 'completed')
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-error-container text-on-error-container text-[10px] font-bold">
                                                    ⚠️ Belum Diabsen
                                                </span>
                                            @else
                                                <span class="text-[10px] text-outline font-medium">Mendatang</span>
                                            @endif
                                        </div>
                                        <!-- Operator Edit Button -->
                                        <div class="mt-1.5">
                                            <button wire:click="openEditModal({{ $session->id }})" type="button" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-surface-container hover:bg-jk-blue hover:text-white text-jk-navy text-[11px] font-semibold transition-all">
                                                <span class="material-symbols-outlined text-[13px]">edit_note</span>
                                                <span>Kelola</span>
                                            </button>
                                        </div>
                                    </th>
                                @endforeach
                                <th class="sticky right-0 z-20 bg-surface-container-low px-4 py-3.5 text-right min-w-[140px] shadow-[-2px_0_6px_rgba(0,0,0,0.03)]" scope="col">
                                    <span class="font-bold text-jk-navy uppercase tracking-wider">TOTAL HADIR</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline/10 font-body-sm text-xs">
                            @forelse($students as $student)
                                @php
                                    $stats = $studentStats[$student->id] ?? ['hadir' => 0, 'rate' => 100];
                                    $initials = strtoupper(substr($student->name, 0, 2));
                                    $rate = $stats['rate'];
                                @endphp
                                <tr class="hover:bg-surface-container-low/60 transition-colors">
                                    <td class="sticky left-0 z-10 bg-surface-container-lowest px-4 py-3 shadow-[2px_0_6px_rgba(0,0,0,0.02)]">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-jk-blue text-on-primary flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <span class="font-bold text-on-surface leading-snug truncate">{{ $student->name }}</span>
                                                <span class="text-[11px] text-outline">{{ $student->pivot->student_id_number ?? ('STU-'.$student->id) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach($sessions as $session)
                                        @php
                                            $att = $attendanceMap["{$session->id}_{$student->id}"] ?? null;
                                        @endphp
                                        <td class="px-2 py-3 text-center {{ $session->status === 'completed' && $session->attendance_status !== 'filled' ? 'bg-error-container/10' : '' }}">
                                            @if($att)
                                                <span class="inline-block w-7 py-0.5 rounded text-center font-bold text-xs {{ $att->statusBadgeClasses() }}">
                                                    {{ $att->statusShortCode() }}
                                                </span>
                                            @elseif($session->status === 'completed')
                                                <span class="inline-block w-7 py-0.5 rounded bg-surface-container-high text-outline font-bold text-xs border border-dashed border-outline/30">-</span>
                                            @else
                                                <span class="text-outline text-xs">•</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="sticky right-0 z-10 bg-surface-container-lowest px-4 py-3 text-right shadow-[-2px_0_6px_rgba(0,0,0,0.02)]">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <span class="font-bold {{ $rate >= 75 ? 'text-jk-navy' : 'text-error' }}">{{ $rate }}%</span>
                                            <span class="text-[10px] text-on-surface-variant">({{ $stats['hadir'] }} Sesi)</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $sessions->count() + 2 }}" class="py-8 text-center text-on-surface-variant text-xs">
                                        Tidak ada siswa ditemukan pada batch ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- OPERATOR EDIT ATTENDANCE MODAL -->
        @if($showEditModal && $editingSession)
            <div class="fixed inset-0 z-50 bg-[#0f172a]/60 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 overflow-y-auto">
                <div class="relative w-full max-w-3xl bg-surface-container-lowest rounded-[24px] shadow-2xl my-auto overflow-hidden flex flex-col border border-surface-container-high">
                    <!-- Top Stripe -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-jk-blue via-jk-navy to-jk-lime"></div>

                    <!-- Header -->
                    <div class="px-7 pt-6 pb-4 flex items-start justify-between bg-surface-container-lowest border-b border-surface-container-high">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[11px] font-bold uppercase tracking-wider">
                                    Presensi Sesi {{ $editingSession->session_number }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full {{ $editingSession->statusBadgeClasses() }} font-label-sm text-[11px]">
                                    {{ $editingSession->statusLabel() }}
                                </span>
                                @if($editingSession->isAttendanceLocked())
                                    <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[11px]">
                                        🔒 Terkunci
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-jk-blue">
                                {{ $editingSession->title }}
                            </h3>
                            <p class="font-body-sm text-xs text-on-surface-variant">
                                Batch: <strong>{{ $editingSession->batch->name }}</strong> • Guru: {{ $editingSession->teacher?->name ?? 'Belum Ditugaskan' }} • {{ $editingSession->date?->isoFormat('D MMM Y') }} ({{ $editingSession->formattedTime() }})
                            </p>
                        </div>
                        <button wire:click="closeEditModal" type="button" class="p-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>

                    <!-- Modal Body: Student attendance table -->
                    <div class="px-7 py-4 flex flex-col gap-4 max-h-[60vh] overflow-y-auto">
                        <div class="flex items-center justify-between">
                            <span class="font-label-md text-xs font-semibold text-on-surface-variant">
                                Daftar Siswa Terdaftar ({{ count($modalAttendances) }} Peserta)
                            </span>
                            <button wire:click="markAllModalPresent" type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-sm text-xs font-semibold transition-all">
                                <span class="material-symbols-outlined text-[16px]">bolt</span>
                                <span>Tandai Semua Hadir</span>
                            </button>
                        </div>

                        <div class="divide-y divide-surface-container-low">
                            @foreach($editingSession->batch->students as $student)
                                @php
                                    $st = $modalAttendances[$student->id]['status'] ?? 'hadir';
                                @endphp
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-[200px]">
                                        <div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($student->name, 0, 2)) }}
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-xs text-on-surface truncate">{{ $student->name }}</span>
                                            <span class="text-[10px] text-on-surface-variant">{{ $student->email }}</span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 flex-wrap">
                                        <div class="inline-flex bg-surface-container-low p-1 rounded-xl gap-1">
                                            <button wire:click="setModalStatus({{ $student->id }}, 'hadir')" type="button" class="px-2.5 py-1 rounded-lg text-xs transition-all {{ $st === 'hadir' ? 'bg-secondary-container text-on-secondary-container font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Hadir
                                            </button>
                                            <button wire:click="setModalStatus({{ $student->id }}, 'izin')" type="button" class="px-2.5 py-1 rounded-lg text-xs transition-all {{ $st === 'izin' ? 'bg-[#fef3c7] text-[#b45309] font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Izin
                                            </button>
                                            <button wire:click="setModalStatus({{ $student->id }}, 'sakit')" type="button" class="px-2.5 py-1 rounded-lg text-xs transition-all {{ $st === 'sakit' ? 'bg-[#eff6ff] text-[#1d4ed8] font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Sakit
                                            </button>
                                            <button wire:click="setModalStatus({{ $student->id }}, 'alpa')" type="button" class="px-2.5 py-1 rounded-lg text-xs transition-all {{ $st === 'alpa' ? 'bg-[#fef2f2] text-[#b91c1c] font-bold shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                                                Alpa
                                            </button>
                                        </div>

                                        <input wire:model="modalAttendances.{{ $student->id }}.notes" type="text" placeholder="Catatan/alasan..." class="bg-surface-container-low rounded-xl px-2.5 py-1.5 text-xs text-on-surface outline-none focus:ring-1 focus:ring-jk-blue w-full sm:w-48"/>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-7 py-4 bg-surface-container-low/50 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-surface-container-high">
                        <button wire:click="toggleLockSession({{ $editingSession->id }})" type="button" class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $editingSession->isAttendanceLocked() ? 'text-jk-blue hover:underline' : 'text-on-surface-variant hover:text-primary' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $editingSession->isAttendanceLocked() ? 'lock_open' : 'lock' }}</span>
                            <span>{{ $editingSession->isAttendanceLocked() ? 'Buka Kunci Presensi' : 'Kunci Presensi Sesi Ini' }}</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <button wire:click="closeEditModal" type="button" class="px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-xs font-semibold">
                                Batal
                            </button>
                            <button wire:click="saveModalAttendance" type="button" class="px-5 py-2 rounded-xl bg-jk-lime hover:bg-secondary-fixed text-primary font-headline-sm text-xs font-bold shadow-sm transition-all flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">save</span>
                                <span>Simpan Presensi</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
