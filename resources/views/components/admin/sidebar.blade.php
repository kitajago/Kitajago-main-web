@php
    $groups = [
        [
            'title' => 'Kelas & Jadwal',
            'icon' => 'school',
            'items' => [
                ['title' => 'Kelola Kelas', 'route' => 'admin.course.index', 'icon' => 'auto_stories', 'matches' => ['admin.course.*']],
                ['title' => 'Kelola Batch', 'route' => 'admin.batch.index', 'icon' => 'event_available', 'matches' => ['admin.batch.*']],
                ['title' => 'Jadwal Sesi', 'route' => 'admin.session.index', 'icon' => 'calendar_month', 'matches' => ['admin.session.*']],
            ],
        ],
        [
            'title' => 'Evaluasi',
            'icon' => 'assignment',
            'items' => [
                ['title' => 'Bank Soal', 'route' => 'lms.questions', 'icon' => 'quiz'],
                ['title' => 'Bank Package', 'route' => 'lms.packages', 'icon' => 'library_books'],
                ['title' => 'Tryout', 'route' => 'lms.exams', 'icon' => 'timer', 'matches' => ['lms.exams', 'lms.monitor']],
            ],
        ],
        [
            'title' => 'Program & Transaksi',
            'icon' => 'storefront',
            'items' => [
                ['title' => 'Belajar Mandiri', 'route' => 'lms.product.manage', 'icon' => 'play_lesson'],
                ['title' => 'Permintaan Program', 'route' => 'lms.interests', 'icon' => 'contact_phone'],
                ['title' => 'Order & Pembayaran', 'route' => 'admin.order.index', 'icon' => 'receipt_long', 'matches' => ['admin.order.*']],
                ['title' => 'Invoice', 'route' => 'admin.invoice.index', 'icon' => 'request_quote', 'matches' => ['admin.invoice.*']],
            ],
        ],
        [
            'title' => 'Administrasi',
            'icon' => 'admin_panel_settings',
            'items' => [
                ['title' => 'Akun Siswa', 'route' => 'admin.user.students', 'icon' => 'school', 'matches' => ['admin.user.students']],
                ['title' => 'Kelola User', 'route' => 'admin.user.index', 'icon' => 'group', 'matches' => ['admin.user.index']],
                ['title' => 'Laporan', 'route' => 'admin.report.index', 'icon' => 'analytics', 'matches' => ['admin.report.*']],
            ],
        ],
    ];
@endphp

<x-dashboard-sidebar dashboard-route="admin.dashboard" :groups="$groups">
    <x-slot:footer>
        <div class="flex flex-col gap-space-sm pt-space-md">
            <a class="w-full flex items-center justify-center gap-space-xs bg-jk-lime text-primary px-space-md py-3 rounded-xl font-label-lg text-label-lg shadow-[0_8px_20px_rgba(151,222,46,0.30)] hover:brightness-105 active:scale-[0.99] transition-all no-underline"
               href="{{ route('landing') }}"
               target="_blank">
                <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                <span>Lihat Website</span>
            </a>
            <div class="flex items-center justify-between px-space-xs pt-space-xs">
                <span class="font-label-sm text-label-sm text-outline">Platform Belajar</span>
                <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4 Admin Panel</span>
            </div>
        </div>
    </x-slot:footer>
</x-dashboard-sidebar>
