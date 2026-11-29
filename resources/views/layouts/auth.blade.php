<!DOCTYPE html>

<html lang="id">

<head>
    <title>{{ $title ?? 'Kitajago Education' }}</title>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="web_standard" name="shell-type" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&amp;family=Outfit:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script
        id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "surface-container-low": "#f2f4f6", "on-surface-variant": "#444652", "on-secondary-container": "#456e00", "inverse-surface": "#2d3133", "tertiary": "#002b4b", "on-tertiary-fixed-variant": "#1f4970", "jk-green": "#5d9a65", "tertiary-fixed": "#d1e4ff", "on-secondary-fixed": "#112000", "on-primary-fixed-variant": "#153ea2", "error-container": "#ffdad6", "on-secondary-fixed-variant": "#314f00", "surface-bright": "#f7f9fb", "secondary-fixed-dim": "#94da2a", "surface-variant": "#e0e3e5", "jk-lime-20": "rgba(151, 222, 46, 0.20)", "surface-container-high": "#e6e8ea", "tertiary-fixed-dim": "#a3caf8", "on-tertiary": "#ffffff", "primary-fixed-dim": "#b5c4ff", "on-error-container": "#93000a", "surface-container-highest": "#e0e3e5", "secondary-container": "#acf545", "on-primary-fixed": "#00164e", "jk-line": "rgba(27, 70, 109, 0.14)", "surface-container": "#eceef0", "on-background": "#191c1e", "background": "#f7f9fb", "jk-lime": "#97de2e", "secondary": "#426900", "jk-blue-08": "rgba(3, 53, 154, 0.08)", "surface": "#f7f9fb", "surface-tint": "#3557bb", "inverse-on-surface": "#eff1f3", "surface-dim": "#d8dadc", "tertiary-container": "#144168", "inverse-primary": "#b5c4ff", "jk-blue": "#03359a", "outline-variant": "#c4c5d5", "jk-bg": "#f9fbfd", "surface-container-lowest": "#ffffff", "primary": "#00226b", "on-primary": "#ffffff", "jk-white": "#ffffff", "on-secondary": "#ffffff", "primary-container": "#03359a", "error": "#ba1a1a", "secondary-fixed": "#aef747", "on-primary-container": "#8ca6ff", "on-surface": "#191c1e", "on-error": "#ffffff", "primary-fixed": "#dce1ff", "outline": "#747684", "jk-navy": "#1b466d", "on-tertiary-fixed": "#001d35", "on-tertiary-container": "#87adda" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "margin": "1rem", "space-sm": "0.5rem", "margin-desktop": "2rem", "space-lg": "1.5rem", "space-xl": "2rem", "space-xs": "0.25rem", "gutter": "1.5rem", "space-md": "1rem" }, "fontFamily": { "headline-md": ["Montserrat"], "body-lg": ["Outfit"], "display-lg": ["Montserrat"], "headline-lg": ["Montserrat"], "label-lg": ["Outfit"], "display-lg-mobile": ["Montserrat"], "body-sm": ["Outfit"], "label-md": ["Outfit"], "label-sm": ["Outfit"], "body-md": ["Outfit"], "headline-lg-mobile": ["Montserrat"], "headline-sm": ["Montserrat"], "title-md": ["Montserrat"] }, "fontSize": { "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }], "display-lg": ["48px", { "lineHeight": "56px", "fontWeight": "800" }], "headline-lg": ["36px", { "lineHeight": "44px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], "display-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "800" }], "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }], "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }], "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-sm": ["22px", { "lineHeight": "30px", "fontWeight": "700" }], "title-md": ["18px", { "lineHeight": "26px", "fontWeight": "700" }] } } } };</script>
    @livewireStyles
</head>

