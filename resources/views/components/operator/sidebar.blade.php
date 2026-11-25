@php
    $navItems = [
        [
            'title'  => 'Dashboard',
            'route'  => 'operator.dashboard',
            'active' => 'operator.dashboard',
            'icon'   => 'grid_view',
        ],
        [
            'title'  => 'Kelola Kelas',
            'route'  => 'operator.class.index',
            'active' => ['operator.class.*', 'operator.course.*'],
            'icon'   => 'school',
        ],
        [
            'title'  => 'Batch Ditugaskan',
            'route'  => 'operator.batch.index',
            'active' => 'operator.batch.*',
            'icon'   => 'layers',
        ],
        [
            'title'  => 'Order & Pembayaran',
            'route'  => 'operator.order.index',
            'active' => 'operator.order.*',
            'icon'   => 'receipt_long',
        ],
        [
            'title'  => 'Sesi & Jadwal',
            'route'  => 'operator.session.index',
            'active' => 'operator.session.*',
            'icon'   => 'calendar_month',
        ],
        [
            'title'  => 'Review Materi',
            'route'  => 'operator.material.index',
            'active' => 'operator.material.*',
            'icon'   => 'fact_check',
            'badge'  => ($pendingCount = \App\Models\CourseMaterial::where('status', 'pending')->count()) > 0 ? (string) $pendingCount : null,
        ],
        [
            'title'  => 'Kehadiran',
            'route'  => 'operator.attendance.index',
            'active' => 'operator.attendance.*',
            'icon'   => 'checklist',
        ],
    ];
@endphp

<aside class="fixed left-0 top-0 h-screen w-72 bg-jk-white shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between p-space-md select-none">
    <div class="flex flex-col gap-space-lg">
        <!-- Logo Brand & Title -->
        <a wire:navigate href="{{ route('operator.dashboard') }}" class="flex items-center gap-space-sm px-space-xs no-underline">
            <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-11 h-11 object-contain rounded-xl shadow-[0_4px_12px_rgba(3,53,154,0.18)] block">
            <div class="flex flex-col">
                <span class="font-title-md text-title-md font-bold tracking-tight text-primary leading-none">Kitajago</span>
                <span class="font-label-sm text-label-sm text-jk-navy uppercase tracking-wider font-semibold mt-1">Portal Operator</span>
            </div>
        </a>

        <!-- Navigation Menu -->
        <nav class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php
                    $patterns = (array) ($item['active'] ?? $item['route'].'*');
                    $isActive = $item['route'] ? request()->routeIs(...$patterns) : false;
                    $href = $item['route'] ? route($item['route']) : '#';
                @endphp

                @if ($isActive)
                    <a wire:navigate
                       aria-current="page"
                       class="flex items-center justify-between px-space-md py-3 rounded-xl transition-all bg-primary-container text-on-primary font-label-lg shadow-[0_4px_12px_rgba(3,53,154,0.15)]"
                       href="{{ $href }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                            <span>{{ $item['title'] }}</span>
                        </div>
                        @if (!empty($item['badge']))
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-bold bg-jk-lime text-primary">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @else
                    <a wire:navigate
                       class="flex items-center justify-between px-space-md py-3 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-all"
                       href="{{ $href }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                            <span>{{ $item['title'] }}</span>
                        </div>
                        @if (!empty($item['badge']))
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-label-sm font-bold bg-jk-lime-20 text-jk-navy">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <!-- Bottom Status Operator -->
    <div class="flex flex-col gap-space-sm pt-space-md">
        <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-jk-green animate-pulse"></span>
                    <span class="font-label-sm text-jk-navy font-semibold">Online / Bertugas</span>
                </div>
                <span class="font-label-sm text-on-surface-variant text-[11px]">Ops Node</span>
            </div>
            <div class="pt-space-xs flex items-center justify-between text-on-surface-variant">
                <span class="font-label-sm text-label-sm opacity-70">Portal Operator</span>
                <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4</span>
            </div>
        </div>
    </div>
</aside>

