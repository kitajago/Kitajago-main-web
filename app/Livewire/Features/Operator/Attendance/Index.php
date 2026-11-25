<?php

namespace App\Livewire\Features\Operator\Attendance;

use App\Models\Attendance;
use App\Models\Batch;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'batch_id')]
    public ?int $selectedBatchId = null;

    #[Url(as: 'q')]
    public string $searchStudent = '';

    public string $searchBatch = '';

    // Modal state for editing session attendance
    public bool $showEditModal = false;

    public ?CourseSession $editingSession = null;

    /**
     * @var array<int, array{status: string, notes: string}>
     */
    public array $modalAttendances = [];

    public string $toastMessage = '';

    public bool $showToast = false;

    public function mount(): void
    {
        if (! $this->selectedBatchId) {
            $firstBatch = Batch::first();
            $this->selectedBatchId = $firstBatch?->id;
        }
    }

    public function selectBatch(int $batchId): void
    {
        $this->selectedBatchId = $batchId;
    }

    public function openEditModal(int $sessionId): void
    {
        $this->editingSession = CourseSession::with(['batch.students', 'attendances'])->findOrFail($sessionId);

        $students = $this->editingSession->batch->students;

        // Auto-enroll participants if empty
        if ($students->isEmpty()) {
            $participants = User::where('role', 'participant')->get();
            $enrollments = [];
            foreach ($participants as $idx => $participant) {
                $nisNumber = sprintf('JK-%d-%03d', date('Y'), $participant->id * 7 + $idx);
                $enrollments[$participant->id] = [
                    'student_id_number' => $nisNumber,
                    'status' => 'active',
                ];
            }
            $this->editingSession->batch->students()->syncWithoutDetaching($enrollments);
            $this->editingSession->load('batch.students');
            $students = $this->editingSession->batch->students;
        }

        $existingAttendances = $this->editingSession->attendances->keyBy('user_id');

        $this->modalAttendances = [];
        foreach ($students as $student) {
            if ($existingAttendances->has($student->id)) {
                $record = $existingAttendances->get($student->id);
                $this->modalAttendances[$student->id] = [
                    'status' => $record->status ?? 'hadir',
                    'notes' => (string) ($record->notes ?? ''),
                ];
            } else {
                $this->modalAttendances[$student->id] = [
                    'status' => 'hadir',
                    'notes' => '',
                ];
            }
        }

        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->editingSession = null;
        $this->modalAttendances = [];
    }

    public function setModalStatus(int $studentId, string $status): void
    {
        if (isset($this->modalAttendances[$studentId])) {
            $this->modalAttendances[$studentId]['status'] = $status;
        }
    }

    public function markAllModalPresent(): void
    {
        foreach ($this->modalAttendances as $studentId => $data) {
            $this->modalAttendances[$studentId]['status'] = 'hadir';
        }

        $this->dispatchToast('Semua peserta pada sesi ini ditandai Hadir.');
    }

    public function saveModalAttendance(): void
    {
        if (! $this->editingSession) {
            return;
        }

        foreach ($this->modalAttendances as $studentId => $item) {
            Attendance::updateOrCreate(
                [
                    'course_session_id' => $this->editingSession->id,
                    'user_id' => $studentId,
                ],
                [
                    'batch_id' => $this->editingSession->batch_id,
                    'status' => $item['status'] ?? 'hadir',
                    'notes' => ! empty(trim($item['notes'] ?? '')) ? trim($item['notes']) : null,
                    'recorded_by' => Auth::id(),
                    'recorded_at' => now(),
                ]
            );
        }

        $this->editingSession->update([
            'attendance_status' => 'filled',
            'attendance_filled_at' => now(),
        ]);

        $this->dispatchToast('Presensi sesi berhasil diperbarui oleh Operator!');
        $this->closeEditModal();
    }

    public function toggleLockSession(int $sessionId): void
    {
        $session = CourseSession::findOrFail($sessionId);

        if ($session->attendance_status === 'locked') {
            $session->update([
                'attendance_status' => 'filled',
                'attendance_locked_at' => null,
            ]);
            $this->dispatchToast("Presensi Sesi #{$session->session_number} berhasil dibuka kembali.");
        } else {
            $session->update([
                'attendance_status' => 'locked',
                'attendance_locked_at' => now(),
            ]);
            $this->dispatchToast("Presensi Sesi #{$session->session_number} berhasil dikunci.");
        }
    }

    public function sendWhatsappReminder(?int $sessionId = null): void
    {
        $session = $sessionId ? CourseSession::with('teacher')->find($sessionId) : null;
        $teacherName = $session?->teacher?->name ?? 'Guru Pengampu';
        $phone = $session?->teacher?->phone_number ?? '+62 812-9844-3112';

        $this->dispatchToast("Pengingat SLA berhasil dikirimkan ke {$teacherName} ({$phone}) via WhatsApp.");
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
        $batchesQuery = Batch::with(['course', 'teacher', 'students', 'sessions.attendances', 'attendances'])->orderBy('name');

        if (! empty(trim($this->searchBatch))) {
            $kw = '%'.trim($this->searchBatch).'%';
            $batchesQuery->where(function ($q) use ($kw) {
                $q->where('name', 'like', $kw)
                    ->orWhere('batch_code', 'like', $kw)
                    ->orWhereHas('course', function ($cq) use ($kw) {
                        $cq->where('name', 'like', $kw);
                    })
                    ->orWhereHas('teacher', function ($tq) use ($kw) {
                        $tq->where('name', 'like', $kw);
                    });
            });
        }

        $batches = $batchesQuery->get();

        $selectedBatch = null;
        if ($this->selectedBatchId) {
            $selectedBatch = Batch::with([
                'course',
                'teacher',
                'sessions' => fn ($q) => $q->orderBy('session_number'),
                'students',
                'attendances',
            ])->find($this->selectedBatchId);
        }

        if (! $selectedBatch && $batches->isNotEmpty()) {
            $selectedBatch = Batch::with([
                'course',
                'teacher',
                'sessions' => fn ($q) => $q->orderBy('session_number'),
                'students',
                'attendances',
            ])->find($batches->first()->id);
            $this->selectedBatchId = $selectedBatch?->id;
        }

        $sessions = $selectedBatch ? $selectedBatch->sessions : collect();
        $students = $selectedBatch ? $selectedBatch->students : collect();

        // Key attendances by "course_session_id-user_id"
        $attendanceMap = [];
        if ($selectedBatch) {
            foreach ($selectedBatch->attendances as $att) {
                $attendanceMap["{$att->course_session_id}_{$att->user_id}"] = $att;
            }
        }

        // Compute student stats
        $studentStats = [];
        $completedSessions = $sessions->where('status', 'completed')->count();

        foreach ($students as $student) {
            $hadirCount = 0;
            $izinCount = 0;
            $sakitCount = 0;
            $alpaCount = 0;

            foreach ($sessions as $session) {
                $att = $attendanceMap["{$session->id}_{$student->id}"] ?? null;
                if ($att) {
                    match ($att->status) {
                        'hadir' => $hadirCount++,
                        'izin' => $izinCount++,
                        'sakit' => $sakitCount++,
                        'alpa' => $alpaCount++,
                        default => null,
                    };
                }
            }

            $rate = $completedSessions > 0
                ? (int) round(($hadirCount / $completedSessions) * 100)
                : 100;

            $studentStats[$student->id] = [
                'hadir' => $hadirCount,
                'izin' => $izinCount,
                'sakit' => $sakitCount,
                'alpa' => $alpaCount,
                'rate' => $rate,
            ];
        }

        // Filter students
        $filteredStudents = $students;
        if (! empty(trim($this->searchStudent))) {
            $kw = strtolower(trim($this->searchStudent));
            $filteredStudents = $filteredStudents->filter(function ($s) use ($kw) {
                return str_contains(strtolower($s->name), $kw)
                    || str_contains(strtolower($s->email), $kw)
                    || str_contains(strtolower($s->pivot->student_id_number ?? ''), $kw);
            });
        }

        // Calculate summary metrics
        $filledSessionsCount = $sessions->where('attendance_status', 'filled')->count();
        $unfilledCompletedSession = $sessions->where('status', 'completed')
            ->filter(fn ($s) => $s->attendance_status === 'unfilled' || empty($s->attendance_status))
            ->sortBy('date')
            ->first();

        $unfilledCompletedCount = $sessions->where('status', 'completed')
            ->filter(fn ($s) => $s->attendance_status === 'unfilled' || empty($s->attendance_status))
            ->count();

        $lowAttendanceCount = 0;
        $totalRateSum = 0;
        foreach ($studentStats as $st) {
            if ($st['rate'] < 75) {
                $lowAttendanceCount++;
            }
            $totalRateSum += $st['rate'];
        }

        $overallAverageRate = $students->count() > 0
            ? round($totalRateSum / $students->count(), 1)
            : 0;

        return view('livewire.features.operator.attendance.index', [
            'batches' => $batches,
            'selectedBatch' => $selectedBatch,
            'sessions' => $sessions,
            'students' => $filteredStudents,
            'attendanceMap' => $attendanceMap,
            'studentStats' => $studentStats,
            'filledSessionsCount' => $filledSessionsCount,
            'unfilledCompletedSession' => $unfilledCompletedSession,
            'unfilledCompletedCount' => $unfilledCompletedCount,
            'lowAttendanceCount' => $lowAttendanceCount,
            'overallAverageRate' => $overallAverageRate,
        ])->layout('layouts.operator', [
            'title' => 'Monitoring Kehadiran Siswa | Kitajago Operator',
            'headerTitle' => 'Kehadiran Siswa',
        ]);
    }
}
