<?php

namespace App\Livewire\Features\Operator\Batch;

use App\Models\Batch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public Batch $batch;

    public bool $showDeleteModal = false;

    public ?int $studentId = null;

    public function mount(Batch $batch): void
    {
        $this->batch = $batch->load(['course', 'teacher', 'creator']);
    }

    public function confirmDelete(): void
    {
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteModal = false;
    }

    public function delete(): void
    {
        $model = $this->batch;
        if (! $model->deleteIfUnused()) {
            session()->flash('error', 'Batch ini memiliki histori. Ubah statusnya menjadi selesai.');
            $this->showDeleteModal = false;

            return;
        }

        session()->flash('success', 'Batch berhasil dihapus.');

        $this->redirect(route(auth()->user()->managementRoute('batch.index')), navigate: true);
    }

    public function enroll(): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);
        $this->validate(['studentId' => ['required', User::existsWithRole('participant')]]);

        DB::transaction(function () {
            $batch = Batch::lockForUpdate()->findOrFail($this->batch->id);
            if ($batch->students()->whereKey($this->studentId)->exists()) {
                return;
            }
            if ($batch->status === 'completed' || $batch->availableSeats() === 0) {
                throw ValidationException::withMessages(['studentId' => 'Batch sudah selesai atau tidak memiliki kursi kosong.']);
            }
            if ($batch->orders()->pending()->where('user_id', $this->studentId)->exists()) {
                throw ValidationException::withMessages(['studentId' => 'Peserta memiliki pesanan aktif. Selesaikan melalui menu pembayaran.']);
            }
            $batch->students()->attach($this->studentId);
        }, attempts: 5);

        $this->reset('studentId');
        session()->flash('success', 'Peserta terdaftar pada batch.');
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.view', [
            'enrolled' => $this->batch->students()->orderBy('name')->get(['users.id', 'users.name']),
            'availableStudents' => $this->batch->status === 'completed' ? collect() : User::withRole('participant')
                ->whereDoesntHave('enrolledBatches', fn ($query) => $query->whereKey($this->batch->id))
                ->orderBy('name')->get(['id', 'name', 'email']),
        ])
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => "Detail Batch: {$this->batch->name} | Kitajago",
                'headerTitle' => "Detail Batch: {$this->batch->name}",
            ]);
    }
}
