<div class="mx-auto max-w-4xl space-y-5">
    @unless ($embedded)
    <a wire:navigate href="{{ route('lms.student', $batch) }}" class="font-semibold text-jk-blue hover:underline">← Bank Soal & Tryout</a>
    @endunless
    <header class="space-y-2 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        @if ($embedded)
            <h3 class="font-headline-md text-2xl font-bold text-jk-navy">{{ $assessment->title }}</h3>
        @else
            <h1 class="font-headline-md text-3xl font-bold text-jk-navy">{{ $assessment->title }}</h1>
        @endif
        <p>{{ $assessment->description }}</p>
        @if ($assessment->isExam())
            <p class="text-sm">{{ $assessment->duration_minutes }} menit · Tenggat {{ $assessment->deadline->tz('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
        @endif
        @if (! $attempt && ! $discussion)
            <button wire:click="start" wire:loading.attr="disabled" type="button" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white disabled:opacity-60">Mulai {{ $assessment->isExam() ? 'tryout' : 'latihan' }}</button>
        @endif
    </header>

    @if ($errors->any()) <p role="alert" class="rounded-xl bg-error-container p-3 text-error">{{ $errors->first() }}</p> @endif
    @if ($attempt && ! $attempt->submitted_at && $attempt->expires_at)
        <div wire:key="timer-{{ $attempt->id }}" wire:poll.5s="tick"
             x-data="{ end: @js($attempt->expires_at->getTimestamp() * 1000), server: @js(now()->getTimestamp() * 1000), opened: performance.now(), remaining: 0, interval: null, update() { this.remaining = Math.max(0, Math.ceil((this.end - this.server - performance.now() + this.opened) / 1000)) }, init() { this.update(); this.interval = setInterval(() => this.update(), 300) }, destroy() { clearInterval(this.interval) } }"
             class="sticky top-20 z-10 flex items-center justify-between gap-4 rounded-xl bg-jk-navy px-4 py-3 font-semibold text-white">
            <span>Sisa waktu</span>
            <span x-text="`${Math.floor(remaining / 60)}:${String(remaining % 60).padStart(2, '0')}`"></span>
        </div>
    @endif

    @if ($attempt?->submitted_at)
        <section class="rounded-2xl border border-jk-line bg-jk-lime-20 p-5">
            <h2 class="text-xl font-bold text-jk-navy">Hasil {{ $assessment->isExam() ? 'tryout' : 'latihan' }}</h2>
            <p class="mt-2"><strong>{{ $attempt->correct_count }}/{{ $attempt->total_questions }} benar</strong> · {{ round(100 * $attempt->correct_count / max(1, $attempt->total_questions)) }}%</p>
            @if ($attempt->timed_out) <p>Waktu habis. Hasil dihitung dari jawaban yang sudah tersimpan.</p> @endif
            @if (! $assessment->isExam())
                <button wire:click="start" wire:loading.attr="disabled" type="button" class="mt-3 rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Latihan lagi</button>
            @endif
        </section>
    @endif

    @if ($showDiscussion) <h2 class="text-xl font-bold text-jk-navy">Pembahasan</h2> @endif
    @foreach ($questions as $question)
        <fieldset wire:key="runner-{{ $attempt?->id ?? 'discussion' }}-question-{{ $question->id }}" class="space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <legend class="rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">Soal {{ $loop->iteration }} · {{ strtoupper($question->type) }}</legend>
            <p class="whitespace-pre-wrap font-semibold">{{ $question->prompt }}</p>
            @include('livewire.features.assessment.question-media', ['question' => $question])
            @if ($question->type === 'pgk' && ! $showDiscussion) <p class="text-sm">Pilih semua opsi yang benar.</p> @endif
            @foreach ($question->options as $index => $option)
                <div wire:key="runner-{{ $attempt?->id ?? 'discussion' }}-{{ $question->id }}-{{ $index }}" class="rounded-lg border border-jk-line p-3">
                    @if ($showDiscussion)
                        <p>{{ chr(65 + $index) }}. {{ $option }}
                            @if (in_array($index, $question->answer_key, true)) <strong class="text-jk-blue">· Kunci</strong> @endif
                            @if (in_array($index, $savedSelections?->get($question->id, []) ?? [], true)) <span>· Pilihan Anda</span> @endif
                        </p>
                    @else
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="{{ $question->type === 'pg' ? 'radio' : 'checkbox' }}" name="question-{{ $question->id }}" class="mt-1" wire:model.live="selections.{{ $question->id }}" value="{{ $index }}">
                            <span>{{ chr(65 + $index) }}. {{ $option }}</span>
                        </label>
                    @endif
                </div>
            @endforeach
            @if ($showDiscussion) <p class="whitespace-pre-wrap rounded-lg bg-jk-bg p-3">{{ $question->explanation }}</p> @endif
        </fieldset>
    @endforeach
    @if ($attempt && ! $attempt->submitted_at)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-white p-4">
            <p role="status" class="text-sm text-on-surface-variant"><span wire:loading>Memproses perubahan…</span><span wire:loading.remove>Jawaban tersimpan saat dipilih.</span></p>
            <button wire:click="submit" wire:confirm="Kirim semua jawaban sekarang?" wire:loading.attr="disabled" type="button" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white disabled:opacity-60">Kirim jawaban</button>
        </div>
    @endif
</div>
