<?php

namespace App\Livewire\Features\Operator\Batch;

use App\Models\Batch;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public Batch $batch;

    public bool $showDeleteModal = false;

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
        if ($model->orders()->exists() || $model->students()->exists()) {
            session()->flash('error', 'Data dengan peserta atau riwayat pesanan harus dipertahankan. Ubah statusnya menjadi selesai.');
            $this->showDeleteModal = false;

            return;
        }
        $model->delete();

        session()->flash('success', 'Batch berhasil dihapus.');

        $this->redirect(route(auth()->user()->managementRoute('batch.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.view')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => "Detail Batch: {$this->batch->name} | Kitajago",
                'headerTitle' => "Detail Batch: {$this->batch->name}",
            ]);
    }
}
