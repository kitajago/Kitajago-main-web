<?php

namespace App\Livewire\Features\Teacher\Attendance;

use App\Models\Batch;
use App\Models\CourseSession;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'batch')]
    public string $selectedBatch = 'all';

    #[Url(as: 'tab')]
    public string $activeTab = 'all'; // all, unfilled, filled, locked

    #[Url(as: 'q')]
    public string $search = '';

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render(): View
    {
        $teacher = Auth::user();

        // Batches assigned to this teacher
        $batches = Batch::where('teacher_id', $teacher->id)
            ->where('requires_attendance', true)
            ->withCount('sessions')
            ->orderBy('name')
            ->get();

        $batchIds = $batches->pluck('id')->toArray();

        // Base sessions query
        $sessionsQuery = CourseSession::whereIn('batch_id', $batchIds)
            ->with(['batch.students', 'attendances']);

        // Filter by batch
        if ($this->selectedBatch !== 'all' && is_numeric($this->selectedBatch)) {
            $sessionsQuery->where('batch_id', (int) $this->selectedBatch);
        }

        // Search query
        if (! empty(trim($this->search))) {
            $keyword = '%'.trim($this->search).'%';
            $sessionsQuery->where(function ($q) use ($keyword) {
                $q->where('title', 'like', $keyword)
                    ->orWhere('description', 'like', $keyword)
                    ->orWhereHas('batch', function ($bq) use ($keyword) {
                        $bq->where('name', 'like', $keyword);
                    });
            });
        }

        // Filter by tab
        if ($this->activeTab === 'unfilled') {
            $sessionsQuery->where(function ($q) {
                $q->whereNull('attendance_status')
                    ->orWhere('attendance_status', 'unfilled');
            });
        } elseif ($this->activeTab === 'filled') {
            $sessionsQuery->where('attendance_status', 'filled');
        } elseif ($this->activeTab === 'locked') {
            $sessionsQuery->where('attendance_status', 'locked');
        }

        $sessions = $sessionsQuery
            ->orderBy('date', 'desc')
            ->orderBy('session_number', 'desc')
            ->get();

        // Calculate summary metrics across all teacher sessions
        $allTeacherSessions = CourseSession::whereIn('batch_id', $batchIds)->with('attendances')->get();
        $totalSessionsCount = $allTeacherSessions->count();

        $unfilledCount = $allTeacherSessions->filter(function ($s) {
            return $s->attendance_status === 'unfilled' || empty($s->attendance_status);
        })->count();

        $filledCount = $allTeacherSessions->where('attendance_status', 'filled')->count();
        $lockedCount = $allTeacherSessions->where('attendance_status', 'locked')->count();

        // Urgent alert: Completed session that has not been filled
        $urgentSession = $allTeacherSessions
            ->where('status', 'completed')
            ->filter(fn ($s) => $s->attendance_status === 'unfilled' || empty($s->attendance_status))
            ->sortBy('date')
            ->first();

        // Average attendance calculation
        $allFilled = $allTeacherSessions->where('attendance_status', 'filled');
        $totalFilledAttendances = 0;
        $totalPresentAttendances = 0;
        foreach ($allFilled as $fs) {
            $totalFilledAttendances += $fs->attendances->count();
            $totalPresentAttendances += $fs->attendances->where('status', 'hadir')->count();
        }
        $averageAttendanceRate = $totalFilledAttendances > 0
            ? round(($totalPresentAttendances / $totalFilledAttendances) * 100, 1)
            : 0;

        return view('livewire.features.teacher.attendance.index', [
            'batches' => $batches,
            'sessions' => $sessions,
            'totalSessionsCount' => $totalSessionsCount,
            'unfilledCount' => $unfilledCount,
            'filledCount' => $filledCount,
            'lockedCount' => $lockedCount,
            'urgentSession' => $urgentSession,
            'averageAttendanceRate' => $averageAttendanceRate,
        ])->layout('layouts.teacher', [
            'title' => 'Absensi Kelas | Kitajago',
            'headerTitle' => 'Absensi Kelas',
        ]);
    }
}
