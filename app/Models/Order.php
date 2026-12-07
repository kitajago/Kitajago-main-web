<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable(['user_id', 'batch_id', 'course_name', 'batch_name', 'amount', 'promo_code', 'discount', 'expires_at', 'status', 'paid_at', 'confirmed_by'])]
class Order extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return ['amount' => 'integer', 'expires_at' => 'datetime', 'paid_at' => 'datetime'];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending')->where('expires_at', '>', now());
    }

    public function scopeFilterStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'pending' => $query->pending(),
            'expired' => $query->where('status', 'pending')->where('expires_at', '<=', now()),
            'paid', 'cancelled' => $query->where('status', $status),
            default => $query,
        };
    }

    public function effectiveStatus(): string
    {
        return $this->status === 'pending' && $this->expires_at->lte(now()) ? 'expired' : $this->status;
    }

    public function statusLabel(): string
    {
        return match ($this->effectiveStatus()) {
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            default => 'Menunggu konfirmasi',
        };
    }

    public function reference(): string
    {
        return 'KJ-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public static function reserve(User $participant, int $batchId, string $promoCode = ''): self
    {
        abort_unless($participant->hasRole('participant') && $participant->hasVerifiedEmail() && ! $participant->disabled_at, 403);

        return DB::transaction(function () use ($participant, $batchId, $promoCode) {
            $batch = Batch::with('course')->lockForUpdate()->findOrFail($batchId);
            $existing = self::whereBelongsTo($participant)->whereBelongsTo($batch)->pending()->first();
            if ($existing) {
                return $existing;
            }

            if (! $batch->isOpenForEnrollment() || $batch->students()->whereKey($participant->id)->exists()) {
                throw ValidationException::withMessages(['batch' => 'Pendaftaran ditutup atau kamu sudah terdaftar di batch ini.']);
            }

            if ($batch->availableSeats() < 1) {
                throw ValidationException::withMessages(['batch' => 'Kuota batch sudah penuh.']);
            }

            $discount = 0;
            $promoCode = strtoupper(trim($promoCode));
            if ($promoCode !== '') {
                $promo = DB::table('portal_settings')->whereIn('key', ['promo_code', 'promo_discount'])->pluck('value', 'key');
                if ($promoCode !== ($promo['promo_code'] ?? '') || (int) ($promo['promo_discount'] ?? 0) < 1) {
                    throw ValidationException::withMessages(['promoCode' => 'Kode promo tidak berlaku.']);
                }
                $discount = min($batch->fee(), (int) $promo['promo_discount']);
            }

            $order = self::create([
                'user_id' => $participant->id,
                'batch_id' => $batch->id,
                'course_name' => $batch->course->name,
                'batch_name' => $batch->name,
                'amount' => $batch->fee() - $discount,
                'promo_code' => $promoCode ?: null,
                'discount' => $discount,
                'expires_at' => now()->addDay(),
                'status' => 'pending',
            ]);

            if ($order->amount === 0) {
                $order->enroll($batch, null);
            }

            return $order;
        }, 3);
    }

    public function confirm(User $staff): void
    {
        abort_unless($staff->hasRole('admin', 'operator'), 403);
        $this->settle($staff->id);
    }

    public function settle(?int $confirmedBy): void
    {
        DB::transaction(function () use ($confirmedBy) {
            $batch = Batch::lockForUpdate()->findOrFail($this->batch_id);
            $order = self::lockForUpdate()->findOrFail($this->id);
            if ($order->status === 'paid') {
                return;
            }

            if ($order->effectiveStatus() !== 'pending' || ! $batch->isOpenForEnrollment()) {
                throw ValidationException::withMessages(['order' => 'Pesanan atau pendaftaran sudah ditutup.']);
            }
            if ($batch->students()->count() >= $batch->quota) {
                throw ValidationException::withMessages(['order' => 'Kuota peserta sudah penuh.']);
            }

            $order->enroll($batch, $confirmedBy);
        }, 3);
    }

    private function enroll(Batch $batch, ?int $confirmedBy): void
    {
        $batch->students()->syncWithoutDetaching([$this->user_id]);
        $this->update(['status' => 'paid', 'paid_at' => now(), 'confirmed_by' => $confirmedBy]);
    }

    public function cancel(User $actor): void
    {
        abort_unless($this->user_id === $actor->id || $actor->hasRole('admin', 'operator'), 403);
        if (self::whereKey($this->id)->pending()->update(['status' => 'cancelled']) === 0) {
            throw ValidationException::withMessages(['order' => 'Hanya pesanan yang masih menunggu yang dapat dibatalkan.']);
        }
    }
}
