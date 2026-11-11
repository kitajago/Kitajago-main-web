<div class="flex flex-col w-full">
<div class="w-full max-w-[1160px] mx-auto flex flex-col gap-space-lg pb-space-xl">
<!-- 1. Conditional Alert Banner (Payment Pending) -->
<section class="w-full bg-surface-container-lowest rounded-2xl p-space-md shadow-sm relative overflow-hidden transition-all duration-300" id="alert-payment-banner">
<div class="absolute left-0 top-0 bottom-0 w-2 bg-jk-lime"></div>
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md pl-space-xs">
<div class="flex items-start gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-xl bg-jk-lime-20 flex items-center justify-center text-jk-navy shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full">Menunggu Pembayaran</span>
<span class="font-label-sm text-label-sm text-outline">• Order #KJ-2025-0892</span>
</div>
<p class="font-label-lg text-label-lg text-primary font-semibold truncate mt-0.5">
              Program Logika Algoritma &amp; Python Kidz (Batch 4)
            </p>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm mt-0.5">
<span class="material-symbols-outlined text-[16px] text-jk-navy">schedule</span>
<span>Sisa waktu pembayaran:</span>
<span class="font-semibold text-jk-navy font-label-sm text-label-sm">04 jam 28 menit</span>
<span class="text-outline">via BCA Virtual Account</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-sm w-full md:w-auto justify-end pt-space-xs md:pt-0 shrink-0">
<a class="px-space-md py-2.5 rounded-xl font-label-md text-label-md text-jk-navy hover:bg-surface-container transition-colors" href="#">
            Lihat Invoice
          </a>
<a class="flex items-center justify-center gap-space-xs bg-jk-lime text-primary px-space-md py-2.5 rounded-xl font-label-lg text-label-lg shadow-sm hover:brightness-105 active:scale-[0.99] transition-all" href="#">
<span>Lanjut Bayar</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<button aria-label="Tutup notifikasi" class="w-8 h-8 rounded-lg flex items-center justify-center text-outline hover:text-on-surface hover:bg-surface-container transition-colors" onclick="document.getElementById('alert-payment-banner').style.display='none'">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
</section>
<!-- 2. Greeting Header -->
<header class="flex flex-col md:flex-row md:items-end justify-between gap-space-md pt-space-xs">
<div class="flex flex-col gap-1">
<div class="inline-flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1">
<span class="material-symbols-outlined text-[16px] text-jk-navy">calendar_today</span>
<span>Selasa, 25 Februari 2025</span>
<span class="text-outline">•</span>
<span class="text-jk-navy font-medium">Zona Waktu WIB (Jakarta)</span>
<span class="inline-flex items-center gap-1 bg-jk-blue-08 text-jk-blue px-2 py-0.5 rounded-full font-label-sm text-label-sm">
<span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span>
            Presensi Aktif
          </span>
</div>
<h1 class="font-headline-lg text-headline-lg font-bold text-jk-blue tracking-tight">
          Halo, Rina 👋
        </h1>
<p class="font-body-md text-body-md text-jk-navy max-w-2xl">
          Semangat belajar hari ini! Ada 1 sesi live webinar Zoom yang dijadwalkan sore nanti.
        </p>
</div>
<!-- Quick Action Pill Badge -->
<div class="flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-2.5 rounded-2xl shadow-sm self-start md:self-auto">
<div class="w-2.5 h-2.5 rounded-full bg-jk-lime animate-pulse"></div>
<span class="font-label-md text-label-md text-jk-navy font-semibold">1 Sesi Menanti Hari Ini</span>
</div>
</header>
<!-- 3. Highlight Card "Sesi Berikutnya" (Hero Card) -->
<section class="w-full relative bg-surface-container-lowest rounded-[20px] shadow-sm overflow-hidden p-space-lg lg:p-8">
<!-- Decorative Backdrop Subtle Tone -->
<div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-jk-blue-08 filter blur-3xl pointer-events-none"></div>
<div class="absolute right-0 bottom-0 w-32 h-32 bg-jk-lime-20 rounded-tl-full pointer-events-none"></div>
<div class="relative z-10 flex flex-col lg:flex-row items-stretch justify-between gap-space-lg">
<div class="flex flex-col justify-between flex-1 min-w-0">
<div class="flex flex-col gap-space-sm">
<!-- Badges -->
<div class="flex flex-wrap items-center gap-space-xs">
<span class="bg-jk-lime text-primary font-label-sm text-label-sm font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                Sesi Hari Ini
              </span>
