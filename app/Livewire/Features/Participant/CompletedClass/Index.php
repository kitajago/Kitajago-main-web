<?php

namespace App\Livewire\Features\Participant\CompletedClass;

use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    public function render(): View
    {
        $classes = auth()->user()->enrolledBatches()->where('batches.status', 'completed')
            ->with(['course', 'teacher', 'sessions'])->orderByDesc('end_date')->get();

        return view('livewire.features.participant.completed-class.index', compact('classes'))->layout('layouts.participant');
    }
}
