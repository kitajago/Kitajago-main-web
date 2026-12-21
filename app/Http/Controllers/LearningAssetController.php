<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\LearningProduct;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LearningAssetController extends Controller
{
    public function product(Request $request, LearningProduct $learningProduct, int $asset): BinaryFileResponse
    {
        abort_unless($learningProduct->canBeReadBy($request->user()), 403);
        $item = $learningProduct->assets()->where('id', $asset)->first();

        return $this->serve($item?->file_path);
    }

    public function question(Request $request, Question $question, string $media): BinaryFileResponse
    {
        $actor = $request->user();
        $staffAllowed = $actor->hasRole('admin', 'operator') || ($actor->hasRole('teacher')
            && ($question->status === 'approved' || $question->created_by === $actor->id));
        $studentAllowed = $actor->hasRole('participant') && (
            Assessment::whereHas('questions', fn ($query) => $query->whereKey($question->id))
                ->whereHas('attempts', fn ($query) => $query->where('user_id', $actor->id))->exists()
            || $actor->enrolledBatches()->get()->contains(fn ($batch) => Assessment::forStudent($actor, $batch)
                ->where('kind', 'practice')->whereHas('questions', fn ($query) => $query->whereKey($question->id))->exists())
        );
        abort_unless($staffAllowed || $studentAllowed, 403);

        return $this->serve($media === 'image' ? $question->image_path : $question->audio_path);
    }

    private function serve(?string $path): BinaryFileResponse
    {
        $storage = Storage::disk('local');
        abort_unless($path && $storage->exists($path), 404);

        return response()->file($storage->path($path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ])->setPrivate();
    }
}
