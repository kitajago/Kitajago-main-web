<?php

namespace App\Livewire\Features\Participant;

use App\Models\CourseSession;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $classes = $user->enrolledBatches()->with(['course', 'teacher', 'sessions'])->where('batches.status', '!=', 'completed')->get();
        $sessions = CourseSession::with('batch')->whereIn('batch_id', $classes->modelKeys())
            ->whereIn('status', ['scheduled', 'ongoing'])->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('start_time')->limit(10)->get();

        return view('livewire.features.participant.dashboard', [
            'classes' => $classes, 'sessions' => $sessions, 'pending' => $user->orders()->pending()->latest()->first(),
        ])->layout('layouts.participant');
    }
}
