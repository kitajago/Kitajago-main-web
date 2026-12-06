<?php

namespace App\Livewire\Features\Participant\MyClass;

use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    public string $status = '';

    public function render(): View
    {
        $classes = auth()->user()->enrolledBatches()->with(['course', 'teacher', 'sessions'])
            ->when($this->status, fn ($q) => $q->where('batches.status', $this->status))
            ->orderByDesc('start_date')->get();

        return view('livewire.features.participant.my-class.index', compact('classes'))->layout('layouts.participant');
    }
}
