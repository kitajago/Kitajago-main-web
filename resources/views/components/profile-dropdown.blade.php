@php
    $user = auth()->user();
@endphp

@if ($user)
    <div
        class="relative"
        x-data="{ open: false, confirmLogout: false }"
        x-on:keydown.escape.window="open = false; confirmLogout = false"
    >
        <!-- Profile Trigger Button -->
        <button
            type="button"
            class="flex items-center gap-3 p-1.5 pr-3 rounded-xl hover:bg-surface-container-low transition-colors cursor-pointer"
            x-on:click="open = !open"
            x-bind:aria-expanded="open"
        >
            <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center shrink-0">
                <span class="font-label-md text-label-md font-bold text-on-primary">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
            </div>
            <div class="hidden sm:flex flex-col text-left">
                <span class="font-label-md text-label-md text-jk-navy font-semibold leading-snug max-w-[160px] truncate">
                    {{ $user->name }}
                </span>
                <span class="font-label-sm text-label-sm text-outline leading-tight max-w-[160px] truncate">
                    {{ $user->roleLabel() }}
                </span>
            </div>
            <span
                class="material-symbols-outlined text-outline text-[20px] transition-transform duration-200"
                x-bind:class="open ? 'rotate-180 text-on-surface' : ''"
            >expand_more</span>
        </button>

        <!-- Dropdown Menu -->
        <div
            x-show="open"
            x-on:click.outside="open = false"
            style="display: none;"
            class="absolute right-0 top-full mt-2 w-64 bg-surface-container-lowest rounded-2xl shadow-[0_20px_40px_rgba(27,70,109,0.14)] border border-surface-container-high p-2 z-50"
        >
            <!-- User Info Header -->
            <div class="px-3 py-2.5 border-b border-surface-container-high mb-1.5">
                <p class="font-label-md text-label-md text-on-surface font-semibold truncate">
                    {{ $user->name }}
                </p>
                <p class="font-body-sm text-body-sm text-outline text-[12px] truncate">
                    {{ $user->email }}
                </p>
                <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-[11px] font-semibold">
                    {{ $user->roleLabel() }}
                </span>
            </div>

            <!-- Menu Links -->
            @if ($user->role === 'participant' && Route::has('participant.profile.index'))
                <a
                    href="{{ route('participant.profile.index') }}"
                    x-on:click="open = false"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
                >
                    <span class="material-symbols-outlined text-[18px]">account_circle</span>
                    <span>Profil Saya</span>
                </a>
            @endif

            <a
                href="{{ route('landing') }}"
                class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
            >
                <span class="material-symbols-outlined text-[18px]">home</span>
                <span>Beranda Website</span>
            </a>

            <div class="my-1.5 h-px bg-surface-container-high"></div>

            <!-- Logout Trigger -->
            <button
                type="button"
                x-on:click="open = false; confirmLogout = true"
                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors cursor-pointer"
            >
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar</span>
            </button>
        </div>

        <!-- Logout Confirmation Modal -->
        <template x-teleport="body">
            <div
                x-show="confirmLogout"
                style="display: none;"
                role="dialog"
                aria-modal="true"
                aria-labelledby="logout-modal-title"
                class="fixed inset-0 z-[100] bg-primary/30 backdrop-blur-sm flex items-center justify-center p-4"
            >
                <div
                    x-on:click.outside="confirmLogout = false"
                    class="bg-surface-container-lowest rounded-2xl shadow-[0_24px_60px_rgba(0,34,107,0.18)] border border-surface-container-high max-w-sm w-full p-6 flex flex-col gap-5"
                >
                    <div class="flex flex-col items-center text-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-error-container text-error flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]">logout</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 id="logout-modal-title" class="font-title-md text-title-md text-jk-navy font-bold">
                                Konfirmasi Keluar
                            </h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Apakah kamu yakin ingin keluar dari akun <span class="font-semibold text-on-surface">{{ $user->name }}</span>?
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            x-on:click="confirmLogout = false"
                            class="flex-1 h-11 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold transition-colors cursor-pointer"
                        >
                            Tidak
                        </button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button
                                type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-error hover:bg-error/90 text-on-error font-label-md text-label-md font-semibold transition-colors cursor-pointer"
                            >
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endif

