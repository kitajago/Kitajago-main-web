<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterStatus = '';

    public bool $showDeleteModal = false;

    public ?int $deletingId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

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
        session()->flash('success', 'Kelas berhasil dihapus.');
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
        $this->showDeleteModal = false;
    }

    public function render(): View
    {
        $courses = Course::query()
            ->with(['teacher', 'creator'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('category', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => Course::count(),
            'active' => Course::where('status', 'active')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'completed' => Course::where('status', 'completed')->count(),
        ];

        return view('livewire.features.operator.class.index', compact('courses', 'stats'))
            ->layout('layouts.operator', [
                'title' => 'Kelola Kelas | Kitajago',
                'headerTitle' => 'Kelola Kelas',
            ]);
    }
}
