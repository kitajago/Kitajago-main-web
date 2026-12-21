<?php

namespace App\Livewire\Features\Operator\Material;

use App\Models\CourseMaterial;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'batch_id')]
    public ?int $batchId = null;

    #[Url(as: 'tab')]
    public string $activeTab = 'all'; // all, pending, approved, revision

    #[Url(as: 'q')]
    public string $search = '';

    public function render(): View
    {
        $query = CourseMaterial::with(['batch.course', 'teacher', 'session'])->when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId));

        if ($this->activeTab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($this->activeTab === 'approved') {
            $query->where('status', 'approved');
        } elseif ($this->activeTab === 'revision') {
            $query->where('status', 'revision');
        }

        if (! empty(trim($this->search))) {
            $kw = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($kw) {
                $q->where('title', 'like', $kw)
                    ->orWhere('description', 'like', $kw)
                    ->orWhereHas('teacher', function ($tq) use ($kw) {
                        $tq->where('name', 'like', $kw);
                    })
                    ->orWhereHas('batch', function ($bq) use ($kw) {
                        $bq->where('name', 'like', $kw);
                    });
            });
        }

        $materials = $query->latest()->get();

        $allMaterials = CourseMaterial::when($this->batchId, fn ($q) => $q->where('batch_id', $this->batchId))->get(['status']);
        $totalCount = $allMaterials->count();
        $pendingCount = $allMaterials->where('status', 'pending')->count();
        $approvedCount = $allMaterials->where('status', 'approved')->count();
        $revisionCount = $allMaterials->where('status', 'revision')->count();

        return view('livewire.features.operator.material.index', [
            'materials' => $materials,
            'totalCount' => $totalCount,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'revisionCount' => $revisionCount,
        ])->layout('layouts.'.auth()->user()->activeRole(), [
            'title' => 'Review Materi Modul | Kitajago Operator',
            'headerTitle' => 'Review Materi Modul',
        ]);
    }
}
