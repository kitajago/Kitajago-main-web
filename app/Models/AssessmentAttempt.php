<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

#[Fillable(['user_id', 'batch_id', 'sequence', 'started_at', 'expires_at', 'submitted_at', 'correct_count', 'total_questions', 'timed_out'])]
class AssessmentAttempt extends Model
{
    use HasFactory;

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function ownsResult(User $user): bool
    {
        return $user->hasRole('participant') && $this->user_id === $user->id;
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && now()->gte($this->expires_at);
    }

    /** @return Collection<int, array<int, int>> */
    public function selections(): Collection
    {
        return DB::table('assessment_answers')->where('assessment_attempt_id', $this->id)
            ->pluck('selections', 'question_id')->map(fn (string $value) => json_decode($value, true, flags: JSON_THROW_ON_ERROR));
    }

    public function saveSelection(User $user, int $questionId, mixed $value): void
    {
        DB::transaction(function () use ($user, $questionId, $value) {
            $attempt = self::query()->lockForUpdate()->findOrFail($this->id);
            abort_unless($attempt->ownsResult($user), 403);
            if ($attempt->submitted_at || $attempt->isExpired()) {
                return;
            }

            $question = $attempt->assessment->questions()->whereKey($questionId)->firstOrFail();
            $options = $value === null || $value === '' ? [] : (is_array($value) ? $value : [$value]);
            validator(['answer' => $options], [
                'answer' => ['array', 'max:'.($question->type === 'pg' ? 1 : count($question->options))],
                'answer.*' => ['required', 'integer', 'distinct', 'min:0', 'max:'.(count($question->options) - 1)],
            ])->validate();

            $answer = DB::table('assessment_answers')->where('assessment_attempt_id', $attempt->id)->where('question_id', $questionId);
            if ($options === []) {
                $answer->delete();

                return;
            }

            DB::table('assessment_answers')->upsert([[
                'assessment_attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'selections' => json_encode(self::normalized($options), JSON_THROW_ON_ERROR),
            ]], ['assessment_attempt_id', 'question_id'], ['selections']);
        }, attempts: 5);
    }

    public function finish(User $user, bool $onlyIfExpired = false): void
    {
        $this->finalize($user, $onlyIfExpired);
    }

    public function finalizeExpired(): void
    {
        $this->finalize(null, true);
    }

    private function finalize(?User $user, bool $onlyIfExpired): void
    {
        DB::transaction(function () use ($user, $onlyIfExpired) {
            $attempt = self::query()->lockForUpdate()->findOrFail($this->id);
            abort_unless($user === null || $attempt->ownsResult($user), 403);
            $expired = $attempt->isExpired();
            if ($attempt->submitted_at || ($onlyIfExpired && ! $expired)) {
                return;
            }

            $answers = $attempt->selections();
            $correct = $attempt->assessment->questions()->get()->filter(
                fn (Question $question) => self::normalized($question->answer_key) === $answers->get($question->id, [])
            )->count();

            $attempt->update(['submitted_at' => now(), 'correct_count' => $correct, 'timed_out' => $expired]);
        }, attempts: 5);
    }

    /** @param array<int, int|string> $options
     * @return array<int, int>
     */
    public static function normalized(array $options): array
    {
        $normalized = array_values(array_unique(array_map('intval', $options)));
        sort($normalized);

        return $normalized;
    }

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'submitted_at' => 'datetime',
            'timed_out' => 'boolean',
        ];
    }
}
