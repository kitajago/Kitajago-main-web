<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Question> */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::factory()->state(['role' => 'teacher']),
            'type' => 'pg',
            'prompt' => fake()->sentence(),
            'options' => ['2', '4', '8', '16'],
            'answer_key' => [1],
            'explanation' => 'Dua tambah dua sama dengan empat.',
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state([
            'status' => 'approved',
            'reviewed_by' => User::factory()->state(['role' => 'operator']),
            'reviewed_at' => now(),
        ]);
    }
}
