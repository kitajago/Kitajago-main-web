<?php

namespace App\Livewire\Features\Teacher\Material;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use Illuminate\View\View;
use Livewire\Component;

class Create extends Component
{
    public ?int $batchId = null;

    public ?int $sessionId = null;

    public string $title = '';

    public string $type = 'document';

    public ?string $description = '';

    public ?string $externalLink = '';

    public ?string $fileName = '';

    public function mount(): void
    {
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
        $this->sessionId = CourseSession::where('batch_id', $value)->first()?->id;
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
            'sessionId' => ['nullable', 'exists:course_sessions,id'],
            'description' => ['nullable', 'string', 'max:1500'],
            'externalLink' => ['nullable', 'url', 'max:255'],
            'fileName' => ['nullable', 'string', 'max:255'],
        ], [
            'batchId.required' => 'Batch kelas wajib dipilih.',
            'title.required' => 'Judul materi atau modul pembelajaran wajib diisi.',
            'type.required' => 'Format tipe materi wajib dipilih.',
            'externalLink.url' => 'Format tautan eksternal tidak valid.',
        ]);

        $batch = Batch::where('teacher_id', auth()->id())->findOrFail($this->batchId);

        CourseMaterial::create([
            'batch_id' => $batch->id,
            'course_session_id' => $this->sessionId ?: null,
            'teacher_id' => auth()->id(),
            'title' => $this->title,
            'type' => $this->type,
            'description' => $this->description ?: null,
            'file_name' => $this->fileName ?: 'Modul-'.slugify_text($this->title).'.pdf',
            'file_size' => '4.2 MB',
            'external_link' => $this->externalLink ?: null,
            'status' => 'approved',
            'curator_notes' => 'Diunggah oleh guru pengampu.',
        ]);

        session()->flash('message', "Materi \"{$this->title}\" berhasil diunggah untuk {$batch->name}.");

        $this->redirect(route('teacher.material.index'), navigate: true);
    }

    public function render(): View
    {
        $batches = Batch::where('teacher_id', auth()->id())
            ->with('course')
            ->orderBy('name')
            ->get();

        $sessions = $this->batchId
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

if (! function_exists('App\Livewire\Features\Teacher\Material\slugify_text')) {
    function slugify_text(string $text): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
    }
}
