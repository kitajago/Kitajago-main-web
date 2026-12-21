<?php

namespace App\Livewire\Features\Assessment;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class Monitor extends Component
{
    public Assessment $assessment;

    public function mount(Assessment $assessment): void
    {
        $this->assessment = $assessment;
    }

    public function refreshResults(): void
    {
        $this->authorizeMonitoring();
        $this->assessment->attempts()->whereNull('submitted_at')->where('expires_at', '<=', now())
            ->eachById(fn (AssessmentAttempt $attempt) => $attempt->finalizeExpired());
    }

    private function authorizeMonitoring(): void
    {
        $actor = auth()->user();
        abort_unless($this->assessment->isExam() && $this->assessment->status === 'released', 404);
        abort_unless($actor->hasRole('admin', 'operator') || ($actor->hasRole('teacher')
            && $this->assessment->batches()->where('teacher_id', $actor->id)->exists()), 403);
    }

    public function render(): View
    {
        $this->authorizeMonitoring();

        $attempts = $this->assessment->attempts()->addSelect([
            'answered_count' => DB::table('assessment_answers')->selectRaw('count(*)')
                ->whereColumn('assessment_attempt_id', 'assessment_attempts.id'),
        ])->get();
        $finished = $attempts->whereNotNull('submitted_at');

        return view('livewire.features.assessment.monitor', [
            'attempts' => $attempts->keyBy('user_id'),
            'finished' => $finished->count(),
            'average' => $finished->avg(fn ($attempt) => $attempt->correct_count * 100 / max(1, $attempt->total_questions)),
            'students' => $this->assessment->participants()->orderBy('name')->get(),
            'total' => $this->assessment->questions()->count(),
        ])->layout('layouts.'.auth()->user()->activeRole(), ['headerTitle' => 'Monitoring Tryout']);
    }
}
