<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'phone_number', 'password', 'role', 'education', 'birth_date', 'guardian_name', 'guardian_phone', 'avatar_path', 'invited_at', 'activated_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Check whether the user has one of the given roles.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Get the dashboard route name for the user's role.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'teacher' => 'teacher.dashboard',
            'operator' => 'operator.dashboard',
            default => 'participant.dashboard',
        };
    }

    /**
     * Get the human-readable label for the user's role.
     */
    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Admin Kitajago',
            'teacher' => 'Guru / Pengajar',
            'operator' => 'Operator Operasional',
            default => 'Peserta Belajar',
        };
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class, 'teacher_id');
    }

    public function courseSessions(): HasMany
    {
        return $this->hasMany(CourseSession::class, 'teacher_id');
    }

    public function courseMaterials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class, 'teacher_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'user_id');
    }

    public function managementRoute(string $screen): string
    {
        return $this->role === 'admin' ? 'admin.'.str_replace('class.', 'course.', $screen) : 'operator.'.$screen;
    }

    public function sendLoginChallenge(bool $remember): void
    {
        $code = (string) random_int(100000, 999999);
        $challenge = Str::random(48);
        Cache::put('login-code:'.$challenge, [$this->id, Hash::make($code), $remember, hash('sha256', $this->password)], now()->addMinutes(10));
        session()->put('login_challenge', $challenge);
        Mail::raw('Kode masuk Kitajago: '.$code.'. Berlaku 10 menit.', fn ($message) => $message->to($this->email)->subject('Kode masuk Kitajago'));
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function enrolledBatches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'batch_students')
            ->withPivot(['student_id_number', 'status', 'final_score', 'testimonial', 'testimonial_published_at'])
            ->withTimestamps();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
