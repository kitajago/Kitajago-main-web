<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Batch;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_session_id' => CourseSession::factory(),
            'batch_id' => function (array $attributes) {
                return CourseSession::find($attributes['course_session_id'])?->batch_id ?? Batch::factory();
            },
            'user_id' => User::factory()->create(['role' => 'participant'])->id,
            'status' => fake()->randomElement(['hadir', 'hadir', 'hadir', 'izin', 'sakit', 'alpa']),
            'notes' => fake()->boolean(30) ? fake()->sentence(4) : null,
            'recorded_by' => null,
            'recorded_at' => now(),
        ];
    }
}
