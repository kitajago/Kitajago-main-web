<?php

namespace App\Livewire\Features\Operator\Session;

use App\Models\Batch;
use App\Models\CourseSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'batch')]
    public string $batchFilter = 'all';

    #[Url(as: 'status')]
    public string $statusFilter = 'all';

    public string $viewMode = 'list'; // 'list' | 'calendar'

    public int $calendarMonthOffset = 0;

    // Quick status update modal state
    public bool $showStatusModal = false;

    public ?int $selectedSessionId = null;

    public string $targetStatus = 'ongoing';

    public string $statusNote = '';

    public bool $confirmHostClosed = false;

    public bool $confirmMaterialFinished = false;

    public bool $confirmAttendanceNotified = false;

    // Delete confirmation modal state
    public bool $showDeleteModal = false;

    public ?int $deletingSessionId = null;

    public ?string $feedbackMessage = null;

    public function mount(): void
    {
        if (session()->has('message')) {
            $this->feedbackMessage = session('message');
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->batchFilter = 'all';
        $this->statusFilter = 'all';
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = in_array($mode, ['list', 'calendar'], true) ? $mode : 'list';
    }

    public function navigateMonth(int $direction): void
    {
        $this->calendarMonthOffset = max(-2, min(2, $this->calendarMonthOffset + $direction));
    }

    public function goToTodayMonth(): void
    {
        $this->calendarMonthOffset = 0;
    }

    public function openStatusModal(int $id): void
    {
        $session = CourseSession::with('batch.course', 'teacher')->find($id);
        if (! $session) {
            return;
        }

        $this->selectedSessionId = $session->id;
        $this->targetStatus = match ($session->status) {
            'scheduled' => 'ongoing',
            'ongoing' => 'completed',
            default => 'completed',
        };
        $this->statusNote = '';
        $this->confirmHostClosed = false;
        $this->confirmMaterialFinished = false;
        $this->confirmAttendanceNotified = false;
        $this->showStatusModal = true;
    }

    public function closeStatusModal(): void
    {
        $this->showStatusModal = false;
        $this->selectedSessionId = null;
    }

    public function updateSessionStatus(): void
    {
        if (! $this->selectedSessionId) {
            return;
        }

        $this->validate([
            'targetStatus' => ['required', 'in:scheduled,ongoing,completed,cancelled'],
            'statusNote' => ['nullable', 'string', 'max:2000'],
            'confirmHostClosed' => ['accepted_if:targetStatus,completed'],
            'confirmMaterialFinished' => ['accepted_if:targetStatus,completed'],
            'confirmAttendanceNotified' => ['accepted_if:targetStatus,completed'],
        ]);
        $session = CourseSession::find($this->selectedSessionId);
        if (! $session) {
            $this->closeStatusModal();

            return;
        }

        $notes = $session->internal_notes ?? '';
        if (trim($this->statusNote) !== '') {
            $time = now()->format('d M H:i');
            $user = auth()->user()?->name ?? 'Operator';
            $notes .= "\n[{$time} - {$user}]: ".trim($this->statusNote);
        }

        $session->update([
            'status' => $this->targetStatus,
            'internal_notes' => trim($notes),
        ]);

        $statusLabel = $session->statusLabel();
        $this->feedbackMessage = "Status sesi \"{$session->title}\" berhasil diperbarui menjadi {$statusLabel}.";
        $this->closeStatusModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingSessionId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
        $this->deletingSessionId = null;
    }

    public function deleteSession(): void
    {
        if ($this->deletingSessionId) {
            $session = CourseSession::find($this->deletingSessionId);
            if ($session) {
                $title = $session->title;
                if ($session->status === 'completed' || $session->materials()->exists() || $session->attendances()->exists()) {
                    $session->update(['status' => 'cancelled']);
                    $this->feedbackMessage = "Sesi \"{$title}\" dibatalkan. Riwayat sesi tetap tersedia.";
                } else {
                    $session->delete();
                    $this->feedbackMessage = "Sesi \"{$title}\" berhasil dihapus dari jadwal.";
                }
            }
        }
        $this->showDeleteModal = false;
        $this->deletingSessionId = null;
    }

    public function render(): View
    {
        $today = now()->toDateString();

        // Highlight Priority Sessions (today's sessions matching filters)
        $todaySessions = CourseSession::with(['batch.course', 'teacher'])
            ->when($this->batchFilter !== 'all', function (Builder $query) {
                $query->where('batch_id', $this->batchFilter);
            })
            ->when($this->statusFilter !== 'all', function (Builder $query) {
                $query->where('status', $this->statusFilter);
            })
            ->when(trim($this->search) !== '', function (Builder $query) {
                $search = '%'.trim($this->search).'%';
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('title', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            })
            ->whereDate('date', $today)
            ->orderBy('start_time')
            ->get();

        if ($todaySessions->isEmpty() && $this->batchFilter === 'all' && $this->statusFilter === 'all' && trim($this->search) === '') {
            $todaySessions = CourseSession::with(['batch.course', 'teacher'])
                ->where('date', '>=', $today)
                ->whereIn('status', ['ongoing', 'scheduled'])
                ->orderBy('date')
                ->orderBy('start_time')
                ->take(2)
                ->get();
        }

        // Sessions List Query
        $sessionsQuery = CourseSession::with(['batch.course', 'teacher'])
            ->when($this->batchFilter !== 'all', function (Builder $query) {
                $query->where('batch_id', $this->batchFilter);
            })
            ->when($this->statusFilter !== 'all', function (Builder $query) {
                $query->where('status', $this->statusFilter);
            })
            ->when(trim($this->search) !== '', function (Builder $query) {
                $search = '%'.trim($this->search).'%';
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('title', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhereHas('batch', function (Builder $b) use ($search) {
                            $b->where('name', 'like', $search)
                                ->orWhere('batch_code', 'like', $search)
                                ->orWhereHas('course', function (Builder $c) use ($search) {
                                    $c->where('name', 'like', $search);
                                });
                        })
                        ->orWhereHas('teacher', function (Builder $t) use ($search) {
                            $t->where('name', 'like', $search);
                        });
                });
            })
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'asc');

        $sessions = $sessionsQuery->get();

        $batches = Batch::with('course')->orderBy('name')->get();

        $selectedSession = $this->selectedSessionId
            ? CourseSession::with('batch.course', 'teacher')->find($this->selectedSessionId)
            : null;

        $targetMonthDate = now()->addMonths($this->calendarMonthOffset);

        return view('livewire.features.operator.session.index', [
            'sessions' => $sessions,
            'todaySessions' => $todaySessions,
            'batches' => $batches,
            'selectedSession' => $selectedSession,
            'targetMonthDate' => $targetMonthDate,
            'totalCount' => CourseSession::count(),
            'scheduledCount' => CourseSession::where('status', 'scheduled')->count(),
            'ongoingCount' => CourseSession::where('status', 'ongoing')->count(),
            'completedCount' => CourseSession::where('status', 'completed')->count(),
        ])->layout('layouts.'.auth()->user()->activeRole(), [
            'title' => 'Sesi & Jadwal | Kitajago',
            'headerTitle' => 'Sesi & Jadwal Pembelajaran',
        ]);
    }
}
