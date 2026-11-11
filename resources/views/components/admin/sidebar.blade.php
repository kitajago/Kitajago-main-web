@php
    $navItems = [
        [
            'title' => 'Dashboard',
            'route' => 'admin.dashboard',
            'icon'  => 'grid_view',
        ],
        [
            'title' => 'Kelola Course',
            'route' => 'admin.course.index',
            'icon'  => 'auto_stories',
        ],
        [
            'title' => 'Kelola Batch',
            'route' => 'admin.batch.index',
            'icon'  => 'event_available',
        ],
        [
            'title' => 'Order & Pembayaran',
            'route' => 'admin.order.index',
            'icon'  => 'receipt_long',
        ],
        [
            'title' => 'Kelola User',
            'route' => 'admin.user.index',
            'icon'  => 'group',
        ],
        [
            'title' => 'Laporan',
            'route' => 'admin.report.index',
            'icon'  => 'analytics',
        ],
        [
            'title' => 'Pengaturan',
            'route' => null,
            'url'   => '#',
            'icon'  => 'settings',
        ],
    ];
@endphp

<aside class="fixed left-0 top-0 h-screen w-72 bg-jk-white shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between p-space-md select-none">
    <div class="flex flex-col gap-space-lg">
        <!-- Logo Brand & Title -->
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-space-sm px-space-xs no-underline">
            <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-11 h-11 object-contain rounded-xl shadow-[0_4px_12px_rgba(3,53,154,0.18)] block">
            <div class="flex flex-col">
                <span class="font-title-md text-title-md font-bold tracking-tight text-primary leading-none">Kitajago</span>
                <span class="font-label-sm text-label-sm text-jk-navy uppercase tracking-wider font-semibold mt-1">Admin Panel</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <nav class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php
                    $isActive = $item['route'] ? request()->routeIs($item['route'].'*') : false;
                    $href = $item['route'] ? route($item['route']) : ($item['url'] ?? '#');
                @endphp

                @if ($isActive)
                    <a aria-current="page"
                       class="flex items-center gap-space-sm px-space-md py-3 rounded-xl transition-all bg-primary-container text-on-primary font-label-lg shadow-[0_4px_12px_rgba(3,53,154,0.15)]"
                       href="{{ $href }}"
                       wire:navigate>
                        <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @else
                    <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all"
                       href="{{ $href }}"
                       @if($item['route']) wire:navigate @endif>
                        <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <!-- Bottom Action & Badge -->
    <div class="flex flex-col gap-space-sm pt-space-md">
        <a class="w-full flex items-center justify-center gap-space-xs bg-jk-lime text-primary px-space-md py-3 rounded-xl font-label-lg text-label-lg shadow-[0_8px_20px_rgba(151,222,46,0.30)] hover:brightness-105 active:scale-[0.99] transition-all no-underline"
           href="{{ route('landing') }}"
           target="_blank">
            <span class="material-symbols-outlined text-[20px]">open_in_new</span>
            <span>Lihat Website</span>
        </a>
        <div class="flex items-center justify-between px-space-xs pt-space-xs">
            <span class="font-label-sm text-label-sm text-outline">Platform Belajar</span>
            <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4 Admin Panel</span>
        </div>
    </div>
</aside>
