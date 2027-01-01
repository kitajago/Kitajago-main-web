<?php

namespace App\Livewire\Features\Teacher\Material;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public ?TemporaryUploadedFile $file = null;

    public ?int $batchId = null;

    public ?int $sessionId = null;

    public string $title = '';

    public string $type = 'document';

    public ?string $description = '';

    public ?string $externalLink = '';

    public bool $isAnnotated = false;

    public ?CourseMaterial $material = null;

    public function mount(): void
    {
        if ($id = request('material')) {
            $this->material = CourseMaterial::where('teacher_id', auth()->id())->findOrFail($id);
            $this->batchId = $this->material->batch_id;
            $this->sessionId = $this->material->course_session_id;
            $this->title = $this->material->title;
            $this->type = $this->material->type;
            $this->isAnnotated = (bool) $this->material->is_annotated;
            $this->description = $this->material->description;
            $this->externalLink = $this->material->external_link;

            return;
        }
        $firstBatch = Batch::where('teacher_id', auth()->id())->first();
        if ($firstBatch) {
            $this->batchId = $firstBatch->id;
            $firstSession = CourseSession::where('batch_id', $firstBatch->id)->first();
            $this->sessionId = $firstSession?->id;
        }

        $paramBatch = request('batch_id');
        if ($paramBatch && Batch::where('teacher_id', auth()->id())->where('id', $paramBatch)->exists()) {
            $this->batchId = (int) $paramBatch;
            $this->sessionId = CourseSession::where('batch_id', $this->batchId)->first()?->id;
        }
    }

    public function updatedBatchId(mixed $value): void
    {
        $this->sessionId = Batch::where('teacher_id', auth()->id())->find($value)?->sessions()->first()?->id;
    }

    public function selectType(string $type): void
    {
        if (in_array($type, ['document', 'slide', 'video', 'code', 'worksheet'], true)) {
            $this->type = $type;
        }
    }

    public function save(): void
    {
        $this->validate([
            'batchId' => ['required', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:document,slide,video,code,worksheet'],
            'sessionId' => ['nullable', Rule::exists('course_sessions', 'id')->where('batch_id', $this->batchId)],
            'description' => ['nullable', 'string', 'max:1500'],
            'externalLink' => [Rule::requiredIf(! $this->file && ! $this->material?->hasStoredFile()), 'nullable', 'url:http,https', 'max:255'],
            'file' => ['nullable', 'file', 'max:25600'],
        ], [
            'batchId.required' => 'Batch kelas wajib dipilih.',
            'title.required' => 'Judul materi atau modul pembelajaran wajib diisi.',
            'type.required' => 'Format tipe materi wajib dipilih.',
            'externalLink.url' => 'Format tautan eksternal tidak valid.',
        ]);

        $batch = Batch::where('teacher_id', auth()->id())->findOrFail($this->batchId);

        $material = $this->material ? CourseMaterial::where('teacher_id', auth()->id())->findOrFail($this->material->id) : new CourseMaterial;
        $material->submitForReview([
            'course_id' => $batch->course_id,
            'batch_id' => $batch->id,
            'course_session_id' => $this->sessionId ?: null,
            'teacher_id' => auth()->id(),
            'title' => $this->title,
            'type' => $this->type,
            'is_annotated' => $this->isAnnotated,
            'description' => $this->description ?: null,
            'external_link' => $this->externalLink ?: null,
        ], $this->file);

        session()->flash('message', "Materi \"{$this->title}\" berhasil diunggah untuk {$batch->name}.");

        $this->redirect(route('teacher.material.index'), navigate: true);
    }

    public function render(): View
    {
        $batches = Batch::where('teacher_id', auth()->id())
            ->with('course')
            ->orderBy('name')
            ->get();

        $sessions = $batches->contains($this->batchId)
            ? CourseSession::where('batch_id', $this->batchId)->orderBy('session_number')->get()
            : collect();

        $selectedBatch = $this->batchId ? $batches->firstWhere('id', $this->batchId) : null;

        return view('livewire.features.teacher.material.create', [
            'batches' => $batches,
            'sessions' => $sessions,
            'selectedBatch' => $selectedBatch,
        ])->layout('layouts.teacher', [
            'title' => 'Unggah Materi & Modul Ajar | Kitajago',
            'headerTitle' => 'Upload Materi & Modul Ajar',
        ]);
    }
}
