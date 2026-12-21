<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><a class="font-semibold text-jk-blue hover:underline" href="{{ route(auth()->user()->managementRoute('material.index')) }}">← Daftar materi</a>
    @if ($material)<section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $material->statusLabel() }}</span><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">{{ $material->title }}</h1><p>{{ $material->teacher->name }} · {{ $material->batch->name }} · {{ $material->session?->title }}</p>
        <p>{{ $material->description }}</p><x-material-links :material="$material"/></section>
        @if (auth()->user()->hasRole('operator'))<section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">@if (session('message'))<p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>@endif @if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif<label class="block">Catatan kurator<textarea wire:model="notes" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5"></textarea></label>
        <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy" wire:click="review('approved')">Setujui dan publikasikan</button><button class="font-semibold text-jk-blue hover:underline" wire:click="review('revision')">Minta revisi</button></section>
        @elseif ($material->curator_notes)<p class="rounded-2xl border border-jk-line bg-white p-5">{{ $material->curator_notes }}</p>@endif
    @endif
</div>
