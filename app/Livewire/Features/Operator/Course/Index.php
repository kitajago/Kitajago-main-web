<?php

namespace App\Livewire\Features\Operator\Course;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // ─── List / filter state ───────────────────────────────────────
    public string $search = '';

    public string $filterStatus = '';

    // ─── Modal state ───────────────────────────────────────────────
    public bool $showModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingId = null;

    public ?int $deletingId = null;

    // ─── Form fields ───────────────────────────────────────────────
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:100')]
    public string $category = '';

    #[Validate('nullable|string|max:2000')]
    public string $description = '';

    #[Validate('nullable|exists:users,id')]
    public ?int $teacherId = null;

    #[Validate('required|integer|min:1|max:200')]
    public int $quota = 30;

    #[Validate('required|integer|min:0')]
    public int $price = 0;

    #[Validate('required|in:draft,active,completed')]
    public string $status = 'draft';

    // ─── Reset pagination when search/filter changes ───────────────
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    // ─── Computed: teacher list for dropdown ───────────────────────
    #[Computed]
    public function teachers(): Collection
    {
        return User::where('role', 'teacher')->orderBy('name')->get(['id', 'name']);
    }

    // ─── Open create modal ─────────────────────────────────────────
    public function create(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    // ─── Open edit modal ───────────────────────────────────────────
    public function edit(int $id): void
    {
        $course = Course::findOrFail($id);

        $this->editingId = $course->id;
        $this->name = $course->name;
        $this->category = $course->category;
        $this->description = $course->description ?? '';
        $this->teacherId = $course->teacher_id;
        $this->quota = $course->quota;
        $this->price = $course->price;
        $this->status = $course->status;
        $this->showModal = true;
    }

    // ─── Save (create or update) ───────────────────────────────────
    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'category' => $this->category,
            'description' => $this->description ?: null,
            'teacher_id' => $this->teacherId,
            'quota' => $this->quota,
            'price' => $this->price,
            'status' => $this->status,
        ];

        if ($this->editingId) {
            Course::findOrFail($this->editingId)->update($data);
        } else {
            Course::create(array_merge($data, ['created_by' => auth()->id()]));
        }

        $this->closeModal();
        $this->dispatch('notify', message: $this->editingId ? 'Kelas berhasil diperbarui.' : 'Kelas berhasil ditambahkan.');
    }

    // ─── Confirm delete ────────────────────────────────────────────
    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            Course::findOrFail($this->deletingId)->delete();
        }

        $this->deletingId = null;
        $this->showDeleteModal = false;
        $this->dispatch('notify', message: 'Kelas berhasil dihapus.');
    }

    // ─── Close modal ───────────────────────────────────────────────
    public function closeModal(): void
    {
        $this->showModal = false;
        $this->showDeleteModal = false;
        $this->editingId = null;
        $this->deletingId = null;
        $this->resetForm();
        $this->resetValidation();
    }

    private function resetForm(): void
    {
        $this->name = '';
        $this->category = '';
        $this->description = '';
        $this->teacherId = null;
        $this->quota = 30;
        $this->price = 0;
        $this->status = 'draft';
    }

    public function render(): View
    {
        $courses = Course::query()
            ->with('teacher')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('category', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => Course::count(),
            'active' => Course::where('status', 'active')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'completed' => Course::where('status', 'completed')->count(),
        ];

        return view('livewire.features.operator.course.index', compact('courses', 'stats'))
            ->layout('layouts.operator', [
                'title' => 'Kelola Kelas | Kitajago',
                'headerTitle' => 'Kelola Kelas',
            ]);
    }
}
