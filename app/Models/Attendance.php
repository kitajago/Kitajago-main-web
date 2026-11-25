<?php

namespace App\Models;

use Database\Factories\AttendanceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'course_session_id',
    'batch_id',
    'user_id',
    'status',
    'notes',
    'recorded_by',
    'recorded_at',
])]
class Attendance extends Model
{
    /** @use HasFactory<AttendanceFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CourseSession::class, 'course_session_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpa' => 'Alpa',
            default => 'Belum Diisi',
        };
    }

    public function statusShortCode(): string
    {
        return match ($this->status) {
            'hadir' => 'H',
            'izin' => 'I',
            'sakit' => 'S',
            'alpa' => 'A',
            default => '-',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'hadir' => 'bg-[#ecfdf5] text-[#047857] border border-[#a7f3d0]',
            'izin' => 'bg-[#fef3c7] text-[#b45309] border border-[#fde68a]',
            'sakit' => 'bg-[#eff6ff] text-[#1d4ed8] border border-[#bfdbfe]',
            'alpa' => 'bg-[#fef2f2] text-[#b91c1c] border border-[#fecaca]',
            default => 'bg-surface-container-high text-on-surface-variant border border-dashed border-outline',
        };
    }
}
