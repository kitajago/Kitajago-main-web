<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($classes as $class)
        <article wire:key="class-{{ $class->id }}" class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">
            <span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $class->statusLabel() }}</span>
            <h2 class="font-title-md text-lg font-bold text-jk-navy">{{ $class->course->name }}</h2>
            <p>{{ $class->name }} · {{ $class->teacher?->name ?? 'Guru belum ditugaskan' }}</p>
            <p class="text-sm text-on-surface-variant">{{ $class->formattedPeriod() }} · {{ $class->sessions->where('status', 'completed')->count() }}/{{ $class->sessions->count() }} sesi selesai</p>
            <a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.class-detail.index', $class) }}">Lihat kelas dan materi →</a>
            @if ($class->status === 'completed')
                <a class="font-semibold text-jk-blue hover:underline block" href="{{ route('learning.certificate', $class) }}">Cetak sertifikat</a>
            @endif
        </article>
    @empty
        <p class="rounded-xl bg-surface-container-low p-4 text-on-surface-variant">Belum ada kelas dalam daftar ini. <a class="font-semibold text-jk-blue hover:underline" href="{{ route('landing') }}#program">Jelajahi kelas</a></p>
    @endforelse
</div>
