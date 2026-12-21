<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('nullable|in:Webinar,Private,Offline')]
    public string $studyFormat = '';

    public string $serviceType = '';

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

    public function save(): void
    {
        $this->validate(['serviceType' => ['nullable', Rule::in(array_keys(Course::PrivateServices))]] + $this->getRules());
        Course::validateCapacity($this->serviceType, $this->quota);

        Course::create([
            'name' => $this->name, 'level' => $this->level ?: null, 'study_format' => $this->studyFormat ?: null,
            'category' => $this->category,
            'service_type' => $this->serviceType ?: null,
            'description' => $this->description ?: null,
            'teacher_id' => $this->teacherId,
            'created_by' => auth()->id(),
            'quota' => $this->quota,
            'price' => $this->price,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Kelas baru berhasil ditambahkan.');

        $this->redirect(route(auth()->user()->managementRoute('class.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.class.create')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => 'Tambah Kelas Baru | Kitajago',
                'headerTitle' => 'Tambah Kelas',
            ]);
    }
}
