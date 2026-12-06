<div class="mx-auto flex w-full max-w-6xl flex-col gap-6"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">Profil & pengaturan akun</h1>@if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif @if (session('message'))<p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>@endif
    <form wire:submit="save" class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Data pribadi</h2>
        @if(auth()->user()->avatar_path)<img class="h-20 w-20 rounded-full object-cover" src="{{ route('learning.avatar', ['v' => auth()->user()->updated_at->timestamp]) }}" alt="Foto profil"><button type="button" class="font-semibold text-jk-blue hover:underline" wire:click="removePhoto">Hapus foto</button>@endif
        <label class="block">Foto profil (maksimal 2 MB)<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp"></label>
        <div class="grid gap-4 md:grid-cols-2">
            <label>Nama lengkap<input type="text" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="name"></label>
            <label>Email<input type="email" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="email"></label>
            <label>Nomor WhatsApp<input type="tel" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="phone_number"></label>
            <label>Tanggal lahir<input type="date" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="birth_date"></label>
            <label>Jenjang pendidikan<input type="text" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="education"></label>
            <label>Nama orang tua / wali<input type="text" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="guardian_name"></label>
            <label>Nomor WhatsApp wali<input type="tel" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" wire:model="guardian_phone"></label>
        </div><label class="block">Kata sandi saat ini (untuk mengganti email)<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" wire:model="current_password" autocomplete="current-password"></label>
        <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">Simpan perubahan</button>
    </form>
    <section class="rounded-2xl border border-jk-line bg-white p-5 shadow-sm space-y-4"><h2 class="font-title-md text-lg font-bold text-jk-navy">Keamanan akun</h2><label class="block">Kata sandi saat ini<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" wire:model="current_password" autocomplete="current-password"></label>
        <form class="space-y-3" wire:submit="changePassword"><label class="block">Kata sandi baru<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" wire:model="password" minlength="8" required></label>
        <label class="block">Konfirmasi kata sandi baru<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" wire:model="password_confirmation" required></label><button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">Perbarui kata sandi</button></form>
        <button class="font-semibold text-jk-blue hover:underline block" wire:click="toggleTwoFactor">{{ auth()->user()->two_factor_enabled ? 'Nonaktifkan' : 'Aktifkan' }} verifikasi dua langkah via email</button>
        <h3 class="font-title-md text-lg font-bold text-jk-navy">Perangkat aktif</h3>@forelse ($devices as $device)<p>{{ $device->user_agent }} · {{ date('d/m/Y H:i', $device->last_activity) }}
        @if($device->handle)<button class="font-semibold text-jk-blue" wire:click="revokeDevice('{{ $device->handle }}')">Keluarkan perangkat</button>@else · Perangkat ini @endif</p>@empty <p>Rincian perangkat belum tersedia.</p>@endforelse
        <button class="font-semibold text-jk-blue hover:underline" wire:click="logoutOthers">Keluar dari perangkat lain</button>
    </section></div>
