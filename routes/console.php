<?php

use App\Models\AssessmentAttempt;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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

Artisan::command('kitajago:demo-module-users {--password-stdin : Baca kata sandi dari stdin}', function (): int {
    if (! app()->environment('local', 'testing')) {
        $this->error('Akun contoh hanya tersedia di lingkungan lokal atau pengujian.');

        return 1;
    }

    $accounts = [
        'rapipna19@gmail.com' => 'Rapip',
        'zakyzahran96@gmail.com' => 'Zaky Zahran',
    ];

    if (User::whereIn('email', array_keys($accounts))->exists()) {
        $this->error('Email akun contoh sudah terdaftar.');

        return 1;
    }

    $password = $this->option('password-stdin')
        ? rtrim((string) fgets(STDIN), "\r\n")
        : $this->secret('Kata sandi akun contoh (minimal 10 karakter)');
    $validator = validator(['password' => $password], ['password' => ['required', 'string', 'min:10', 'max:72']]);

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    DB::transaction(function () use ($accounts, $password): void {
        foreach ($accounts as $email => $name) {
            $user = new User(['email' => $email, 'name' => $name, 'password' => $password, 'role' => 'participant']);
            $user->additional_roles = ['admin', 'operator'];
            $user->email_verified_at = now();
            $user->saveOrFail();
        }
    });

    $this->info('Dua akun contoh dengan modul Siswa, Admin, dan Operator dibuat.');

    return 0;
})->purpose('Buat dua akun contoh untuk pengujian modul Kitajago');
