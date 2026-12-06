<?php

namespace App\Livewire;

use App\Models\Batch;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class BatchNews extends Component
{
    public ?Batch $batch = null;

    public string $body = '';

    private function news(): Builder
    {
        $user = auth()->user();
        $batches = $user->hasRole('teacher') ? $user->batches() : $user->enrolledBatches();

        return DB::table('batch_announcements as news')->join('batches', 'batches.id', '=', 'news.batch_id')
            ->whereIn('news.batch_id', $batches->select('batches.id'))
            ->when($this->batch, fn ($q) => $q->where('news.batch_id', $this->batch->id));
    }

    public function publish(): void
    {
        abort_unless(auth()->user()->hasRole('teacher') && $this->batch && auth()->user()->batches()->whereKey($this->batch->id)->exists(), 403);
        $this->validate(['body' => ['required', 'string', 'max:3000']]);
        DB::table('batch_announcements')->insert(['batch_id' => $this->batch->id, 'user_id' => auth()->id(), 'body' => trim($this->body), 'created_at' => now(), 'updated_at' => now()]);
        $this->reset('body');
    }

    public function markRead(int $id): void
    {
        abort_unless(auth()->user()->hasRole('participant') && $this->news()->where('news.id', $id)->exists(), 403);
        DB::table('announcement_reads')->insertOrIgnore(['user_id' => auth()->id(), 'announcement_id' => $id]);
    }

    public function render(): View
    {
        $news = $this->news()->leftJoin('announcement_reads as reads', fn ($join) => $join->on('reads.announcement_id', '=', 'news.id')->where('reads.user_id', auth()->id()))
            ->orderByDesc('news.id')->get(['news.*', 'batches.name as batch_name', 'reads.user_id as read_by']);

        return view('livewire.batch-news', compact('news'));
    }
}
