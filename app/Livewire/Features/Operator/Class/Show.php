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
        $this->course->delete();

        session()->flash('success', 'Kelas berhasil dihapus.');

        $this->redirect(route('operator.class.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.features.operator.class.view')
            ->layout('layouts.operator', [
                'title' => "Detail Kelas: {$this->course->name} | Kitajago",
                'headerTitle' => 'Detail Kelas',
            ]);
    }
}
