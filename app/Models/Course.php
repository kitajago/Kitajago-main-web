<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable(['name', 'category', 'description', 'teacher_id', 'created_by', 'quota', 'price', 'status', 'study_format', 'level', 'service_type'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    public const PrivateServices = [
        'online-exclusive' => ['label' => 'KitaJago Private · Online', 'capacity' => [1, 1]],
        'online-basic' => ['label' => 'KitaJago Team · Online', 'capacity' => [5, 7]],
        'offline-exclusive' => ['label' => 'KitaJago Private · Offline', 'capacity' => [1, 1]],
        'offline-basic' => ['label' => 'KitaJago Team · Offline', 'capacity' => [5, 7]],
        'visit' => ['label' => 'KitaJago Visit / Panggilan', 'capacity' => null],
    ];

    public function serviceLabel(): string
    {
        return self::PrivateServices[$this->service_type]['label'] ?? $this->study_format ?? 'Kelas historis';
    }

    public static function validateCapacity(?string $service, int $quota): void
    {
        $range = self::PrivateServices[$service]['capacity'] ?? null;
        if ($range && ($quota < $range[0] || $quota > $range[1])) {
            throw ValidationException::withMessages(['quota' => $range[0] === $range[1]
                ? 'KitaJago Private hanya memiliki satu kursi per batch.'
                : "Kapasitas KitaJago Team harus antara {$range[0]} dan {$range[1]} siswa."]);
        }
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'price' => 'integer',
        ];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function deleteIfUnused(): bool
    {
        return DB::transaction(function () {
            $course = self::lockForUpdate()->findOrFail($this->id);
            $batches = $course->batches()->lockForUpdate()->get(['id']);
            if ($batches->contains(fn (Batch $batch) => $batch->hasLearningHistory())
                || DB::table('assessment_course')->where('course_id', $course->id)->exists()) {
                return false;
            }

            return (bool) $course->delete();
        }, attempts: 5);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'completed' => 'Selesai',
            default => 'Draft',
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
