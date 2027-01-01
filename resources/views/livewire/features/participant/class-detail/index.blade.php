<div wire:poll.15s.visible class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    @if ($batch)
        <a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.my-class.index') }}">← Kelas saya</a>
        <header class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $batch->statusLabel() }}</span><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">{{ $batch->course->name }}</h1>
            <p>{{ $batch->course->serviceLabel() }} · {{ $batch->name }} @if ($batch->batch_number) (#{{ $batch->batch_number }}) @endif · {{ $batch->teacher?->name }} · {{ $batch->formattedPeriod() }}</p>
            <p>{{ $batch->description ?: $batch->course->description }}</p>
            @if ($batch->group_url)<a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="{{ $batch->group_url }}" rel="noopener" target="_blank">Gabung grup kelas</a>@endif
        </header>
        <nav aria-label="Isi kelas" class="flex flex-wrap gap-3 rounded-2xl border border-jk-line bg-white p-4 font-semibold text-jk-blue">
            <a href="#course-plan" class="hover:underline">Course Plan</a>
            <a href="#pertemuan" class="hover:underline">Pertemuan</a>
            <a href="#materi" class="hover:underline">Modul</a>
            <a href="#latihan" class="hover:underline">Latihan</a>
        </nav>
        <section id="course-plan" class="scroll-mt-24 space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-jk-navy">Course Plan</h2>
            @if ($batch->course_plan_url)
                <x-learning-link :url="$batch->course_plan_url" label="Course Plan" link-text="Buka Course Plan"/>
            @else
                <p>Course Plan belum tersedia.</p>
            @endif
        </section>
        <section id="pertemuan" class="scroll-mt-24 space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-title-md text-lg font-bold text-jk-navy">Pertemuan, materi, soal, dan rekaman</h2>
                <span class="rounded-full bg-jk-blue-08 px-3 py-1 text-xs font-semibold text-jk-blue">{{ $batch->sessions->count() }} sesi · standar 8 sesi/bulan (bisa lebih)</span>
            </div>
            @forelse ($batch->sessions as $session)
                @php
                    $sessionMaterials = $batch->materials->where('course_session_id', $session->id);
                    $sessionPractices = $practices->where('course_session_id', $session->id);
                @endphp
                <div class="space-y-3 border-b border-jk-line py-4 last:border-0" wire:key="session-{{ $session->id }}">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <strong>{{ $session->session_number }}. {{ $session->title }}</strong>
                            <p class="text-sm text-on-surface-variant">{{ $session->date->format('d/m/Y') }} · {{ $session->formattedTime() }} · {{ $session->statusLabel() }}</p>
                            @if ($session->location) <p class="text-sm">{{ $session->location }}</p> @endif
                            @if ($attendance = $batch->attendances->firstWhere('course_session_id', $session->id))
                                <p class="text-sm">Presensi: {{ $attendance->statusLabel() }} {{ $attendance->notes }}</p>
                            @elseif ($batch->requires_attendance)
                                <p class="text-sm text-on-surface-variant">Presensi belum tercatat</p>
                            @endif
                        </div>
                        <div>
                            @if (in_array($session->status, ['ongoing', 'scheduled']) && ($link = $session->zoom_link ?: $batch->zoom_link))
                                <a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="{{ $link }}" target="_blank" rel="noopener">Gabung Zoom</a>
                            @endif
                        </div>
                    </div>

                    @if ($session->recording_link)
                        <div><x-learning-link :url="$session->recording_link" :label="$session->title" link-text="Tonton rekaman"/></div>
                    @else
                        <p class="text-sm text-on-surface-variant">Rekaman belum tersedia.</p>
                    @endif

                    @if ($sessionMaterials->isNotEmpty())
                        <div class="space-y-2 rounded-xl bg-surface-container-low p-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-jk-navy">Materi &amp; PPT sesi ini</p>
                            @foreach ($sessionMaterials as $material)
                                <div wire:key="session-material-{{ $session->id }}-{{ $material->id }}" class="space-y-1 border-b border-jk-line/60 pb-2 last:border-0 last:pb-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-jk-blue">{{ $material->typeIcon() }}</span>
                                        <span class="text-sm font-semibold text-jk-navy">{{ $material->title }}</span>
                                        <span class="rounded-full bg-white px-2 py-0.5 text-[11px] text-on-surface-variant">{{ $material->typeLabel() }}</span>
                                        <span class="rounded-full bg-jk-blue-08 px-2 py-0.5 text-[11px] font-semibold text-jk-blue">{{ $material->sourceLabel() }}</span>
                                        @if ($material->is_annotated)
                                            <span class="rounded-full bg-jk-lime-20 px-2 py-0.5 text-[11px] font-semibold text-jk-navy">PPT Dicoret</span>
                                        @endif
                                    </div>
                                    @if ($material->description)
                                        <p class="text-xs text-on-surface-variant">{{ $material->description }}</p>
                                    @endif
                                    <x-material-links :material="$material" embed/>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($sessionPractices->isNotEmpty())
                        <div class="space-y-2 rounded-xl bg-jk-blue-08/50 p-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-jk-blue">Soal &amp; latihan sesi ini</p>
                            @foreach ($sessionPractices as $practice)
                                <div wire:key="session-practice-{{ $session->id }}-{{ $practice->id }}" class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-semibold text-jk-navy">{{ $practice->title }} <span class="font-normal text-on-surface-variant">({{ $practice->questions_count }} soal @if ($practice->submitted) · Sudah dikerjakan @endif)</span></p>
                                    <a href="#latihan" wire:click="selectPractice({{ $practice->id }})" class="rounded-lg bg-jk-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-jk-navy">
                                        {{ $practice->submitted ? 'Lihat hasil & soal' : 'Lihat soal' }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty <p>Belum ada jadwal sesi.</p> @endforelse
        </section>
        <section id="materi" class="scroll-mt-24 space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-title-md text-lg font-bold text-jk-navy">Modul ajar &amp; materi kelas</h2>
                @if ($classMaterials->isNotEmpty() || $batch->materials->isNotEmpty() || $batch->sessions->contains('recording_link', '!=', null))
                    <a class="text-sm font-semibold text-jk-blue hover:underline" href="{{ route('learning.archive', $batch) }}">Unduh berkas dan daftar tautan (ZIP)</a>
                @endif
            </div>

            @if ($classMaterials->isNotEmpty())
                <div class="space-y-2">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-on-surface-variant">Materi kelas (Operator)</h3>
                    @foreach ($classMaterials as $material)
                        <div class="space-y-1 border-b border-jk-line py-3 last:border-0" wire:key="class-material-{{ $material->id }}">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-jk-blue">{{ $material->typeIcon() }}</span>
                                <strong>{{ $material->title }}</strong>
                                <span class="rounded-full bg-surface-container px-2 py-0.5 text-[11px] text-on-surface-variant">{{ $material->typeLabel() }}</span>
                                <span class="rounded-full bg-jk-blue-08 px-2 py-0.5 text-[11px] font-semibold text-jk-blue">Operator</span>
                                @if ($material->is_annotated)
                                    <span class="rounded-full bg-jk-lime-20 px-2 py-0.5 text-[11px] font-semibold text-jk-navy">PPT Dicoret</span>
                                @endif
                            </div>
                            @if ($material->description)<p class="text-sm text-on-surface-variant">{{ $material->description }}</p>@endif
                            <x-material-links :material="$material" embed/>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="space-y-2">
                @if ($classMaterials->isNotEmpty())
                    <h3 class="text-xs font-bold uppercase tracking-wide text-on-surface-variant">Materi &amp; dokumen tambahan (Pengajar / Batch)</h3>
                @endif
                @forelse ($batch->materials as $material)
                    <div class="space-y-1 border-b border-jk-line py-3 last:border-0" wire:key="material-{{ $material->id }}">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-jk-blue">{{ $material->typeIcon() }}</span>
                            <strong>{{ $material->title }}</strong>
                            <span class="rounded-full bg-surface-container px-2 py-0.5 text-[11px] text-on-surface-variant">{{ $material->typeLabel() }}</span>
                            <span class="rounded-full bg-jk-blue-08 px-2 py-0.5 text-[11px] font-semibold text-jk-blue">{{ $material->sourceLabel() }}</span>
                            @if ($material->is_annotated)
                                <span class="rounded-full bg-jk-lime-20 px-2 py-0.5 text-[11px] font-semibold text-jk-navy">PPT Dicoret</span>
                            @endif
                            @if ($material->course_session_id && ($sess = $batch->sessions->firstWhere('id', $material->course_session_id)))
                                <span class="rounded-full bg-surface-container-low px-2 py-0.5 text-[11px] text-jk-navy">Sesi #{{ $sess->session_number }}</span>
                            @endif
                        </div>
                        @if ($material->description)<p class="text-sm text-on-surface-variant">{{ $material->description }}</p>@endif
                        <x-material-links :material="$material" embed/>
                    </div>
                @empty
                    @if ($classMaterials->isEmpty())
                        <p>Belum ada materi yang dipublikasikan.</p>
                    @endif
                @endforelse
            </div>
        </section>
        <section id="latihan" class="scroll-mt-24 space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="text-lg font-bold text-jk-navy">Latihan</h2>
            @forelse ($practices as $practice)
                <div wire:key="practice-{{ $practice->id }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3">
                    <div>
                        <p class="font-semibold">{{ $practice->title }}</p>
                        <p class="text-sm">{{ $practice->questions_count }} soal @if ($practice->submitted) · Sudah pernah dikirim @endif</p>
                    </div>
                    <button type="button" wire:click="selectPractice({{ $practice->id }})" wire:loading.attr="disabled"
                        aria-pressed="{{ $selectedPractice?->id === $practice->id ? 'true' : 'false' }}"
                        class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white disabled:opacity-60">
                        {{ $practice->submitted ? 'Lihat hasil dan latihan' : 'Buka latihan' }}
                    </button>
                </div>
            @empty
                <p>Belum ada latihan yang diterbitkan.</p>
            @endforelse
            @if ($selectedPractice)
                <livewire:features.assessment.runner :batch="$batch" :assessment="$selectedPractice" :embedded="true" :key="'class-practice-'.$selectedPractice->id"/>
            @endif
            <a wire:navigate href="{{ route('lms.student', $batch) }}" class="inline-block font-semibold text-jk-blue hover:underline">Lihat semua latihan dan tryout</a>
        </section>
        @if($batch->status === 'completed')
            <form wire:submit="saveTestimonial" class="space-y-3 rounded-xl bg-white p-5"><h2 class="font-bold">Cerita belajar kamu</h2>
                @if(session('message'))<p>{{ session('message') }}</p>@endif @error('testimonial')<p role="alert">{{ $message }}</p>@enderror
                <textarea aria-label="Cerita belajar" class="block w-full rounded-xl border p-3" wire:model="testimonial" maxlength="1200"></textarea>
                <label class="block"><input type="checkbox" wire:model="publish"> Izinkan nama dan cerita saya tampil di halaman publik Kitajago.</label>
                <button class="font-semibold text-jk-blue">Simpan</button></form>
        @endif
        <livewire:batch-news :batch="$batch"/>
    @endif
</div>
