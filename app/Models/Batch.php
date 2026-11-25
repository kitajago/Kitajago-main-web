<?php

namespace App\Models;

use Database\Factories\BatchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    'description',
])]
class Batch extends Model
{
    /** @use HasFactory<BatchFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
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
            ->withPivot(['student_id_number', 'status'])
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'batch_id');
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
