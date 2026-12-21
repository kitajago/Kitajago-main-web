<ul {{ $attributes->class(['grid gap-3']) }}>
    @foreach (\App\Livewire\Public\Landing::Programs as $slug => $program)
        <li wire:key="program-logo-{{ $slug }}" class="min-w-0">
            <a href="{{ route('program.show', $slug) }}"
                class="mobile-nav-link block overflow-hidden rounded-2xl border border-primary/10 bg-white transition hover:border-primary hover:shadow-custom-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <img src="{{ asset('images/kitajago-'.$slug.'.webp') }}" alt="{{ $program['name'] }}" width="720" height="240" class="block h-auto w-full">
            </a>
        </li>
    @endforeach
</ul>
