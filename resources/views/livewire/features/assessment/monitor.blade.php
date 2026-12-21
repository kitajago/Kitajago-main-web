<div wire:poll.5s="refreshResults" class="mx-auto max-w-6xl space-y-5">
    <a wire:navigate href="{{ route('lms.exams') }}" class="font-semibold text-jk-blue hover:underline">← Daftar tryout</a>
    <header>
        <h1 class="font-headline-md text-3xl font-bold text-jk-navy">{{ $assessment->title }}</h1>
        <p class="mt-2 text-on-surface-variant">Monitoring peserta · diperbarui setiap 5 detik</p>
    </header>
    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-jk-line bg-white p-5"><dt>Peserta</dt><dd class="text-2xl font-bold text-jk-navy">{{ $students->count() }}</dd></div>
        <div class="rounded-2xl border border-jk-line bg-white p-5"><dt>Selesai</dt><dd class="text-2xl font-bold text-jk-navy">{{ $finished }}</dd></div>
        <div class="rounded-2xl border border-jk-line bg-white p-5"><dt>Rata-rata peserta selesai</dt><dd class="text-2xl font-bold text-jk-navy">{{ $average === null ? '—' : round($average).'%' }}</dd></div>
    </dl>
    <div class="overflow-auto rounded-2xl border border-jk-line bg-white">
        <table class="w-full min-w-[620px] text-left">
            <thead class="bg-jk-bg text-jk-navy"><tr><th class="p-4">Peserta</th><th class="p-4">Status</th><th class="p-4">Terjawab</th><th class="p-4">Sisa waktu</th><th class="p-4">Benar</th></tr></thead>
            <tbody>
                @foreach ($students as $student)
                    @php($attempt = $attempts->get($student->id))
                    @php($remaining = $attempt?->expires_at ? max(0, $attempt->expires_at->getTimestamp() - now()->getTimestamp()) : 0)
                    <tr wire:key="monitor-{{ $student->id }}" class="border-t border-jk-line">
                        <th scope="row" class="p-4 font-semibold">{{ $student->name }}</th>
                        <td class="p-4">{{ $attempt?->submitted_at ? ($attempt->timed_out ? 'Selesai · waktu habis' : 'Selesai') : ($attempt ? ($attempt->isExpired() ? 'Waktu habis' : 'Mengerjakan') : ($assessment->deadline->isPast() ? 'Tidak ikut' : 'Belum mulai')) }}</td>
                        <td class="p-4">{{ $attempt?->answered_count ?? 0 }}/{{ $total }} <progress max="{{ $total }}" value="{{ $attempt?->answered_count ?? 0 }}" aria-label="Progres {{ $student->name }}" class="block w-24 accent-jk-blue"></progress></td>
                        <td class="p-4">{{ $attempt && ! $attempt->submitted_at ? sprintf('%02d:%02d', intdiv($remaining, 60), $remaining % 60) : '—' }}</td>
                        <td class="p-4">{{ $attempt?->correct_count ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
