<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Batch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AssessmentAttempt> */
class AssessmentAttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'assessment_id' => Assessment::factory(),
            'user_id' => User::factory()->state(['role' => 'participant']),
            'batch_id' => Batch::factory(),
            'sequence' => 1,
            'started_at' => now(),
            'total_questions' => 1,
        ];
    }
}
