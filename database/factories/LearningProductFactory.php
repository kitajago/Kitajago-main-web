<?php

namespace Database\Factories;

use App\Models\LearningProduct;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<LearningProduct> */
class LearningProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'created_by' => User::factory()->state(['role' => 'operator']),
            'title' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'kind' => 'tbl',
        ];
    }
}
