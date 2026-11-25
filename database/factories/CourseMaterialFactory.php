<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseMaterial>
 */
class CourseMaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'batch_id' => Batch::factory(),
            'course_session_id' => null,
            'teacher_id' => User::factory()->state(['role' => 'teacher']),
            'title' => 'Modul: '.$this->faker->sentence(3),
            'type' => $this->faker->randomElement(['document', 'slide', 'video', 'code', 'worksheet']),
            'description' => $this->faker->paragraph(),
            'file_path' => 'materials/sample-document.pdf',
            'file_name' => 'Modul-Belajar-'.$this->faker->slug(2).'.pdf',
            'file_size' => $this->faker->randomFloat(1, 1, 20).' MB',
            'external_link' => 'https://drive.google.com/sample',
            'status' => 'approved',
            'curator_notes' => null,
        ];
    }
}
