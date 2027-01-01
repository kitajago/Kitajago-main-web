<?php

namespace App\Livewire\Features\Operator\Class;

use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Show extends Component
{
    use WithFileUploads;

    public Course $course;

    public bool $showDeleteModal = false;

    public ?TemporaryUploadedFile $materialFile = null;

    public string $materialTitle = '';

    public string $materialType = 'document';

    public bool $materialIsAnnotated = false;

    public string $materialDescription = '';

    public string $materialExternalLink = '';

    public function mount(Course $course): void
    {
        $this->course = $course->load(['teacher', 'teachers', 'creator', 'materials']);
    }

    public function addMaterial(): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);

        $this->validate([
            'materialTitle' => ['required', 'string', 'max:255'],
            'materialType' => ['required', 'in:document,slide,video,code,worksheet'],
            'materialDescription' => ['nullable', 'string', 'max:1500'],
            'materialExternalLink' => ['required_without:materialFile', 'nullable', 'url:http,https', 'max:255'],
            'materialFile' => ['nullable', 'file', 'max:25600'],
        ], [
            'materialTitle.required' => 'Judul materi wajib diisi.',
            'materialExternalLink.required_without' => 'Unggah berkas atau masukkan tautan materi/YouTube.',
            'materialExternalLink.url' => 'Format tautan tidak valid.',
        ]);

        $material = new CourseMaterial;
        $material->submitForReview([
            'course_id' => $this->course->id,
            'batch_id' => null,
            'course_session_id' => null,
            'teacher_id' => $this->course->teacher_id ?? auth()->id(),
            'title' => trim($this->materialTitle),
            'type' => $this->materialType,
            'is_annotated' => $this->materialIsAnnotated,
            'description' => trim($this->materialDescription) ?: null,
            'external_link' => trim($this->materialExternalLink) ?: null,
        ], $this->materialFile, status: 'approved', source: 'operator');

        $this->reset(['materialFile', 'materialTitle', 'materialType', 'materialIsAnnotated', 'materialDescription', 'materialExternalLink']);
        $this->course->load('materials');
        session()->flash('success', 'Materi kelas berhasil ditambahkan dan langsung tersedia untuk siswa.');
    }

    public function deleteMaterial(int $materialId): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);

        $material = CourseMaterial::where('course_id', $this->course->id)->findOrFail($materialId);
        $material->delete();

        $this->course->load('materials');
        session()->flash('success', 'Materi kelas berhasil dihapus.');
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
        if (! $model->deleteIfUnused()) {
            session()->flash('error', 'Kelas ini memiliki histori. Ubah statusnya menjadi selesai.');
            $this->showDeleteModal = false;

            return;
        }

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
