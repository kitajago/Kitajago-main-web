<div class="mx-auto max-w-6xl space-y-6">
    <header class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-headline-md text-3xl font-bold text-jk-navy">Paket Belajar Mandiri</h1>
        <button type="button" wire:click="newProduct" class="rounded-xl border border-jk-line bg-white px-4 py-2 font-semibold text-jk-blue">Paket baru</button>
    </header>
    @if (session('lms')) <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('lms') }}</p> @endif
    @if ($errors->any()) <p role="alert" class="rounded-xl bg-error-container p-3 text-error">{{ $errors->first() }}</p> @endif

    <div class="grid gap-5 md:grid-cols-[1fr_2fr]">
        <section class="space-y-3">
            <h2 class="text-xl font-bold text-jk-navy">Daftar paket</h2>
            @forelse ($products as $item)
                <button type="button" wire:key="product-{{ $item->id }}" wire:click="selectProduct({{ $item->id }})" aria-pressed="{{ $productId === $item->id ? 'true' : 'false' }}" class="block w-full rounded-xl border border-jk-line bg-white px-4 py-3 text-left">
                    <strong class="text-jk-navy">{{ $item->title }}</strong>
                    <span class="block text-sm">{{ strtoupper($item->kind) }} · {{ $item->published_at ? 'Terbit' : 'Draft' }}</span>
                </button>
            @empty <p>Belum ada paket.</p> @endforelse
        </section>

        <div class="space-y-5">
            <form wire:submit="save" class="space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                <h2 class="text-xl font-bold text-jk-navy">{{ $product ? 'Detail paket' : 'Buat paket' }}</h2>
                <label class="block">Nama paket<input wire:model="title" required class="mt-1 block w-full rounded-lg border border-jk-line p-2"></label>
                <label class="block">Jenis paket
                    <select wire:model="kind" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                        <option value="tbl">Text Based Learning</option><option value="vbl">Video Based Learning</option>
                    </select>
                </label>
                <label class="block">Deskripsi<textarea wire:model="description" required rows="3" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></textarea></label>
                <label class="block">Harga paket (Rp, opsional)<input wire:model="price" type="number" min="0" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></label>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Simpan paket</button>
            </form>

            @if ($product)
                <section class="space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                    <h2 class="text-xl font-bold text-jk-navy">Isi paket</h2>
                    @foreach ($assets as $asset)
                        <p wire:key="manage-asset-{{ $asset->id }}">{{ $asset->title }} · {{ ['article' => 'Artikel', 'module' => 'Modul', 'video' => 'Video'][$asset->kind] }}</p>
                    @endforeach
                    <form wire:submit="addAsset" class="space-y-3 border-t border-jk-line pt-3">
                        <label class="block">Judul konten<input wire:model="assetTitle" required class="mt-1 block w-full rounded-lg border border-jk-line p-2"></label>
                        <label class="block">Jenis konten
                            <select wire:model.live="assetKind" class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                                @if ($product->kind === 'tbl') <option value="module">Modul</option><option value="article">Artikel</option>
                                @else <option value="video">Video</option> @endif
                            </select>
                        </label>
                        @if ($assetKind === 'article')
                            <label class="block">Isi artikel<textarea wire:model="article" required rows="5" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></textarea></label>
                        @else
                            <label class="block">Berkas (maks. 10 MB)<input type="file" wire:model="assetFile" class="mt-1 block max-w-full"></label>
                        @endif
                        <button type="submit" wire:loading.attr="disabled" class="rounded-xl border border-jk-line px-4 py-2 font-semibold text-jk-blue">Tambah konten</button>
                        <span wire:loading role="status">Memproses…</span>
                    </form>
                    @if (! $product->published_at)
                        <button type="button" wire:click="publish" wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Terbitkan paket</button>
                    @endif
                </section>

                @if ($product->published_at)
                    <section class="space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
                        <h2 class="text-xl font-bold text-jk-navy">Permintaan dan akses peserta</h2>
                        @forelse ($requests as $request)
                            <div wire:key="request-{{ $request->user_id }}" class="flex flex-wrap items-center justify-between gap-2 border-b border-jk-line py-2">
                                <div><p class="font-semibold">{{ $request->name }}</p><p class="text-sm">{{ $request->email }} · {{ $request->revoked_at ? 'Dicabut' : ($request->granted_at ? ($request->expires_at && now()->gte($request->expires_at) ? 'Kedaluwarsa' : 'Aktif') : 'Menunggu konfirmasi') }}</p></div>
                                @if ($request->granted_at && ! $request->revoked_at)
                                    <button type="button" wire:click="revoke({{ $request->user_id }})" wire:confirm="Cabut akses peserta ini?" class="font-semibold text-error">Cabut akses</button>
                                @endif
                            </div>
                        @empty <p>Belum ada permintaan.</p> @endforelse
                        <form wire:submit="grant" class="space-y-3 pt-2">
                            <label class="block">Peserta
                                <select wire:model="studentId" required class="mt-1 block w-full rounded-lg border border-jk-line p-2">
                                    <option value="">Pilih peserta</option>
                                    @foreach ($students as $student)
                                        <option wire:key="product-student-{{ $student->id }}" value="{{ $student->id }}">{{ $student->name }} · {{ $student->email }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="block">Masa akses (hari, kosong jika tanpa batas)<input type="number" wire:model="accessDays" min="1" max="3650" class="mt-1 block w-full rounded-lg border border-jk-line p-2"></label>
                            <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2 font-semibold text-white">Konfirmasi dan aktifkan akses</button>
                        </form>
                    </section>
                @endif
            @endif
        </div>
    </div>
</div>
