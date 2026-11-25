<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class BatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first()
            ?? User::factory()->create(['role' => 'operator', 'email' => 'operator1@kitajago.id']);

        $batches = [
            [
                'course_name' => 'Web Development Dasar dengan Laravel',
                'name' => 'Batch 3 — Reguler Sore',
                'batch_code' => 'BATCH-WDD-003',
                'status' => 'active',
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(25)->toDateString(),
                'quota' => 40,
                'zoom_link' => 'https://zoom.us/j/82910482910',
                'schedule_info' => 'Senin & Kamis, 19:00 - 21:00 WIB',
                'description' => 'Batch intensif materi web dasar. Sesi webinar live diselenggarakan 2 kali seminggu melalui Zoom dengan modul mingguan.',
            ],
            [
                'name' => 'Batch 1 — Weekend Intensif',
                'course_name' => 'Matematika & Logika Asesmen Nasional',
                'batch_code' => 'BATCH-MLN-001',
                'status' => 'active',
                'start_date' => now()->subDays(14)->toDateString(),
                'end_date' => now()->addDays(20)->toDateString(),
                'quota' => 50,
                'zoom_link' => 'https://zoom.us/j/84920194821',
                'schedule_info' => 'Sabtu & Minggu, 09:30 - 11:30 WIB',
                'description' => 'Kelas weekend persiapan ujian numerasi dan AKM nasional untuk siswa SMP & SMA.',
            ],
            [
                'name' => 'Batch 2 — Kelas Sore Robotik',
                'course_name' => 'Robotik & IoT Starter untuk Remaja',
                'batch_code' => 'BATCH-ROB-002',
                'status' => 'active',
                'start_date' => now()->subDays(7)->toDateString(),
                'end_date' => now()->addDays(35)->toDateString(),
                'quota' => 30,
                'zoom_link' => 'https://zoom.us/j/89123049182',
                'schedule_info' => 'Selasa & Jumat, 16:00 - 17:30 WIB',
                'description' => 'Praktikum langsung perakitan sensor dan mikrokontroler. Modul kit fisik telah dikirimkan ke alamat siswa.',
            ],
            [
                'name' => 'Batch 1 — Global Speaker Cohort',
                'course_name' => 'Bahasa Inggris Percakapan & Public Speaking',
                'batch_code' => 'BATCH-ENG-001',
                'status' => 'active',
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(40)->toDateString(),
                'quota' => 35,
                'zoom_link' => 'https://zoom.us/j/81239049182',
                'schedule_info' => 'Rabu & Sabtu, 19:30 - 21:00 WIB',
                'description' => 'Fokus praktik berbicara aktif dengan topik berita global, studi kasus bisnis, dan presentasi mandiri.',
            ],
            [
                'name' => 'Batch 4 — Figma Studio Project',
                'course_name' => 'UI/UX Design Fundamental dengan Figma',
                'batch_code' => 'BATCH-UIX-004',
                'status' => 'active',
                'start_date' => now()->subDays(3)->toDateString(),
                'end_date' => now()->addDays(45)->toDateString(),
                'quota' => 45,
                'zoom_link' => 'https://zoom.us/j/83019284910',
                'schedule_info' => 'Senin & Rabu, 19:00 - 20:30 WIB',
                'description' => 'Pembuatan portofolio aplikasi mobile dari sketsa kawat hingga prototipe interaktif siap uji.',
            ],
            [
                'name' => 'Batch 1 — Eksperimen Sains Cilik',
                'course_name' => 'Sains Terpadu & Eksperimen Praktikum',
                'batch_code' => 'BATCH-SCI-001',
                'status' => 'upcoming',
                'start_date' => now()->addDays(7)->toDateString(),
                'end_date' => now()->addDays(50)->toDateString(),
                'quota' => 30,
                'zoom_link' => 'https://zoom.us/j/85920194829',
                'schedule_info' => 'Sabtu, 14:00 - 16:00 WIB',
                'description' => 'Batch perdana praktikum sains menyenangkan. Tautan Zoom dan petunjuk alat siap digunakan siswa.',
            ],
            [
                'name' => 'Batch 1 — Data Science Bootcamp',
                'course_name' => 'Pemrograman Python untuk Data Science',
                'batch_code' => 'BATCH-PYD-001',
                'status' => 'upcoming',
                'start_date' => now()->addDays(14)->toDateString(),
                'end_date' => now()->addDays(60)->toDateString(),
                'quota' => 35,
                'zoom_link' => null,
                'schedule_info' => 'Selasa & Kamis, 19:30 - 21:00 WIB',
                'description' => 'Pendaftaran dibuka. Sesi orientasi perdana akan dimulai dalam 2 pekan ke depan.',
            ],
            [
                'name' => 'Batch 2 — Digital Creator & Ads',
                'course_name' => 'Digital Marketing & Strategi Media Sosial',
                'batch_code' => 'BATCH-DMK-002',
                'status' => 'upcoming',
                'start_date' => now()->addDays(20)->toDateString(),
                'end_date' => now()->addDays(65)->toDateString(),
                'quota' => 50,
                'zoom_link' => null,
                'schedule_info' => 'Senin & Kamis, 16:00 - 17:30 WIB',
                'description' => 'Batch kedua kurikulum periklanan digital dan optimasi channel penjualan TikTok & Instagram.',
            ],
            [
                'name' => 'Batch 1 — Kelas Sore Coding Anak',
                'course_name' => 'Scratch & Logika Berpikir Komputasional Anak',
                'batch_code' => 'BATCH-SCR-001',
                'status' => 'completed',
                'start_date' => now()->subMonths(3)->toDateString(),
                'end_date' => now()->subMonth()->toDateString(),
                'quota' => 25,
                'zoom_link' => 'https://zoom.us/j/81920394819',
                'schedule_info' => 'Selasa & Kamis, 15:30 - 17:00 WIB',
                'description' => 'Seluruh 8 sesi modul Scratch telah rampung. Siswa telah menyelesaikan proyek game dan sertifikat telah dibagikan.',
            ],
            [
                'name' => 'Batch 1 — Fondasi Keuangan Praktis',
                'course_name' => 'Dasar Akuntansi & Literasi Keuangan Praktis',
                'batch_code' => 'BATCH-AKT-001',
                'status' => 'completed',
                'start_date' => now()->subMonths(2)->toDateString(),
                'end_date' => now()->subWeeks(2)->toDateString(),
                'quota' => 40,
                'zoom_link' => 'https://zoom.us/j/87102938491',
                'schedule_info' => 'Rabu & Jumat, 19:00 - 20:30 WIB',
                'description' => 'Program kelas telah selesai sukses dengan 38 siswa lulus sertifikasi uji kompetensi laporan keuangan.',
            ],
        ];

        foreach ($batches as $item) {
            $course = Course::where('name', $item['course_name'])->first()
                ?? Course::first();

            if (! $course) {
                continue;
            }

            Batch::updateOrCreate(
                ['batch_code' => $item['batch_code']],
                [
                    'course_id' => $course->id,
                    'name' => $item['name'],
                    'teacher_id' => $course->teacher_id,
                    'created_by' => $operator->id,
                    'start_date' => $item['start_date'],
                    'end_date' => $item['end_date'],
                    'quota' => $item['quota'],
                    'status' => $item['status'],
                    'zoom_link' => $item['zoom_link'],
                    'schedule_info' => $item['schedule_info'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
