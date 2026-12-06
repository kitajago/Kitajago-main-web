<?php

namespace App\Livewire\Features\Participant\ClassDetail;

use App\Models\Batch;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Index extends Component
{
    #[Locked]
    public ?int $batchId = null;

    public string $testimonial = '';

    public bool $publish = false;

    public function saveTestimonial(): void
    {
        $batch = auth()->user()->enrolledBatches()->where('batches.status', 'completed')->findOrFail($this->batchId);
        $this->validate(['testimonial' => [$this->publish ? 'required' : 'nullable', 'string', 'max:1200']]);
        auth()->user()->enrolledBatches()->updateExistingPivot($batch->id, [
            'testimonial' => trim($this->testimonial) ?: null, 'testimonial_published_at' => $this->publish ? now() : null,
        ]);
        session()->flash('message', 'Pilihan publikasi cerita tersimpan.');
    }

    public function mount(?Batch $batch = null): void
    {
        if (! $batch?->exists) {
            $this->redirectRoute('participant.my-class.index');

            return;
        }
        $enrollment = auth()->user()->enrolledBatches()->findOrFail($batch->id);
        $this->batchId = $enrollment->id;
        $this->testimonial = (string) $enrollment->pivot->testimonial;
        $this->publish = $enrollment->pivot->testimonial_published_at !== null;
    }

    public function render(): View
    {
        $batch = $this->batchId ? auth()->user()->enrolledBatches()->with([
            'course', 'teacher', 'sessions', 'materials' => fn ($q) => $q->where('status', 'approved'),
            'attendances' => fn ($q) => $q->where('user_id', auth()->id()),
        ])->findOrFail($this->batchId) : null;

        return view('livewire.features.participant.class-detail.index', compact('batch'))->layout('layouts.participant');
    }
}
