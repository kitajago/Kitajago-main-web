<?php

namespace Database\Seeders;

use App\Models\Assessment;
use Illuminate\Database\Seeder;

class AssessmentAttemptSeeder extends Seeder
{
    public function run(): void
    {
        $practice = Assessment::where('kind', 'practice')->where('title', 'Demo latihan pembagian')->first();
        $batch = $practice?->batches()->first();
        $student = $batch?->students()->where('role', 'participant')->orderBy('users.id')->first();
        $question = $practice?->questions()->first();
        if (! $student || ! $question || $practice->attempts()->where('user_id', $student->id)->exists()) {
            return;
        }

        $attempt = $practice->startAttempt($student, $batch);
        $attempt->saveSelection($student, $question->id, $question->answer_key);
        $attempt->finish($student);
    }
}
