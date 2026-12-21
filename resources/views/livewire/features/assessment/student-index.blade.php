<div wire:poll.8s class="mx-auto max-w-6xl space-y-6">
    <a wire:navigate href="{{ route('participant.class-detail.index', $batch) }}" class="font-semibold text-jk-blue hover:underline">← {{ $batch->name }}</a>
    <h1 class="font-headline-md text-3xl font-bold text-jk-navy">Bank Soal & Tryout</h1>

    @foreach (['practice' => 'Paket latihan', 'exam' => 'Tryout'] as $kind => $heading)
        <section wire:key="section-{{ $kind }}" class="space-y-3">
            <h2 class="text-xl font-bold text-jk-navy">{{ $heading }}</h2>
            @forelse ($assessments->where('kind', $kind) as $assessment)
                @php($last = $assessment->attempts->first())
                <article wire:key="student-assessment-{{ $assessment->id }}" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                    <div class="space-y-1">
                        <h3 class="font-bold text-jk-navy">{{ $assessment->title }}</h3>
                        <p>{{ $assessment->description }}</p>
                        <p class="text-sm">{{ $assessment->questions_count }} soal @if ($assessment->isExam()) · {{ $assessment->duration_minutes }} menit · Tenggat {{ $assessment->deadline->tz('Asia/Jakarta')->format('d/m/Y H:i') }} WIB @endif</p>
                        @if ($last?->submitted_at) <p class="text-sm">Hasil terakhir {{ $last->correct_count }}/{{ $last->total_questions }}</p> @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        @if (! $assessment->isExam() || $last || $assessment->deadline->isFuture())
                            <a wire:navigate class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white" href="{{ route('lms.runner', [$batch, $assessment]) }}">{{ $last?->submitted_at ? ($assessment->isExam() ? 'Lihat hasil' : 'Latihan lagi') : ($last ? 'Lanjutkan' : 'Buka') }}</a>
                        @else <span>Lewat tenggat</span> @endif
                        @if (! $assessment->isExam())
                            <a wire:navigate class="font-semibold text-jk-blue" href="{{ route('lms.discussion', [$batch, $assessment]) }}">Pembahasan</a>
                        @endif
                    </div>
                </article>
            @empty <p class="rounded-2xl border border-jk-line bg-white p-5">Belum ada {{ strtolower($heading) }} yang dirilis untuk Anda.</p> @endforelse
        </section>
    @endforeach
</div>
