<?php

namespace App\Livewire\Features\Teacher\Batch;

use App\Models\Batch;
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

    #[Url(as: 'sort')]
    public string $sortBy = 'terbaru';

    public function setFilter(string $status): void
    {
        $this->statusFilter = $status;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->statusFilter = 'all';
        $this->sortBy = 'terbaru';
    }

    public function render(): View
    {
        $teacherId = auth()->id();

        // Calculate counts specific to this teacher
        $baseTeacherQuery = Batch::where('teacher_id', $teacherId);
        $totalCount = (clone $baseTeacherQuery)->count();
        $activeCount = (clone $baseTeacherQuery)->where('status', 'active')->count();
        $upcomingCount = (clone $baseTeacherQuery)->where('status', 'upcoming')->count();
        $completedCount = (clone $baseTeacherQuery)->where('status', 'completed')->count();

        // Filtered batches query
        $batchesQuery = Batch::where('teacher_id', $teacherId)
            ->with(['course', 'sessions'])
            ->when($this->statusFilter === 'berjalan' || $this->statusFilter === 'active', function (Builder $q) {
                $q->where('status', 'active');
            })
            ->when($this->statusFilter === 'akan-datang' || $this->statusFilter === 'upcoming', function (Builder $q) {
                $q->where('status', 'upcoming');
            })
            ->when($this->statusFilter === 'selesai' || $this->statusFilter === 'completed', function (Builder $q) {
                $q->where('status', 'completed');
            })
            ->when(trim($this->search) !== '', function (Builder $q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('batch_code', 'like', $term)
                        ->orWhere('schedule_info', 'like', $term)
                        ->orWhereHas('course', function (Builder $c) use ($term) {
                            $c->where('name', 'like', $term)
                                ->orWhere('category', 'like', $term);
                        });
                });
            });

        if ($this->sortBy === 'jadwal') {
            $batchesQuery->orderBy('start_date', 'asc');
        } else {
            $batchesQuery->orderByDesc('created_at');
        }

        $batches = $batchesQuery->get();

        if ($this->sortBy === 'progres') {
            $batches = $batches->sortByDesc(fn (Batch $batch) => $batch->progressPercentage());
        }

        return view('livewire.features.teacher.batch.index', [
            'batches' => $batches,
            'totalCount' => $totalCount,
            'activeCount' => $activeCount,
            'upcomingCount' => $upcomingCount,
            'completedCount' => $completedCount,
        ])->layout('layouts.teacher', [
            'title' => 'Batch Saya | Kitajago',
            'headerTitle' => 'Batch Saya',
        ]);
    }
}
