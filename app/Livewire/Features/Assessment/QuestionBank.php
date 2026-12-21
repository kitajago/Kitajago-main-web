<?php

namespace App\Livewire\Features\Assessment;

use App\Models\AssessmentAttempt;
use App\Models\Question;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

class QuestionBank extends Component
{
    use WithFileUploads, WithPagination;

    #[Locked]
    public ?int $revisionId = null;

    public string $type = 'pg';

    public string $prompt = '';

    public array $options = ['', '', '', ''];

    public array $correct = [];

    public string $explanation = '';

    public $image;

    public $audio;

    public array $notes = [];

    public function revise(int $id): void
    {
        abort_unless(auth()->user()->hasRole('teacher'), 403);
        $question = Question::query()->where('created_by', auth()->id())->where('status', 'rejected')->findOrFail($id);
        $this->revisionId = $question->id;
        $this->reset('image', 'audio');
        $this->type = $question->type;
        $this->prompt = $question->prompt;
        $this->options = array_pad($question->options, 4, '');
        $this->correct = array_map('strval', $question->answer_key);
        $this->explanation = $question->explanation;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->hasRole('teacher'), 403);
        $data = $this->validate([
            'type' => ['required', 'in:pg,pgk'],
            'prompt' => ['required', 'string', 'max:6000'],
            'options' => ['required', 'array:0,1,2,3', 'size:4'],
            'options.*' => ['nullable', 'string', 'max:1000'],
            'correct' => ['required', 'array', 'min:'.($this->type === 'pg' ? 1 : 2), 'max:'.($this->type === 'pg' ? 1 : 4)],
            'correct.*' => ['required', 'integer', 'distinct', 'between:0,3'],
            'explanation' => ['required', 'string', 'max:6000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:10240'],
        ]);
        $nonEmpty = array_filter(array_map(fn ($option) => trim((string) $option), $data['options']), fn ($option) => $option !== '');
        if (count($nonEmpty) < 2 || array_diff($data['correct'], array_keys($nonEmpty))) {
            throw ValidationException::withMessages(['correct' => 'Isi minimal dua opsi dan pilih kunci dari opsi yang terisi.']);
        }

        $indices = array_flip(array_keys($nonEmpty));
        $answerKey = AssessmentAttempt::normalized(array_map(fn ($option) => $indices[$option], $data['correct']));
        $stored = [];
        $replaced = [];
        try {
            foreach (['image', 'audio'] as $media) {
                if ($data[$media] ?? null) {
                    $stored[$media.'_path'] = $data[$media]->store('questions', 'local');
                    throw_unless($stored[$media.'_path'], \RuntimeException::class, 'Media soal gagal disimpan.');
                }
            }

            DB::transaction(function () use ($data, $stored, $nonEmpty, $answerKey, &$replaced) {
                $question = $this->revisionId
                    ? Question::query()->where('created_by', auth()->id())->where('status', 'rejected')->lockForUpdate()->findOrFail($this->revisionId)
                    : new Question;
                $replaced = array_filter(array_intersect_key($question->getAttributes(), $stored));
                $question->fill([
                    'created_by' => auth()->id(),
                    'type' => $data['type'],
                    'prompt' => trim($data['prompt']),
                    'options' => array_values($nonEmpty),
                    'answer_key' => $answerKey,
                    'explanation' => trim($data['explanation']),
                    'status' => 'pending',
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'review_notes' => null,
                    ...$stored,
                ])->save();
            });
        } catch (Throwable $error) {
            Storage::disk('local')->delete(array_values(array_filter($stored)));
            throw $error;
        }

        Storage::disk('local')->delete(array_values($replaced));
        $this->reset('revisionId', 'prompt', 'options', 'correct', 'explanation', 'image', 'audio');
        session()->flash('lms', 'Soal dikirim untuk verifikasi.');
    }

    public function review(int $id, bool $approve): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);
        $this->validate(["notes.$id" => [$approve ? 'nullable' : 'required', 'string', 'max:1000']]);
        Question::query()->whereKey($id)->where('status', 'pending')->update([
            'status' => $approve ? 'approved' : 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_notes' => $this->notes[$id] ?? null,
        ]);
        session()->flash('lms', $approve ? 'Soal tersedia di bank global.' : 'Soal dikembalikan ke guru untuk direvisi.');
    }

    public function render(): View
    {
        $actor = auth()->user();
        abort_unless($actor->hasRole('admin', 'operator', 'teacher'), 403);

        return view('livewire.features.assessment.question-bank', [
            'questions' => Question::with('creator')->when($actor->hasRole('teacher'), fn (Builder $query) => $query
                ->where(fn (Builder $scope) => $scope->where('status', 'approved')->orWhere('created_by', $actor->id)))
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->latest('id')->paginate(12),
        ])->layout('layouts.'.$actor->activeRole(), ['headerTitle' => 'Bank Soal']);
    }
}
