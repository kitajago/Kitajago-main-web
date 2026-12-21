<?php

namespace App\Livewire\Features\Product;

use App\Models\LearningProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class Show extends Component
{
    public ?LearningProduct $learningProduct = null;

    public function mount(?LearningProduct $learningProduct = null): void
    {
        $this->learningProduct = $learningProduct?->exists ? $learningProduct : null;
    }

    public function requestAccess(): void
    {
        $actor = auth()->user();
        abort_unless($actor?->hasRole('participant') && $actor->disabled_at === null && $this->learningProduct?->published_at, 403);

        $this->learningProduct->accessRecords()->insertOrIgnore([
            'learning_product_id' => $this->learningProduct->id,
            'user_id' => $actor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session()->flash('lms', 'Permintaan tercatat. Admin akan menghubungi Anda untuk informasi pembayaran dan aktivasi.');
    }

    public function render(): View
    {
        $actor = auth()->user();
        $product = $this->learningProduct;
        if ($product) {
            $access = $actor && $product->canBeReadBy($actor);
            abort_unless($product->published_at || $access, 404);

            return view('livewire.features.product.show', [
                'product' => $product,
                'assets' => $product->assets()->orderBy('id')->get($access ? ['*'] : ['id', 'title', 'kind']),
                'access' => $access,
                'requested' => $actor && $product->accessRecords()->where('user_id', $actor->id)->exists(),
            ])->layout($actor?->hasRole('participant') ? 'layouts.participant' : 'layouts.public', ['headerTitle' => 'Belajar Mandiri']);
        }

        abort_unless($actor?->hasRole('participant'), 403);
        $records = DB::table('learning_product_access')->where('user_id', $actor->id)->pluck('learning_product_id');

        return view('livewire.features.product.show', ['product' => null, 'products' => LearningProduct::whereIn('id', $records)->get()])
            ->layout('layouts.participant', ['headerTitle' => 'Produk Belajar Saya']);
    }
}
