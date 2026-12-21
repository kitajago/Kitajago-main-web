<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

#[Fillable(['name', 'email', 'phone_number', 'password', 'role', 'education', 'birth_date', 'guardian_name', 'guardian_phone', 'avatar_path', 'invited_at', 'activated_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_LABELS = [
        'participant' => 'Peserta Belajar',
        'teacher' => 'Guru / Pengajar',
        'admin' => 'Admin Kitajago',
        'operator' => 'Operator Operasional',
    ];

    /** @return list<string> */
    public function availableRoles(): array
    {
        return array_values(array_intersect(array_keys(self::ROLE_LABELS), [$this->role, ...($this->additional_roles ?? [])]));
    }

    #[Scope]
    protected function withRole(Builder $query, string $role): void
    {
        $query->where(fn (Builder $users) => $users->where($users->qualifyColumn('role'), $role)
            ->orWhereJsonContains($users->qualifyColumn('additional_roles'), $role));
    }

    public static function existsWithRole(string $role): Exists
    {
        return Rule::exists(self::class, 'id')
            ->where(fn ($users) => $users->whereIn('id', self::query()->withRole($role)->select('id')));
    }

    public function activeRole(): string
    {
        $role = session('active_role.'.$this->getKey());

        return in_array($role, $this->availableRoles(), true) ? $role : ($this->role ?? 'participant');
    }

    /**
     * Check the active role for authorization.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->activeRole(), $roles, true);
    }

    /**
     * Get the dashboard route name for the user's role.
     */
    public function dashboardRoute(): string
    {
        $role = $this->activeRole();

        return isset(self::ROLE_LABELS[$role]) ? $role.'.dashboard' : 'participant.dashboard';
    }

    public function loginRedirect(): RedirectResponse
    {
        session()->forget('active_role.'.$this->getKey());
        $dashboard = route($this->dashboardRoute());

        if (count($this->availableRoles()) > 1) {
            session()->forget('url.intended');

            return redirect($dashboard)->with('show_modules', true);
        }

        return $this->hasRole('participant') ? redirect()->intended($dashboard) : redirect($dashboard);
    }

    /**
     * Get the human-readable label for the user's role.
     */
    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->activeRole()] ?? self::ROLE_LABELS['participant'];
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
        return $this->hasRole('admin') ? 'admin.'.str_replace('class.', 'course.', $screen) : 'operator.'.$screen;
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
            'additional_roles' => 'array',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
