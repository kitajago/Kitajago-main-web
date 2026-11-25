<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Batch>
 */
class BatchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $operator = User::where('role', 'operator')->inRandomOrder()->first()
            ?? User::factory()->create(['role' => 'operator']);

        $teacher = User::where('role', 'teacher')->inRandomOrder()->first();

        $course = Course::inRandomOrder()->first()
            ?? Course::factory()->create(['created_by' => $operator->id]);

        $batchNumber = $this->faker->numberBetween(1, 10);

        return [
            'course_id' => $course->id,
            'name' => "Batch {$batchNumber} — ".$this->faker->randomElement(['Reguler Sore', 'Weekend Intensif', 'Kelas Pagi', 'Fast Track']),
            'batch_code' => 'BATCH-'.strtoupper($this->faker->lexify('???')).'-'.str_pad((string) $batchNumber, 3, '0', STR_PAD_LEFT),
            'teacher_id' => $teacher?->id,
            'created_by' => $operator->id,
            'start_date' => now()->addDays($this->faker->numberBetween(1, 10)),
            'end_date' => now()->addDays($this->faker->numberBetween(30, 60)),
            'quota' => $this->faker->numberBetween(20, 50),
            'status' => $this->faker->randomElement(['upcoming', 'active', 'completed']),
            'zoom_link' => 'https://zoom.us/j/'.$this->faker->numerify('##########'),
            'schedule_info' => $this->faker->randomElement(['Senin & Rabu, 19:30 WIB', 'Sabtu & Minggu, 10:00 WIB', 'Selasa & Kamis, 16:00 WIB']),
            'description' => $this->faker->paragraph(),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function upcoming(): static
    {
        return $this->state(['status' => 'upcoming']);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }
}
