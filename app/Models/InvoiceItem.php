<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invoice_id', 'position', 'name', 'notes', 'quantity', 'unit', 'unit_price'])]
class InvoiceItem extends Model
{
    protected function casts(): array
    {
        return ['notes' => 'array', 'quantity' => 'integer', 'unit_price' => 'integer'];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function amount(): int
    {
        return $this->quantity * $this->unit_price;
    }
}
