<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('role', 'teacher')->first();
        $operator = User::where('role', 'operator')->first();
        if (! $teacher || ! $operator) {
            return;
        }

        $questions = [
            ['type' => 'pg', 'prompt' => 'Berapa hasil 12 dibagi 3?', 'options' => ['3', '4', '6', '9'], 'answer_key' => [1], 'explanation' => 'Tiga kelompok yang masing-masing berisi empat benda berjumlah dua belas.'],
            ['type' => 'pgk', 'prompt' => 'Pilih semua bilangan genap.', 'options' => ['4', '7', '12', '15'], 'answer_key' => [0, 2], 'explanation' => 'Bilangan genap habis dibagi dua. Empat dan dua belas memenuhi syarat.'],
        ];

        foreach ($questions as $question) {
            Question::firstOrCreate(['prompt' => $question['prompt'], 'created_by' => $teacher->id], [
                ...$question, 'status' => 'approved', 'reviewed_by' => $operator->id, 'reviewed_at' => now(),
            ]);
        }
    }
}
