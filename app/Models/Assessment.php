<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable(['created_by', 'reviewed_by', 'course_session_id', 'kind', 'title', 'description', 'status', 'review_notes', 'reviewed_at', 'released_at', 'deadline', 'duration_minutes', 'participant_mode'])]
class Assessment extends Model
{
    use HasFactory;

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class)->orderByPivot('position');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CourseSession::class, 'course_session_id');
    }

    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'assessment_participants');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    public function isExam(): bool
    {
        return $this->kind === 'exam';
    }

    public function scopeForStudent(Builder $query, User $student, Batch $batch): Builder
    {
        return $query->where('status', 'released')->where(function (Builder $query) use ($student, $batch) {
            $query->where(fn (Builder $practice) => $practice->where('kind', 'practice')->where(
                fn (Builder $access) => $access->whereHas('batches', fn (Builder $batches) => $batches->whereKey($batch->id))
                    ->orWhereHas('courses', fn (Builder $courses) => $courses->whereKey($batch->course_id))
            ))->orWhere(fn (Builder $exam) => $exam->where('kind', 'exam')
                ->whereHas('batches', fn (Builder $batches) => $batches->whereKey($batch->id))
                ->whereHas('participants', fn (Builder $participants) => $participants->whereKey($student->id)));
        });
    }

    public function canBeTakenBy(User $student, Batch $batch): bool
    {
        return $student->hasRole('participant')
            && $student->enrolledBatches()->whereKey($batch->id)->exists()
            && self::query()->whereKey($this->id)->forStudent($student, $batch)->exists();
    }

    public function startAttempt(User $student, Batch $batch): AssessmentAttempt
    {
        return DB::transaction(function () use ($student, $batch) {
            $assessment = self::query()->lockForUpdate()->findOrFail($this->id);
            abort_unless($assessment->canBeTakenBy($student, $batch), 403);

            $previous = $assessment->attempts()->where('user_id', $student->id)->latest('sequence')->first();
            if ($previous && ($assessment->isExam() || ! $previous->submitted_at)) {
                return $previous;
            }

            $started = now();
            if ($assessment->deadline && $started->gte($assessment->deadline)) {
                throw ValidationException::withMessages(['assessment' => 'Tenggat tryout sudah lewat.']);
            }

            return $assessment->attempts()->create([
                'user_id' => $student->id,
                'batch_id' => $batch->id,
                'sequence' => ($previous?->sequence ?? 0) + 1,
                'started_at' => $started,
                'expires_at' => $assessment->isExam() ? $started->copy()->addMinutes($assessment->duration_minutes)->min($assessment->deadline) : null,
                'total_questions' => $assessment->questions()->count(),
            ]);
        }, attempts: 5);
    }

    protected function casts(): array
    {
        return ['deadline' => 'datetime', 'reviewed_at' => 'datetime', 'released_at' => 'datetime', 'duration_minutes' => 'integer'];
    }
}
