<?php

namespace App\Livewire\Features\Teacher\Attendance;

use App\Models\Attendance;
use App\Models\CourseSession;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class Create extends Component
{
    #[Url(as: 'session_id')]
    public ?int $sessionId = null;

    public ?CourseSession $session = null;

    /**
     * @var array<int, array{status: string, notes: string}>
     */
    public array $attendances = [];

    public string $searchStudent = '';

    public string $mode = 'active'; // 'active' or 'locked'

    public string $toastMessage = '';

    public bool $showToast = false;

    public function mount(?CourseSession $session = null): void
    {
        $teacher = Auth::user();

        if ($session && $session->exists) {
            $this->session = $session;
            $this->sessionId = $session->id;
        } elseif ($this->sessionId) {
            $this->session = CourseSession::with(['batch.students', 'batch.teacher'])->find($this->sessionId);
        }

        // If no session specified, pick teacher's latest session needing attendance or first session
        if (! $this->session) {
            $this->session = CourseSession::whereHas('batch', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->where('requires_attendance', true);
            })->where('status', 'completed')
                ->where(function ($q) {
                    $q->whereNull('attendance_status')->orWhere('attendance_status', 'unfilled');
                })
                ->orderBy('date', 'desc')
                ->first();

            if (! $this->session) {
                $this->session = CourseSession::whereHas('batch', function ($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id)->where('requires_attendance', true);
                })->orderBy('date', 'desc')->first();
            }

            if ($this->session) {
                $this->sessionId = $this->session->id;
            }
        }

        // Validate session ownership
        if ($this->session) {
            if ($this->session->batch->teacher_id !== $teacher->id) {
                abort(403, 'Akses tidak diizinkan. Sesi ini bukan milik batch Anda.');
            }
            abort_unless($this->session->batch->requires_attendance, 403, 'Presensi tidak diwajibkan untuk batch ini.');

            if ($this->session->isAttendanceLocked()) {
                $this->mode = 'locked';
            }

            $this->loadAttendanceData();
        }
    }

    public function loadAttendanceData(): void
    {
        if (! $this->session) {
            return;
        }

        $this->session->load(['batch.students', 'attendances']);

        $students = $this->session->batch->students;

        $existingAttendances = $this->session->attendances->keyBy('user_id');

        $this->attendances = [];
        foreach ($students as $student) {
            if ($existingAttendances->has($student->id)) {
                $record = $existingAttendances->get($student->id);
                $this->attendances[$student->id] = [
                    'status' => $record->status ?? 'hadir',
                    'notes' => (string) ($record->notes ?? ''),
                ];
            } else {
                $this->attendances[$student->id] = [
                    'status' => 'hadir',
                    'notes' => '',
                ];
            }
        }
    }

    public function setStatus(int $studentId, string $status): void
    {
        if ($this->mode === 'locked') {
            return;
        }

        if (isset($this->attendances[$studentId])) {
            $this->attendances[$studentId]['status'] = $status;
        }
    }

    public function markAllPresent(): void
    {
        if ($this->mode === 'locked') {
            return;
        }

        foreach ($this->attendances as $studentId => $data) {
            $this->attendances[$studentId]['status'] = 'hadir';
        }

        $this->dispatchToast('Semua peserta berhasil ditandai Hadir.');
    }

    public function saveAttendance(): void
    {
        if (! $this->session) {
            return;
        }

        if ($this->session->batch->teacher_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $this->session->recordAttendance(Auth::user(), $this->attendances);

        $this->dispatchToast('Presensi sesi berhasil disimpan secara real-time!');
    }

    public function saveAndLockAttendance(): void
    {
        if (! $this->session) {
            return;
        }

        if ($this->session->batch->teacher_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $this->session->recordAttendance(Auth::user(), $this->attendances, true);

        $this->mode = 'locked';
        $this->dispatchToast('Presensi berhasil difinalisasi dan dikunci.');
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
        $students = collect();
        if ($this->session) {
            $allStudents = $this->session->batch->students;

            if (! empty(trim($this->searchStudent))) {
                $kw = strtolower(trim($this->searchStudent));
                $students = $allStudents->filter(function ($s) use ($kw) {
                    return str_contains(strtolower($s->name), $kw)
                        || str_contains(strtolower($s->email), $kw)
                        || str_contains(strtolower($s->pivot->student_id_number ?? ''), $kw);
                });
            } else {
                $students = $allStudents;
            }
        }

        // Live calculation of counters
        $hadir = 0;
        $izin = 0;
        $sakit = 0;
        $alpa = 0;
        $totalStudents = count($this->attendances);

        foreach ($this->attendances as $item) {
            match ($item['status'] ?? '') {
                'hadir' => $hadir++,
                'izin' => $izin++,
                'sakit' => $sakit++,
                'alpa' => $alpa++,
                default => null,
            };
        }

        $filledTotal = $hadir + $izin + $sakit + $alpa;
        $unfilled = max(0, $totalStudents - $filledTotal);
        $completionRate = $totalStudents > 0 ? (int) round(($filledTotal / $totalStudents) * 100) : 0;

        return view('livewire.features.teacher.attendance.create', [
            'session' => $this->session,
            'students' => $students,
            'hadirCount' => $hadir,
            'izinCount' => $izin,
            'sakitCount' => $sakit,
            'alpaCount' => $alpa,
            'unfilledCount' => $unfilled,
            'totalStudents' => $totalStudents,
            'completionRate' => $completionRate,
        ])->layout('layouts.teacher', [
            'title' => $this->session ? "Isi Absensi Sesi {$this->session->session_number} | Kitajago" : 'Absensi Kelas | Kitajago',
            'headerTitle' => $this->session ? "Isi Absensi Sesi {$this->session->session_number}" : 'Isi Absensi',
        ]);
    }
}
