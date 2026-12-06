<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Kelas selesai</h1><a class="font-semibold text-jk-blue hover:underline" href="{{ route('learning.transcript') }}">Cetak transkrip nilai</a></div>
    <x-enrolled-classes :classes="$classes"/>
</div>
