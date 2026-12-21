<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['created_by', 'reviewed_by', 'type', 'prompt', 'options', 'answer_key', 'explanation', 'image_path', 'audio_path', 'status', 'review_notes', 'reviewed_at'])]
#[Hidden(['answer_key', 'explanation', 'image_path', 'audio_path'])]
class Question extends Model
{
    use HasFactory;

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeUsable(Builder $query, string $kind): Builder
    {
        return $query->where('status', 'approved')->whereIn('type', $kind === 'exam' ? ['pg', 'pgk'] : ['pg']);
    }

    protected function casts(): array
    {
        return ['options' => 'array', 'answer_key' => 'array', 'reviewed_at' => 'datetime'];
    }
}
