<!DOCTYPE html>
<html lang="id">

<head>
    <title>Verifikasi Email | JagoKita</title>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Outfit:wght@400;500;600&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "jk-lime": "#97de2e",
                        "secondary-fixed": "#aef747",
                        "surface": "#f7f9fb",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-lowest": "#ffffff",
                        "jk-white": "#ffffff",
                        "jk-blue": "#03359a",
                        "jk-navy": "#1b466d",
                        "jk-green": "#5d9a65",
                        "primary": "#00226b",
                        "primary-container": "#03359a",
                        "outline": "#747684",
                        "on-surface": "#191c1e",
                        "on-surface-variant": "#444652",
                        "error": "#ba1a1a",
                    },
                    spacing: {
                        "space-sm": "0.5rem",
                        "space-xl": "2rem",
                        "space-lg": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-md": "1rem",
                    },
                    fontFamily: {
                        "headline-md": ["Montserrat"],
                        "body-md": ["Outfit"],
                        "label-md": ["Outfit"],
                        "label-sm": ["Outfit"],
                        "label-lg": ["Outfit"],
                    },
                    fontSize: {
                        "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }],
                        "label-lg": ["16px", { "lineHeight": "24px", "fontWeight": "600" }],
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-surface font-body-md text-on-surface min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md mx-auto px-4 py-10">
        <div class="bg-jk-white rounded-2xl shadow-lg p-8 flex flex-col gap-6">
            <!-- Icon -->
            <div class="flex justify-center">
                <span class="material-symbols-outlined text-jk-blue text-[56px]"
                    style="font-variation-settings: 'FILL' 1;">mark_email_read</span>
            </div>

            <!-- Heading -->
            <div class="text-center flex flex-col gap-2">
                <h1 class="font-headline-md text-headline-md text-primary tracking-tight">
                    Verifikasi Email Kamu
                </h1>
                <p class="font-body-md text-body-md text-jk-navy/80">
                    Terima kasih telah mendaftar! Kami telah mengirimkan link verifikasi ke alamat email kamu.
                    Silakan cek inbox (atau folder spam) dan klik link tersebut untuk mengaktifkan akun.
                </p>
            </div>

            @if (session('status') === 'verification-link-sent')
                <div class="rounded-xl px-4 py-3 bg-green-50 border border-green-200 flex items-center gap-2 text-jk-green">
                    <span class="material-symbols-outlined text-[20px]"
                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span class="font-label-sm text-label-sm">Link verifikasi baru telah dikirim ke email kamu.</span>
                </div>
            @endif

            <!-- Resend Button -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button
                    class="w-full h-12 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md hover:bg-secondary-fixed transition-all active:scale-[0.99] cursor-pointer"
                    type="submit">
                    <span>Kirim Ulang Email Verifikasi</span>
                    <span class="material-symbols-outlined text-[20px]">send</span>
                </button>
            </form>

            <!-- Logout -->
            <div class="text-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="font-label-md text-label-md text-outline hover:text-jk-blue font-semibold transition-colors hover:underline">
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
