<div class="mx-auto flex w-full max-w-5xl flex-col gap-6">
    <h1 class="font-headline-md text-3xl font-bold text-jk-navy">Akun siswa</h1>
    @if (session('message')) <p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p> @endif
    @error('delete') <p role="alert" class="rounded-xl bg-error-container p-3">{{ $message }}</p> @enderror

    <form wire:submit="save" class="space-y-4 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-jk-navy">{{ $editingId ? 'Edit akun siswa' : 'Tambah akun siswa' }}</h2>
        @if ($editingId)
            <label class="block">Nama siswa<input required wire:model="name" class="block w-full rounded-xl border border-jk-line p-2.5"></label>
            @error('name') <p role="alert" class="text-error">{{ $message }}</p> @enderror
        @endif
        <label class="block">Email siswa<input required type="email" wire:model="email" class="block w-full rounded-xl border border-jk-line p-2.5"></label>
        @error('email') <p role="alert" class="text-error">{{ $message }}</p> @enderror
        @unless ($editingId)
            <p class="text-sm text-on-surface-variant">Password awal <strong>Kitajago01</strong>. Minta siswa menggantinya setelah login melalui Profil.</p>
        @endunless
        <div class="flex gap-3">
            <button wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white disabled:opacity-60">{{ $editingId ? 'Simpan perubahan' : 'Buat akun' }}</button>
            @if ($editingId) <button type="button" wire:click="cancelEdit" class="px-3 font-semibold text-jk-blue">Batal</button> @endif
        </div>
    </form>

    <section class="space-y-3 rounded-2xl border border-jk-line bg-white p-5 shadow-sm">
        <h2 class="text-lg font-bold text-jk-navy">Daftar siswa</h2>
        @forelse ($students as $student)
            <div wire:key="student-{{ $student->id }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3">
                <div><p class="font-semibold">{{ $student->name }}</p><p class="break-all text-sm">{{ $student->email }} · {{ $student->disabled_at ? 'Nonaktif' : 'Aktif' }}</p></div>
                <div class="flex flex-wrap gap-3">
                    <button type="button" wire:click="edit({{ $student->id }})" class="font-semibold text-jk-blue">Edit</button>
                    <a wire:navigate href="{{ route('admin.user.index', ['student' => $student->id]) }}" class="font-semibold text-jk-blue">Status dan akses</a>
                    <button type="button" wire:click="delete({{ $student->id }})" wire:confirm="Hapus akun siswa ini?" class="font-semibold text-error">Hapus</button>
                </div>
            </div>
        @empty
            <p>Belum ada akun siswa.</p>
        @endforelse
        {{ $students->links() }}
    </section>
</div>
