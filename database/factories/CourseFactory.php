<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $operator = User::where('role', 'operator')->inRandomOrder()->first()
            ?? User::factory()->create(['role' => 'operator']);

        $teacher = User::where('role', 'teacher')->inRandomOrder()->first();

        return [
            'name' => $this->faker->words(3, true).' '.$this->faker->randomElement(['Dasar', 'Lanjutan', 'Starter', 'Intensif']),
            'category' => $this->faker->randomElement(['Teknologi', 'Sains', 'Matematika', 'Komputer', 'Bahasa']),
            'description' => $this->faker->paragraph(),
            'teacher_id' => $teacher?->id,
            'created_by' => $operator->id,
            'quota' => $this->faker->numberBetween(20, 50),
            'price' => $this->faker->randomElement([450000, 500000, 600000, 750000, 900000]),
            'status' => $this->faker->randomElement(['draft', 'active', 'completed']),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }
}
