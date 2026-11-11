<div class="max-w-[1160px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Breadcrumb & Page Header -->
    <div class="flex flex-col gap-2">
        <nav class="flex items-center gap-2 font-label-sm text-label-sm text-jk-navy/70">
            <a class="hover:text-jk-blue transition-colors flex items-center gap-1" href="{{ route('participant.dashboard') }}" wire:navigate>
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span>Beranda</span>
            </a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <a class="hover:text-jk-blue transition-colors" href="{{ route('participant.order.index') }}" wire:navigate>
                Riwayat Order
            </a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <span class="font-semibold text-primary">Detail Order #{{ $orderId }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-2">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
                        Order #{{ $orderId }}
                    </h1>
                    <span class="px-3 py-1 rounded-full bg-secondary-fixed/50 text-secondary font-label-sm text-label-sm font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">check_circle</span>
                        Lunas
                    </span>
                </div>
                <p class="font-body-md text-body-md text-jk-navy mt-1">
                    Dibuat pada 15 Februari 2025, 10:15 WIB • Pembayaran telah terverifikasi otomatis
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('participant.order.index') }}" wire:navigate
                   class="px-4 py-2.5 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-jk-navy font-label-md text-label-md font-semibold transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Riwayat</span>
                </a>
                <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold hover:bg-primary-container transition-all flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Unduh Invoice (PDF)</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left: Class & Schedule Information (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Program Card -->
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-surface-container">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">
                        Kelas yang Diambil
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold">
                        Reguler Program
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-5 items-start">
                    <div class="w-20 h-20 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[36px]">functions</span>
                    </div>
                    <div class="space-y-1.5 flex-1">
                        <span class="px-2.5 py-0.5 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm text-label-sm font-bold">
                            Matematika &amp; Numerasi
                        </span>
                        <h3 class="font-headline-sm text-xl font-bold text-jk-navy">
                            Matematika &amp; Numerasi Fondasi SD-SMP
                        </h3>
                        <p class="font-body-md text-on-surface-variant text-sm">
                            Program intensif belajar konsep dasar numerasi, logika operasi pecahan, geometri, dan pemecahan soal cerita tingkat mahir.
                        </p>
                    </div>
                </div>

                <!-- Batch & Tutor Meta Grid -->
                <div class="p-4 rounded-2xl bg-surface-container-low grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center text-jk-blue shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-xs text-outline block">Batch Pembelajaran</span>
                            <span class="font-label-md text-sm font-bold text-jk-navy">Batch 3 — Reguler Sore</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center text-jk-blue shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">schedule</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-xs text-outline block">Jadwal Kelas</span>
                            <span class="font-label-md text-sm font-bold text-jk-navy">Selasa &amp; Kamis (16.00 WIB)</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center text-jk-blue shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">school</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-xs text-outline block">Tutor Utama</span>
                            <span class="font-label-md text-sm font-bold text-jk-navy">Dr. Hendra W., M.Sc</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center text-jk-blue shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">ondemand_video</span>
                        </div>
                        <div>
                            <span class="font-label-sm text-xs text-outline block">Total Pertemuan</span>
                            <span class="font-label-md text-sm font-bold text-jk-navy">16 Sesi Live Interactive</span>
                        </div>
                    </div>
                </div>

                <!-- CTA Masuk Kelas -->
                <div class="pt-2 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('participant.my-class.index') }}" wire:navigate
                       class="flex-1 py-3 px-space-md rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold text-center hover:bg-primary-container transition-all flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">play_circle</span>
                        <span>Mulai Belajar di Kelas Saya</span>
                    </a>
                    <a href="{{ route('participant.class-detail.index') }}" wire:navigate
                       class="py-3 px-5 rounded-xl bg-surface-container-low hover:bg-surface-container text-jk-navy font-label-md text-label-md font-semibold text-center transition-colors flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        <span>Silabus Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Guarantee Notice -->
            <div class="rounded-2xl bg-surface-container-lowest p-6 shadow-sm border border-surface-container flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-jk-lime-20 text-jk-navy flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">verified</span>
                </div>
                <div class="space-y-1">
                    <h4 class="font-label-md font-bold text-jk-navy">Akses Seumur Hidup ke Rekaman &amp; Modul</h4>
                    <p class="font-body-sm text-sm text-on-surface-variant">
                        Kamu dapat menonton ulang rekaman video sesi webinar dan mengunduh seluruh materi PDF di dashboard kelas kapan pun tanpa batas waktu.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right: Invoice & Payment Breakdown (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-surface-container-lowest p-6 rounded-[24px] shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-surface-container">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-bold">
                        Rincian Tagihan &amp; Pembayaran
                    </span>
                    <span class="font-mono text-xs text-outline">INV/20250215/KJ/0641</span>
                </div>

                <!-- Price Breakdown Table -->
                <div class="space-y-3 font-body-sm text-body-sm">
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Harga Kelas Normal</span>
                        <span class="text-on-surface">Rp 850.000</span>
                    </div>
                    <div class="flex items-center justify-between text-secondary">
                        <span class="flex items-center gap-1">
                            <span>Diskon Early Bird Batch 3</span>
                            <span class="px-1.5 py-0.2 bg-secondary-fixed/50 text-[11px] rounded font-semibold">-12%</span>
                        </span>
                        <span class="font-semibold">- Rp 100.000</span>
                    </div>
                    <div class="flex items-center justify-between text-on-surface-variant">
                        <span>Biaya Administrasi &amp; Platform</span>
                        <span class="text-secondary font-semibold">Gratis</span>
                    </div>
                    <div class="pt-3 border-t border-surface-container flex items-baseline justify-between">
                        <span class="font-label-md text-label-md font-bold text-jk-navy">Total yang Dibayarkan</span>
                        <span class="font-headline-sm text-2xl font-bold text-primary">Rp 750.000</span>
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="p-4 rounded-2xl bg-surface-container-low space-y-3">
                    <span class="font-label-sm text-xs uppercase tracking-wider text-outline font-bold block">
                        Metode Pembayaran
                    </span>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-8 rounded-lg bg-surface-container-lowest flex items-center justify-center p-1 shadow-sm font-bold text-xs text-primary">
                                BCA VA
                            </div>
                            <div>
                                <span class="font-label-md text-sm font-bold text-jk-navy block">BCA Virtual Account</span>
                                <span class="font-mono text-xs text-on-surface-variant">8801 2938 4710 2938</span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-secondary text-[22px]">check_circle</span>
                    </div>

                    <div class="pt-2 border-t border-surface-container text-xs text-on-surface-variant space-y-1">
                        <div class="flex justify-between">
                            <span>Waktu Transaksi:</span>
                            <span class="font-medium text-jk-navy">15 Feb 2025, 10:18:22 WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Status Gateway:</span>
                            <span class="font-medium text-secondary">SETTLED (Lunas)</span>
                        </div>
                    </div>
                </div>

                <!-- Help Button -->
                <div class="pt-2 flex items-center justify-between text-xs text-on-surface-variant">
                    <span>Butuh bukti potong pajak / kwitansi khusus?</span>
                    <a href="https://wa.me/{{ config('app.whatsapp_number') }}" target="_blank"
                       class="text-jk-blue font-bold hover:underline flex items-center gap-1">
                        <span>Hubungi CS</span>
                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