<span class="bg-surface-container-low text-jk-navy font-label-sm text-label-sm px-3 py-1 rounded-full flex items-center gap-1 font-medium">
<span class="material-symbols-outlined text-[15px] text-jk-navy">alarm</span>
                Mulai dalam 2 jam 15 menit
              </span>
<span class="bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm px-3 py-1 rounded-full font-medium">
                Live Interactive Zoom
              </span>
</div>
<!-- Subject & Topic -->
<div class="flex flex-col gap-1 mt-1">
<span class="font-label-md text-label-md font-semibold text-jk-navy tracking-tight">
                Matematika &amp; Numerasi Fondasi — Batch 3 Reguler Sore
              </span>
<h2 class="font-headline-md text-headline-md text-jk-blue font-bold tracking-tight leading-snug">
                Sesi 9: Trik Cepat Operasi Pecahan &amp; Penerapan Logika Soal Cerita
              </h2>
</div>
<!-- Schedule & Details -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-2">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm bg-surface-container-low px-space-md py-2.5 rounded-xl">
<span class="material-symbols-outlined text-jk-blue text-[20px]">schedule</span>
<span class="font-medium text-on-surface">16.00 – 17.30 WIB (90 Menit)</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm bg-surface-container-low px-space-md py-2.5 rounded-xl">
<span class="material-symbols-outlined text-jk-blue text-[20px]">assignment</span>
<span>60m Teori + 30m Evaluasi Kuis Live</span>
</div>
</div>
<!-- Teacher Info -->
<div class="flex items-center gap-space-sm pt-2">
<div class="relative w-11 h-11 rounded-full bg-primary-container flex items-center justify-center text-on-primary font-title-md text-title-md font-bold overflow-hidden shadow-sm">
<img class="w-full h-full object-cover" data-alt="Portrait photo of an Indonesian senior male academic instructor wearing modern casual spectacles and a friendly smile, clean classroom office background in deep blue and natural lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA75N8capSOMvVE7reeaaUzWBG_pp4Rq2i8cPebDCzuQnzz3ndTa7pjJ0nQlia_y1df6WXHi5Mt4m5ukN8HzaJW7ritPSdRYhHkGm9fJq00L257xDpWbDRSRLZEbVbyl5Eg-fMa8XawVJFpwJqSF0aRLzlUZOGM2u8DzB2QjunayrRuImmnYo_jXdVRsg7GHVFNA-8_bOAGtJ9HXB7lRJ_cEdM6Ls4jXH6F8AM9VSo"/>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md font-semibold text-on-surface">Dr. Hendra W., M.Sc</span>
<span class="material-symbols-outlined text-jk-blue text-[16px]" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
<span class="font-label-sm text-label-sm text-outline">Lead Tutor Numerasi &amp; Logika Kitajago</span>
</div>
</div>
</div>
<!-- Bottom auxiliary link -->
<div class="pt-space-md">
<a class="inline-flex items-center gap-1 text-jk-blue hover:text-primary font-label-md text-label-md font-semibold group" href="#">
<span class="material-symbols-outlined text-[18px] group-hover:-translate-y-0.5 transition-transform">description</span>
<span>Akses Materi PDF &amp; Rekaman Sesi Sebelumnya</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">chevron_right</span>
</a>
</div>
</div>
<!-- Zoom Action Box (Right Column) -->
<div class="lg:w-80 flex flex-col justify-center bg-surface-container-low p-space-lg rounded-2xl self-stretch gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-jk-green"></span>
<span class="font-label-sm text-label-sm font-semibold text-jk-navy uppercase tracking-wider">Ruang Kelas Zoom</span>
</div>
<span class="font-label-sm text-label-sm text-outline">ID: 849-210-994</span>
</div>
<div class="flex flex-col gap-2">
<!-- Disabled/Waiting Zoom Button -->
<button class="w-full h-12 rounded-xl bg-surface-container-highest text-outline flex items-center justify-center gap-space-xs font-label-lg text-label-lg cursor-not-allowed select-none transition-all" disabled="">
<span class="material-symbols-outlined text-[20px]">videocam</span>
<span>Gabung Zoom</span>
</button>
<p class="font-label-sm text-label-sm text-outline text-center leading-tight px-1">
              Link Zoom aktif otomatis <span class="font-semibold text-jk-navy">15 menit</span> sebelum kelas dimulai (pukul 15.45 WIB).
            </p>
