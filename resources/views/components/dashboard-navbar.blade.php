<header class="fixed inset-x-0 top-0 z-50 h-20 border-b border-surface-container-high bg-white shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="flex h-full items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="flex shrink-0 items-center gap-2.5 no-underline" aria-label="Kitajago Dashboard">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 rounded-xl object-contain">
            <span class="font-headline-md text-xl font-bold tracking-tight text-jk-blue sm:text-2xl">Kita<span class="text-jk-green">jago</span></span>
        </a>

        <div class="flex items-center gap-2 sm:gap-5">
            <div class="flex items-center gap-2 text-sm text-on-surface-variant sm:text-base">
                <span class="h-3 w-3 rounded-full bg-green-500" aria-hidden="true"></span>
                <span class="hidden sm:inline">Online</span>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-amber-400 px-2.5 py-1 text-xs font-bold text-amber-900 shadow-sm sm:px-3 sm:text-sm">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">hotel_class</span>
                PREMIUM
            </span>
            <x-profile-dropdown />
        </div>
    </div>
</header>
