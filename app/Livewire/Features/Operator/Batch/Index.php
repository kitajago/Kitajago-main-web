<?php

namespace App\Livewire\Features\Operator\Batch;

use App\Models\Batch;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterStatus = '';

    public string $filterCourseId = '';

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

    public function updatingFilterCourseId(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function courses(): Collection
    {
        return Course::orderBy('name')->get(['id', 'name']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
        $this->showDeleteModal = false;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            $model = Batch::findOrFail($this->deletingId);
            if ($model->orders()->exists() || $model->students()->exists()) {
                session()->flash('error', 'Data dengan peserta atau riwayat pesanan harus dipertahankan. Ubah statusnya menjadi selesai.');
                $this->showDeleteModal = false;

                return;
            }
            $model->delete();
        }

        $this->deletingId = null;
        $this->showDeleteModal = false;
        session()->flash('success', 'Batch berhasil dihapus.');
    }

    public function render(): View
    {
        $batches = Batch::query()
            ->with(['course', 'teacher', 'creator'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('batch_code', 'like', "%{$this->search}%")
                        ->orWhereHas('course', fn ($c) => $c->where('name', 'like', "%{$this->search}%"));
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterCourseId, fn ($q) => $q->where('course_id', $this->filterCourseId))
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => Batch::count(),
            'active' => Batch::where('status', 'active')->count(),
            'upcoming' => Batch::where('status', 'upcoming')->count(),
            'completed' => Batch::where('status', 'completed')->count(),
        ];

        return view('livewire.features.operator.batch.index', compact('batches', 'stats'))
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => 'Batch Ditugaskan | Kitajago',
                'headerTitle' => 'Batch Ditugaskan',
            ]);
    }
}