</div>
<a class="w-full h-11 rounded-xl bg-surface-container-lowest hover:bg-surface-container text-jk-blue font-label-md text-label-md font-semibold flex items-center justify-center gap-space-xs shadow-sm transition-all" href="#">
<span class="material-symbols-outlined text-[18px]">info</span>
<span>Lihat Detail Kelas</span>
</a>
<div class="pt-1 text-center">
<span class="font-label-sm text-label-sm text-on-surface-variant">Kendala teknis? <a class="text-jk-blue font-semibold hover:underline" href="#">Hubungi CS Edu</a></span>
</div>
</div>
</div>
</section>
<!-- 4. Stat Cards Row (3 Cards) -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Card 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Kelas Aktif</span>
<span class="font-display-lg text-display-lg font-bold text-jk-blue leading-none mt-2">2</span>
</div>
<div class="w-12 h-12 rounded-2xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">school</span>
</div>
</div>
<div class="pt-space-md flex flex-col gap-1">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Program Sedang Diikuti</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Matematika &amp; Numerasi, Robotik Dasar</span>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Kehadiran Rata-rata</span>
<div class="flex items-baseline gap-2 mt-2">
<span class="font-display-lg text-display-lg font-bold text-jk-blue leading-none">94.5%</span>
<span class="bg-jk-lime-20 text-jk-navy px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold">Sangat Rajin 🏆</span>
</div>
</div>
<div class="w-12 h-12 rounded-2xl bg-jk-lime-20 text-jk-navy flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">verified_user</span>
</div>
</div>
<div class="pt-space-md flex flex-col gap-1">
<span class="font-label-md text-label-md font-semibold text-jk-navy">Konsistensi Pembelajaran</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">8 dari 8 sesi hadir tepat waktu</span>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-sm flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition-all">
<div class="flex items-start justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">Kelas Selesai</span>
<span class="font-display-lg text-display-lg font-bold text-jk-blue leading-none mt-2">1</span>
</div>
<div class="w-12 h-12 rounded-2xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">workspace_premium</span>
</div>
</div>
<div class="pt-space-md flex flex-col gap-1">
<span class="font-label-md text-label-md font-semibold text-jk-navy">1 Sertifikat Terverifikasi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Batch 1 — Kilat Logika Matematika</span>
</div>
</div>
</section>
<!-- 5. Section "Kelas Saya" -->
<section class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-sm text-headline-sm font-bold text-jk-blue">
            Kelas Saya yang Sedang Berjalan
          </h2>
