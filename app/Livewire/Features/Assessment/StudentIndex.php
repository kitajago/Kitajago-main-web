<?php

namespace App\Livewire\Features\Assessment;

use App\Models\Assessment;
use App\Models\Batch;
use Illuminate\View\View;
use Livewire\Component;

class StudentIndex extends Component
{
    public Batch $batch;

    public function mount(Batch $batch): void
    {
        $this->batch = $batch;
    }

    public function render(): View
    {
        $user = auth()->user();
        abort_unless($user->hasRole('participant') && $user->enrolledBatches()->whereKey($this->batch->id)->exists(), 403);

        return view('livewire.features.assessment.student-index', [
            'assessments' => Assessment::forStudent($user, $this->batch)->withCount('questions')
                ->with(['attempts' => fn ($query) => $query->where('user_id', $user->id)->latest('sequence')])
                ->orderBy('kind')->orderBy('title')->get(),
        ])->layout('layouts.participant', ['headerTitle' => 'Bank Soal & Tryout']);
    }
}
