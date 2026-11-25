@php
    $navItems = [
        [
            'title' => 'Dashboard',
            'route' => 'teacher.dashboard',
            'icon'  => 'grid_view',
        ],
        [
            'title' => 'Batch Saya',
            'route' => 'teacher.batch.index',
            'icon'  => 'groups',
        ],
        [
            'title' => 'Materi & Modul',
            'route' => 'teacher.material.index',
            'icon'  => 'menu_book',
        ],
        [
            'title' => 'Absensi',
            'route' => 'teacher.attendance.index',
            'icon'  => 'fact_check',
        ],
    ];
@endphp

<aside class="fixed left-0 top-0 h-screen w-72 bg-jk-white shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between p-space-md select-none">
    <div class="flex flex-col gap-space-lg">
        <!-- Logo Brand & Title -->
        <a wire:navigate href="{{ route('teacher.dashboard') }}" class="flex items-center gap-space-sm px-space-xs no-underline">
            <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-11 h-11 object-contain rounded-xl shadow-[0_4px_12px_rgba(3,53,154,0.18)] block">
            <div class="flex flex-col">
                <span class="font-title-md text-title-md font-bold tracking-tight text-primary leading-none">Kitajago</span>
                <span class="font-label-sm text-label-sm text-jk-navy uppercase tracking-wider font-semibold mt-1">Portal Guru</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <nav class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php
                    $isActive = $item['route'] ? request()->routeIs($item['route'].'*') : false;
                    $href = $item['route'] ? route($item['route']) : '#';
                @endphp

                @if ($isActive)
                    <a wire:navigate
                       aria-current="page"
                       class="flex items-center gap-space-sm px-space-md py-3 rounded-xl transition-all bg-primary-container text-on-primary font-label-lg shadow-[0_4px_12px_rgba(3,53,154,0.15)] no-underline"
                       href="{{ $href }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @else
                    <a wire:navigate
                       class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all no-underline"
                       href="{{ $href }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <!-- Bottom Status Guru -->
    <div class="flex flex-col gap-space-sm pt-space-md">
        <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
            <div class="flex items-center justify-between">
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Status Guru</span>
                <span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
                    <span class="w-2 h-2 rounded-full bg-jk-green animate-pulse"></span>
                    Aktif
                </span>
            </div>
            <div class="pt-space-xs flex items-center justify-between text-on-surface-variant">
                <span class="font-label-sm text-label-sm opacity-70">Portal Guru</span>
                <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4</span>
            </div>
        </div>
    </div>
</aside>

