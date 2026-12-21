<?php

namespace Database\Seeders;

use App\Models\LearningProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningProductSeeder extends Seeder
{
    public function run(): void
    {
        $operator = User::where('role', 'operator')->first();
        if (! $operator) {
            return;
        }

        DB::transaction(function () use ($operator) {
            $product = LearningProduct::firstOrCreate(['title' => 'Demo paket dasar numerasi', 'created_by' => $operator->id], [
                'description' => 'Paket contoh berisi bacaan pendek tentang bilangan dan pembagian.',
                'kind' => 'tbl',
                'published_at' => now(),
            ]);

            if ($product->wasRecentlyCreated) {
                $product->assets()->insert([
                    'learning_product_id' => $product->id,
                    'title' => 'Mengenal pembagian',
                    'kind' => 'article',
                    'body' => 'Pembagian membagi suatu jumlah ke beberapa kelompok yang sama besar. Jika dua belas pensil dibagi kepada tiga orang, setiap orang mendapat empat pensil.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
