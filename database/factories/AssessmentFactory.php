<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Assessment> */
class AssessmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::factory()->state(['role' => 'operator']),
            'kind' => 'practice',
            'title' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'status' => 'pending',
        ];
    }

    public function exam(): static
    {
        return $this->state([
            'kind' => 'exam',
            'deadline' => now()->addHour(),
            'duration_minutes' => 30,
            'participant_mode' => 'manual',
        ]);
    }

    public function released(): static
    {
        return $this->state(['status' => 'released', 'released_at' => now()]);
    }
}
