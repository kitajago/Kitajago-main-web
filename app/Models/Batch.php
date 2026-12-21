<?php

namespace App\Models;

use Database\Factories\BatchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'course_id',
    'name',
    'batch_code',
    'teacher_id',
    'created_by',
    'start_date',
    'end_date',
    'quota',
    'status',
    'zoom_link',
    'schedule_info',
    'description', 'price', 'group_url', 'operator_id',
    'batch_number', 'requires_attendance', 'course_plan_url',
])]
class Batch extends Model
{
    /** @use HasFactory<BatchFactory> */
    use HasFactory;

    protected $attributes = ['requires_attendance' => true];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
            'batch_number' => 'integer',
            'requires_attendance' => 'boolean',
        ];
    }

    public function scopeOpenForEnrollment(Builder $query): Builder
    {
        return $query->whereIn('status', ['upcoming', 'active'])
            ->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', now('Asia/Jakarta')->toDateString()))
            ->whereHas('course', fn ($q) => $q->where('status', 'active')
                ->where(fn ($service) => $service->whereNull('service_type')->orWhere('service_type', '!=', 'visit')));
    }

    public function isOpenForEnrollment(): bool
    {
        return in_array($this->status, ['upcoming', 'active'], true)
            && (! $this->end_date || $this->end_date->toDateString() >= now('Asia/Jakarta')->toDateString())
            && $this->course->status === 'active' && $this->course->service_type !== 'visit';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function availableSeats(): int
    {
        $enrolled = $this->students_count ?? $this->students()->count();
        $reserved = $this->reserved_count ?? $this->orders()->pending()->count();

        return max(0, $this->quota - $enrolled - $reserved);
    }

    public function fee(): int
    {
        return (int) ($this->price ?? $this->course->price);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CourseSession::class, 'batch_id')->orderBy('date')->orderBy('start_time');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class, 'batch_id')->latest();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'batch_students')
            ->withPivot(['student_id_number', 'status', 'final_score', 'testimonial', 'testimonial_published_at'])
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'batch_id');
    }

    public function hasLearningHistory(): bool
    {
        return $this->orders()->exists() || $this->students()->exists() || $this->materials()->exists()
            || $this->attendances()->exists() || $this->sessions()->where('status', 'completed')->exists()
            || DB::table('assessment_batch')->where('batch_id', $this->id)->exists()
            || DB::table('assessment_attempts')->where('batch_id', $this->id)->exists();
    }

    public function deleteIfUnused(): bool
    {
        return DB::transaction(function () {
            $batch = self::lockForUpdate()->findOrFail($this->id);

            return ! $batch->hasLearningHistory() && $batch->delete();
        }, attempts: 5);
    }

    public function averageAttendanceRate(): int
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 0;
        }

        $present = $this->attendances()->where('status', 'hadir')->count();

        return (int) round(($present / $total) * 100);
    }

    public function unfilledCompletedSessionsCount(): int
    {
        if (! $this->requires_attendance) {
            return 0;
        }

        return $this->sessions()
            ->where('status', 'completed')
            ->where(function ($q) {
                $q->whereNull('attendance_status')
                    ->orWhere('attendance_status', 'unfilled');
            })
            ->count();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Berjalan',
            'completed' => 'Selesai',
            default => 'Akan Datang',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'active' => 'bg-jk-lime text-on-secondary-fixed font-bold',
            'completed' => 'bg-surface-container text-on-surface font-semibold',
            default => 'bg-surface-container-high text-on-surface-variant font-medium',
        };
    }

    public function progressPercentage(): int
    {
        $total = $this->sessions->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $this->sessions->where('status', 'completed')->count();

        return (int) round(($completed / $total) * 100);
    }

    public function nextSession(): ?CourseSession
    {
        return $this->sessions
            ->whereIn('status', ['ongoing', 'scheduled'])
            ->sortBy('date')
            ->first();
    }

    public function formattedPeriod(): string
    {
        if ($this->start_date && $this->end_date) {
            return $this->start_date->format('d M Y').' – '.$this->end_date->format('d M Y');
        }

        if ($this->start_date) {
            return 'Mulai '.$this->start_date->format('d M Y');
        }

        return 'Jadwal belum ditentukan';
    }
}
