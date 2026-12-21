@php
    $groups = [
        [
            'title' => 'Pembelajaran',
            'icon' => 'school',
            'items' => [
                ['title' => 'Kelas Saya', 'route' => 'participant.my-class.index', 'icon' => 'menu_book', 'matches' => ['participant.my-class.*', 'participant.class-detail.*', 'lms.student', 'lms.runner', 'lms.discussion']],
                ['title' => 'Kelas Selesai', 'route' => 'participant.completed-class.index', 'icon' => 'workspace_premium', 'matches' => ['participant.completed-class.*']],
                ['title' => 'Produk Belajar Saya', 'route' => 'lms.product.student', 'icon' => 'play_lesson', 'matches' => ['lms.product.student', 'lms.product.show']],
            ],
        ],
        [
            'title' => 'Akun & Transaksi',
            'icon' => 'manage_accounts',
            'items' => [
                ['title' => 'Riwayat Order', 'route' => 'participant.order.index', 'icon' => 'receipt_long', 'matches' => ['participant.order.*', 'participant.checkout.*', 'participant.payment-status.*']],
                ['title' => 'Profil', 'route' => 'participant.profile.index', 'icon' => 'person', 'matches' => ['participant.profile.*']],
            ],
        ],
    ];
@endphp

<x-dashboard-sidebar dashboard-route="participant.dashboard" :groups="$groups">
    <x-slot:footer>
        <div class="flex flex-col gap-space-sm pt-space-md">
            <a class="w-full flex items-center justify-center gap-space-xs bg-jk-lime text-primary px-space-md py-3 rounded-xl font-label-lg text-label-lg shadow-[0_8px_20px_rgba(151,222,46,0.30)] hover:brightness-105 active:scale-[0.99] transition-all no-underline"
               href="{{ route('landing') }}#program">
                <span class="material-symbols-outlined text-[20px]">explore</span>
                <span>Jelajahi Kelas</span>
            </a>
            <div class="flex items-center justify-between px-space-xs pt-space-xs">
                <span class="font-label-sm text-label-sm text-outline">Platform Belajar</span>
                <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4 Portal Siswa</span>
            </div>
        </div>
    </x-slot:footer>
</x-dashboard-sidebar>
