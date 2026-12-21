<div class="mx-auto max-w-6xl space-y-6">
    <header>
        <h1 class="font-headline-md text-3xl font-bold text-jk-navy">Bank Soal</h1>
        <p class="mt-2 text-on-surface-variant">Soal terverifikasi bisa digunakan lintas kelas. PG kompleks tersedia untuk tryout.</p>
    </header>
    @if (session('lms')) <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('lms') }}</p> @endif
    @if ($errors->any()) <p role="alert" class="rounded-xl bg-error-container p-3 text-error">{{ $errors->first() }}</p> @endif

    @if (auth()->user()->hasRole('teacher'))
        <form wire:submit="save" class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
            <h2 class="text-xl font-bold text-jk-navy">{{ $revisionId ? 'Revisi soal' : 'Buat soal' }}</h2>
            <label class="block font-semibold">Jenis soal
                <select wire:model.live="type" class="mt-1 block rounded-lg border border-jk-line p-2">
                    <option value="pg">Pilihan ganda</option><option value="pgk">Pilihan ganda kompleks</option>
                </select>
            </label>
            <label class="block font-semibold">Teks soal
                <textarea wire:model="prompt" required rows="3" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></textarea>
            </label>
            <fieldset class="grid gap-3 sm:grid-cols-2">
                <legend class="mb-2 font-semibold">Opsi jawaban dan kunci</legend>
                @foreach ($options as $index => $option)
                    <div class="flex items-center gap-3" wire:key="option-{{ $index }}">
                        <label class="flex items-center gap-2"><input type="checkbox" wire:model="correct" value="{{ $index }}" aria-label="Tandai opsi {{ chr(65 + $index) }} sebagai kunci">{{ chr(65 + $index) }}</label>
                        <input wire:model="options.{{ $index }}" aria-label="Opsi {{ chr(65 + $index) }}" class="min-w-0 flex-1 rounded-lg border border-jk-line p-2">
                    </div>
                @endforeach
            </fieldset>
            <label class="block font-semibold">Pembahasan
                <textarea wire:model="explanation" required rows="3" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></textarea>
            </label>
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block">Gambar opsional <input type="file" wire:model="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block max-w-full"></label>
                <label class="block">Audio opsional <input type="file" wire:model="audio" accept="audio/*" class="mt-1 block max-w-full"></label>
            </div>
            <button wire:loading.attr="disabled" type="submit" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white disabled:opacity-60">Kirim untuk verifikasi</button>
            <span wire:loading role="status">Memproses…</span>
        </form>
    @endif

    <section class="space-y-3">
        <h2 class="text-xl font-bold text-jk-navy">Daftar soal</h2>
        @forelse ($questions as $question)
            <article wire:key="question-{{ $question->id }}" class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                <details>
                    <summary class="cursor-pointer font-semibold text-jk-navy">
                        {{ Str::limit($question->prompt, 120) }}
                        <span class="ml-2 rounded-full bg-jk-lime-20 px-2 py-1 text-xs">{{ strtoupper($question->type) }} · {{ ['pending' => 'Menunggu verifikasi', 'approved' => 'Terverifikasi', 'rejected' => 'Perlu revisi'][$question->status] }}</span>
                    </summary>
                    <p class="mt-3 whitespace-pre-wrap">{{ $question->prompt }}</p>
                    @include('livewire.features.assessment.question-media', ['question' => $question])
                    <ul class="my-3 space-y-1">
                        @foreach ($question->options as $index => $option)
                            <li wire:key="question-{{ $question->id }}-option-{{ $index }}">{{ chr(65 + $index) }}. {{ $option }} @if (in_array($index, $question->answer_key, true)) <strong class="text-jk-blue">· Kunci</strong> @endif</li>
                        @endforeach
                    </ul>
                    <p class="whitespace-pre-wrap text-sm">{{ $question->explanation }}</p>
                    <p class="mt-2 text-sm text-on-surface-variant">Dibuat oleh {{ $question->creator->name }}</p>
                    @if ($question->review_notes) <p class="mt-2 text-sm">{{ $question->review_notes }}</p> @endif
                    @if ($question->status === 'pending' && auth()->user()->hasRole('admin', 'operator'))
                        <label class="mt-3 block">Catatan verifikasi
                            <input wire:model="notes.{{ $question->id }}" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                        </label>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button wire:click="review({{ $question->id }}, true)" wire:loading.attr="disabled" type="button" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Verifikasi</button>
                            <button wire:click="review({{ $question->id }}, false)" wire:loading.attr="disabled" type="button" class="rounded-xl border border-jk-line px-4 py-2 font-semibold text-error">Minta revisi</button>
                        </div>
                    @elseif ($question->status === 'rejected' && $question->created_by === auth()->id() && auth()->user()->hasRole('teacher'))
                        <button wire:click="revise({{ $question->id }})" type="button" class="mt-3 font-semibold text-jk-blue">Revisi soal</button>
                    @endif
                </details>
            </article>
        @empty
            <p class="rounded-2xl border border-jk-line bg-white p-5">Belum ada soal.</p>
        @endforelse
        {{ $questions->links() }}
    </section>
</div>
