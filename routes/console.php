<?php

use App\Models\AssessmentAttempt;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('kitajago:finalize-tryouts', function (): void {
    AssessmentAttempt::query()->whereNull('submitted_at')->where('expires_at', '<=', now())
        ->eachById(fn (AssessmentAttempt $attempt) => $attempt->finalizeExpired());
})->purpose('Rekap jawaban tryout yang sudah habis waktunya');

Schedule::command('kitajago:finalize-tryouts')->everyMinute();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('kitajago:admin {email} {name}', function (): int {
    $data = ['email' => $this->argument('email'), 'name' => $this->argument('name'), 'password' => $this->secret('Kata sandi (minimal 12 karakter)')];
    $validator = validator($data, ['email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'name' => ['required', 'string', 'max:255'], 'password' => ['required', 'string', 'min:12']]);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }
    $admin = new User([...$validator->validated(), 'role' => 'admin']);
    $admin->email_verified_at = now();
    $admin->saveOrFail();
    $this->info('Akun admin dibuat.');

    return 0;
})->purpose('Buat akun administrator Kitajago');
