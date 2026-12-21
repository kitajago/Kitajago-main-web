<?php

namespace App\Livewire\Features\Operator\Batch;

use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

    #[Validate]
    public ?int $teacherId = null;

    #[Validate('nullable|date')]
    public ?string $startDate = null;

    #[Validate('nullable|date|after_or_equal:startDate')]
    public ?string $endDate = null;

    #[Validate('required|integer|min:1|max:200')]
    public int $quota = 30;

    #[Validate('required|in:upcoming,active,completed')]
    public string $status = 'upcoming';

    #[Validate('nullable|url:http,https|max:255')]
    public string $zoomLink = '';

    #[Validate('nullable|string|max:255')]
    public string $scheduleInfo = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    #[Validate]
    public ?int $operatorId = null;

    #[Validate('nullable|url:http,https|max:255')]
    public ?string $groupUrl = null;

    #[Validate('nullable|integer|min:0')]
    public ?int $price = null;

    #[Computed]
    public function operators(): Collection
    {
        return User::withRole('operator')->orderBy('name')->get(['id', 'name']);
    }

    public function mount(Batch $batch): void
    {
        $this->batch = $batch;
        $this->price = $batch->price;
        $this->operatorId = $batch->operator_id;
        $this->groupUrl = $batch->group_url;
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
        return User::withRole('teacher')->orderBy('name')->get(['id', 'name']);
    }

    protected function rules(): array
    {
        return [
            'teacherId' => ['nullable', User::existsWithRole('teacher')],
            'operatorId' => ['nullable', User::existsWithRole('operator')],
        ];
    }

    public function update(): void
    {
        $this->validate();

        DB::transaction(function () {
            $batch = Batch::lockForUpdate()->findOrFail($this->batch->id);
            if ($this->quota < $batch->students()->count() + $batch->orders()->pending()->count()) {
                throw ValidationException::withMessages(['quota' => 'Kuota lebih kecil dari jumlah kursi terisi dan dipesan.']);
            }
            $batch->update([
                'course_id' => $this->courseId,
                'name' => $this->name,
                'batch_code' => $this->batchCode ?: null,
                'teacher_id' => $this->teacherId,
                'start_date' => $this->startDate ?: null,
                'end_date' => $this->endDate ?: null,
                'quota' => $this->quota,
                'group_url' => $this->groupUrl ?: null,
                'price' => $this->price,
                'operator_id' => $this->operatorId,
                'status' => $this->status,
                'zoom_link' => $this->zoomLink ?: null,
                'schedule_info' => $this->scheduleInfo ?: null,
                'description' => $this->description ?: null,
            ]);
        });

        session()->flash('success', 'Data batch berhasil diperbarui.');

        $this->redirect(route(auth()->user()->managementRoute('batch.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.edit')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => "Edit Batch: {$this->batch->name} | Kitajago",
                'headerTitle' => 'Edit Batch',
            ]);
    }
}
