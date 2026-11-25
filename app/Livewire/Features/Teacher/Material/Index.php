<?php

namespace App\Livewire\Features\Teacher\Material;

use App\Models\CourseMaterial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'status')]
    public string $statusFilter = 'all';

    public ?string $feedbackMessage = null;

    public function setFilter(string $status): void
    {
        $this->statusFilter = $status;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->statusFilter = 'all';
    }

    public function deleteMaterial(int $id): void
    {
        $material = CourseMaterial::where('teacher_id', auth()->id())->find($id);
        if ($material) {
            $title = $material->title;
            $material->delete();
            $this->feedbackMessage = "Materi \"{$title}\" berhasil dihapus.";
        }
    }

    public function render(): View
    {
        $teacherId = auth()->id();

        $baseQuery = CourseMaterial::where('teacher_id', $teacherId);
        $totalCount = (clone $baseQuery)->count();
        $approvedCount = (clone $baseQuery)->where('status', 'approved')->count();
        $pendingCount = (clone $baseQuery)->where('status', 'pending')->count();
        $revisionCount = (clone $baseQuery)->where('status', 'revision')->count();

        $materials = CourseMaterial::where('teacher_id', $teacherId)
            ->with(['batch.course', 'session'])
            ->when($this->statusFilter !== 'all', function (Builder $q) {
                $q->where('status', $this->statusFilter);
            })
            ->when(trim($this->search) !== '', function (Builder $q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('title', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('batch', function (Builder $b) use ($term) {
                            $b->where('name', 'like', $term)
                                ->orWhereHas('course', function (Builder $c) use ($term) {
                                    $c->where('name', 'like', $term);
                                });
                        });
                });
            })
            ->latest()
            ->get();

        return view('livewire.features.teacher.material.index', [
            'materials' => $materials,
            'totalCount' => $totalCount,
            'approvedCount' => $approvedCount,
            'pendingCount' => $pendingCount,
            'revisionCount' => $revisionCount,
        ])->layout('layouts.teacher', [
            'title' => 'Materi & Modul Ajar | Kitajago',
            'headerTitle' => 'Materi & Modul Ajar',
        ]);
    }
}
