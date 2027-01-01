<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

#[Fillable(['number', 'user_id', 'client_name', 'client_note', 'issued_on', 'due_note', 'discount', 'discount_label', 'terms', 'closing_note', 'status', 'paid_at', 'created_by'])]
class Invoice extends Model
{
    use HasFactory;
    use HasUuids;

    /**
     * Keep the numeric primary key internal; the public identifier is the uuid column.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Portal setting keys used on every invoice, with their fallback values.
     *
     * @var array<string, string>
     */
    public const Settings = [
        'invoice_bank' => '',
        'invoice_account_number' => '',
        'invoice_account_name' => '',
        'invoice_instagram' => '@kitajagoedu',
        'invoice_whatsapp' => '',
        'invoice_signer' => 'Admin Kita Jago',
        'invoice_terms' => "Pembayaran dilakukan sebelum sesi pertama.\nKirim bukti transfer ke admin Kita Jago.",
        'invoice_closing_note' => 'Terima kasih sudah mempercayakan proses belajar bersama Kita Jago.',
        'invoice_signature_path' => '',
    ];

    protected function casts(): array
    {
        return ['issued_on' => 'date', 'paid_at' => 'datetime', 'discount' => 'integer'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('position');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = '%'.trim($term).'%';

        return $query->where(fn (Builder $q) => $q->where('number', 'like', $term)->orWhere('client_name', 'like', $term));
    }

    /**
     * Build the next sequential invoice number for the month of the given date, e.g. KJ/2027/01/001.
     */
    public static function nextNumber(Carbon $date): string
    {
        $prefix = 'KJ/'.$date->format('Y/m').'/';
        $last = self::where('number', 'like', $prefix.'%')->lockForUpdate()->pluck('number')
            ->map(fn (string $number) => (int) substr($number, strlen($prefix)))->max() ?? 0;

        return $prefix.str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    public static function settings(): array
    {
        $stored = DB::table('portal_settings')->whereIn('key', array_keys(self::Settings))->pluck('value', 'key')->all();

        return array_merge(self::Settings, array_filter($stored, fn (?string $value) => $value !== null));
    }

    public function subtotal(): int
    {
        return (int) $this->items->sum(fn (InvoiceItem $item) => $item->amount());
    }

    public function total(): int
    {
        return max(0, $this->subtotal() - $this->discount);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function statusLabel(): string
    {
        return $this->isPaid() ? 'LUNAS' : 'BELUM DIBAYAR';
    }

    public function markPaid(): void
    {
        $this->update(['status' => 'paid', 'paid_at' => $this->paid_at ?? now()]);
    }

    public function markUnpaid(): void
    {
        $this->update(['status' => 'unpaid', 'paid_at' => null]);
    }

    public function fileName(): string
    {
        return 'Invoice_'.str_replace('/', '-', $this->number).'_'.str($this->client_name)->slug('_').'.pdf';
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp'.number_format($amount, 0, ',', '.');
    }

    /**
     * Spell an amount in Indonesian words, e.g. 1.100.000 becomes "satu juta seratus ribu".
     */
    public static function spellOut(int $amount): string
    {
        $ones = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        $spell = function (int $n) use (&$spell, $ones): string {
            return match (true) {
                $n < 12 => $ones[$n],
                $n < 20 => $spell($n - 10).' belas',
                $n < 100 => $spell(intdiv($n, 10)).' puluh '.$spell($n % 10),
                $n < 200 => 'seratus '.$spell($n - 100),
                $n < 1000 => $spell(intdiv($n, 100)).' ratus '.$spell($n % 100),
                $n < 2000 => 'seribu '.$spell($n - 1000),
                $n < 1_000_000 => $spell(intdiv($n, 1000)).' ribu '.$spell($n % 1000),
                $n < 1_000_000_000 => $spell(intdiv($n, 1_000_000)).' juta '.$spell($n % 1_000_000),
                default => $spell(intdiv($n, 1_000_000_000)).' miliar '.$spell($n % 1_000_000_000),
            };
        };

        return $amount === 0 ? 'nol' : trim(preg_replace('/\s+/', ' ', $spell($amount)));
    }
}
