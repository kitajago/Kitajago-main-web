<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Batch;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first();
        $batch = Batch::has('students')->where('status', 'active')->first();
        $practiceQuestion = Question::usable('practice')->where('prompt', 'Berapa hasil 12 dibagi 3?')->first();
        $examQuestion = Question::usable('exam')->where('prompt', 'Pilih semua bilangan genap.')->first();
        if (! $operator || ! $batch || ! $practiceQuestion || ! $examQuestion) {
            return;
        }

        $practice = Assessment::firstOrCreate(['created_by' => $operator->id, 'title' => 'Demo latihan pembagian'], [
            'kind' => 'practice', 'status' => 'released', 'released_at' => now(),
        ]);
        if ($practice->wasRecentlyCreated) {
            $practice->batches()->attach($batch);
            $practice->questions()->attach($practiceQuestion, ['position' => 1]);
        }

        $exam = Assessment::firstOrCreate(['created_by' => $operator->id, 'title' => 'Demo tryout numerasi'], [
            'kind' => 'exam', 'status' => 'released', 'released_at' => now(), 'deadline' => now()->addWeek(),
            'duration_minutes' => 30, 'participant_mode' => 'batch',
        ]);
        if ($exam->wasRecentlyCreated) {
            $exam->batches()->attach($batch);
            $exam->participants()->attach($batch->students()->pluck('users.id'));
            $exam->questions()->attach($examQuestion, ['position' => 1]);
        }
    }
}