<span class="bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold px-2 py-0.5 rounded-full">3 Program</span>
</div>
<a class="font-label-md text-label-md font-semibold text-jk-blue hover:text-primary flex items-center gap-1 group" href="#">
<span>Lihat Semua (3)</span>
<span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
<!-- Class Card 1: Matematika -->
<article class="bg-surface-container-lowest rounded-[20px] shadow-sm p-space-md flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition-all group">
<div class="flex flex-col gap-space-md">
<!-- Visual Header Thumbnail -->
<div class="w-full h-36 rounded-2xl bg-primary-container relative overflow-hidden flex items-center justify-between p-space-md">
<img class="absolute inset-0 w-full h-full object-cover opacity-30 mix-blend-overlay" data-alt="Engaging educational 3D render illustration showing colorful floating geometric shapes, mathematics symbols, fraction pies, ruler and chalkboard in vibrant blue and soft lime theme" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC9IUz8-6wbaG8zl5xbGIbBy2FoEQaBUvgnc-AFHacYKP5ljl9xch3NtIdgt7nYi92KCt7qRVHbJWsRtGXNzsDzpY5DIFtr64TnnKTMtoM-fMwzbf1nQeezQGPUWOTiosN_fOwuNiKutd1kPVEyghP3g3gMgtA2Px2ZFR1f8HPw7qlaJknA4wHml4kG1fRq6ciNDanCD_qyxjMIWK0krJTf7z4GcsMFN5iQf1VdzN8"/>
<div class="relative z-10 flex flex-col justify-between h-full">
<span class="bg-jk-lime text-primary px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold self-start shadow-sm">
                  Berjalan
                </span>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container-lowest/20 backdrop-blur-sm flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[20px]">calculate</span>
</div>
<span class="text-on-primary font-label-sm text-label-sm font-semibold uppercase tracking-wider">Numerasi Dasar</span>
</div>
</div>
</div>
<!-- Body Details -->
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-outline font-medium">Batch 3 - Reguler Sore</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-jk-blue transition-colors line-clamp-2">
                Matematika &amp; Numerasi Fondasi SD-SMP
              </h3>
</div>
<!-- Metadata List -->
<div class="flex flex-col gap-1.5 text-body-sm font-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">date_range</span>
<span class="truncate">10 Mar – 10 Jul 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">schedule</span>
<span class="truncate">Selasa &amp; Kamis • 16.00 WIB</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">person</span>
<span class="truncate font-medium text-jk-navy">Dr. Hendra W., M.Sc</span>
</div>
</div>
<!-- Progress Bar -->
<div class="flex flex-col gap-1.5 pt-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">8 dari 16 Sesi Terlaksana</span>
<span class="font-semibold text-jk-blue">50%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-low overflow-hidden">
<div class="h-full bg-jk-lime rounded-full" style="width: 50%;"></div>
</div>
</div>
</div>
<div class="pt-space-md">
<a class="w-full h-11 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold flex items-center justify-center gap-space-xs hover:bg-primary-container active:scale-[0.99] transition-all" href="#">
<span>Masuk Kelas</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</article>
<!-- Class Card 2: Robotik -->
<article class="bg-surface-container-lowest rounded-[20px] shadow-sm p-space-md flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition-all group">
<div class="flex flex-col gap-space-md">
<!-- Visual Header Thumbnail -->
<div class="w-full h-36 rounded-2xl bg-tertiary-container relative overflow-hidden flex items-center justify-between p-space-md">
<img class="absolute inset-0 w-full h-full object-cover opacity-35 mix-blend-overlay" data-alt="Fun playful robotics education illustration showing a cute friendly blue robot mechanism with gears, LED sensors, microchips and robotic arms for STEM children learners" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7K7Zr8LozVLQ0qtHm2mRfnzQpjCqCi_qKNHiwKN9OHZzqqSplF_3qsOWw0N91yvMjzDPOvCER7HMAsUlUq3AdaO5KiHG-e-H110FE2MhkZb9If7W2iHu7wcDkM1wfiVrEdj1HAhkj6pGdHdwcO4j8-VApLNhwV7YL4ellF--OJXsgSuk7YssEI7pJavqg_h0stlb40AR-6SEPzHagJOg7PIZvvSf6mPOJXXhwitM"/>
<div class="relative z-10 flex flex-col justify-between h-full">
<span class="bg-jk-lime text-primary px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold self-start shadow-sm">
                  Berjalan
                </span>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container-lowest/20 backdrop-blur-sm flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[20px]">smart_toy</span>
