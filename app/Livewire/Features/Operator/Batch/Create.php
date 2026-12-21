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

class Create extends Component
{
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

    public function mount(): void
    {
        // Auto-select course if passed as query param (e.g. ?course_id=1)
        $courseId = request()->query('course_id');
        if ($courseId && Course::where('id', $courseId)->exists()) {
            $this->courseId = (int) $courseId;
            $course = Course::find($this->courseId);
            $this->teacherId = $course?->teacher_id;
            $this->quota = $course?->quota ?? 30;
        }
    }

    public function updatedCourseId(?int $value): void
    {
        if ($value) {
            $course = Course::find($value);
            if ($course && ! $this->teacherId) {
                $this->teacherId = $course->teacher_id;
            }
            if ($course && $this->quota === 30) {
                $this->quota = $course->quota;
            }
        }
    }

    #[Computed]
    public function courses(): Collection
    {
        return Course::orderBy('name')->get(['id', 'name', 'category', 'quota', 'teacher_id']);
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

    public function save(): void
    {
        $this->validate();

        Batch::create([
            'course_id' => $this->courseId,
            'name' => $this->name,
            'batch_code' => $this->batchCode ?: null,
            'teacher_id' => $this->teacherId,
            'created_by' => auth()->id(),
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

        session()->flash('success', 'Batch baru berhasil ditambahkan.');

        $this->redirect(route(auth()->user()->managementRoute('batch.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.create')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => 'Tambah Batch Baru | Kitajago',
                'headerTitle' => 'Tambah Batch',
            ]);
    }
}
