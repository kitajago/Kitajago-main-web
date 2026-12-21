<?php

namespace App\Livewire\Features\Product;

use App\Models\LearningProduct;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class Manage extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $productId = null;

    public string $title = '';

    public string $kind = 'tbl';

    public string $description = '';

    public ?int $price = null;

    public string $assetTitle = '';

    public string $assetKind = 'module';

    public string $article = '';

    public $assetFile;

    public ?int $studentId = null;

    public ?int $accessDays = null;

    public function selectProduct(int $id): void
    {
        $this->authorizeManagement();
        $product = LearningProduct::findOrFail($id);
        $this->productId = $id;
        $this->title = $product->title;
        $this->kind = $product->kind;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->assetKind = $product->kind === 'vbl' ? 'video' : 'module';
    }

    public function newProduct(): void
    {
        $this->authorizeManagement();
        $this->reset('productId', 'title', 'kind', 'description', 'price', 'assetTitle', 'assetKind', 'article', 'assetFile', 'studentId', 'accessDays');
    }

    public function save(): void
    {
        $this->authorizeManagement();
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:4000'],
            'kind' => ['required', 'in:tbl,vbl'],
            'price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ]);

        $product = DB::transaction(function () use ($data) {
            $product = $this->productId ? LearningProduct::lockForUpdate()->findOrFail($this->productId) : new LearningProduct(['created_by' => auth()->id()]);
            if ($product->exists && $product->kind !== $data['kind'] && ($product->published_at || $product->assets()->exists())) {
                throw ValidationException::withMessages(['kind' => 'Ubah jenis sebelum menambahkan isi atau menerbitkan paket.']);
            }
            $product->fill($data)->save();

            return $product;
        });
        $this->selectProduct($product->id);
        session()->flash('lms', 'Paket disimpan.');
    }

    public function addAsset(): void
    {
        $product = $this->product();
        $kinds = $product->kind === 'vbl' ? 'video' : 'module,article';
        $data = $this->validate([
            'assetTitle' => ['required', 'string', 'max:255'],
            'assetKind' => ['required', 'in:'.$kinds],
            'article' => [$this->assetKind === 'article' ? 'required' : 'nullable', 'string', 'max:30000'],
            'assetFile' => $this->assetKind === 'article'
                ? ['prohibited']
                : ['required', 'file', $this->assetKind === 'video' ? 'mimes:mp4,webm' : 'mimes:pdf,ppt,pptx,doc,docx', 'max:10240'],
        ]);
        $path = ($data['assetFile'] ?? null)?->store('learning-products', 'local');
        throw_if($this->assetKind !== 'article' && ! $path, \RuntimeException::class, 'Berkas paket gagal disimpan.');
        try {
            DB::transaction(function () use ($product, $data, $path) {
                $current = LearningProduct::lockForUpdate()->findOrFail($product->id);
                if ($current->kind !== $product->kind) {
                    throw ValidationException::withMessages(['assetKind' => 'Jenis paket berubah. Pilih kembali jenis konten.']);
                }
                $current->assets()->insert([
                    'learning_product_id' => $current->id,
                    'title' => $data['assetTitle'],
                    'kind' => $data['assetKind'],
                    'body' => $data['assetKind'] === 'article' ? $data['article'] : null,
                    'file_path' => $path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (Throwable $error) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $error;
        }
        $this->reset('assetTitle', 'article', 'assetFile');
        session()->flash('lms', 'Isi paket ditambahkan.');
    }

    public function publish(): void
    {
        $product = $this->product();
        if (! $product->assets()->exists()) {
            throw ValidationException::withMessages(['product' => 'Tambahkan isi paket sebelum menerbitkannya.']);
        }

        $product->update(['published_at' => $product->published_at ?? now()]);
        session()->flash('lms', 'Paket tampil di katalog.');
    }

    public function grant(): void
    {
        $product = $this->product();
        abort_unless($product->published_at, 403);
        $data = $this->validate([
            'studentId' => ['required', 'integer', User::existsWithRole('participant')],
            'accessDays' => ['nullable', 'integer', 'between:1,3650'],
        ]);
        $product->accessRecords()->upsert([[
            'learning_product_id' => $product->id,
            'user_id' => $data['studentId'],
            'granted_by' => auth()->id(),
            'granted_at' => now(),
            'expires_at' => filled($data['accessDays']) ? now()->addDays($data['accessDays']) : null,
            'revoked_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]], ['learning_product_id', 'user_id'], ['granted_by', 'granted_at', 'expires_at', 'revoked_at', 'updated_at']);

        session()->flash('lms', 'Akses paket diaktifkan.');
    }

    public function revoke(int $student): void
    {
        $this->product()->accessRecords()->where('user_id', $student)->whereNotNull('granted_at')
            ->update(['revoked_at' => now(), 'updated_at' => now()]);
        session()->flash('lms', 'Akses paket dicabut.');
    }

    private function authorizeManagement(): void
    {
        abort_unless(auth()->user()->hasRole('admin', 'operator'), 403);
    }

    private function product(): LearningProduct
    {
        $this->authorizeManagement();

        return LearningProduct::findOrFail($this->productId);
    }

    public function render(): View
    {
        $this->authorizeManagement();
        $product = $this->productId ? $this->product() : null;

        return view('livewire.features.product.manage', [
            'product' => $product,
            'products' => LearningProduct::latest()->get(),
            'assets' => $product?->assets()->orderBy('id')->get() ?? collect(),
            'requests' => $product?->accessRecords()->join('users', 'users.id', '=', 'learning_product_access.user_id')
                ->latest('learning_product_access.created_at')->get(['learning_product_access.*', 'users.name', 'users.email']) ?? collect(),
            'students' => $product?->published_at ? User::withRole('participant')->orderBy('name')->get(['id', 'name', 'email']) : collect(),
        ])->layout('layouts.'.auth()->user()->activeRole(), ['headerTitle' => 'Paket Belajar Mandiri']);
    }
}
