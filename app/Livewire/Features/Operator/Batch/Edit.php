<?php

namespace App\Livewire\Features\Operator\Batch;

use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public Batch $batch;

    #[Validate('required|exists:courses,id')]
    public ?int $courseId = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|string|max:50')]
    public string $batchCode = '';

    #[Validate('nullable|exists:users,id')]
    public ?int $teacherId = null;

    #[Validate('nullable|date')]
    public ?string $startDate = null;

    #[Validate('nullable|date|after_or_equal:startDate')]
    public ?string $endDate = null;

    #[Validate('required|integer|min:1|max:200')]
    public int $quota = 30;

    #[Validate('required|in:upcoming,active,completed')]
    public string $status = 'upcoming';

    #[Validate('nullable|string|max:500')]
    public string $zoomLink = '';

    #[Validate('nullable|string|max:255')]
    public string $scheduleInfo = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    public function mount(Batch $batch): void
    {
        $this->batch = $batch;
        $this->courseId = $batch->course_id;
        $this->name = $batch->name;
        $this->batchCode = $batch->batch_code ?? '';
        $this->teacherId = $batch->teacher_id;
        $this->startDate = $batch->start_date?->format('Y-m-d');
        $this->endDate = $batch->end_date?->format('Y-m-d');
        $this->quota = $batch->quota;
        $this->status = $batch->status;
        $this->zoomLink = $batch->zoom_link ?? '';
        $this->scheduleInfo = $batch->schedule_info ?? '';
        $this->description = $batch->description ?? '';
    }

    #[Computed]
    public function courses(): Collection
    {
        return Course::orderBy('name')->get(['id', 'name', 'category']);
    }

    #[Computed]
    public function teachers(): Collection
    {
        return User::where('role', 'teacher')->orderBy('name')->get(['id', 'name']);
    }

    public function update(): void
    {
        $this->validate();

        $this->batch->update([
            'course_id' => $this->courseId,
            'name' => $this->name,
            'batch_code' => $this->batchCode ?: null,
            'teacher_id' => $this->teacherId,
            'start_date' => $this->startDate ?: null,
            'end_date' => $this->endDate ?: null,
            'quota' => $this->quota,
            'status' => $this->status,
            'zoom_link' => $this->zoomLink ?: null,
            'schedule_info' => $this->scheduleInfo ?: null,
            'description' => $this->description ?: null,
        ]);

        session()->flash('success', 'Data batch berhasil diperbarui.');

        $this->redirect(route('operator.batch.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.edit')
            ->layout('layouts.operator', [
                'title' => "Edit Batch: {$this->batch->name} | Kitajago",
                'headerTitle' => 'Edit Batch',
            ]);
    }
}
