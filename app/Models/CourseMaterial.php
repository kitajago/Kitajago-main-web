<?php

namespace App\Models;

use Database\Factories\CourseMaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'course_id',
    'batch_id',
    'course_session_id',
    'teacher_id',
    'title',
    'type',
    'source',
    'is_annotated',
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

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_annotated' => 'boolean',
        ];
    }

    /** @param array<string, mixed> $attributes */
    public function submitForReview(array $attributes, ?UploadedFile $file, string $status = 'pending', string $source = 'teacher'): void
    {
        $oldPath = $this->file_path;
        if ($file) {
            $attributes['file_path'] = $file->store('course-materials', 'local');
            if (! $attributes['file_path']) {
                throw new \RuntimeException('Penyimpanan berkas gagal.');
            }
            $attributes['file_name'] = $file->getClientOriginalName();
            $attributes['file_size'] = number_format($file->getSize() / 1024, 1, ',', '.').' KB';
        }
        try {
            $this->fill([...$attributes, 'status' => $status, 'source' => $source, 'curator_notes' => null])->saveOrFail();
        } catch (\Throwable $error) {
            if ($file) {
                Storage::disk('local')->delete($attributes['file_path']);
            }
            throw $error;
        }
        if ($file && $oldPath) {
            Storage::disk('local')->delete($oldPath);
        }
    }

    protected static function booted(): void
    {
        static::deleted(function (self $material) {
            if ($material->file_path) {
                Storage::disk('local')->delete($material->file_path);
            }
        });
    }

    public function hasStoredFile(): bool
    {
        return filled($this->file_path) && Storage::disk('local')->exists($this->file_path);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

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

    public function sourceLabel(): string
    {
        return $this->source === 'operator' ? 'Operator' : 'Pengajar';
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
