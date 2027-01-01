<?php

namespace App\Livewire\Features\Assessment;

use App\Models\Assessment;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Question;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Manage extends Component
{
    use WithPagination;

    #[Locked]
    public string $kind;

    #[Locked]
    public ?int $revisionId = null;

    public string $title = '';

    public string $description = '';

    public string $deadline = '';

    public ?int $duration = null;

    public string $participantMode = 'batch';

    public ?int $examBatch = null;

    public ?int $courseSessionId = null;

    public array $batchIds = [];

    public array $courseIds = [];

    public array $studentIds = [];

    public array $questionIds = [];

    public array $notes = [];

    public function mount(?string $kind = null): void
    {
        $this->kind = $kind ?? (request()->routeIs('lms.exams') ? 'exam' : 'practice');
        abort_unless(in_array($this->kind, ['exam', 'practice'], true), 404);
    }

    public function updatedExamBatch(): void
    {
        $this->reset('studentIds');
    }

    public function revise(int $id): void
    {
        $this->authorizeStaff();
        $assessment = Assessment::where('kind', $this->kind)->where('status', 'rejected')->where('created_by', auth()->id())->findOrFail($id);
        $this->revisionId = $id;
        $this->title = $assessment->title;
        $this->description = $assessment->description ?? '';
        $this->deadline = $assessment->deadline?->tz('Asia/Jakarta')->format('Y-m-d\TH:i') ?? '';
        $this->duration = $assessment->duration_minutes;
        $this->participantMode = $assessment->participant_mode ?? 'batch';
        $this->courseSessionId = $assessment->course_session_id;
        $this->batchIds = $assessment->batches()->pluck('batches.id')->map(fn ($id) => (string) $id)->all();
        $this->examBatch = $this->kind === 'exam' ? (int) ($this->batchIds[0] ?? 0) : null;
        $this->courseIds = $assessment->courses()->pluck('courses.id')->map(fn ($id) => (string) $id)->all();
        $this->studentIds = $assessment->participants()->pluck('users.id')->map(fn ($id) => (string) $id)->all();
        $this->questionIds = $assessment->questions()->pluck('questions.id')->map(fn ($id) => (string) $id)->all();
    }

    public function save(): void
    {
        $actor = $this->authorizeStaff();
        $exam = $this->kind === 'exam';
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3500'],
            'questionIds' => ['required', 'array', 'min:1', 'max:100'],
            'questionIds.*' => ['required', 'integer', 'distinct'],
            ...($exam ? [
                'deadline' => ['required', 'date_format:Y-m-d\TH:i'],
                'duration' => ['required', 'integer', 'between:1,1440'],
                'participantMode' => ['required', 'in:batch,manual'],
                'examBatch' => ['required', 'integer'],
                'studentIds' => ['array', 'required_if:participantMode,manual', 'max:500'],
                'studentIds.*' => ['required', 'integer', 'distinct', User::existsWithRole('participant')],
            ] : [
                'batchIds' => ['array', 'max:100', 'required_without:courseIds'],
                'batchIds.*' => ['required', 'integer', 'distinct'],
                'courseIds' => [$actor->hasRole('teacher') ? 'prohibited' : 'array', 'max:100'],
                'courseIds.*' => ['required', 'integer', 'distinct'],
                'courseSessionId' => ['nullable', 'integer', 'exists:course_sessions,id'],
            ]),
        ]);

        $deadline = $exam ? Carbon::createFromFormat('Y-m-d\TH:i', $data['deadline'], 'Asia/Jakarta')->setSecond(0)->tz(config('app.timezone')) : null;
        $batchIds = $exam ? [$data['examBatch']] : ($data['batchIds'] ?? []);
        $courseIds = $exam ? [] : ($data['courseIds'] ?? []);
        $students = $exam && $data['participantMode'] === 'manual' ? $data['studentIds'] : [];

        DB::transaction(function () use ($actor, $exam, $data, $deadline, $batchIds, $courseIds, $students) {
            $model = $this->revisionId
                ? Assessment::where('kind', $this->kind)->where('status', 'rejected')->where('created_by', $actor->id)->lockForUpdate()->findOrFail($this->revisionId)
                : new Assessment;

            if ($this->batchesFor($actor)->whereKey($batchIds)->count() !== count($batchIds) || Course::whereKey($courseIds)->count() !== count($courseIds)) {
                throw ValidationException::withMessages(['scope' => 'Pilih kelas atau batch yang bisa Anda kelola.']);
            }
            if (Question::usable($this->kind)->whereKey($data['questionIds'])->count() !== count($data['questionIds'])) {
                throw ValidationException::withMessages(['questionIds' => 'Pilih soal terverifikasi dengan jenis yang sesuai.']);
            }

            $sessionId = $exam ? null : ($data['courseSessionId'] ?? null);
            if ($sessionId) {
                $allowedSession = CourseSession::whereKey($sessionId)
                    ->whereIn('batch_id', $this->batchesFor($actor)->select('id'))
                    ->exists();
                if (! $allowedSession) {
                    throw ValidationException::withMessages(['courseSessionId' => 'Pilih sesi dari batch yang bisa Anda kelola.']);
                }
            }

            $model->fill([
                'created_by' => $actor->id,
                'course_session_id' => $sessionId,
                'kind' => $this->kind,
                'title' => trim($data['title']),
                'description' => $data['description'] ?: null,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_notes' => null,
                'deadline' => $deadline,
                'duration_minutes' => $exam ? $data['duration'] : null,
                'participant_mode' => $exam ? $data['participantMode'] : null,
            ])->save();

            $model->questions()->detach();
            foreach (array_values($data['questionIds']) as $position => $questionId) {
                $model->questions()->attach($questionId, ['position' => $position + 1]);
            }
            $model->batches()->sync($batchIds);
            $model->courses()->sync($courseIds);
            $model->participants()->sync($students);
            $this->validateRelease($model);
            if ($actor->hasRole('admin', 'operator')) {
                $this->publish($model, $actor);
            }
        }, attempts: 5);

        $this->reset('revisionId', 'title', 'description', 'deadline', 'duration', 'participantMode', 'examBatch', 'courseSessionId', 'batchIds', 'courseIds', 'studentIds', 'questionIds');
        session()->flash('lms', $actor->hasRole('teacher') ? 'Dikirim untuk verifikasi.' : 'Sudah dirilis.');
    }

    public function review(int $id, bool $approve): void
    {
        $actor = $this->authorizeStaff();
        abort_unless($actor->hasRole('admin', 'operator'), 403);
        $this->validate(["notes.$id" => [$approve ? 'nullable' : 'required', 'string', 'max:1000']]);

        DB::transaction(function () use ($id, $approve, $actor) {
            $model = Assessment::where('kind', $this->kind)->where('status', 'pending')->lockForUpdate()->findOrFail($id);
            if ($approve) {
                $this->validateRelease($model);
                $this->publish($model, $actor, $this->notes[$id] ?? null);

                return;
            }

            $model->update(['status' => 'rejected', 'reviewed_by' => $actor->id, 'reviewed_at' => now(), 'review_notes' => $this->notes[$id]]);
        }, attempts: 5);

        session()->flash('lms', $approve ? 'Sudah diverifikasi dan dirilis.' : 'Dikembalikan untuk direvisi.');
    }

    private function validateRelease(Assessment $assessment): void
    {
        $questions = $assessment->questions()->get();
        if ($questions->isEmpty() || $questions->contains(fn (Question $question) => $question->status !== 'approved'
            || ! in_array($question->type, $assessment->isExam() ? ['pg', 'pgk'] : ['pg'], true))) {
            throw ValidationException::withMessages(['questionIds' => 'Pilih soal terverifikasi dengan jenis yang sesuai.']);
        }

        if (! $assessment->isExam()) {
            return;
        }

        if ($assessment->deadline->isPast()) {
            throw ValidationException::withMessages(['deadline' => 'Tenggat tryout harus di masa depan.']);
        }
        $batch = $assessment->batches()->lockForUpdate()->firstOrFail();
        $eligible = $batch->students()->withRole('participant')->pluck('users.id');
        $selected = $assessment->participants()->pluck('users.id');
        if ($eligible->isEmpty() || ($assessment->participant_mode === 'manual' && ($selected->isEmpty() || $selected->diff($eligible)->isNotEmpty()))) {
            throw ValidationException::withMessages(['studentIds' => 'Tryout wajib memiliki peserta dari batch terpilih.']);
        }
    }

    private function publish(Assessment $assessment, User $actor, ?string $notes = null): void
    {
        if ($assessment->participant_mode === 'batch') {
            $assessment->participants()->sync($assessment->batches()->firstOrFail()->students()
                ->withRole('participant')->pluck('users.id'));
        }

        $assessment->update([
            'status' => 'released',
            'released_at' => now(),
            'reviewed_at' => now(),
            'reviewed_by' => $actor->id,
            'review_notes' => $notes,
        ]);
    }

    private function authorizeStaff(): User
    {
        $actor = auth()->user();
        abort_unless($actor->hasRole('admin', 'operator', 'teacher'), 403);

        return $actor;
    }

    private function batchesFor(User $actor): Builder
    {
        return Batch::query()->when($actor->hasRole('teacher'), fn (Builder $query) => $query->where('teacher_id', $actor->id));
    }

    public function render(): View
    {
        $actor = $this->authorizeStaff();
        $batches = $this->batchesFor($actor);
        $selectedBatch = $this->examBatch ? (clone $batches)->find($this->examBatch) : null;
        $assessments = Assessment::where('kind', $this->kind)
            ->when($actor->hasRole('teacher'), fn (Builder $query) => $query->where(fn (Builder $scope) => $scope
                ->where('created_by', $actor->id)->orWhere(fn (Builder $released) => $released->where('status', 'released')
                ->whereHas('batches', fn (Builder $assigned) => $assigned->where('teacher_id', $actor->id)))))
            ->with(['batches.course', 'courses', 'questions', 'session'])->withCount('participants')->latest('id')->paginate(10);

        $availableSessions = $this->kind === 'practice'
            ? CourseSession::with('batch.course')
                ->whereIn('batch_id', $this->batchesFor($actor)->select('id'))
                ->orderBy('batch_id')
                ->orderBy('session_number')
                ->get()
            : collect();

        return view('livewire.features.assessment.manage', [
            'assessments' => $assessments,
            'questions' => Question::usable($this->kind)->latest('id')->get(),
            'batches' => $batches->with('course')->orderBy('name')->get(),
            'courses' => $actor->hasRole('teacher') ? collect() : Course::orderBy('name')->get(),
            'students' => $selectedBatch?->students()->withRole('participant')->orderBy('users.name')->get() ?? collect(),
            'availableSessions' => $availableSessions,
        ])->layout('layouts.'.$actor->activeRole(), ['headerTitle' => $this->kind === 'exam' ? 'Tryout' : 'Bank Package']);
    }
}
