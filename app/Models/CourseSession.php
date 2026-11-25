<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\CourseSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'batch_id',
    'title',
    'session_number',
    'date',
    'start_time',
    'end_time',
    'zoom_link',
    'zoom_meeting_id',
    'zoom_passcode',
    'recording_link',
    'teacher_id',
    'created_by',
    'status',
    'attendance_status',
    'attendance_filled_at',
    'attendance_locked_at',
    'description',
    'internal_notes',
])]
class CourseSession extends Model
{
    /** @use HasFactory<CourseSessionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'session_number' => 'integer',
            'attendance_filled_at' => 'datetime',
            'attendance_locked_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class, 'course_session_id')->latest();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'course_session_id');
    }

    public function attendanceRate(): int
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 0;
        }

        $present = $this->attendances()->where('status', 'hadir')->count();

        return (int) round(($present / $total) * 100);
    }

    public function isAttendanceLocked(): bool
    {
        return $this->attendance_status === 'locked' || $this->attendance_locked_at !== null;
    }

    public function attendanceStatusLabel(): string
    {
        return match ($this->attendance_status) {
            'filled' => 'Sudah Diisi',
            'locked' => 'Terkunci',
            default => 'Belum Diisi',
        };
    }

    public function attendanceStatusBadgeClasses(): string
    {
        return match ($this->attendance_status) {
            'filled' => 'bg-secondary-container text-on-secondary-container font-semibold',
            'locked' => 'bg-surface-container-high text-on-surface-variant font-medium',
            default => 'bg-error-container text-error font-bold',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'ongoing' => 'Berlangsung',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Dijadwalkan',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'ongoing' => 'bg-secondary-container text-on-secondary-container font-semibold',
            'completed' => 'bg-jk-lime-20 text-jk-navy font-semibold',
            'cancelled' => 'bg-error-container text-on-error-container font-semibold',
            default => 'bg-surface-container text-on-surface font-medium',
        };
    }

    public function formattedTime(): string
    {
        $start = substr((string) $this->start_time, 0, 5);
        $end = substr((string) $this->end_time, 0, 5);

        return "{$start} - {$end} WIB";
    }

    public function durationMinutes(): int
    {
        try {
            $start = Carbon::parse($this->start_time);
            $end = Carbon::parse($this->end_time);

            return (int) $start->diffInMinutes($end);
        } catch (\Throwable) {
            return 90;
        }
    }
}