</div>
<span class="text-on-primary font-label-sm text-label-sm font-semibold uppercase tracking-wider">STEM &amp; Robotik</span>
</div>
</div>
</div>
<!-- Body Details -->
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-outline font-medium">Batch 1 - Robotika Starter</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-jk-blue transition-colors line-clamp-2">
                Robotik &amp; Otomasi Dasar Anak
              </h3>
</div>
<!-- Metadata List -->
<div class="flex flex-col gap-1.5 text-body-sm font-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">date_range</span>
<span class="truncate">01 Apr – 30 Jun 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">schedule</span>
<span class="truncate">Setiap Minggu • 09.00 WIB</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">person</span>
<span class="truncate font-medium text-jk-navy">Budi Santoso, M.Kom</span>
</div>
</div>
<!-- Progress Bar -->
<div class="flex flex-col gap-1.5 pt-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">4 dari 8 Sesi Terlaksana</span>
<span class="font-semibold text-jk-blue">50%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-low overflow-hidden">
<div class="h-full bg-jk-lime rounded-full" style="width: 50%;"></div>
</div>
</div>
</div>
<div class="pt-space-md">
<a class="w-full h-11 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold flex items-center justify-center gap-space-xs hover:bg-primary-container active:scale-[0.99] transition-all" href="#">
<span>Masuk Kelas</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</article>
<!-- Class Card 3: Python Kidz (Akan Datang) -->
<article class="bg-surface-container-lowest rounded-[20px] shadow-sm p-space-md flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition-all group">
<div class="flex flex-col gap-space-md">
<!-- Visual Header Thumbnail -->
<div class="w-full h-36 rounded-2xl bg-surface-container-high relative overflow-hidden flex items-center justify-between p-space-md">
<img class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-luminosity" data-alt="Creative coding and logic illustration for kids, featuring colorful Python code syntax blocks, algorithmic flowchart branches and pixel game characters" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBC-2rhqVEFHs0t7eeNQAo6t7duNm7Wtzgo12tQtDfPBQk7WdpMILVHCDgwWsY_qMfU9R__foIrXJ1pLhLo-VEkJAFT2uSKnyhdtWLJWQnh_p0zsq5YTZ71S2vqJJIuW7tN2moYzCAd7f9kkGGbO89HPEP8BvFvp-Th2UNbAc966k3gbo3dLhA7PfbagKSg5btwvtAiT0R64YxDBfGMjgoTVWWDmZ2aFrDHq8Tv6E"/>
<div class="relative z-10 flex flex-col justify-between h-full">
<span class="bg-tertiary-fixed text-tertiary px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold self-start shadow-sm">
                  Akan Datang
                </span>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-surface-container-lowest/50 backdrop-blur-sm flex items-center justify-center text-jk-blue">
<span class="material-symbols-outlined text-[20px]">code</span>
</div>
<span class="text-jk-navy font-label-sm text-label-sm font-semibold uppercase tracking-wider">Pemrograman</span>
</div>
</div>
</div>
<!-- Body Details -->
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-outline font-medium">Batch 4 - Python Kidz</span>
<h3 class="font-title-md text-title-md font-bold text-on-surface group-hover:text-jk-blue transition-colors line-clamp-2">
                Logika Algoritma &amp; Python Kidz
              </h3>
