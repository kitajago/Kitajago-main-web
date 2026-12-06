<?php

namespace App\Livewire\Features\Operator;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public bool $showReviewModal = false;

    public ?CourseMaterial $reviewingMaterial = null;

    public string $curatorNotes = '';

    public string $toastMessage = '';

    public bool $showToast = false;

    public function openReviewModal(int $materialId): void
    {
        $this->reviewingMaterial = CourseMaterial::with(['batch.course', 'teacher', 'session'])->findOrFail($materialId);
        $this->curatorNotes = (string) ($this->reviewingMaterial->curator_notes ?? '');
        $this->showReviewModal = true;
    }

    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
        $this->reviewingMaterial = null;
        $this->curatorNotes = '';
    }

    public function approveMaterial(?int $materialId = null): void
    {
        abort_unless(auth()->user()->hasRole('operator'), 403);
        $this->validate(['curatorNotes' => ['nullable', 'string', 'max:2000']]);
        $material = $materialId
            ? CourseMaterial::findOrFail($materialId)
            : $this->reviewingMaterial;

        if (! $material) {
            return;
        }

        $material->update([
            'status' => 'approved',
            'curator_notes' => ! empty(trim($this->curatorNotes)) ? trim($this->curatorNotes) : 'Disetujui oleh Operator.',
        ]);

        $this->dispatchToast("Materi '{$material->title}' berhasil disetujui dan dipublikasikan!");
        $this->closeReviewModal();
    }

    public function rejectMaterialWithRevision(?int $materialId = null): void
    {
        abort_unless(auth()->user()->hasRole('operator'), 403);
        $this->validate(['curatorNotes' => ['nullable', 'string', 'max:2000']]);
        $material = $materialId
            ? CourseMaterial::findOrFail($materialId)
            : $this->reviewingMaterial;

        if (! $material) {
            return;
        }

        $material->update([
            'status' => 'revision',
            'curator_notes' => ! empty(trim($this->curatorNotes)) ? trim($this->curatorNotes) : 'Perlu revisi sesuai catatan kurasi operator.',
        ]);

        $this->dispatchToast("Catatan revisi untuk '{$material->title}' tersimpan dan dapat dilihat guru pengampu.");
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
        // Real pending materials for queue review
        $pendingMaterials = CourseMaterial::with(['batch.course', 'teacher', 'session'])
            ->where('status', 'pending')
            ->latest()
            ->take(6)
            ->get();

        $pendingMaterialsCount = CourseMaterial::where('status', 'pending')->count();

        // If no pending materials, show recently reviewed/submitted
        $recentMaterials = $pendingMaterials->isNotEmpty()
            ? $pendingMaterials
            : CourseMaterial::with(['batch.course', 'teacher', 'session'])->latest()->take(6)->get();

        // General operator statistics
        $totalBatches = Batch::count();
        $totalStudents = User::where('role', 'participant')->count();

        $startOfWeek = now()->startOfWeek()->toDateString();
        $endOfWeek = now()->endOfWeek()->toDateString();
        $sessionsThisWeek = CourseSession::whereBetween('date', [$startOfWeek, $endOfWeek])->count();
        $sessionsThisWeekCompleted = CourseSession::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->where('status', 'completed')
            ->count();

        $sessionsWithoutZoom = CourseSession::where(function ($q) {
            $q->whereNull('zoom_link')->orWhere('zoom_link', '');
        })->whereIn('status', ['scheduled', 'ongoing'])->count();

        // Priority session today / upcoming
        $prioritySession = CourseSession::with(['batch.course', 'teacher'])
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->first();

        // Managed batches
        $managedBatches = Batch::with(['course', 'teacher', 'sessions', 'students'])
            ->latest()
            ->take(3)
            ->get();

        return view('livewire.features.operator.dashboard', [
            'pendingMaterials' => $recentMaterials,
            'pendingMaterialsCount' => $pendingMaterialsCount,
            'totalBatches' => $totalBatches,
            'totalStudents' => $totalStudents,
            'sessionsThisWeek' => $sessionsThisWeek,
            'sessionsThisWeekCompleted' => $sessionsThisWeekCompleted,
            'sessionsWithoutZoom' => $sessionsWithoutZoom,
            'prioritySession' => $prioritySession,
            'managedBatches' => $managedBatches,
            'pendingOrders' => Order::pending()->count(),
        ])->layout('layouts.operator', [
            'title' => 'Dashboard Operator | Kitajago',
            'headerTitle' => 'Dashboard Operator',
        ]);
    }
}
