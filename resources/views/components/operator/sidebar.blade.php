@php
    $pendingCount = \App\Models\CourseMaterial::where('status', 'pending')->count();

    $groups = [
        [
            'title' => 'Kelas & Pembelajaran',
            'icon' => 'school',
            'items' => [
                ['title' => 'Kelola Kelas', 'route' => 'operator.class.index', 'icon' => 'school', 'matches' => ['operator.class.*', 'operator.course.*']],
                ['title' => 'Batch Ditugaskan', 'route' => 'operator.batch.index', 'icon' => 'layers', 'matches' => ['operator.batch.*']],
                ['title' => 'Sesi & Jadwal', 'route' => 'operator.session.index', 'icon' => 'calendar_month', 'matches' => ['operator.session.*']],
                ['title' => 'Review Materi', 'route' => 'operator.material.index', 'icon' => 'fact_check', 'matches' => ['operator.material.*'], 'badge' => $pendingCount],
                ['title' => 'Kehadiran', 'route' => 'operator.attendance.index', 'icon' => 'checklist', 'matches' => ['operator.attendance.*']],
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
                ['title' => 'Order & Pembayaran', 'route' => 'operator.order.index', 'icon' => 'receipt_long', 'matches' => ['operator.order.*']],
            ],
        ],
    ];
@endphp

<x-dashboard-sidebar dashboard-route="operator.dashboard" :groups="$groups" :navigate="true">
    <x-slot:footer>
        <div class="flex flex-col gap-space-sm pt-space-md">
            <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-jk-green animate-pulse"></span>
                        <span class="font-label-sm text-jk-navy font-semibold">Online / Bertugas</span>
                    </div>
                    <span class="font-label-sm text-on-surface-variant text-[11px]">Ops Node</span>
                </div>
                <div class="pt-space-xs flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm opacity-70">Portal Operator</span>
                    <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4</span>
                </div>
            </div>
        </div>
    </x-slot:footer>
</x-dashboard-sidebar>
