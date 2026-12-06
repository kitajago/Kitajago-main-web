<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'batch_id' => Batch::factory(),
            'course_name' => fn (array $attributes) => Batch::findOrFail($attributes['batch_id'])->course->name,
            'batch_name' => fn (array $attributes) => Batch::findOrFail($attributes['batch_id'])->name,
            'amount' => fn (array $attributes) => Batch::findOrFail($attributes['batch_id'])->fee(),
            'expires_at' => now()->addDay(),
            'status' => 'pending',
        ];
    }
}
