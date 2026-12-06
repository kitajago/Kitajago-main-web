@component('layouts.auth', ['title' => 'Akses akun | Kitajago'])
    <div class="space-y-5"><h1 class="font-headline-md text-3xl font-bold tracking-tight text-jk-navy">{{ $reset ? (($invitation ?? false) ? 'Aktivasi akun guru' : 'Buat kata sandi baru') : 'Lupa kata sandi' }}</h1>@if ($errors->any())
        <div role="alert" class="rounded-xl bg-error-container p-3 text-on-error-container">{{ $errors->first() }}</div>
    @endif @if (session('message'))<p role="status" class="rounded-xl bg-jk-lime-20 p-3">{{ session('message') }}</p>@endif
        <form class="space-y-4" method="post" action="{{ route($reset ? 'password.update' : 'password.email') }}">@csrf
            <label class="block">Email<input type="email" name="email" value="{{ old('email', $email ?? '') }}" class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" required></label>
            @if ($reset)<input type="hidden" name="token" value="{{ $token }}">
                @if ($invitation)<label class="block">Nama lengkap<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" name="name" required></label><label class="block">Nomor WhatsApp<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" name="phone_number" type="tel"></label>@endif
                <label class="block">Kata sandi baru<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" name="password" minlength="8" required></label>
                <label class="block">Konfirmasi kata sandi<input class="w-full rounded-xl border border-jk-line bg-white px-3 py-2.5" type="password" name="password_confirmation" required></label>
            @endif
            <button class="inline-flex items-center justify-center rounded-xl bg-jk-blue px-4 py-2.5 font-semibold text-white hover:bg-jk-navy">{{ $reset ? 'Simpan dan lanjut masuk' : 'Kirim tautan ke email' }}</button></form>
        <a class="font-semibold text-jk-blue hover:underline" href="{{ route('login') }}">Kembali ke login</a>
    </div>
@endcomponent