<body class="bg-surface font-body-md text-body-md text-on-surface min-h-screen flex flex-col">
    <header
        class="fixed top-0 left-0 right-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
        <div class="h-16 max-w-[1160px] mx-auto px-margin md:px-margin-desktop flex items-center justify-between">
            <!-- LOGO KITAJAGO -->
            <a aria-label="Kitajago Beranda" class="flex items-center gap-3 font-extrabold text-[22px] text-primary no-underline" href="{{ route('landing') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-[42px] h-[42px] object-contain rounded-[10px] block">
                <div class="tracking-[-0.5px]">Kita<span class="text-jk-green">jago</span></div>
            </a>
            <div class="flex items-center gap-gutter">
                <nav data-active-classes="bg-jk-blue-08 text-primary font-label-md"><a
                        class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors flex items-center gap-space-xs py-space-xs px-space-sm rounded-lg"
                        data-path="landing-page" href="{{ route('landing') }}">Kembali ke Beranda</a></nav>
            </div>
        </div>
    </header>
    <main class="w-full pt-16 flex-1 flex flex-col items-center justify-center bg-surface">
        <div class="flex flex-col w-full">
            <div
                class="w-full max-w-[1160px] mx-auto px-margin md:px-margin-desktop py-4 sm:py-6 lg:py-10 flex items-center justify-center">
                <div
                    class="w-full grid grid-cols-1 lg:grid-cols-12 rounded-2xl lg:rounded-[28px] overflow-hidden shadow-[0_20px_50px_rgba(3,53,154,0.08)] bg-surface-container-lowest">
                    <!-- Kolom Kiri: Panel Visual Tematik (5 Kolom di LG) -->
                    <div
                        class="lg:col-span-5 relative bg-gradient-to-br from-jk-blue via-primary-container to-jk-navy p-5 sm:p-8 lg:p-12 flex flex-col justify-between overflow-hidden text-on-primary min-h-0 lg:min-h-[680px]">
                        <!-- Pola Grid Halus Khas Kitajago -->
                        <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
                            style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 20px 20px;">
                        </div>
                        <!-- Ornamen Geometris Diagonal Logo K Kitajago -->
                        <div
                            class="absolute -top-12 -right-12 w-48 h-48 rounded-full bg-jk-lime-20 blur-2xl pointer-events-none">
                        </div>
                        <div
                            class="absolute -bottom-16 -left-16 w-56 h-56 rounded-full bg-jk-blue-08 blur-3xl pointer-events-none">
                        </div>
                        <div class="absolute top-8 right-8 opacity-15 pointer-events-none select-none">
                            <svg class="text-jk-lime" fill="none" height="140" viewbox="0 0 100 100" width="140">
                                <path d="M25 15V85M25 50L75 15M38 41L80 85" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="14"></path>
                            </svg>
                        </div>
                        <!-- Bagian Atas Panel Visual -->
                        <div class="relative z-10 flex flex-col gap-space-md">
                            <div
                                class="inline-flex items-center gap-space-xs self-start px-space-sm py-1 rounded-full bg-jk-lime-20 text-jk-lime font-label-sm text-label-sm shadow-sm backdrop-blur-md">
                                <span class="w-2 h-2 rounded-full bg-jk-lime animate-pulse"></span>
                                Portal Belajar Terpadu
                            </div>
                            <div class="flex flex-col gap-space-xs">
                                <h1
                                    class="font-headline-lg text-2xl sm:text-3xl lg:text-headline-lg tracking-tight leading-tight text-jk-white">
                                    Selamat Datang Kembali di <span class="text-jk-lime">Kitajago</span>
                                </h1>
                                <p class="font-body-md text-body-md text-jk-white/85 leading-relaxed max-w-sm">
                                    Lanjutkan petualangan belajarmu bersama tutor berpengalaman dan kurikulum sains
                                    &amp; teknologi terstruktur.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-7 bg-jk-white p-5 sm:p-8 lg:p-12 flex flex-col justify-center">
                        <div class="w-full max-w-[500px] mx-auto">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="w-full bg-surface-container-low">
        <div
            class="max-w-[1160px] mx-auto px-margin md:px-margin-desktop py-space-xl flex flex-col md:flex-row items-center justify-between gap-space-md">
            <p class="font-body-sm text-body-sm text-on-surface-variant text-center md:text-left">© {{ date('Y') }}
                Kitajago
                Education Platform. Seluruh hak cipta dilindungi undang-undang.</p>
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-gutter"><a
                    class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Pusat Bantuan</a><a
                    class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Kebijakan Privasi</a><a
                    class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Syarat &amp; Ketentuan</a>
            </div>
        </div>
    </footer>
    <x-sweet-alert />
    @livewireScripts
</body>

</html>