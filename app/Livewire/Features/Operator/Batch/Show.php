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
        $this->batch->delete();

        session()->flash('success', 'Batch berhasil dihapus.');

        $this->redirect(route('operator.batch.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.batch.view')
            ->layout('layouts.operator', [
                'title' => "Detail Batch: {$this->batch->name} | Kitajago",
                'headerTitle' => "Detail Batch: {$this->batch->name}",
            ]);
    }
}
