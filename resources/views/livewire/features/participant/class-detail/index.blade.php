<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    @if ($batch)
        <a class="font-semibold text-jk-blue hover:underline" href="{{ route('participant.my-class.index') }}">← Kelas saya</a>
        <header class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $batch->statusLabel() }}</span><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">{{ $batch->course->name }}</h1>
            <p>{{ $batch->name }} · {{ $batch->teacher?->name }} · {{ $batch->formattedPeriod() }}</p>
            <p>{{ $batch->description ?: $batch->course->description }}</p>
            @if ($batch->group_url)<a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="{{ $batch->group_url }}" rel="noopener" target="_blank">Gabung grup kelas</a>@endif
        </header>
        <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Jadwal dan presensi</h2>
            @forelse ($batch->sessions as $session)
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="session-{{ $session->id }}"><div><strong>{{ $session->session_number }}. {{ $session->title }}</strong>
                    <p class="text-sm text-on-surface-variant">{{ $session->date->format('d/m/Y') }} · {{ $session->formattedTime() }} WIB · {{ $session->statusLabel() }}</p>
                    @if ($attendance = $batch->attendances->firstWhere('course_session_id', $session->id))
                        <p>Presensi: {{ $attendance->statusLabel() }} {{ $attendance->notes }}</p>
                    @else <p class="text-sm text-on-surface-variant">Presensi belum tercatat</p> @endif
                </div><div>
                    @if (in_array($session->status, ['ongoing', 'scheduled']) && ($link = $session->zoom_link ?: $batch->zoom_link))
                        <a class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" href="{{ $link }}" target="_blank" rel="noopener">Gabung Zoom</a>
                    @endif
                    @if ($session->recording_link)<a class="font-semibold text-jk-blue hover:underline" href="{{ $session->recording_link }}" target="_blank" rel="noopener">Tonton rekaman</a>@endif
                </div></div>
            @empty <p>Belum ada jadwal sesi.</p> @endforelse
        </section>
        <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Materi kelas</h2>
            @if ($batch->materials->isNotEmpty() || $batch->sessions->contains('recording_link', '!=', null))<a class="font-semibold text-jk-blue" href="{{ route('learning.archive', $batch) }}">Unduh berkas dan daftar tautan (ZIP)</a>@endif
            @forelse ($batch->materials as $material)
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="material-{{ $material->id }}"><div><strong>{{ $material->title }}</strong><p>{{ $material->description }}</p></div><x-material-links :material="$material"/></div>
            @empty <p>Belum ada materi yang dipublikasikan.</p> @endforelse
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
