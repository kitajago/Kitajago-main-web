<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Data demonstrasi hanya tersedia di lingkungan lokal atau pengujian.');
        }

        $this->call([
            UserSeeder::class,
            CourseSeeder::class,
            BatchSeeder::class,
            CourseSessionSeeder::class,
            CourseMaterialSeeder::class,
            AttendanceSeeder::class,
            QuestionSeeder::class,
            AssessmentSeeder::class,
            LearningProductSeeder::class,
        ]);
    }
}
