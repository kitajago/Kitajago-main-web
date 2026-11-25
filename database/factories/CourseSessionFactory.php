<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseSession>
 */
class CourseSessionFactory extends Factory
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
            'title' => 'Sesi '.$this->faker->numberBetween(1, 12).': '.$this->faker->sentence(4),
            'session_number' => $this->faker->numberBetween(1, 12),
            'date' => now()->addDays($this->faker->numberBetween(0, 14))->format('Y-m-d'),
            'start_time' => '16:00',
            'end_time' => '17:30',
            'zoom_link' => 'https://zoom.us/j/'.$this->faker->numerify('##########').'?pwd='.$this->faker->lexify('????????'),
            'zoom_meeting_id' => $this->faker->numerify('###-####-####'),
            'zoom_passcode' => $this->faker->bothify('jago####'),
            'recording_link' => null,
            'teacher_id' => User::factory()->state(['role' => 'teacher']),
            'created_by' => User::factory()->state(['role' => 'operator']),
            'status' => 'scheduled',
            'description' => $this->faker->paragraph(),
            'internal_notes' => 'Briefing teknis dan verifikasi materi siap.',
        ];
    }
}
