<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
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

    /** @var list<int|string> */
    public array $teacherIds = [];

    #[Validate('required|integer|min:1|max:200')]
    public int $quota = 30;

    #[Validate('required|integer|min:0')]
    public int $price = 0;

    #[Validate('required|in:draft,active,completed')]
    public string $status = 'draft';

    public bool $showAddService = false;

    public string $newServiceLabel = '';

    public ?int $newServiceMinQuota = null;

    public ?int $newServiceMaxQuota = null;

    public bool $showAddLevel = false;

    public string $newLevelName = '';

    public function updatedServiceType(string $value): void
    {
        $range = Course::allServices()[$value]['capacity'] ?? null;
        if ($range) {
            $this->quota = $range[0];
        }
    }

    public function addService(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->validate([
            'newServiceLabel' => ['required', 'string', 'max:100'],
            'newServiceMinQuota' => ['nullable', 'integer', 'min:1', 'max:200'],
            'newServiceMaxQuota' => ['nullable', 'integer', 'min:1', 'max:200'],
        ], [
            'newServiceLabel.required' => 'Nama layanan/program wajib diisi.',
        ]);

        $key = Course::addCustomService($this->newServiceLabel, $this->newServiceMinQuota, $this->newServiceMaxQuota);
        $this->serviceType = $key;
        $this->updatedServiceType($key);
        $this->reset(['newServiceLabel', 'newServiceMinQuota', 'newServiceMaxQuota', 'showAddService']);
        session()->flash('option_notice', 'Layanan/program baru ditambahkan ke dropdown.');
    }

    public function addLevel(): void
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $this->validate([
            'newLevelName' => ['required', 'string', 'max:100'],
        ], [
            'newLevelName.required' => 'Nama tingkat/jenjang wajib diisi.',
        ]);

        $this->level = Course::addCustomLevel($this->newLevelName);
        $this->reset(['newLevelName', 'showAddLevel']);
        session()->flash('option_notice', 'Tingkat/jenjang baru ditambahkan ke dropdown.');
    }

    #[Computed]
    public function teachers(): Collection
    {
        return User::withRole('teacher')->orderBy('name')->get(['id', 'name']);
    }

    /**
     * @return array<string, array{label: string, capacity: array{0: int, 1: int}|null}>
     */
    #[Computed]
    public function services(): array
    {
        return Course::allServices();
    }

    /**
     * @return list<string>
     */
    #[Computed]
    public function levels(): array
    {
        return Course::allLevels();
    }

    protected function rules(): array
    {
        return [
            'teacherId' => ['nullable', User::existsWithRole('teacher')],
            'teacherIds' => ['array', 'max:50'],
            'teacherIds.*' => ['integer', 'distinct', User::existsWithRole('teacher')],
        ];
    }

    public function save(): void
    {
        $services = Course::allServices();
        $levels = Course::allLevels();

        $this->validate([
            'serviceType' => ['nullable', Rule::in(array_keys($services))],
            'level' => ['nullable', Rule::in($levels)],
        ] + $this->getRules());

        Course::validateCapacity($this->serviceType, $this->quota);

        $selectedTeacherIds = array_values(array_unique(array_map('intval', array_filter($this->teacherIds))));
        if ($selectedTeacherIds === [] && $this->teacherId) {
            $selectedTeacherIds = [$this->teacherId];
        }

        DB::transaction(function () use ($selectedTeacherIds): void {
            $course = Course::create([
                'name' => $this->name,
                'level' => $this->level ?: null,
                'study_format' => $this->studyFormat ?: null,
                'category' => $this->category,
                'service_type' => $this->serviceType ?: null,
                'description' => $this->description ?: null,
                'teacher_id' => $selectedTeacherIds[0] ?? null,
                'created_by' => auth()->id(),
                'quota' => $this->quota,
                'price' => $this->price,
                'status' => $this->status,
            ]);

            $course->teachers()->sync($selectedTeacherIds);
        });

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
