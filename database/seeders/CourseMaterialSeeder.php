<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\CourseMaterial;
use Illuminate\Database\Seeder;

class CourseMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $batches = Batch::with(['sessions', 'teacher'])->get();

        if ($batches->isEmpty()) {
            return;
        }

        foreach ($batches as $batch) {
            $teacherId = $batch->teacher_id;
            if (! $teacherId) {
                continue;
            }

            $sessions = $batch->sessions;
            $firstSession = $sessions->first();
            $secondSession = $sessions->skip(1)->first();

            CourseMaterial::create([
                'batch_id' => $batch->id,
                'course_session_id' => $firstSession?->id,
                'teacher_id' => $teacherId,
                'title' => 'Slide Presentasi: Pengantar & Silabus '.$batch->name,
                'type' => 'slide',
                'description' => 'Materi slide pengenalan modul, silabus pembelajaran, dan aturan kelas webinar.',
                'file_path' => 'materials/slide-pengantar.pdf',
                'file_name' => 'Slide-Pengantar-Silabus.pdf',
                'file_size' => '3.5 MB',
                'external_link' => 'https://slides.google.com/sample',
                'status' => 'approved',
                'curator_notes' => 'Materi telah disetujui kurator kurikulum.',
            ]);

            CourseMaterial::create([
                'batch_id' => $batch->id,
                'course_session_id' => $secondSession?->id,
                'teacher_id' => $teacherId,
                'title' => 'Panduan Praktik & Lembar Kerja: '.$batch->name,
                'type' => 'worksheet',
                'description' => 'Lembar kerja latihan mandiri dan panduan langkah demi langkah untuk siswa.',
                'file_path' => 'materials/lembar-kerja.pdf',
                'file_name' => 'Lembar-Kerja-Praktik.pdf',
                'file_size' => '2.1 MB',
                'external_link' => null,
                'status' => 'approved',
                'curator_notes' => 'Disetujui untuk digunakan di sesi kelas.',
            ]);

            CourseMaterial::create([
                'batch_id' => $batch->id,
                'course_session_id' => null,
                'teacher_id' => $teacherId,
                'title' => 'Starter Kit & Repositori Proyek Akhir',
                'type' => 'code',
                'description' => 'Berkas starter code template untuk pengerjaan proyek akhir kelas.',
                'file_path' => 'materials/starter-kit.zip',
                'file_name' => 'Starter-Kit-Template.zip',
                'file_size' => '8.4 MB',
                'external_link' => 'https://github.com/kitajago/sample-starter',
                'status' => 'pending',
                'curator_notes' => null,
            ]);
        }
    }
}
