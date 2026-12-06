<?php

namespace App\Livewire\Features\Admin\Report;

use App\Http\Controllers\LearningDocumentController;
use App\Models\Batch;
use App\Models\Course;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Index extends Component
{
    public string $start = '';

    public string $end = '';

    public string $courseId = '';

    public string $status = '';

    public ?int $selectedBatchId = null;

    private function batches(): Builder
    {
        return Batch::query()->with(['course', 'teacher'])->withCount(['students',
            'sessions as completed_sessions' => fn ($q) => $q->where('status', 'completed')
                ->when($this->start, fn ($q) => $q->whereDate('date', '>=', $this->start))
                ->when($this->end, fn ($q) => $q->whereDate('date', '<=', $this->end)),
            'attendances as recorded' => fn ($q) => $this->period($q, 'recorded_at'),
            'attendances as present' => fn ($q) => $this->period($q, 'recorded_at')->where('status', 'hadir'),
        ])->withSum(['orders as revenue' => fn ($q) => $this->period($q, 'paid_at')->where('status', 'paid')], 'amount')
            ->when($this->courseId, fn ($q) => $q->where('course_id', $this->courseId))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->orderBy('name');
    }

    private function period(Builder $query, string $column): Builder
    {
        return $query->when($this->start, fn ($q) => $q->where($column, '>=', CarbonImmutable::parse($this->start, 'Asia/Jakarta')->startOfDay()->utc()))
            ->when($this->end, fn ($q) => $q->where($column, '<', CarbonImmutable::parse($this->end, 'Asia/Jakarta')->addDay()->startOfDay()->utc()));
    }

    public function export(): StreamedResponse
    {
        return LearningDocumentController::csv('laporan-batch', ['Kelas', 'Batch', 'Peserta', 'Sesi selesai', 'Presensi hadir', 'Presensi tercatat', 'Pendapatan (Rp)'],
            $this->batches()->lazy(200)->map(fn ($b) => [$b->course->name, $b->name, $b->students_count, $b->completed_sessions, $b->present, $b->recorded, $b->revenue ?? 0]));
    }

    public function render(): View
    {
        $batches = $this->batches()->get();
        $selected = $batches->firstWhere('id', $this->selectedBatchId);
        $dailyRegistrations = $this->period(User::where('role', 'participant'), 'created_at')
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupByRaw('DATE(created_at)')->orderBy('day')->pluck('total', 'day');

        return view('livewire.features.admin.report.index', [
            'dailyRegistrations' => $dailyRegistrations,
            'registrations' => $selected ? $this->period($selected->attendances()->getQuery(), 'recorded_at')->with(['student', 'session'])->latest('recorded_at')->get() : collect(),
            'courses' => Course::orderBy('name')->get(), 'batches' => $batches,
            'newUsers' => $dailyRegistrations->sum(),
        ])->layout('layouts.admin');
    }
}
