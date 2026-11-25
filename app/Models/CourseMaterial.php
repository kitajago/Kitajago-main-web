<?php

namespace App\Models;

use Database\Factories\CourseMaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'batch_id',
    'course_session_id',
    'teacher_id',
    'title',
    'type',
    'description',
    'file_path',
    'file_name',
    'file_size',
    'external_link',
    'status',
    'curator_notes',
])]
class CourseMaterial extends Model
{
    /** @use HasFactory<CourseMaterialFactory> */
    use HasFactory;

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CourseSession::class, 'course_session_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'slide' => 'Slide Presentasi',
            'video' => 'Video Tutorial',
            'code' => 'Starter Code',
            'worksheet' => 'Lembar Kerja',
            default => 'Dokumen Panduan',
        };
    }

    public function typeIcon(): string
    {
        return match ($this->type) {
            'slide' => 'slideshow',
            'video' => 'videocam',
            'code' => 'folder_zip',
            'worksheet' => 'assignment',
            default => 'menu_book',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui',
            'revision' => 'Perlu Revisi',
            default => 'Menunggu Review',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'approved' => 'bg-jk-lime-20 text-jk-navy font-semibold',
            'revision' => 'bg-error-container text-on-error-container font-semibold',
            default => 'bg-surface-container-high text-on-surface-variant font-medium',
        };
    }
}
