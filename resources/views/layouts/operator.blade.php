<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_dashboard" name="shell-type"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&amp;family=Outfit:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <style>
        @layer base {
            html, body { margin:0; padding:0; }
            body { overscroll-behavior:none; }
            main > :first-child { margin-top:0 !important; }
            main > :last-child { margin-bottom:0 !important; }
        }
        ::-webkit-scrollbar { display:none; }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-background": "#191c1e",
                        "jk-lime": "#97de2e",
                        "surface-variant": "#e0e3e5",
                        "surface-container-high": "#e6e8ea",
                        "surface": "#f7f9fb",
                        "inverse-on-surface": "#eff1f3",
                        "on-tertiary-fixed-variant": "#1f4970",
                        "secondary-container": "#acf545",
                        "secondary-fixed-dim": "#94da2a",
                        "surface-tint": "#3557bb",
                        "background": "#f7f9fb",
                        "outline-variant": "#c4c5d5",
                        "jk-lime-20": "rgba(151, 222, 46, 0.20)",
                        "surface-container-highest": "#e0e3e5",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d8dadc",
                        "on-tertiary-container": "#87adda",
                        "jk-white": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "on-primary-container": "#8ca6ff",
                        "outline": "#747684",
                        "tertiary": "#002b4b",
                        "surface-bright": "#f7f9fb",
                        "primary-container": "#03359a",
                        "tertiary-fixed-dim": "#a3caf8",
                        "on-primary-fixed": "#00164e",
                        "primary": "#00226b",
                        "jk-navy": "#1b466d",
                        "on-error": "#ffffff",
                        "jk-blue": "#03359a",
                        "jk-green": "#5d9a65",
                        "tertiary-fixed": "#d1e4ff",
                        "inverse-surface": "#2d3133",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#456e00",
                        "jk-bg": "#f9fbfd",
                        "on-surface": "#191c1e",
                        "jk-blue-08": "rgba(3, 53, 154, 0.08)",
                        "secondary": "#426900",
                        "primary-fixed": "#dce1ff",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#b5c4ff",
                        "on-error-container": "#93000a",
                        "on-primary": "#ffffff",
                        "secondary-fixed": "#aef747",
                        "on-primary-fixed-variant": "#153ea2",
                        "surface-container": "#eceef0",
                        "on-surface-variant": "#444652",
                        "on-secondary-fixed": "#112000",
                        "on-secondary-fixed-variant": "#314f00",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#001d35",
                        "tertiary-container": "#144168",
                        "error": "#ba1a1a",
                        "inverse-primary": "#b5c4ff",
                        "jk-line": "rgba(27, 70, 109, 0.14)"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "space-sm": "0.5rem",
                        "space-xl": "2rem",
                        "space-lg": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-md": "1rem",
                        "margin": "1rem",
                        "margin-desktop": "2rem",
                        "gutter": "1.5rem"
                    },
                    fontFamily: {
                        "headline-lg-mobile": ["Montserrat"],
                        "body-sm": ["Outfit"],
                        "body-lg": ["Outfit"],
                        "display-lg": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "display-lg-mobile": ["Montserrat"],
                        "label-md": ["Outfit"],
                        "label-sm": ["Outfit"],
                        "headline-sm": ["Montserrat"],
                        "title-md": ["Montserrat"],
                        "body-md": ["Outfit"],
                        "label-lg": ["Outfit"]
                    },
                    fontSize: {
                        "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
                        "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "fontWeight": "800" }],
                        "headline-lg": ["36px", { "lineHeight": "44px", "fontWeight": "700" }],
                        "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
                        "display-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "800" }],
                        "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "headline-sm": ["22px", { "lineHeight": "30px", "fontWeight": "700" }],
                        "title-md": ["18px", { "lineHeight": "26px", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-lg": ["16px", { "lineHeight": "24px", "fontWeight": "600" }]
                    }
                }
            }
        };
    </script>
    <title>{{ $title ?? "Kitajago — Portal Operator" }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"/>
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}"/>
    @livewireStyles
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
    <x-operator.sidebar />
    <div class="pl-72 min-h-screen bg-jk-bg flex flex-col">
        <!-- Header -->
        <header class="fixed top-0 left-72 right-0 h-20 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-8">
            <div class="flex items-center gap-space-sm text-on-surface-variant font-label-md text-label-md">
                <a href="{{ route('operator.dashboard') }}" wire:navigate class="hover:text-jk-blue cursor-pointer transition-colors">Portal Operator</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-semibold">{{ $headerTitle ?? 'Dashboard Operator' }}</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[18px]">search</span>
                    <input class="w-64 lg:w-80 h-11 pl-10 pr-12 rounded-xl bg-surface-container-lowest font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all" placeholder="Cari sesi, batch, materi..." type="text"/>
                    <div class="absolute right-2.5 px-1.5 py-0.5 rounded bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] select-none">⌘K</div>
                </div>
                <button class="relative w-11 h-11 rounded-xl bg-surface-container-lowest flex items-center justify-center hover:bg-surface-container transition-colors" aria-label="Notifikasi">
                    <span class="material-symbols-outlined text-on-surface-variant text-[20px]">notifications</span>
                    <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-error ring-2 ring-surface-container-lowest"></span>
                </button>
                <div class="relative group">
                    <button class="flex items-center gap-3 p-1.5 pr-3 rounded-xl bg-surface-container-lowest hover:bg-surface-container transition-colors" type="button">
                        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                        </div>
                        <div class="hidden md:flex flex-col text-left">
                            <span class="font-label-md text-on-surface font-semibold leading-tight">Sari Handayani</span>
                            <span class="font-label-sm text-on-surface-variant text-[11px] leading-tight">Operator Operasional</span>
                        </div>
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">expand_more</span>
                    </button>
                    <div class="absolute right-0 top-full mt-2 w-56 p-2 rounded-xl bg-surface-container-lowest shadow-[0_12px_32px_rgba(3,53,154,0.08)] hidden group-hover:block z-50">
                        <div class="px-3 py-2 border-b border-surface-container-high mb-1">
                            <p class="font-label-md text-on-surface font-semibold">Sari Handayani</p>
                            <p class="font-body-sm text-on-surface-variant text-[12px]">sari.h@kitajago.id</p>
                        </div>
                        <a class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" href="#"><span class="material-symbols-outlined text-[18px]">account_circle</span>Profil</a>
                        <a class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" href="#"><span class="material-symbols-outlined text-[18px]">settings</span>Pengaturan</a>
                        <div class="h-px bg-surface-container-high my-1"></div>
                        <a class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" href="#"><span class="material-symbols-outlined text-[18px]">logout</span>Keluar / Logout</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="w-full pt-20 bg-surface min-h-screen px-space-xl py-space-xl flex-1">
            {{ $slot }}
        </main>
    </div>
    @livewireScripts
</body>
</html>

