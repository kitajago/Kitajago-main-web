<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public Course $course;

    public bool $showDeleteModal = false;

    public function mount(Course $course): void
    {
        $this->course = $course->load(['teacher', 'creator']);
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
        $model = $this->course;
        if ($model->batches()->where(fn ($q) => $q->has('orders')->orHas('students'))->exists()) {
            session()->flash('error', 'Data dengan peserta atau riwayat pesanan harus dipertahankan. Ubah statusnya menjadi selesai.');
            $this->showDeleteModal = false;

            return;
        }
        $model->delete();

        session()->flash('success', 'Kelas berhasil dihapus.');

        $this->redirect(route(auth()->user()->managementRoute('class.index')), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.class.view')
            ->layout('layouts.'.auth()->user()->activeRole(), [
                'title' => "Detail Kelas: {$this->course->name} | Kitajago",
                'headerTitle' => 'Detail Kelas',
            ]);
    }
}
