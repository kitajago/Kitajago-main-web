<?php

namespace App\Livewire\Features\Operator\Material;

use App\Models\CourseMaterial;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'tab')]
    public string $activeTab = 'all'; // all, pending, approved, revision

    #[Url(as: 'q')]
    public string $search = '';

    public bool $showReviewModal = false;

    public ?CourseMaterial $reviewingMaterial = null;

    public string $curatorNotes = '';

    public string $toastMessage = '';

    public bool $showToast = false;

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function openReviewModal(int $id): void
    {
        $this->reviewingMaterial = CourseMaterial::with(['batch.course', 'teacher', 'session'])->findOrFail($id);
        $this->curatorNotes = (string) ($this->reviewingMaterial->curator_notes ?? '');
        $this->showReviewModal = true;
    }

    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
        $this->reviewingMaterial = null;
        $this->curatorNotes = '';
    }

    public function approveMaterial(?int $id = null): void
    {
        $material = $id
            ? CourseMaterial::findOrFail($id)
            : $this->reviewingMaterial;

        if (! $material) {
            return;
        }

        $material->update([
            'status' => 'approved',
            'curator_notes' => ! empty(trim($this->curatorNotes)) ? trim($this->curatorNotes) : 'Disetujui oleh Operator.',
        ]);

        $this->dispatchToast("Materi '{$material->title}' berhasil disetujui!");
        $this->closeReviewModal();
    }

    public function rejectMaterialWithRevision(?int $id = null): void
    {
        $material = $id
            ? CourseMaterial::findOrFail($id)
            : $this->reviewingMaterial;

        if (! $material) {
            return;
        }

        $material->update([
            'status' => 'revision',
            'curator_notes' => ! empty(trim($this->curatorNotes)) ? trim($this->curatorNotes) : 'Perlu revisi sesuai catatan kurasi operator.',
        ]);

        $this->dispatchToast("Catatan revisi untuk '{$material->title}' berhasil dikirim ke guru pengampu!");
        $this->closeReviewModal();
    }

    public function dispatchToast(string $message): void
    {
        $this->toastMessage = $message;
        $this->showToast = true;
    }

    public function closeToast(): void
    {
        $this->showToast = false;
    }

    public function render(): View
    {
        $query = CourseMaterial::with(['batch.course', 'teacher', 'session']);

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

        $allMaterials = CourseMaterial::all();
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
        ])->layout('layouts.operator', [
            'title' => 'Review Materi Modul | Kitajago Operator',
            'headerTitle' => 'Review Materi Modul',
        ]);
    }
}
