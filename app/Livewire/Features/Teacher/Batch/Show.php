<?php

namespace App\Livewire\Features\Teacher\Batch;

use App\Models\Batch;
use App\Models\CourseMaterial;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Show extends Component
{
    use WithFileUploads;

    public ?TemporaryUploadedFile $file = null;

    public ?Batch $batch = null;

    public string $activeTab = 'tab-ringkasan';

    // Material Modal State
    public bool $showMaterialModal = false;

    public ?int $editingMaterialId = null;

    public string $materialTitle = '';

    public string $materialType = 'document';

    public ?int $materialSessionId = null;

    public ?string $materialDescription = '';

    public ?string $materialLink = '';

    public bool $materialIsAnnotated = false;

    // Delete Modals
    public bool $showDeleteMaterialModal = false;

    public ?int $deletingMaterialId = null;

    public ?string $feedbackMessage = null;

    public function mount(?Batch $batch = null): void
    {
        if ($batch && $batch->exists) {
            $this->batch = $batch;
        } else {
            $batchId = request('batch_id');
            if ($batchId) {
                $this->batch = Batch::where('teacher_id', auth()->id())->find($batchId);
            }
            if (! $this->batch) {
                $this->batch = Batch::where('teacher_id', auth()->id())->first();
            }
        }

        if (! $this->batch) {
            $this->redirect(route('teacher.batch.index'), navigate: true);

            return;
        }

        if ($this->batch->teacher_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke batch ini.');
        }

        $this->loadBatchRelations();
        $this->coursePlanUrl = $this->batch->course_plan_url;
        $this->recordingLinks = $this->batch->sessions->pluck('recording_link', 'id')->all();
    }

    public function hydrate(): void
    {
        if ($this->batch) {
            abort_unless($this->batch->teacher_id === auth()->id(), 403);
        }
    }

    protected function loadBatchRelations(): void
    {
        $this->batch->load([
            'course',
            'creator', 'students',
            'materials.session',
            'sessions' => function ($q) {
                $q->orderBy('session_number')->orderBy('date')->orderBy('start_time');
            },
        ]);
    }

    public ?string $coursePlanUrl = null;

    public array $recordingLinks = [];

    public function saveCoursePlan(): void
    {
        $batch = Batch::where('teacher_id', auth()->id())->findOrFail($this->batch?->id);
        $this->validate(['coursePlanUrl' => ['nullable', 'url:http,https', 'max:255']]);
        $batch->update(['course_plan_url' => $this->coursePlanUrl ?: null]);
        $this->feedbackMessage = 'Course Plan tersimpan.';
    }

    public function saveRecording(int $sessionId): void
    {
        $batch = Batch::where('teacher_id', auth()->id())->findOrFail($this->batch?->id);
        $session = $batch->sessions()->findOrFail($sessionId);
        $this->validate(["recordingLinks.$sessionId" => ['present', 'nullable', 'url:http,https', 'max:255']]);
        $session->update(['recording_link' => $this->recordingLinks[$sessionId] ?: null]);
        $this->feedbackMessage = 'Tautan rekaman tersimpan.';
    }

    public array $scores = [];

    public function saveScore(int $studentId): void
    {
        abort_unless($this->batch->fresh()->teacher_id === auth()->id(), 403);
        $this->validate(["scores.$studentId" => ['required', 'integer', 'between:0,100']]);
        abort_unless($this->batch->students()->whereKey($studentId)->exists(), 404);
        $this->batch->students()->updateExistingPivot($studentId, ['final_score' => $this->scores[$studentId]]);
        $this->loadBatchRelations();
        $this->feedbackMessage = 'Nilai akhir peserta tersimpan.';
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    // MATERIAL MANAGEMENT
    public function openCreateMaterialModal(): void
    {
        $this->editingMaterialId = null;
        $this->materialTitle = '';
        $this->materialType = 'document';
        $this->materialSessionId = $this->batch->sessions->first()?->id;
        $this->materialDescription = '';
        $this->materialLink = '';
        $this->materialIsAnnotated = false;
        $this->reset('file');
        $this->showMaterialModal = true;
    }

    public function closeMaterialModal(): void
    {
        $this->showMaterialModal = false;
        $this->editingMaterialId = null;
    }

    public function saveMaterial(): void
    {
        abort_unless($this->batch->fresh()->teacher_id === auth()->id(), 403);
        $this->validate([
            'materialTitle' => ['required', 'string', 'max:255'],
            'materialType' => ['required', 'in:document,slide,video,code,worksheet'],
            'materialSessionId' => ['nullable', Rule::exists('course_sessions', 'id')->where('batch_id', $this->batch->id)],
            'materialDescription' => ['nullable', 'string', 'max:1000'],
            'materialLink' => ['required_without:file', 'nullable', 'url:http,https', 'max:255'],
            'file' => ['nullable', 'file', 'max:25600'],
        ], [
            'materialTitle.required' => 'Judul modul atau materi ajar wajib diisi.',
            'materialType.required' => 'Tipe format materi wajib dipilih.',
        ]);

        $data = [
            'course_id' => $this->batch->course_id,
            'batch_id' => $this->batch->id,
            'course_session_id' => $this->materialSessionId ?: null,
            'teacher_id' => auth()->id(),
            'title' => $this->materialTitle,
            'type' => $this->materialType,
            'is_annotated' => $this->materialIsAnnotated,
            'description' => $this->materialDescription ?: null,
            'external_link' => $this->materialLink ?: null,
        ];

        (new CourseMaterial)->submitForReview($data, $this->file);
        $this->feedbackMessage = "Materi \"{$this->materialTitle}\" berhasil ditambahkan ke modul batch.";
        $this->closeMaterialModal();
        $this->loadBatchRelations();
    }

    public function confirmDeleteMaterial(int $id): void
    {
        $this->deletingMaterialId = $id;
        $this->showDeleteMaterialModal = true;
    }

    public function cancelDeleteMaterial(): void
    {
        $this->showDeleteMaterialModal = false;
        $this->deletingMaterialId = null;
    }

    public function deleteMaterial(): void
    {
        if ($this->deletingMaterialId) {
            $material = CourseMaterial::where('batch_id', $this->batch->id)->find($this->deletingMaterialId);
            if ($material) {
                $material->delete();
                $this->feedbackMessage = 'Materi berhasil dihapus dari batch.';
            }
        }
        $this->showDeleteMaterialModal = false;
        $this->deletingMaterialId = null;
        $this->loadBatchRelations();
    }

    public function render(): View
    {
        $batch = $this->batch;
        $course = $batch?->course;
        $sessions = $batch?->sessions ?? collect();
        $materials = $batch?->materials ?? collect();

        $totalSessions = $sessions->count();
        $completedSessions = $sessions->where('status', 'completed')->count();
        $nextSession = $sessions->whereIn('status', ['ongoing', 'scheduled'])->sortBy('date')->first();
        $progressPct = $totalSessions > 0 ? (int) round(($completedSessions / $totalSessions) * 100) : 0;

        return view('livewire.features.teacher.batch.show', [
            'batch' => $batch,
            'course' => $course,
            'sessions' => $sessions,
            'materials' => $materials,
            'totalSessions' => $totalSessions,
            'completedSessions' => $completedSessions,
            'nextSession' => $nextSession,
            'progressPct' => $progressPct,
        ])->layout('layouts.teacher', [
            'title' => ($batch ? $batch->name : 'Detail Batch').' | Kitajago',
            'headerTitle' => 'Detail Batch: '.($course?->name ?? 'Program'),
        ]);
    }
}
