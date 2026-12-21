<header class="print:hidden fixed inset-x-0 top-0 z-50 h-20 border-b border-surface-container-high bg-white shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="flex h-full items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <button type="button" class="rounded-lg p-2 lg:hidden" x-on:click="navOpen = !navOpen" x-bind:aria-expanded="navOpen" aria-controls="dashboard-navigation" aria-label="Menu navigasi"><span class="material-symbols-outlined">menu</span></button>
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="flex shrink-0 items-center gap-2.5 no-underline" aria-label="Kitajago Dashboard">
            <img src="{{ asset('images/logo.png') }}" alt="" class="h-11 w-11 rounded-xl object-contain">
            <span class="font-headline-md text-xl font-bold tracking-tight text-jk-blue sm:text-2xl">Kita<span class="text-jk-green">jago</span></span>
        </a>

        <div class="flex items-center gap-2 sm:gap-5">
            <x-module-switcher :user="auth()->user()" />
            <x-profile-dropdown />
        </div>
    </div>
</header>
