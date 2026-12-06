<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $batch = Batch::openForEnrollment()->first();
        $participant = User::where('role', 'participant')
            ->when($batch, fn ($query) => $query->whereDoesntHave('enrolledBatches', fn ($q) => $q->whereKey($batch->id)))
            ->first();
        if ($batch && $participant && $batch->availableSeats() > 0) {
            Order::reserve($participant, $batch->id);
        }
    }
}
