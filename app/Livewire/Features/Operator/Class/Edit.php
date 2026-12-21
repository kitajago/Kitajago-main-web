<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    public Course $course;

    #[Validate('nullable|in:Webinar,Private,Offline')]
    public string $studyFormat = '';

    #[Validate('nullable|string|max:100')]
    public string $level = '';

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:100')]
    public string $category = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    #[Validate]
    public ?int $teacherId = null;

    #[Validate('required|integer|min:1|max:200')]
    public int $quota = 30;

    #[Validate('required|integer|min:0')]
    public int $price = 0;

    #[Validate('required|in:draft,active,completed')]
    public string $status = 'draft';

    public function mount(Course $course): void
    {
        $this->course = $course;
        $this->name = $course->name;
        $this->studyFormat = $course->study_format ?? '';
        $this->level = $course->level ?? '';
        $this->category = $course->category;
        $this->description = $course->description ?? '';
        $this->teacherId = $course->teacher_id;
        $this->quota = $course->quota;
        $this->price = $course->price;
        $this->status = $course->status;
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
        ];
    }

    public function update(): void
    {
        $this->validate();

        $this->course->update([
            'name' => $this->name, 'level' => $this->level ?: null, 'study_format' => $this->studyFormat ?: null,
            'category' => $this->category,
            'description' => $this->description ?: null,
            'teacher_id' => $this->teacherId,
            'quota' => $this->quota,
            'price' => $this->price,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Data kelas berhasil diperbarui.');

        $this->redirect(route(auth()->user()->managementRoute('class.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.class.edit')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => "Edit Kelas: {$this->course->name} | Kitajago",
                'headerTitle' => 'Edit Kelas',
            ]);
    }
}
