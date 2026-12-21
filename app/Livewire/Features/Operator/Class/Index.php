<?php

namespace App\Livewire\Features\Operator\Class;

use App\Http\Controllers\LearningDocumentController;
use App\Models\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            $model = Course::findOrFail($this->deletingId);
            if ($model->batches()->where(fn ($q) => $q->has('orders')->orHas('students'))->exists()) {
                session()->flash('error', 'Data dengan peserta atau riwayat pesanan harus dipertahankan. Ubah statusnya menjadi selesai.');
                $this->showDeleteModal = false;

                return;
            }
            $model->delete();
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

    public function duplicate(int $id): void
    {
        $course = Course::findOrFail($id)->replicate();
        $course->name = Str::limit($course->name, 240, '').' (Salinan)';
        $course->created_by = auth()->id();
        $course->status = 'draft';
        $course->save();
        $this->redirectRoute(auth()->user()->managementRoute('class.edit'), ['course' => $course->id]);
    }

    public function export(): StreamedResponse
    {
        return LearningDocumentController::csv('program', ['Nama', 'Kategori', 'Status', 'Harga (Rp)'],
            $this->courses()->lazy(200)->map(fn ($course) => [$course->name, $course->category, $course->statusLabel(), $course->price]));
    }

    private function courses(): Builder
    {
        return Course::query()
            ->with(['teacher', 'creator'])
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('category', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest('id');
    }

    public function render(): View
    {
        $courses = $this->courses()->paginate(10);

        $stats = [
            'total' => Course::count(),
            'active' => Course::where('status', 'active')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'completed' => Course::where('status', 'completed')->count(),
        ];

        return view('livewire.features.operator.class.index', compact('courses', 'stats'))
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => 'Kelola Kelas | Kitajago',
                'headerTitle' => 'Kelola Kelas',
            ]);
    }
}
