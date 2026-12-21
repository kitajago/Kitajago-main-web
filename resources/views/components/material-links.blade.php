@props(['material', 'embed' => false])

<div @class(['flex flex-wrap gap-3', 'w-full' => $embed])>
    @if ($material->hasStoredFile())<a class="font-semibold text-jk-blue hover:underline" href="{{ route('learning.material', $material) }}">Unduh berkas</a>@endif
    @if ($embed && $material->external_link)
        <x-learning-link :url="$material->external_link" :label="$material->title" link-text="Buka modul"/>
    @elseif ($material->external_link)<a class="font-semibold text-jk-blue hover:underline" href="{{ $material->external_link }}" target="_blank" rel="noopener">Buka tautan</a>@endif
    @if ($material->file_path && ! $material->hasStoredFile())<span class="text-sm text-on-surface-variant">Berkas belum tersedia. Pengajar perlu mengunggah ulang.</span>@endif
</div>
