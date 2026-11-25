<div>
<div class="flex flex-col w-full">
    <!-- Page Header -->
    <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pt-2">
            <div class="flex flex-col gap-1.5 max-w-2xl">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full bg-jk-lime-20 text-jk-navy font-label-sm font-semibold tracking-wide uppercase text-[11px]">
                        Manajemen Transaksi
                    </span>
                    <span class="text-on-surface-variant font-label-sm text-[12px] flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-jk-green"></span> Sinkronisasi Real-Time
                    </span>
                </div>
                <h1 class="font-headline-lg text-jk-blue tracking-tight">Order & Pembayaran</h1>
                <p class="font-body-md text-jk-navy text-[15px] leading-relaxed">
                    Pantau dan kelola order serta status pembayaran peserta. Konfirmasi pembayaran manual dan verifikasi pendaftaran peserta ke kelas.
                </p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Total Order</span>
                    <span class="w-8 h-8 rounded-xl bg-jk-blue-08 text-jk-blue flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-jk-blue leading-none">64</span>
                    <span class="font-label-sm text-jk-navy">Order</span>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-on-surface-variant">Lunas</span>
                    <span class="w-8 h-8 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-secondary leading-none">52</span>
                    <span class="font-label-sm text-jk-navy">Terbayar</span>
                </div>
            </div>
            <div class="col-span-2 md:col-span-1 p-4 rounded-2xl bg-amber-50 shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-amber-700 font-semibold">Menunggu</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">pending</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-amber-700 leading-none">8</span>
                    <span class="font-label-sm text-amber-800">Verifikasi</span>
                </div>
            </div>
            <div class="col-span-2 md:col-span-1 p-4 rounded-2xl bg-error-container/30 shadow-sm flex flex-col justify-between group hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-error font-semibold">Dibatalkan</span>
                    <span class="w-8 h-8 rounded-xl bg-error-container text-error flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="font-headline-md text-error leading-none">4</span>
                    <span class="font-label-sm text-error">Order Batal</span>
                </div>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center gap-4">
            <div class="relative flex items-center flex-1 max-w-md">
                <span class="material-symbols-outlined absolute left-3.5 text-on-surface-variant text-[20px]">search</span>
                <input type="text" placeholder="Cari nama peserta, kelas, atau ID order..." class="w-full h-11 pl-11 pr-4 rounded-xl bg-surface-container-low font-body-sm text-on-surface placeholder:text-on-surface-variant/60 focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-jk-blue/20 transition-all text-[13px]" />
            </div>
            <div class="flex items-center gap-2">
                <button class="px-4 py-2 rounded-xl bg-jk-blue text-jk-white font-label-md text-[13px] font-semibold transition-all shadow-sm">Semua</button>
                <button class="px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] transition-all">Lunas</button>
                <button class="px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] transition-all">Menunggu</button>
                <button class="px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container font-label-md text-[13px] transition-all">Batal</button>
            </div>
        </div>

        <!-- Order Table -->
        <div class="rounded-[20px] bg-surface-container-lowest shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-surface-container">
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">ID Order</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Peserta</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Nominal</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-[12px] uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container">
                    @foreach ([
                        ['#ORD-0051', 'Ahmad Fauzi', 'Web Development Dasar', 'Rp 750.000', '10 Nov 2026', 'Lunas'],
                        ['#ORD-0052', 'Sari Dewi', 'Matematika & Numerasi', 'Rp 500.000', '11 Nov 2026', 'Lunas'],
                        ['#ORD-0053', 'Budi Prasetyo', 'Robotik & IoT Starter', 'Rp 900.000', '11 Nov 2026', 'Menunggu'],
                        ['#ORD-0054', 'Lina Marlina', 'Web Development Dasar', 'Rp 750.000', '12 Nov 2026', 'Menunggu'],
                        ['#ORD-0055', 'Dony Wijaya', 'Scratch & Logika Anak', 'Rp 450.000', '08 Nov 2026', 'Dibatalkan'],
                    ] as $order)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-mono text-jk-blue font-semibold text-[13px]">{{ $order[0] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-jk-blue text-jk-white flex items-center justify-center font-bold text-[11px]">
                                        {{ strtoupper(substr($order[1], 0, 2)) }}
                                    </div>
                                    <span class="font-body-sm text-on-surface text-[13px]">{{ $order[1] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-body-sm text-on-surface text-[13px]">{{ $order[2] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-label-md text-jk-blue font-semibold text-[13px]">{{ $order[3] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-body-sm text-on-surface-variant text-[13px]">{{ $order[4] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($order[5] === 'Lunas')
                                    <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-container/20 text-secondary font-label-sm font-semibold text-[11px] w-fit">
                                        <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                        Lunas
                                    </span>
                                @elseif ($order[5] === 'Menunggu')
                                    <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 font-label-sm font-semibold text-[11px] w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Menunggu
                                    </span>
                                @else
                                    <span class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-error-container/40 text-error font-label-sm font-semibold text-[11px] w-fit">
                                        <span class="material-symbols-outlined text-[13px]">cancel</span>
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button class="h-8 px-3 rounded-lg bg-jk-blue-08 text-jk-blue hover:bg-jk-blue hover:text-jk-white font-label-sm text-[12px] font-semibold transition-all flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>Detail</span>
                                    </button>
                                    @if ($order[5] === 'Menunggu')
                                        <button class="h-8 px-3 rounded-lg bg-secondary-container/20 text-secondary hover:bg-secondary hover:text-jk-white font-label-sm text-[12px] font-semibold transition-all flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[15px]">verified</span>
                                            <span>Konfirmasi</span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