</div>
<!-- Metadata List -->
<div class="flex flex-col gap-1.5 text-body-sm font-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">date_range</span>
<span class="truncate">Mulai 15 Mar 2025</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">schedule</span>
<span class="truncate">Sabtu • 10.00 – 11.30 WIB</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-jk-navy">person</span>
<span class="truncate font-medium text-jk-navy">Gita Permata, S.Kom</span>
</div>
</div>
<!-- Progress Bar (Waiting) -->
<div class="flex flex-col gap-1.5 pt-1">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-outline font-medium">Menunggu Mulai (0/16 Sesi)</span>
<span class="font-semibold text-outline">0%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-low overflow-hidden">
<div class="h-full bg-outline-variant rounded-full" style="width: 0%;"></div>
</div>
</div>
</div>
<div class="pt-space-md">
<a class="w-full h-11 bg-surface-container-low hover:bg-surface-container text-jk-navy rounded-xl font-label-md text-label-md font-semibold flex items-center justify-center gap-space-xs transition-all" href="#">
<span class="material-symbols-outlined text-[18px]">rocket_launch</span>
<span>Lihat Persiapan Kelas</span>
</a>
</div>
</article>
</div>
</section>
<!-- 6. Two-Column Row (Pengumuman & Jadwal Minggu Ini) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-md">
<!-- Kolom Kiri: Pengumuman Terbaru (7 cols) -->
<div class="lg:col-span-7 bg-surface-container-lowest rounded-[20px] shadow-sm p-space-lg flex flex-col justify-between">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">campaign</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-jk-blue">Pengumuman Terbaru</h3>
</div>
<a class="font-label-sm text-label-sm font-semibold text-jk-blue hover:underline" href="#">Tandai Sudah Dibaca</a>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Item 1 -->
<div class="p-space-md rounded-2xl bg-surface-container-low hover:bg-surface-container transition-all flex items-start gap-space-sm group cursor-pointer">
<div class="w-9 h-9 rounded-xl bg-surface-container-lowest text-jk-blue flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:bg-jk-blue group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">folder_open</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm text-jk-navy font-semibold uppercase tracking-wider truncate">Batch 3 Reguler Sore</span>
<span class="font-label-sm text-label-sm text-outline shrink-0">2 jam lalu</span>
</div>
<h4 class="font-label-md text-label-md font-bold text-on-surface group-hover:text-jk-blue transition-colors mt-0.5">
                  Modul Latihan Pekan 5 Telah Diunggah
                </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1 mt-0.5">
                  Materi latihan mandiri serta lembar pembuktian rumus pecahan sudah bisa diunduh di tab materi.
                </p>
</div>
</div>
<!-- Item 2 -->
<div class="p-space-md rounded-2xl bg-surface-container-low hover:bg-surface-container transition-all flex items-start gap-space-sm group cursor-pointer">
<div class="w-9 h-9 rounded-xl bg-surface-container-lowest text-jk-blue flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:bg-jk-blue group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">quiz</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm text-jk-navy font-semibold uppercase tracking-wider truncate">Matematika Fondasi</span>
<span class="font-label-sm text-label-sm text-outline shrink-0">Kemarin</span>
</div>
<h4 class="font-label-md text-label-md font-bold text-on-surface group-hover:text-jk-blue transition-colors mt-0.5">
                  Kuis Evaluasi Tengah Periode Digelar Kamis Ini
                </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1 mt-0.5">
                  Kuis berdurasi 30 menit interaktif pada akhir sesi 10. Persiapkan kalkulasi dan alat tulis.
                </p>
</div>
</div>
<!-- Item 3 -->
<div class="p-space-md rounded-2xl bg-surface-container-low hover:bg-surface-container transition-all flex items-start gap-space-sm group cursor-pointer">
<div class="w-9 h-9 rounded-xl bg-surface-container-lowest text-jk-navy flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:bg-jk-blue group-hover:text-on-primary transition-colors">
<span class="material-symbols-outlined text-[18px]">forum</span>
</div>
<div class="flex flex-col min-w-0 flex-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm text-jk-navy font-semibold uppercase tracking-wider truncate">Tim Akademik Kitajago</span>
<span class="font-label-sm text-label-sm text-outline shrink-0">3 hari lalu</span>
</div>
<h4 class="font-label-md text-label-md font-bold text-on-surface group-hover:text-jk-blue transition-colors mt-0.5">
                  Undangan Masuk Grup Diskusi WhatsApp Batch 4
                </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1 mt-0.5">
                  Silakan bergabung ke tautan grup WA bersama mentor pendamping untuk koordinasi perlengkapan.
                </p>
