<?php

namespace App\Livewire\Features\Teacher\Batch;

use App\Models\Batch;
use App\Models\CourseMaterial;
use App\Models\CourseSession;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public ?Batch $batch = null;

    public string $activeTab = 'tab-ringkasan';

    // Session Modal State
    public bool $showSessionModal = false;

    public ?int $editingSessionId = null;

    public int $sessionNumber = 1;

    public string $sessionTitle = '';

    public string $sessionDate = '';

    public string $sessionStartTime = '16:00';

    public string $sessionEndTime = '17:30';

    public ?string $sessionZoomLink = '';

    public ?string $sessionMeetingId = '';

    public ?string $sessionPasscode = '';

    public ?string $sessionDescription = '';

    // Material Modal State
    public bool $showMaterialModal = false;

    public ?int $editingMaterialId = null;

    public string $materialTitle = '';

    public string $materialType = 'document';

    public ?int $materialSessionId = null;

    public ?string $materialDescription = '';

    public ?string $materialLink = '';

    public ?string $materialFileName = '';

    // Delete Modals
    public bool $showDeleteSessionModal = false;

    public ?int $deletingSessionId = null;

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
    }

    protected function loadBatchRelations(): void
    {
        $this->batch->load([
            'course',
            'creator',
            'materials.session',
            'sessions' => function ($q) {
                $q->orderBy('session_number')->orderBy('date')->orderBy('start_time');
            },
        ]);
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    // SESSION MANAGEMENT
    public function openCreateSessionModal(): void
    {
        $this->editingSessionId = null;
        $maxNum = $this->batch->sessions->max('session_number') ?? 0;
        $this->sessionNumber = $maxNum + 1;
        $this->sessionTitle = '';
        $this->sessionDate = now()->addDays(1)->format('Y-m-d');
        $this->sessionStartTime = '16:00';
        $this->sessionEndTime = '17:30';
        $this->sessionZoomLink = $this->batch->zoom_link ?? '';
        $this->sessionMeetingId = '';
        $this->sessionPasscode = '';
        $this->sessionDescription = '';
        $this->showSessionModal = true;
    }

    public function openEditSessionModal(int $id): void
    {
        $session = CourseSession::where('batch_id', $this->batch->id)->findOrFail($id);

        $this->editingSessionId = $session->id;
        $this->sessionNumber = $session->session_number;
        $this->sessionTitle = $session->title;
        $this->sessionDate = $session->date ? $session->date->format('Y-m-d') : '';
        $this->sessionStartTime = substr((string) $session->start_time, 0, 5);
        $this->sessionEndTime = substr((string) $session->end_time, 0, 5);
        $this->sessionZoomLink = $session->zoom_link;
        $this->sessionMeetingId = $session->zoom_meeting_id;
        $this->sessionPasscode = $session->zoom_passcode;
        $this->sessionDescription = $session->description;
        $this->showSessionModal = true;
    }

    public function closeSessionModal(): void
    {
        $this->showSessionModal = false;
        $this->editingSessionId = null;
    }

    public function saveSession(): void
    {
        $this->validate([
            'sessionTitle' => ['required', 'string', 'max:255'],
            'sessionNumber' => ['required', 'integer', 'min:1', 'max:99'],
            'sessionDate' => ['required', 'date'],
            'sessionStartTime' => ['required'],
            'sessionEndTime' => ['required'],
            'sessionZoomLink' => ['nullable', 'url', 'max:255'],
            'sessionMeetingId' => ['nullable', 'string', 'max:100'],
            'sessionPasscode' => ['nullable', 'string', 'max:100'],
            'sessionDescription' => ['nullable', 'string', 'max:1000'],
        ], [
            'sessionTitle.required' => 'Materi / Topik sesi wajib diisi.',
            'sessionNumber.required' => 'Nomor pertemuan wajib diisi.',
            'sessionDate.required' => 'Tanggal pelaksanaan sesi wajib ditentukan.',
            'sessionStartTime.required' => 'Jam mulai sesi wajib diisi.',
            'sessionEndTime.required' => 'Jam selesai sesi wajib diisi.',
        ]);

        $data = [
            'batch_id' => $this->batch->id,
            'title' => $this->sessionTitle,
            'session_number' => $this->sessionNumber,
            'date' => $this->sessionDate,
            'start_time' => $this->sessionStartTime,
            'end_time' => $this->sessionEndTime,
            'zoom_link' => $this->sessionZoomLink ?: null,
            'zoom_meeting_id' => $this->sessionMeetingId ?: null,
            'zoom_passcode' => $this->sessionPasscode ?: null,
            'description' => $this->sessionDescription ?: null,
            'teacher_id' => auth()->id(),
        ];

        if ($this->editingSessionId) {
            $session = CourseSession::where('batch_id', $this->batch->id)->findOrFail($this->editingSessionId);
            $session->update($data);
            $this->feedbackMessage = "Sesi #{$session->session_number} (\"{$session->title}\") berhasil diperbarui.";
        } else {
            $data['created_by'] = auth()->id();
            $data['status'] = 'scheduled';
            CourseSession::create($data);
            $this->feedbackMessage = 'Sesi pembelajaran baru berhasil ditambahkan ke jadwal batch.';
        }

        $this->closeSessionModal();
        $this->loadBatchRelations();
    }

    public function confirmDeleteSession(int $id): void
    {
        $this->deletingSessionId = $id;
        $this->showDeleteSessionModal = true;
    }

    public function cancelDeleteSession(): void
    {
        $this->showDeleteSessionModal = false;
        $this->deletingSessionId = null;
    }

    public function deleteSession(): void
    {
        if ($this->deletingSessionId) {
            $session = CourseSession::where('batch_id', $this->batch->id)->find($this->deletingSessionId);
            if ($session) {
                $session->delete();
                $this->feedbackMessage = 'Sesi pembelajaran berhasil dihapus.';
            }
        }
        $this->showDeleteSessionModal = false;
        $this->deletingSessionId = null;
        $this->loadBatchRelations();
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
        $this->materialFileName = 'Modul-'.slugify_text($this->batch->name).'.pdf';
        $this->showMaterialModal = true;
    }

    public function closeMaterialModal(): void
    {
        $this->showMaterialModal = false;
        $this->editingMaterialId = null;
    }

    public function saveMaterial(): void
    {
        $this->validate([
            'materialTitle' => ['required', 'string', 'max:255'],
            'materialType' => ['required', 'in:document,slide,video,code,worksheet'],
            'materialSessionId' => ['nullable', 'exists:course_sessions,id'],
            'materialDescription' => ['nullable', 'string', 'max:1000'],
            'materialLink' => ['nullable', 'url', 'max:255'],
            'materialFileName' => ['nullable', 'string', 'max:255'],
        ], [
            'materialTitle.required' => 'Judul modul atau materi ajar wajib diisi.',
            'materialType.required' => 'Tipe format materi wajib dipilih.',
        ]);

        $data = [
            'batch_id' => $this->batch->id,
            'course_session_id' => $this->materialSessionId ?: null,
            'teacher_id' => auth()->id(),
            'title' => $this->materialTitle,
            'type' => $this->materialType,
            'description' => $this->materialDescription ?: null,
            'file_name' => $this->materialFileName ?: 'Modul-Ajar.pdf',
            'file_size' => '3.8 MB',
            'external_link' => $this->materialLink ?: null,
            'status' => 'approved',
            'curator_notes' => 'Diunggah langsung oleh guru pengampu.',
        ];

        CourseMaterial::create($data);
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

if (! function_exists('App\Livewire\Features\Teacher\Batch\slugify_text')) {
    function slugify_text(string $text): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
    }
}
