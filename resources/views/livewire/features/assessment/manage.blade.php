<div class="mx-auto max-w-6xl space-y-6">
    <header>
        <h1 class="font-headline-md text-3xl font-bold text-jk-navy">{{ $kind === 'exam' ? 'Tryout' : 'Bank Package' }}</h1>
        <p class="mt-2 text-on-surface-variant">{{ $kind === 'exam' ? 'Atur peserta, tenggat, dan durasi. Setiap peserta mendapat satu percobaan.' : 'Susun paket latihan dari soal terverifikasi dan tentukan akses kelas.' }}</p>
    </header>
    @if (session('lms')) <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('lms') }}</p> @endif
    @if ($errors->any()) <p role="alert" class="rounded-xl bg-error-container p-3 text-error">{{ $errors->first() }}</p> @endif

    <form wire:submit="save" class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        <h2 class="text-xl font-bold text-jk-navy">{{ $revisionId ? 'Revisi' : 'Buat' }} {{ $kind === 'exam' ? 'tryout' : 'paket latihan' }}</h2>
        <label class="block font-semibold">Nama
            <input wire:model="title" required class="mt-1 block w-full rounded-lg border border-jk-line p-2">
        </label>
        <label class="block font-semibold">Deskripsi
            <textarea wire:model="description" rows="2" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></textarea>
        </label>
        @if ($kind === 'exam')
            <div class="grid gap-4 md:grid-cols-2">
                <label class="block font-semibold">Tenggat (WIB)
                    <input type="datetime-local" wire:model="deadline" required class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                </label>
                <label class="block font-semibold">Durasi pengerjaan (menit)
                    <input type="number" wire:model="duration" min="1" max="1440" required class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                </label>
                <label class="block font-semibold">Jenis kelas dan urutan batch
                    <select wire:model.live="examBatch" required class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                        <option value="">Pilih batch</option>
                        @foreach ($batches as $batch)
                            <option wire:key="exam-batch-{{ $batch->id }}" value="{{ $batch->id }}">{{ $batch->course->serviceLabel() }} · {{ $batch->course->name }} · {{ $batch->name }}{{ $batch->batch_number ? ' (#'.$batch->batch_number.')' : '' }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block font-semibold">Peserta
                    <select wire:model.live="participantMode" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                        <option value="batch">Seluruh peserta batch saat rilis</option><option value="manual">Pilih peserta</option>
                    </select>
                </label>
            </div>
            @if ($participantMode === 'manual')
                <fieldset class="max-h-44 space-y-2 overflow-auto rounded-lg border border-jk-line p-3">
                    <legend class="font-semibold">Peserta terpilih</legend>
                    @forelse ($students as $student)
                        <label wire:key="student-{{ $student->id }}" class="flex items-center gap-2"><input type="checkbox" wire:model="studentIds" value="{{ $student->id }}"> {{ $student->name }}</label>
                    @empty <p>Pilih batch yang sudah mempunyai peserta.</p> @endforelse
                </fieldset>
            @endif
        @else
            <div class="grid gap-4 md:grid-cols-2">
                <fieldset class="max-h-44 space-y-2 overflow-auto rounded-lg border border-jk-line p-3">
                    <legend class="font-semibold">Akses per batch</legend>
                    @forelse ($batches as $batch)
                        <label wire:key="practice-batch-{{ $batch->id }}" class="flex items-start gap-2"><input type="checkbox" wire:model="batchIds" value="{{ $batch->id }}" class="mt-1"> {{ $batch->course->name }} · {{ $batch->name }}</label>
                    @empty <p>Belum ada batch penugasan.</p> @endforelse
                </fieldset>
                @if ($courses->isNotEmpty())
                    <fieldset class="max-h-44 space-y-2 overflow-auto rounded-lg border border-jk-line p-3">
                        <legend class="font-semibold">Akses seluruh batch di kelas</legend>
                        @foreach ($courses as $course)
                            <label wire:key="practice-course-{{ $course->id }}" class="flex items-start gap-2"><input type="checkbox" wire:model="courseIds" value="{{ $course->id }}" class="mt-1"> {{ $course->name }}</label>
                        @endforeach
                    </fieldset>
                @endif
            </div>
            <label class="block font-semibold">Tautkan ke Sesi Tertentu (Opsional)
                <select wire:model="courseSessionId" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                    <option value="">— Berlaku umum (tidak terikat satu sesi) —</option>
                    @foreach ($availableSessions as $sess)
                        <option wire:key="practice-session-{{ $sess->id }}" value="{{ $sess->id }}">{{ $sess->batch->course->name }} · {{ $sess->batch->name }} — Sesi #{{ $sess->session_number }}: {{ $sess->title }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <fieldset class="max-h-64 space-y-2 overflow-auto rounded-lg border border-jk-line p-3">
            <legend class="font-semibold">Soal terverifikasi</legend>
            @forelse ($questions as $question)
                <label wire:key="select-question-{{ $question->id }}" class="flex items-start gap-2"><input type="checkbox" wire:model="questionIds" value="{{ $question->id }}" class="mt-1"> <span>{{ strtoupper($question->type) }} · {{ Str::limit($question->prompt, 180) }}</span></label>
            @empty <p>Verifikasi soal di <a wire:navigate href="{{ route('lms.questions') }}" class="font-semibold text-jk-blue">Bank Soal</a> terlebih dahulu.</p> @endforelse
        </fieldset>
        <button wire:loading.attr="disabled" type="submit" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white disabled:opacity-60">{{ auth()->user()->hasRole('teacher') ? 'Ajukan verifikasi' : 'Rilis' }}</button>
    </form>

    <section class="space-y-3">
        <h2 class="text-xl font-bold text-jk-navy">{{ $kind === 'exam' ? 'Daftar tryout' : 'Daftar paket latihan' }}</h2>
        @forelse ($assessments as $assessment)
            <article wire:key="assessment-{{ $assessment->id }}" class="space-y-2 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-bold text-jk-navy">{{ $assessment->title }}</h3>
                    <span class="rounded-full bg-jk-lime-20 px-3 py-1 text-sm">{{ ['pending' => 'Menunggu verifikasi', 'released' => 'Dirilis', 'rejected' => 'Perlu revisi'][$assessment->status] }}</span>
                </div>
                <p>{{ $assessment->description }}</p>
                <p class="text-sm">{{ $assessment->questions->count() }} soal · {{ $assessment->batches->pluck('name')->merge($assessment->courses->pluck('name'))->join(', ') }}@if ($assessment->session) · Sesi #{{ $assessment->session->session_number }}: {{ $assessment->session->title }}@endif</p>
                @if ($assessment->isExam())
                    <p class="text-sm">{{ $assessment->duration_minutes }} menit · Tenggat {{ $assessment->deadline->tz('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $assessment->participant_mode === 'batch' ? 'Seluruh peserta batch' : $assessment->participants_count.' peserta terpilih' }}</p>
                @endif
                @if ($assessment->review_notes) <p class="text-sm">{{ $assessment->review_notes }}</p> @endif
                @if ($assessment->status === 'pending' && auth()->user()->hasRole('admin', 'operator'))
                    <details class="rounded-lg bg-jk-bg p-3">
                        <summary class="cursor-pointer font-semibold">Tinjau soal</summary>
                        <ol class="mt-2 list-decimal space-y-1 pl-5">
                            @foreach ($assessment->questions as $question)
                                <li wire:key="review-{{ $assessment->id }}-{{ $question->id }}">{{ $question->prompt }}</li>
                            @endforeach
                        </ol>
                    </details>
                    <label class="block">Catatan verifikasi
                        <input wire:model="notes.{{ $assessment->id }}" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <button wire:click="review({{ $assessment->id }}, true)" wire:loading.attr="disabled" type="button" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Verifikasi dan rilis</button>
                        <button wire:click="review({{ $assessment->id }}, false)" wire:loading.attr="disabled" type="button" class="rounded-xl border border-jk-line px-4 py-2 font-semibold text-error">Minta revisi</button>
                    </div>
                @elseif ($assessment->status === 'rejected' && $assessment->created_by === auth()->id())
                    <button wire:click="revise({{ $assessment->id }})" type="button" class="font-semibold text-jk-blue">Revisi</button>
                @elseif ($assessment->isExam() && $assessment->status === 'released' && (! auth()->user()->hasRole('teacher') || $assessment->batches->contains('teacher_id', auth()->id())))
                    <a wire:navigate class="inline-block font-semibold text-jk-blue" href="{{ route('lms.monitor', $assessment) }}">Buka monitoring →</a>
                @endif
            </article>
        @empty <p class="rounded-2xl border border-jk-line bg-white p-5">Belum ada publikasi.</p> @endforelse
        {{ $assessments->links() }}
    </section>
</div>
