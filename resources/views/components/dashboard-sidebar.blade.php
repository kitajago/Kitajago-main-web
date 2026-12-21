@props(['dashboardRoute', 'groups', 'navigate' => false])

<aside id="dashboard-navigation"
       x-bind:class="{ 'invisible -translate-x-full': !navOpen }"
       class="invisible fixed left-0 top-20 z-50 flex h-[calc(100vh-5rem)] w-72 -translate-x-full flex-col gap-space-md overflow-y-auto bg-jk-white p-space-md shadow-[0_1px_8px_rgba(0,0,0,0.04)] transition-transform lg:visible lg:!translate-x-0 print:hidden">
    <nav aria-label="Navigasi dashboard" class="flex flex-col gap-1">
        <a href="{{ route($dashboardRoute) }}"
           @if ($navigate) wire:navigate @endif
           @if (request()->routeIs($dashboardRoute)) aria-current="page" @endif
           @class([
               'flex items-center gap-space-sm rounded-xl px-space-md py-2.5 font-label-lg transition-colors',
               'bg-primary-container text-on-primary' => request()->routeIs($dashboardRoute),
               'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' => ! request()->routeIs($dashboardRoute),
           ])>
            <span aria-hidden="true" class="material-symbols-outlined text-[20px]">grid_view</span>
            <span>Dashboard</span>
        </a>

        @foreach ($groups as $group)
            @php
                $items = collect($group['items'])->map(fn (array $item) => [
                    ...$item,
                    'current' => request()->routeIs(...($item['matches'] ?? [$item['route']])),
                ]);
                $isCurrent = $items->contains('current', true);
                $badgeTotal = $items->sum('badge');
            @endphp

            <details name="dashboard-sidebar-group" class="group" @if ($isCurrent) open @endif>
                <summary @class([
                    'flex cursor-pointer list-none items-center gap-space-sm rounded-xl px-space-md py-2.5 font-label-lg transition-colors [&::-webkit-details-marker]:hidden',
                    'bg-jk-blue-08 text-jk-blue' => $isCurrent,
                    'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' => ! $isCurrent,
                ])>
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px]">{{ $group['icon'] }}</span>
                    <span class="flex-1">{{ $group['title'] }}</span>
                    @if ($badgeTotal > 0)
                        <span class="rounded-full bg-jk-lime-20 px-2 py-0.5 text-xs font-bold text-jk-navy group-open:hidden">
                            <span class="sr-only">Menunggu review </span>{{ $badgeTotal }}
                        </span>
                    @endif
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px] transition-transform group-open:rotate-180">expand_more</span>
                </summary>

                <ul class="my-1 ml-6 space-y-0.5 border-l border-jk-line pl-2">
                    @foreach ($items as $item)
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @if ($navigate) wire:navigate @endif
                               @if ($item['current']) aria-current="page" @endif
                               @class([
                                   'flex items-center gap-space-sm rounded-lg px-2.5 py-2 font-label-md text-label-md transition-colors',
                                   'bg-primary-container text-on-primary' => $item['current'],
                                   'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' => ! $item['current'],
                               ])>
                                <span aria-hidden="true" class="material-symbols-outlined text-[18px]">{{ $item['icon'] }}</span>
                                <span class="flex-1">{{ $item['title'] }}</span>
                                @if (! empty($item['badge']))
                                    <span class="rounded-full bg-jk-lime px-2 py-0.5 text-xs font-bold text-primary">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        @endforeach
    </nav>

    <div class="mt-auto">
        {{ $footer }}
    </div>
</aside>
