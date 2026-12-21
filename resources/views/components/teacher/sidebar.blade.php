@php
    $groups = [
        [
            'title' => 'Kelas & Pembelajaran',
            'icon' => 'school',
            'items' => [
                ['title' => 'Batch Saya', 'route' => 'teacher.batch.index', 'icon' => 'groups', 'matches' => ['teacher.batch.*']],
                ['title' => 'Materi & Modul', 'route' => 'teacher.material.index', 'icon' => 'menu_book', 'matches' => ['teacher.material.*']],
                ['title' => 'Absensi', 'route' => 'teacher.attendance.index', 'icon' => 'fact_check', 'matches' => ['teacher.attendance.*']],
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
    ];
@endphp

<x-dashboard-sidebar dashboard-route="teacher.dashboard" :groups="$groups" :navigate="true">
    <x-slot:footer>
        <div class="flex flex-col gap-space-sm pt-space-md">
            <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-sm">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Status Guru</span>
                    <span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-jk-lime-20 text-on-secondary-container font-label-sm text-label-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-jk-green animate-pulse"></span>
                        Aktif
                    </span>
                </div>
                <div class="pt-space-xs flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm opacity-70">Portal Guru</span>
                    <span class="font-label-sm text-label-sm text-jk-navy bg-jk-lime-20 px-2 py-0.5 rounded-full font-medium">v1.4</span>
                </div>
            </div>
        </div>
    </x-slot:footer>
</x-dashboard-sidebar>
