<?php

namespace App\Livewire\Features\Teacher\Attendance;

use App\Models\Batch;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;

class History extends Component
{
    #[Url(as: 'batch_id')]
    public ?int $selectedBatchId = null;

    #[Url(as: 'q')]
    public string $searchStudent = '';

    #[Url(as: 'filter')]
    public string $thresholdFilter = 'all'; // all, eligible (>=80%), warning (<80%)

    public function mount(): void
    {
        $teacher = Auth::user();
        if (! $this->selectedBatchId) {
            $firstBatch = Batch::where('teacher_id', $teacher->id)->first();
            $this->selectedBatchId = $firstBatch?->id;
        }
    }

    public function selectBatch(int $batchId): void
    {
        $this->selectedBatchId = $batchId;
    }

    public function render(): View
    {
        $teacher = Auth::user();
        $batches = Batch::where('teacher_id', $teacher->id)->orderBy('name')->get();

        $selectedBatch = null;
        if ($this->selectedBatchId) {
            $selectedBatch = Batch::with([
                'sessions' => fn ($q) => $q->orderBy('session_number'),
                'students',
                'attendances',
            ])->where('teacher_id', $teacher->id)
                ->where('id', $this->selectedBatchId)
                ->first();
        }

        if (! $selectedBatch && $batches->isNotEmpty()) {
            $selectedBatch = Batch::with([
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
        $totalSessions = $sessions->count();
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

            $recorded = $hadirCount + $izinCount + $sakitCount + $alpaCount;
            $rate = $recorded > 0 ? (int) round($hadirCount / $recorded * 100) : null;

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

        if ($this->thresholdFilter === 'eligible') {
            $filteredStudents = $filteredStudents->filter(function ($s) use ($studentStats) {
                return ($studentStats[$s->id]['rate'] ?? -1) >= 80;
            });
        } elseif ($this->thresholdFilter === 'warning') {
            $filteredStudents = $filteredStudents->filter(function ($s) use ($studentStats) {
                return ($studentStats[$s->id]['rate'] ?? 100) < 80;
            });
        }

        // Summary calculations
        $totalStudentsCount = $students->count();
        $warningStudentsCount = 0;

        foreach ($studentStats as $stat) {
            if ($stat['rate'] !== null && $stat['rate'] < 80) {
                $warningStudentsCount++;
            }
        }

        $rates = collect($studentStats)->pluck('rate')->filter(fn ($rate) => $rate !== null);
        $overallAverageRate = $rates->isEmpty() ? null : round($rates->avg(), 1);

        return view('livewire.features.teacher.attendance.history', [
            'batches' => $batches,
            'selectedBatch' => $selectedBatch,
            'sessions' => $sessions,
            'students' => $filteredStudents,
            'attendanceMap' => $attendanceMap,
            'studentStats' => $studentStats,
            'totalStudentsCount' => $totalStudentsCount,
            'warningStudentsCount' => $warningStudentsCount,
            'overallAverageRate' => $overallAverageRate,
            'completedSessionsCount' => $completedSessions,
        ])->layout('layouts.teacher', [
            'title' => 'Riwayat Absensi | Kitajago',
            'headerTitle' => 'Riwayat Absensi',
        ]);
    }
}
