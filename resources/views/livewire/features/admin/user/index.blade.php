<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Kelola pengguna</h1><button class="font-semibold text-jk-blue hover:underline" wire:click="export">Ekspor data pengguna</button></div>@if (session('message'))<p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>@endif @if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif
    <a wire:navigate href="{{ route('admin.user.students') }}" class="self-start rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white">Kelola akun siswa</a>
    <form wire:submit="invite" class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Undang guru</h2><div class="grid gap-3 md:grid-cols-2">
        <label>Nama guru<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="name" required></label><label>Email guru<input type="email" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="email" required></label></div>
        <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">Kirim tautan aktivasi</button></form>
    <div class="flex gap-3"><input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model.live.debounce.300ms="search" aria-label="Cari pengguna" placeholder="Cari nama, email, atau nomor HP">
        <select class="rounded-xl p-2" aria-label="Peran" wire:model.live="role"><option value="participant">Peserta</option><option value="teacher">Guru</option><option value="operator">Operator</option><option value="admin">Admin</option></select></div>
    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4">@forelse ($users as $user)<div class="flex flex-wrap items-center justify-between gap-3 border-b border-jk-line py-3 last:border-0" wire:key="user-{{ $user->id }}"><div><strong>{{ $user->name }}</strong><p>{{ $user->email }} · {{ $user->phone_number }}</p></div>
        <button class="font-semibold text-jk-blue" wire:click="selectUser({{ $user->id }})">Detail & akses</button>
        @if ($user->disabled_at)<span>Nonaktif</span>@elseif ($user->invited_at && ! $user->activated_at)<button class="font-semibold text-jk-blue hover:underline" wire:click="sendInvite({{ $user->id }})">Kirim ulang undangan</button>
        @else <span class="inline-flex rounded-full bg-jk-lime-20 px-3 py-1 text-sm font-semibold text-jk-navy">{{ $user->email_verified_at ? 'Email terverifikasi' : 'Menunggu verifikasi email' }}</span>@endif</div>
    @empty <p>Belum ada pengguna yang sesuai.</p>@endforelse {{ $users->links() }}</section>
    @if($selected)<section class="space-y-3 rounded-xl bg-white p-5"><h2 class="font-bold">{{ $selected->name }}</h2><p>{{ $selected->email }} · {{ $selected->phone_number }}</p><p>Terdaftar {{ $selected->created_at->format('d/m/Y') }} · {{ $selected->disabled_at ? 'Nonaktif' : 'Aktif' }}</p>
        @foreach ($privateEnrollments as $enrollment)
            <p wire:key="enrollment-{{ $enrollment->id }}">{{ $selected->disabled_at ? 'Akses nonaktif' : 'Akses aktif' }} · {{ $enrollment->course->name }} · {{ $enrollment->name }}</p>
        @endforeach
        @if (in_array('participant', $selected->availableRoles(), true) && ! $selected->disabled_at)
            <form wire:submit="grantPrivateAccess" class="flex flex-wrap items-end gap-3">
                <label>Beri akses Kitajago Private
                    <select required wire:model="privateBatchId" class="block w-full rounded-xl border border-jk-line p-2.5">
                        <option value="">Pilih batch</option>
                        @foreach ($privateBatches as $privateBatch)
                            <option value="{{ $privateBatch->id }}" @disabled($privateBatch->availableSeats() === 0 || $privateEnrollments->contains('id', $privateBatch->id))>{{ $privateBatch->course->name }} · {{ $privateBatch->name }}{{ $privateEnrollments->contains('id', $privateBatch->id) ? ' (sudah terdaftar)' : ($privateBatch->availableSeats() === 0 ? ' (penuh)' : '') }}</option>
                        @endforeach
                    </select>
                </label>
                <button wire:loading.attr="disabled" class="rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white">Aktifkan akses</button>
            </form>
        @endif
        @if(in_array('participant', $selected->availableRoles(), true) && ! $selected->hasVerifiedEmail() && ! $selected->disabled_at)
            <button class="font-semibold text-jk-blue" wire:click="verifyEmail" wire:confirm="Kepemilikan email peserta sudah Anda verifikasi secara langsung?">Verifikasi email secara manual</button>
        @endif
        @if($selected->id !== auth()->id())
            <label class="flex flex-wrap items-center gap-2">Peran utama
                <select class="rounded-xl border p-2" wire:model="newRole">
                    @foreach (\App\Models\User::ROLE_LABELS as $key => $label)
                        <option wire:key="primary-role-{{ $key }}" value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <fieldset class="flex flex-wrap gap-x-5 gap-y-2">
                <legend class="mb-2 font-semibold">Modul tambahan</legend>
                @foreach (\App\Models\User::ROLE_LABELS as $key => $label)
                    <label wire:key="additional-role-{{ $selected->id }}-{{ $key }}" class="flex items-center gap-2">
                        <input type="checkbox" wire:model="additionalRoles" value="{{ $key }}">
                        {{ $label }}
                    </label>
                @endforeach
            </fieldset>
            <button class="font-semibold text-jk-blue" wire:click="updateAccess" wire:confirm="Simpan perubahan hak akses?">Simpan peran</button>
            <button class="font-semibold text-jk-blue" wire:click="toggleAccess" wire:confirm="Ubah status akses akun ini?">{{ $selected->disabled_at ? 'Aktifkan kembali' : 'Nonaktifkan akun' }}</button>
        @endif</section>@endif<section class="space-y-3 rounded-xl bg-white p-5"><h2 class="font-bold">Daftar minat program</h2>
        @forelse($interests as $interest)<div wire:key="interest-{{ $interest->id }}"><strong>{{ $interest->name }} · {{ $interest->format }}</strong><p>{{ $interest->email }} · {{ $interest->phone }}</p>
        @if($interest->contacted_at)Sudah dihubungi {{ $interest->contacted_at }}@else <button wire:click="markContacted({{ $interest->id }})" class="text-jk-blue">Tandai sudah dihubungi</button>@endif</div>@empty <p>Belum ada yang mendaftar.</p>@endforelse {{ $interests->links() }}</section>
    <details class="space-y-3 rounded-xl bg-white p-5"><summary class="cursor-pointer font-semibold">Dokumen pendaftaran peserta</summary><form class="space-y-3" wire:submit="savePolicies">
        <label class="block">Syarat dan ketentuan<textarea class="block w-full rounded-xl border p-2" rows="5" wire:model="terms"></textarea></label>
        <label class="block">Kebijakan privasi<textarea class="block w-full rounded-xl border p-2" rows="5" wire:model="privacy"></textarea></label>
        <button class="font-semibold text-jk-blue">Simpan dokumen</button></form></details></div>
