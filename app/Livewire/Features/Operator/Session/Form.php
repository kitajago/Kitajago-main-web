<?php

namespace App\Livewire\Features\Operator\Session;

use App\Models\Batch;
use App\Models\CourseSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Form extends Component
{
    #[Locked]
    public ?int $sessionId = null;

    public ?int $batchId = null;

    public ?int $teacherId = null;

    public string $title = '';

    public int $sessionNumber = 1;

    public string $date = '';

    public string $startTime = '16:00';

    public string $endTime = '17:30';

    public ?string $zoomLink = '';

    public ?string $location = '';

    public ?string $zoomMeetingId = '';

    public ?string $zoomPasscode = '';

    public ?string $recordingLink = '';

    public string $status = 'scheduled';

    public ?string $description = '';

    public ?string $internalNotes = '';

    public ?string $conflictWarning = null;

    public function mount(?CourseSession $session = null): void
    {
        if ($session && $session->exists) {
            $this->sessionId = $session->id;
            $this->batchId = $session->batch_id;
            $this->teacherId = $session->teacher_id;
            $this->title = $session->title;
            $this->sessionNumber = $session->session_number;
            $this->date = $session->date ? $session->date->format('Y-m-d') : '';
            $this->startTime = substr((string) $session->start_time, 0, 5);
            $this->endTime = substr((string) $session->end_time, 0, 5);
            $this->zoomLink = $session->zoom_link;
            $this->location = $session->location;
            $this->zoomMeetingId = $session->zoom_meeting_id;
            $this->zoomPasscode = $session->zoom_passcode;
            $this->recordingLink = $session->recording_link;
            $this->status = $session->status;
            $this->description = $session->description;
            $this->internalNotes = $session->internal_notes;
        } else {
            $firstBatch = request()->filled('batch_id') ? Batch::with('teacher')->findOrFail(request()->integer('batch_id')) : Batch::with('teacher')->first();
            if ($firstBatch) {
                $this->batchId = $firstBatch->id;
                $this->teacherId = $firstBatch->teacher_id;
                $this->sessionNumber = (CourseSession::where('batch_id', $firstBatch->id)->max('session_number') ?? 0) + 1;
            }
            $this->date = now()->format('Y-m-d');
            $this->startTime = '16:00';
            $this->endTime = '17:30';
            $this->status = 'scheduled';
        }

        $this->checkScheduleConflict();
    }

    public function updatedBatchId(mixed $value): void
    {
        $batch = Batch::with('teacher')->find($value);
        if ($batch) {
            $this->teacherId = $batch->teacher_id;
            if (! $this->sessionId) {
                $this->sessionNumber = (CourseSession::where('batch_id', $batch->id)->max('session_number') ?? 0) + 1;
            }
        }
        $this->checkScheduleConflict();
    }

    public function updatedDate(): void
    {
        $this->checkScheduleConflict();
    }

    public function updatedStartTime(): void
    {
        $this->checkScheduleConflict();
    }

    public function updatedEndTime(): void
    {
        $this->checkScheduleConflict();
    }

    public function updatedTeacherId(): void
    {
        $this->checkScheduleConflict();
    }

    public function checkScheduleConflict(): void
    {
        $this->conflictWarning = null;

        if (! $this->teacherId || ! $this->date || ! $this->startTime || ! $this->endTime) {
            return;
        }

        $overlapping = CourseSession::where('teacher_id', $this->teacherId)
            ->whereDate('date', $this->date)
            ->when($this->sessionId, function ($q) {
                $q->where('id', '!=', $this->sessionId);
            })
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where('start_time', '<', $this->endTime)
                        ->where('end_time', '>', $this->startTime);
                });
            })
            ->first();

        if ($overlapping) {
            $teacher = User::find($this->teacherId);
            $teacherName = $teacher?->name ?? 'Guru ini';
            $startStr = substr((string) $overlapping->start_time, 0, 5);
            $endStr = substr((string) $overlapping->end_time, 0, 5);
            $this->conflictWarning = "Peringatan Bentrok: {$teacherName} telah memiliki sesi \"{$overlapping->title}\" pada jam {$startStr} – {$endStr} WIB.";
        }
    }

    public function applyRecommendationTime(string $start, string $end): void
    {
        $this->startTime = $start;
        $this->endTime = $end;
        $this->checkScheduleConflict();
    }

    public function save(): void
    {
        $this->validate([
            'batchId' => ['required', 'exists:batches,id'],
            'title' => ['required', 'string', 'max:255'],
            'sessionNumber' => ['required', 'integer', 'between:1,32767'],
            'date' => ['required', 'date'],
            'startTime' => ['required', 'date_format:H:i'],
            'endTime' => ['required', 'date_format:H:i', 'after:startTime'],
            'teacherId' => ['nullable', User::existsWithRole('teacher')],
            'zoomLink' => ['nullable', 'url:http,https', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'zoomMeetingId' => ['nullable', 'string', 'max:100'],
            'zoomPasscode' => ['nullable', 'string', 'max:100'],
            'recordingLink' => ['nullable', 'url:http,https', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
            'description' => ['nullable', 'string', 'max:1500'],
            'internalNotes' => ['nullable', 'string', 'max:1500'],
        ], [
            'batchId.required' => 'Batch pelatihan wajib dipilih.',
            'title.required' => 'Judul dan topik sesi pembelajaran wajib diisi.',
            'date.required' => 'Tanggal pelaksanaan sesi wajib ditentukan.',
            'startTime.required' => 'Jam mulai wajib diisi.',
            'endTime.required' => 'Jam selesai wajib diisi.',
            'zoomLink.url' => 'Format tautan Zoom tidak valid.',
        ]);

        $this->teacherId = Batch::findOrFail($this->batchId)->teacher_id;
        $this->checkScheduleConflict();
        if ($this->conflictWarning && $this->status !== 'cancelled') {
            $this->addError('startTime', $this->conflictWarning);

            return;
        }
        $data = [
            'batch_id' => $this->batchId,
            'title' => $this->title,
            'session_number' => $this->sessionNumber,
            'date' => $this->date,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'zoom_link' => $this->zoomLink ?: null,
            'location' => $this->location ?: null,
            'zoom_meeting_id' => $this->zoomMeetingId ?: null,
            'zoom_passcode' => $this->zoomPasscode ?: null,
            'recording_link' => $this->recordingLink ?: null,
            'teacher_id' => $this->teacherId ?: null,
            'status' => $this->status,
            'description' => $this->description ?: null,
            'internal_notes' => $this->internalNotes ?: null,
        ];

        if ($this->sessionId) {
            $session = DB::transaction(function () use ($data) {
                $session = CourseSession::lockForUpdate()->findOrFail($this->sessionId);
                if ($session->batch_id !== $this->batchId && ($session->status === 'completed' || $session->materials()->exists() || $session->attendances()->exists())) {
                    throw ValidationException::withMessages(['batchId' => 'Sesi yang sudah memiliki histori tidak bisa dipindahkan.']);
                }
                $session->update($data);

                return $session;
            });
            session()->flash('message', "Sesi \"{$session->title}\" berhasil diperbarui.");
        } else {
            $data['created_by'] = auth()->id();
            $session = CourseSession::create($data);
            session()->flash('message', "Sesi \"{$session->title}\" berhasil ditambahkan ke jadwal.");
        }

        $this->redirect(route(auth()->user()->managementRoute('session.index')), navigate: true);
    }

    public function render(): View
    {
        $batches = Batch::with(['course', 'teacher'])->orderBy('name')->get();
        $teachers = User::withRole('teacher')->orderBy('name')->get();
        $selectedBatch = $this->batchId ? Batch::with('course', 'teacher')->find($this->batchId) : null;
        $assignedTeacher = $this->teacherId ? User::find($this->teacherId) : $selectedBatch?->teacher;

        return view('livewire.features.operator.session.form', [
            'batches' => $batches,
            'teachers' => $teachers,
            'selectedBatch' => $selectedBatch,
            'assignedTeacher' => $assignedTeacher,
            'isEdit' => (bool) $this->sessionId,
        ])->layout('layouts.'.auth()->user()->activeRole(), [
            'title' => ($this->sessionId ? 'Edit Sesi' : 'Tambah Sesi').' | Kitajago',
            'headerTitle' => $this->sessionId ? 'Edit Sesi Webinar' : 'Tambah Sesi Pembelajaran',
        ]);
    }
}
