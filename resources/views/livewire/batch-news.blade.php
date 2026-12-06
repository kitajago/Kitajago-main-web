<section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Pengumuman kelas</h2>
    @if (auth()->user()->hasRole('teacher') && $batch)
        <form wire:submit="publish" class="space-y-2">@if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif<label>Pengumuman baru<textarea class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="body" maxlength="3000" required></textarea></label><button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">Terbitkan</button></form>
    @endif
    @forelse ($news as $item)<article class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="news-{{ $item->id }}"><div><strong>{{ $item->batch_name }}</strong><p class="whitespace-pre-line">{{ $item->body }}</p><small>{{ $item->created_at }}</small></div>
        @if (auth()->user()->hasRole('participant') && ! $item->read_by)<button class="font-semibold text-jk-blue hover:underline" wire:click="markRead({{ $item->id }})">Tandai dibaca</button>@endif
    </article>@empty <p>Belum ada pengumuman.</p>@endforelse
</section>
