<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'admin' => ['label' => 'Admin', 'count' => 1],
            'teacher' => ['label' => 'Teacher', 'count' => 5],
            'operator' => ['label' => 'Operator', 'count' => 2],
            'participant' => ['label' => 'Participant', 'count' => 10],
        ];

        foreach ($roles as $role => $config) {
            for ($index = 1; $index <= $config['count']; $index++) {
                $email = $config['count'] === 1
                    ? "{$role}@kitajago.id"
                    : "{$role}{$index}@kitajago.id";

                $name = $config['count'] === 1
                    ? "{$config['label']} KitaJago"
                    : "{$config['label']} {$index}";

                $user = User::query()->firstOrNew(['email' => $email]);
                $user->forceFill([
                    'name' => $name,
                    'phone_number' => fake()->numerify('08##########'),
                    'password' => 'password',
                    'role' => $role,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            }
        }
    }
}
