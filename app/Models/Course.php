<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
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

    public const DefaultLevels = [
        'SD',
        'SMP',
        'SMA/SMK',
        'Mahasiswa',
        'Umum',
    ];

    /**
     * @return array<string, array{label: string, capacity: array{0: int, 1: int}|null}>
     */
    public static function allServices(): array
    {
        $services = self::PrivateServices;
        if (! Schema::hasTable('portal_settings')) {
            return $services;
        }

        $raw = DB::table('portal_settings')->where('key', 'custom_course_services')->value('value');
        $custom = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($custom)) {
            foreach ($custom as $key => $item) {
                if (! is_string($key) || ! is_array($item) || ! filled($item['label'] ?? null)) {
                    continue;
                }
                $capacity = $item['capacity'] ?? null;
                $services[$key] = [
                    'label' => (string) $item['label'],
                    'capacity' => is_array($capacity) && count($capacity) === 2
                        ? [(int) $capacity[0], (int) $capacity[1]]
                        : null,
                ];
            }
        }

        return $services;
    }

    public static function addCustomService(string $label, ?int $minCapacity = null, ?int $maxCapacity = null): string
    {
        $cleanLabel = trim($label);
        $key = Str::slug($cleanLabel);
        if ($key === '') {
            throw ValidationException::withMessages(['newServiceLabel' => 'Nama layanan/program tidak valid.']);
        }

        $services = self::allServices();
        if (array_key_exists($key, $services)) {
            return $key;
        }

        $raw = DB::table('portal_settings')->where('key', 'custom_course_services')->value('value');
        $custom = is_string($raw) ? (json_decode($raw, true) ?: []) : [];

        $capacity = null;
        if ($maxCapacity !== null && $maxCapacity > 0) {
            $min = ($minCapacity !== null && $minCapacity > 0) ? min($minCapacity, $maxCapacity) : $maxCapacity;
            $capacity = [$min, $maxCapacity];
        }

        $custom[$key] = [
            'label' => $cleanLabel,
            'capacity' => $capacity,
        ];

        DB::table('portal_settings')->upsert([
            ['key' => 'custom_course_services', 'value' => json_encode($custom, JSON_UNESCAPED_UNICODE)],
        ], ['key'], ['value']);

        return $key;
    }

    /**
     * @return list<string>
     */
    public static function allLevels(): array
    {
        $levels = self::DefaultLevels;
        if (! Schema::hasTable('portal_settings')) {
            return $levels;
        }

        $raw = DB::table('portal_settings')->where('key', 'custom_course_levels')->value('value');
        $custom = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($custom)) {
            foreach ($custom as $level) {
                $clean = trim((string) $level);
                if ($clean !== '' && ! in_array($clean, $levels, true)) {
                    $levels[] = $clean;
                }
            }
        }

        return $levels;
    }

    public static function addCustomLevel(string $level): string
    {
        $clean = trim($level);
        if ($clean === '') {
            throw ValidationException::withMessages(['newLevelName' => 'Nama tingkat/jenjang wajib diisi.']);
        }

        if (in_array($clean, self::allLevels(), true)) {
            return $clean;
        }

        $raw = DB::table('portal_settings')->where('key', 'custom_course_levels')->value('value');
        $custom = is_string($raw) ? (json_decode($raw, true) ?: []) : [];
        $custom[] = $clean;

        DB::table('portal_settings')->upsert([
            ['key' => 'custom_course_levels', 'value' => json_encode(array_values(array_unique($custom)), JSON_UNESCAPED_UNICODE)],
        ], ['key'], ['value']);

        return $clean;
    }

    public function serviceLabel(): string
    {
        return self::allServices()[$this->service_type]['label'] ?? $this->study_format ?? 'Kelas historis';
    }

    public static function validateCapacity(?string $service, int $quota): void
    {
        $range = self::allServices()[$service]['capacity'] ?? null;
        if ($range && ($quota < $range[0] || $quota > $range[1])) {
            throw ValidationException::withMessages(['quota' => $range[0] === $range[1]
                ? "Layanan ini hanya memiliki {$range[0]} kursi per batch."
                : "Kapasitas layanan ini harus antara {$range[0]} dan {$range[1]} siswa."]);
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

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_teacher')->orderBy('name');
    }

    /**
     * @return Collection<int, User>
     */
    public function assignedTeachers(): Collection
    {
        $assigned = $this->relationLoaded('teachers') ? $this->teachers : $this->teachers()->get();
        if ($assigned->isNotEmpty()) {
            return $assigned;
        }

        $primary = $this->relationLoaded('teacher') ? $this->teacher : $this->teacher()->first();

        return $primary ? collect([$primary]) : collect();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class)->latest();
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
