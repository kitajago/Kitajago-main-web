<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $allRoles = array_keys(User::ROLE_LABELS);
        $schoolRoles = ['participant', 'teacher', 'admin'];
        $accounts = [
            'rapipna19@gmail.com' => ['Rapip', $allRoles],
            'zakyzahran96@gmail.com' => ['Zaky Zahran', $allRoles],
            'kelvinmaulana0123@gmail.com' => ['Kelvin Maulana', $schoolRoles],
            'achmadrochman29@gmail.com' => ['Achmad Rochman', $schoolRoles],
        ];

        $users = [];
        foreach ($accounts as $email => [$name, $roles]) {
            $user = User::firstOrNew(['email' => $email], ['name' => $name, 'role' => 'participant']);

            if (! $user->exists) {
                $password = $this->command?->secret("Kata sandi untuk {$email} (minimal 12 karakter)");
                $credentials = validator(['password' => $password], [
                    'password' => ['required', 'string', 'min:12', 'max:72'],
                ])->validate();
                $user->password = $credentials['password'];
            } elseif (! $user->hasVerifiedEmail() && $user->availableRoles() !== $roles) {
                throw new RuntimeException("Verifikasi email akun {$email} sebelum mengubah aksesnya.");
            }

            $user->role = in_array($user->role, $roles, true) ? $user->role : 'participant';
            $user->additional_roles = array_values(array_diff($roles, [$user->role]));
            $users[] = $user;
        }

        DB::transaction(function () use ($users): void {
            foreach ($users as $user) {
                $user->saveOrFail();
            }
        });

        $this->command?->info('Empat akun multi-role sudah disiapkan.');
    }
}
