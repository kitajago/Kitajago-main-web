<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first()
            ?? User::factory()->create(['role' => 'operator', 'email' => 'operator1@kitajago.id']);

        $teachers = User::where('role', 'teacher')->get();

        $courses = [
            [
                'name' => 'Web Development Dasar dengan Laravel',
                'category' => 'Teknologi',
                'description' => 'Mempelajari fondasi pengembangan aplikasi web modern menggunakan Laravel, Blade, Tailwind CSS, dan pengantar Livewire. Cocok untuk pemula yang ingin menjadi fullstack web developer.',
                'quota' => 40,
                'price' => 750000,
                'status' => 'active',
                'teacher_idx' => 0,
            ],
            [
                'name' => 'Matematika & Logika Asesmen Nasional',
                'category' => 'Matematika',
                'description' => 'Penguatan konsep numerasi terapan, penalaran matematis, pemecahan masalah kontekstual, dan strategi pengerjaan soal asesmen kompetensi minimum nasional tingkat SMP/SMA.',
                'quota' => 50,
                'price' => 500000,
                'status' => 'active',
                'teacher_idx' => 1,
            ],
            [
                'name' => 'Robotik & IoT Starter untuk Remaja',
                'category' => 'Teknologi',
                'description' => 'Eksplorasi mikrokontroler ESP32, sensor pintar, otomasi perangkat rumah, dan integrasi cloud IoT interaktif. Kelas hands-on dengan kit perangkat keras mandiri.',
                'quota' => 30,
                'price' => 900000,
                'status' => 'active',
                'teacher_idx' => 2,
            ],
            [
                'name' => 'Bahasa Inggris Percakapan & Public Speaking',
                'category' => 'Bahasa',
                'description' => 'Pelatihan intensif speaking, pronunciation, debate, serta teknik presentasi percaya diri di depan audiens internasional bersama mentor profesional bersertifikat.',
                'quota' => 35,
                'price' => 600000,
                'status' => 'active',
                'teacher_idx' => 3,
            ],
            [
                'name' => 'UI/UX Design Fundamental dengan Figma',
                'category' => 'Desain & Kreatif',
                'description' => 'Belajar riset pengguna, wireframing, design system berbasis Material Design, auto-layout, interactive prototyping, dan usability testing produk digital modern.',
                'quota' => 45,
                'price' => 650000,
                'status' => 'active',
                'teacher_idx' => 4,
            ],
            [
                'name' => 'Sains Terpadu & Eksperimen Praktikum',
                'category' => 'Sains',
                'description' => 'Modul praktikum sains interaktif yang mencakup fisika mekanika, biologi lingkungan, dan reaksi kimia aman sehari-hari untuk merangsang rasa ingin tahu ilmiah siswa.',
                'quota' => 30,
                'price' => 550000,
                'status' => 'draft',
                'teacher_idx' => 1,
            ],
            [
                'name' => 'Pemrograman Python untuk Data Science',
                'category' => 'Teknologi',
                'description' => 'Dasar-dasar sintaksis Python, manipulasi data tabular dengan Pandas & NumPy, visualisasi data analitik Matplotlib, serta pengantar algoritma machine learning pemula.',
                'quota' => 35,
                'price' => 850000,
                'status' => 'draft',
                'teacher_idx' => 0,
            ],
            [
                'name' => 'Digital Marketing & Strategi Media Sosial',
                'category' => 'Bisnis & Karir',
                'description' => 'Panduan praktis copywriting, strategi kampanye digital berbasis TikTok & Instagram Ads, SEO on-page, dan optimasi konversi penjualan produk bagi wirausahawan muda.',
                'quota' => 50,
                'price' => 450000,
                'status' => 'draft',
                'teacher_idx' => 3,
            ],
            [
                'name' => 'Scratch & Logika Berpikir Komputasional Anak',
                'category' => 'Komputer',
                'description' => 'Pengenalan algoritma pemrograman visual berbasis blok grafis Scratch untuk anak usia 8-14 tahun guna melatih logika sekuensial, animasi kreatif, dan pembuatan game sederhana.',
                'quota' => 25,
                'price' => 400000,
                'status' => 'completed',
                'teacher_idx' => 2,
            ],
            [
                'name' => 'Dasar Akuntansi & Literasi Keuangan Praktis',
                'category' => 'Bisnis & Karir',
                'description' => 'Pemahaman dasar pembukuan jurnal keuangan, laporan laba rugi, manajemen arus kas pribadi dan UMKM, serta perencanaan anggaran investasi cerdas.',
                'quota' => 40,
                'price' => 500000,
                'status' => 'completed',
                'teacher_idx' => 4,
            ],
        ];

        foreach ($courses as $item) {
            $teacher = $teachers->get($item['teacher_idx']) ?? $teachers->first();

            Course::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'teacher_id' => $teacher?->id,
                    'created_by' => $operator->id,
                    'quota' => $item['quota'],
                    'price' => $item['price'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}
