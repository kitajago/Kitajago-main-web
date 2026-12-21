<?php

namespace App\Livewire\Features\Assessment;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Batch;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Runner extends Component
{
    public Batch $batch;

    public Assessment $assessment;

    #[Locked]
    public ?int $attemptId = null;

    #[Locked]
    public bool $discussion = false;

    #[Locked]
    public bool $embedded = false;

    public array $selections = [];

    public function mount(Batch $batch, Assessment $assessment, bool $embedded = false): void
    {
        $this->embedded = $embedded;
        $this->batch = $batch;
        $this->assessment = $assessment;
        $this->authorizeEmbedded();
        $this->discussion = request()->routeIs('lms.discussion');
        if ($this->discussion) {
            abort_unless(! $assessment->isExam() && $assessment->canBeTakenBy(auth()->user(), $batch), 403);

            return;
        }

        $attempt = $assessment->attempts()->where('user_id', auth()->id())->latest('sequence')->first();
        if ($attempt && ($embedded || $assessment->isExam() || ! $attempt->submitted_at)) {
            $this->open($attempt);
        }
    }

    public function start(): void
    {
        abort_if($this->discussion, 403);
        $this->open($this->assessment->startAttempt(auth()->user(), $this->batch));
    }

    private function open(AssessmentAttempt $attempt): void
    {
        abort_unless($attempt->ownsResult(auth()->user()), 403);
        $this->attemptId = $attempt->id;
        if (! $attempt->submitted_at && $attempt->isExpired()) {
            $attempt->finish(auth()->user(), onlyIfExpired: true);
        }
        $stored = $attempt->selections();

        $this->selections = $this->assessment->questions()->get(['questions.id', 'questions.type'])
            ->mapWithKeys(fn ($question) => [$question->id => $question->type === 'pg'
                ? (string) ($stored->get($question->id)[0] ?? '')
                : array_map('strval', $stored->get($question->id, []))])->all();
    }

    public function updatedSelections(mixed $value, ?string $key = null): void
    {
        abort_unless($key !== null && ctype_digit($key), 422);
        $this->attempt()->saveSelection(auth()->user(), (int) $key, $value);
        $this->tick();
    }

    public function tick(): void
    {
        if ($this->attemptId) {
            $attempt = $this->attempt();
            if (! $attempt->submitted_at && $attempt->isExpired()) {
                $attempt->finish(auth()->user(), onlyIfExpired: true);
            }
        }
    }

    public function submit(): void
    {
        $this->attempt()->finish(auth()->user());
    }

    private function authorizeEmbedded(): void
    {
        if ($this->embedded) {
            abort_unless(! $this->assessment->isExam() && $this->assessment->canBeTakenBy(auth()->user(), $this->batch), 403);
        }
    }

    private function attempt(): AssessmentAttempt
    {
        $this->authorizeEmbedded();
        abort_unless($this->attemptId, 403);
        $attempt = $this->assessment->attempts()->findOrFail($this->attemptId);
        abort_unless($attempt->ownsResult(auth()->user()), 403);

        return $attempt;
    }

    public function render(): View
    {
        $this->authorizeEmbedded();
        $attempt = $this->attemptId ? $this->attempt() : null;
        abort_unless($attempt || $this->assessment->canBeTakenBy(auth()->user(), $this->batch), 403);
        $showDiscussion = $this->discussion || $attempt?->submitted_at !== null;

        return view('livewire.features.assessment.runner', [
            'attempt' => $attempt,
            'questions' => $attempt || $showDiscussion ? $this->assessment->questions()->get() : collect(),
            'showDiscussion' => $showDiscussion,
            'savedSelections' => $showDiscussion ? $attempt?->selections() : null,
        ])->layout('layouts.participant', ['headerTitle' => $this->assessment->isExam() ? 'Tryout' : 'Latihan']);
    }
}
