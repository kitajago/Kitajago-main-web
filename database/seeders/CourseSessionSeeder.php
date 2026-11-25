<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first()
            ?? User::factory()->create(['role' => 'operator', 'email' => 'operator1@kitajago.id']);

        $batches = Batch::with('course', 'teacher')->get();

        if ($batches->isEmpty()) {
            return;
        }

        $sessionConfigs = [
            // Batch 1 (Web Dev B-3): Today's priority session
            [
                'batch_name_like' => 'Batch 3 — Reguler Sore',
                'title' => 'Sesi 5: Responsive Web Layout dengan CSS Grid & Flexbox',
                'session_number' => 5,
                'date' => now()->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/88219204410?pwd=WebDevBatch3Ready',
                'zoom_meeting_id' => '882 1920 4410',
                'zoom_passcode' => 'jagoWeb5',
                'status' => 'ongoing',
                'description' => 'Modul 03: Desain Komponen Modern dengan Flexbox dan CSS Grid responsif.',
                'internal_notes' => 'Host Zoom disiapkan oleh Operator 15 menit sebelum sesi dimulai. Cek audio guru.',
            ],
            // Batch 2 (Math B-1): Today's evening session
            [
                'batch_name_like' => 'Batch 1 — Weekend Intensif',
                'title' => 'Sesi 3: Persamaan Linear Dua Variabel & Aljabar Grafis',
                'session_number' => 3,
                'date' => now()->toDateString(),
                'start_time' => '19:30:00',
                'end_time' => '21:00:00',
                'zoom_link' => 'https://zoom.us/j/71240299182?pwd=MathLinearNumerasiB1',
                'zoom_meeting_id' => '712 4029 9182',
                'zoom_passcode' => 'math2026',
                'status' => 'scheduled',
                'description' => 'Modul 02: Logika Pemecahan Masalah Sistem Persamaan Linear dan aplikasinya.',
                'internal_notes' => 'Sesi malam. Guru menggunakan pen tablet untuk coret-coret rumus.',
            ],
            // Batch 3 (Robotik): Tomorrow
            [
                'batch_name_like' => 'Batch 2 — Kelas Sore Robotik',
                'title' => 'Sesi 4: Sensor Ultrasonik HC-SR04 & Microcontroller Wiring',
                'session_number' => 4,
                'date' => now()->addDay()->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/81920410082?pwd=RoboticsIoT2',
                'zoom_meeting_id' => '819 2041 0082',
                'zoom_passcode' => 'robotik4',
                'status' => 'scheduled',
                'description' => 'Praktik perakitan sensor jarak, membaca input sensor via Arduino IDE serial monitor.',
                'internal_notes' => 'Pastikan siswa sudah menerima modul kit fisik dari ekspedisi.',
            ],
            // Batch 4 (English): In 2 days
            [
                'batch_name_like' => 'Batch 1 — Global Speaker Cohort',
                'title' => 'Sesi 2: Impromptu Speaking & Overcoming Public Speaking Anxiety',
                'session_number' => 2,
                'date' => now()->addDays(2)->toDateString(),
                'start_time' => '19:30:00',
                'end_time' => '21:00:00',
                'zoom_link' => 'https://zoom.us/j/82201948192?pwd=EnglishSpeaker1',
                'zoom_meeting_id' => '822 0194 8192',
                'zoom_passcode' => 'speak26',
                'status' => 'scheduled',
                'description' => 'Simulasi speech 2 menit per siswa dengan tema isu lingkungan global.',
                'internal_notes' => 'Breakout room Zoom diatur untuk kelompok 3 orang selama 20 menit.',
            ],
            // Batch 5 (UI/UX): In 3 days
            [
                'batch_name_like' => 'Batch 4 — Figma Studio Project',
                'title' => 'Sesi 3: Desain Komponen UI Kit & Design System di Figma',
                'session_number' => 3,
                'date' => now()->addDays(3)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'zoom_link' => 'https://zoom.us/j/83019284910?pwd=FigmaDesignKit',
                'zoom_meeting_id' => '830 1928 4910',
                'zoom_passcode' => 'figma33',
                'status' => 'scheduled',
                'description' => 'Membangun master component, variant, autolayout level lanjut di Figma Community.',
                'internal_notes' => 'File Figma starter kit dibagikan di Google Classroom.',
            ],
            // Batch 1: Completed earlier sessions
            [
                'batch_name_like' => 'Batch 3 — Reguler Sore',
                'title' => 'Sesi 1: Pengenalan HTML5 Semantik & Struktur Halaman Web',
                'session_number' => 1,
                'date' => now()->subDays(8)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/88219204410',
                'zoom_meeting_id' => '882 1920 4410',
                'zoom_passcode' => 'webdev01',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Dasar sintaks HTML, tag semantik, dan struktur folder web modern.',
                'internal_notes' => 'Sesi berjalan lancar, 38 peserta hadir tepat waktu.',
            ],
            [
                'batch_name_like' => 'Batch 3 — Reguler Sore',
                'title' => 'Sesi 2: Styling dengan Modern CSS & Konsep Box Model',
                'session_number' => 2,
                'date' => now()->subDays(6)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/88219204410',
                'zoom_meeting_id' => '882 1920 4410',
                'zoom_passcode' => 'webdev02',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Pengenalan selektor CSS, cascade, specificity, dan padding margin border.',
                'internal_notes' => 'Rekaman cloud diarsipkan di Cloud Kitajago.',
            ],
            [
                'batch_name_like' => 'Batch 3 — Reguler Sore',
                'title' => 'Sesi 3: CSS Flexbox Layout & Alignment Sistem',
                'session_number' => 3,
                'date' => now()->subDays(4)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/88219204410',
                'zoom_meeting_id' => '882 1920 4410',
                'zoom_passcode' => 'webdev03',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Praktik membuat navigation bar dan card layout dengan display: flex.',
                'internal_notes' => 'Siswa aktif bertanya tentang perbedaan justify-content dan align-items.',
            ],
            [
                'batch_name_like' => 'Batch 3 — Reguler Sore',
                'title' => 'Sesi 4: CSS Grid & Holy Grail Layout Design',
                'session_number' => 4,
                'date' => now()->subDays(2)->toDateString(),
                'start_time' => '16:00:00',
                'end_time' => '17:30:00',
                'zoom_link' => 'https://zoom.us/j/88219204410',
                'zoom_meeting_id' => '882 1920 4410',
                'zoom_passcode' => 'webdev04',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Grid template columns, repeat, auto-fit, minmax, dan grid-area.',
                'internal_notes' => 'Seluruh rekaman telah di-upload ke tab arsip materi.',
            ],
            // Batch 2: Completed earlier sessions
            [
                'batch_name_like' => 'Batch 1 — Weekend Intensif',
                'title' => 'Sesi 1: Matriks Logika & Pola Bilangan Asesmen Numerasi',
                'session_number' => 1,
                'date' => now()->subDays(12)->toDateString(),
                'start_time' => '09:30:00',
                'end_time' => '11:30:00',
                'zoom_link' => 'https://zoom.us/j/84920194821',
                'zoom_meeting_id' => '849 2019 4821',
                'zoom_passcode' => 'math01',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Pembahasan soal cerita AKM, interpretasi data grafik, dan logika analitis.',
                'internal_notes' => 'Kuis interaktif Quizizz diadakan 15 menit sebelum akhir sesi.',
            ],
            [
                'batch_name_like' => 'Batch 1 — Weekend Intensif',
                'title' => 'Sesi 2: Perbandingan Senilai & Berbalik Nilai dalam Kasus Nyata',
                'session_number' => 2,
                'date' => now()->subDays(7)->toDateString(),
                'start_time' => '09:30:00',
                'end_time' => '11:30:00',
                'zoom_link' => 'https://zoom.us/j/84920194821',
                'zoom_meeting_id' => '849 2019 4821',
                'zoom_passcode' => 'math02',
                'recording_link' => 'https://youtube.com/watch?v=dQw4w9WgXcQ',
                'status' => 'completed',
                'description' => 'Metode cepat penyelesaian soal perbandingan bertingkat dan skala peta.',
                'internal_notes' => 'Presensi lengkap 48 siswa terverifikasi.',
            ],
            // Sesi Dibatalkan (Contoh untuk menguji filter status)
            [
                'batch_name_like' => 'Batch 2 — Kelas Sore Robotik',
                'title' => 'Sesi Tambahan: Pengantar 3D Printing & CAD Slicer',
                'session_number' => 99,
                'date' => now()->subDays(1)->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '14:30:00',
                'zoom_link' => null,
                'zoom_meeting_id' => null,
                'zoom_passcode' => null,
                'recording_link' => null,
                'status' => 'cancelled',
                'description' => 'Sesi pengayaan opsional perancangan bodi robotik dengan Fusion 360.',
                'internal_notes' => 'Dibatalkan karena jadwal bentrok dengan ujian tengah semester sekolah mitra.',
            ],
        ];

        foreach ($sessionConfigs as $config) {
            $batch = $batches->first(function ($b) use ($config) {
                return str_contains($b->name, $config['batch_name_like']);
            }) ?? $batches->first();

            CourseSession::create([
                'batch_id' => $batch->id,
                'title' => $config['title'],
                'session_number' => $config['session_number'],
                'date' => $config['date'],
                'start_time' => $config['start_time'],
                'end_time' => $config['end_time'],
                'zoom_link' => $config['zoom_link'],
                'zoom_meeting_id' => $config['zoom_meeting_id'] ?? null,
                'zoom_passcode' => $config['zoom_passcode'] ?? null,
                'recording_link' => $config['recording_link'] ?? null,
                'teacher_id' => $batch->teacher_id,
                'created_by' => $operator->id,
                'status' => $config['status'],
                'description' => $config['description'],
                'internal_notes' => $config['internal_notes'],
            ]);
        }
    }
}
