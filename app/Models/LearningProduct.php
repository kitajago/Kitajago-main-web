<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

#[Fillable(['created_by', 'title', 'description', 'kind', 'price', 'published_at'])]
class LearningProduct extends Model
{
    use HasFactory;

    public function assets(): Builder
    {
        return DB::table('learning_product_assets')->where('learning_product_id', $this->id);
    }

    public function accessRecords(): Builder
    {
        return DB::table('learning_product_access')->where('learning_product_id', $this->id);
    }

    public function canBeReadBy(User $user): bool
    {
        return $user->hasRole('participant') && $user->disabled_at === null && $this->accessRecords()->where('user_id', $user->id)
            ->whereNotNull('granted_at')->whereNull('revoked_at')->where(fn (Builder $query) => $query
            ->whereNull('expires_at')->orWhere('expires_at', '>', now()))->exists();
    }

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'price' => 'integer'];
    }
}