</div>
</div>
</div>
</div>
<div class="pt-space-md">
<a class="inline-flex items-center gap-1 font-label-md text-label-md font-semibold text-jk-blue hover:text-primary" href="#">
<span>Lihat Seluruh Pengumuman</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</div>
<!-- Kolom Kanan: Jadwal Minggu Ini (5 cols) -->
<div class="lg:col-span-5 bg-surface-container-lowest rounded-[20px] shadow-sm p-space-lg flex flex-col justify-between">
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-xl bg-jk-lime-20 text-jk-navy flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">event_upcoming</span>
</div>
<h3 class="font-title-md text-title-md font-bold text-jk-blue">Jadwal Minggu Ini</h3>
</div>
<span class="font-label-sm text-label-sm text-outline">Feb - Mar 2025</span>
</div>
<!-- Compact Timeline -->
<div class="flex flex-col gap-space-sm relative">
<!-- Timeline Item 1 (Today) -->
<div class="p-space-md rounded-2xl bg-jk-blue-08/60 relative overflow-hidden transition-all flex flex-col gap-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy">Selasa, 25 Feb • 16.00 WIB</span>
<span class="inline-flex items-center gap-1 bg-jk-lime text-primary px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-primary animate-ping"></span>
                  Hari Ini • Live Zoom
                </span>
</div>
<h4 class="font-label-md text-label-md font-bold text-jk-blue mt-0.5">
                Matematika Sesi 9: Operasi Pecahan Cepat
              </h4>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bersama Dr. Hendra W., M.Sc</span>
</div>
<!-- Timeline Item 2 -->
<div class="p-space-md rounded-2xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy">Kamis, 27 Feb • 16.00 WIB</span>
<span class="font-label-sm text-label-sm text-outline">Reguler</span>
</div>
<h4 class="font-label-md text-label-md font-bold text-on-surface mt-0.5">
                Matematika Sesi 10: Bedah Soal Logika Aljabar
              </h4>
<span class="font-body-sm text-body-sm text-on-surface-variant">Latihan studi kasus + Kuis Evaluasi</span>
</div>
<!-- Timeline Item 3 -->
<div class="p-space-md rounded-2xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm font-semibold text-jk-navy">Minggu, 02 Mar • 09.00 WIB</span>
<span class="font-label-sm text-label-sm text-outline">Weekend Class</span>
</div>
<h4 class="font-label-md text-label-md font-bold text-on-surface mt-0.5">
                Robotika Sesi 5: Merakit Modul Sensor Cahaya
              </h4>
<span class="font-body-sm text-body-sm text-on-surface-variant">Bersama Budi Santoso, M.Kom</span>
</div>
</div>
</div>
<div class="pt-space-md">
<a class="w-full h-11 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-blue font-label-md text-label-md font-semibold flex items-center justify-center gap-space-xs transition-colors" href="#">
<span class="material-symbols-outlined text-[18px]">calendar_month</span>
<span>Sinkronisasi ke Google Calendar</span>
</a>
</div>
</div>
</section>
</div>
</div>
<script>
  // Simple micro-interaction for active session countdown feeling
  document.addEventListener('DOMContentLoaded', () => {
    const zoomBtn = document.querySelector('button[disabled]');
    if (zoomBtn) {
      zoomBtn.addEventListener('mouseenter', () => {
        zoomBtn.classList.add('opacity-90');
      });
      zoomBtn.addEventListener('mouseleave', () => {
        zoomBtn.classList.remove('opacity-90');
      });
    }
  });
</script>
