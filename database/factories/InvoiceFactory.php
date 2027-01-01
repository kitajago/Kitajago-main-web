<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'number' => 'KJ/'.now()->format('Y/m').'/'.fake()->unique()->numerify('9##'),
            'client_name' => fake()->name(),
            'client_note' => 'Peserta Program UTBK',
            'issued_on' => now()->toDateString(),
            'due_note' => 'Sebelum sesi pertama',
            'discount' => 0,
            'status' => 'unpaid',
        ];
    }

    public function withItem(int $quantity = 8, int $unitPrice = 150_000): static
    {
        return $this->afterCreating(fn (Invoice $invoice) => $invoice->items()->create([
            'position' => 0,
            'name' => 'Paket Belajar UTBK',
            'notes' => ['Record belajar + bank soal'],
            'quantity' => $quantity,
            'unit' => 'sesi',
            'unit_price' => $unitPrice,
        ]));
    }

    public function paid(): static
    {
        return $this->state(['status' => 'paid', 'paid_at' => now()]);
    }
}
