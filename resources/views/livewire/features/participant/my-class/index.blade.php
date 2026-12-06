<div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Kelas saya</h1><select aria-label="Status kelas" wire:model.live="status" class="rounded-xl p-2">
        <option value="">Semua kelas</option><option value="upcoming">Akan datang</option><option value="active">Berjalan</option><option value="completed">Selesai</option>
    </select></div>
    <x-enrolled-classes :classes="$classes"/>
</div>
