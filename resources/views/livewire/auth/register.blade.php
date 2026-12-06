<div class="w-full flex flex-col gap-space-lg">
    <!-- Header Form -->
    <div class="flex flex-col gap-space-xs">
        <h2 class="font-headline-md text-headline-md text-primary tracking-tight">
            Buat Akun Baru Kamu
        </h2>
        <p class="font-body-md text-body-md text-jk-navy/80">
            Daftarkan akunmu untuk mulai belajar, mengakses ruang kelas, dan menikmati rekaman sesi pembelajaran.
        </p>
    </div>
    <!-- Form Area -->
    <form class="flex flex-col gap-space-md" wire:submit="register">
        <!-- Nama Lengkap -->
        <div class="flex flex-col gap-space-xs">
            <label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between" for="name">
                <span>Nama Lengkap</span>
                <span class="text-[11px] font-label-sm text-outline font-normal">Wajib diisi</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-outline text-[20px] pointer-events-none">person</span>
                <input class="w-full h-12 pl-11 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline/70 shadow-sm focus:outline-none focus:bg-jk-white transition-all font-body-md text-body-md"
                    id="name" name="name" type="text" autocomplete="name" placeholder="Masukkan nama lengkap"
                    wire:model="name"
                    onblur="this.style.boxShadow='0 0 0 1px rgba(27, 70, 109, 0.14)';"
                    onfocus="this.style.boxShadow='0 0 0 2px #03359a, 0 0 0 5px rgba(3, 53, 154, 0.08)';"
                    style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" />
            </div>
            @error('name') <p data-swal-validation hidden style="display: none" class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Email -->
        <div class="flex flex-col gap-space-xs">
            <label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between" for="email">
                <span>Alamat Email</span>
                <span class="text-[11px] font-label-sm text-outline font-normal">Wajib diisi</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-outline text-[20px] pointer-events-none">alternate_email</span>
                <input class="w-full h-12 pl-11 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline/70 shadow-sm focus:outline-none focus:bg-jk-white transition-all font-body-md text-body-md"
                    id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com"
                    wire:model="email"
                    onblur="this.style.boxShadow='0 0 0 1px rgba(27, 70, 109, 0.14)';"
                    onfocus="this.style.boxShadow='0 0 0 2px #03359a, 0 0 0 5px rgba(3, 53, 154, 0.08)';"
                    style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" />
            </div>
            @error('email') <p data-swal-validation hidden style="display: none" class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Nomor WhatsApp -->
        <div class="flex flex-col gap-space-xs">
            <label class="font-label-md text-label-md text-jk-navy font-semibold flex items-center justify-between" for="phone_number">
                <span>Nomor WhatsApp</span>
                <span class="text-[11px] font-label-sm text-outline font-normal">Opsional</span>
            </label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-outline text-[20px] pointer-events-none">call</span>
                <input class="w-full h-12 pl-11 pr-4 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline/70 shadow-sm focus:outline-none focus:bg-jk-white transition-all font-body-md text-body-md"
                    id="phone_number" name="phone_number" type="tel" autocomplete="tel" placeholder="0812xxxxxxxx"
                    wire:model="phone_number"
                    onblur="this.style.boxShadow='0 0 0 1px rgba(27, 70, 109, 0.14)';"
                    onfocus="this.style.boxShadow='0 0 0 2px #03359a, 0 0 0 5px rgba(3, 53, 154, 0.08)';"
                    style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" />
            </div>
            @error('phone_number') <p data-swal-validation hidden style="display: none" class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Password Input -->
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center justify-between">
                <label class="font-label-md text-label-md text-jk-navy font-semibold" for="password">
                    Kata Sandi
                </label>
                <span class="font-label-sm text-label-sm text-outline font-normal">Minimal 8 karakter</span>
            </div>
            <div class="relative flex items-center">
                <span
                    class="material-symbols-outlined absolute left-3.5 text-outline text-[20px] pointer-events-none">lock</span>
                <input
                    class="w-full h-12 pl-11 pr-12 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline/70 shadow-sm focus:outline-none focus:bg-jk-white transition-all font-body-md text-body-md"
                    id="password" name="password"
                    wire:model="password"
                    onblur="this.style.boxShadow='0 0 0 1px rgba(27, 70, 109, 0.14)';"
                    onfocus="this.style.boxShadow='0 0 0 2px #03359a, 0 0 0 5px rgba(3, 53, 154, 0.08)';"
                    placeholder="Buat kata sandi" minlength="8" autocomplete="new-password"
                    style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" type="password" />
                <button aria-label="Lihat kata sandi"
                    class="absolute right-3.5 p-1 text-outline hover:text-jk-blue focus:outline-none rounded transition-colors flex items-center justify-center"
                    id="togglePassword" type="button">
                    <span class="material-symbols-outlined text-[20px]" id="eyeIcon">visibility_off</span>
                </button>
            </div>
            @error('password') <p data-swal-validation hidden style="display: none" class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Konfirmasi Kata Sandi -->
        <div class="flex flex-col gap-space-xs">
            <label class="font-label-md text-label-md text-jk-navy font-semibold" for="password_confirmation">Konfirmasi Kata Sandi</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3.5 text-outline text-[20px] pointer-events-none">lock_reset</span>
                <input class="w-full h-12 pl-11 pr-12 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline/70 shadow-sm focus:outline-none focus:bg-jk-white transition-all font-body-md text-body-md"
                    id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" placeholder="Ulangi kata sandi"
                    wire:model="password_confirmation"
                    onblur="this.style.boxShadow='0 0 0 1px rgba(27, 70, 109, 0.14)';"
                    onfocus="this.style.boxShadow='0 0 0 2px #03359a, 0 0 0 5px rgba(3, 53, 154, 0.08)';"
                    style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" />
                <button aria-label="Lihat konfirmasi kata sandi" class="absolute right-3.5 p-1 text-outline hover:text-jk-blue focus:outline-none rounded transition-colors flex items-center justify-center" id="toggleConfirmPassword" type="button">
                    <span class="material-symbols-outlined text-[20px]" id="confirmEyeIcon">visibility_off</span>
                </button>
            </div>
        </div>
        <!-- Persetujuan -->
        <div class="flex flex-col gap-space-xs pt-1">
            <label class="flex items-start gap-space-xs cursor-pointer select-none">
                <input class="w-4 h-4 mt-0.5 rounded text-jk-blue bg-surface-container-lowest focus:ring-jk-blue accent-jk-blue cursor-pointer" id="terms" name="terms" type="checkbox"
                    wire:model="terms" />
                <span class="font-body-sm text-body-sm text-on-surface-variant font-medium">Saya menyetujui pendaftaran akun peserta Kitajago.</span>
            </label>
            @error('terms') <p data-swal-validation hidden style="display: none" class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p> @enderror
        </div>
        <!-- Tombol CTA Daftar Utama -->
        <button
            class="w-full h-12 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-xs shadow-md hover:bg-secondary-fixed transition-all active:scale-[0.99] cursor-pointer"
            type="submit">
            <span>Daftar Sekarang</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>
    @if(config('services.google.client_id') && config('services.google.client_secret') && !session('login_challenge'))
        <!-- Divider Atau -->
    <div class="relative flex items-center justify-center my-0.5">
        <div class="w-full h-px bg-surface-container-high"></div>
        <span class="absolute bg-jk-white px-space-sm font-label-sm text-label-sm text-outline tracking-wide">
            atau daftar lebih cepat dengan
        </span>
    </div>
    <!-- Tombol Google Register -->
    <a href="{{ route('google.start') }}"
        class="w-full h-12 rounded-xl bg-surface-container-lowest text-on-surface font-label-md text-label-md flex items-center justify-center gap-space-sm shadow-sm hover:bg-surface-container-low transition-all"
        style="box-shadow: 0 0 0 1px rgba(27, 70, 109, 0.14);" >
        <svg class="w-5 h-5" viewbox="0 0 24 24">
            <path
                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                fill="#4285F4"></path>
            <path
                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                fill="#34A853"></path>
            <path
                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                fill="#FBBC05"></path>
            <path
                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                fill="#EA4335"></path>
        </svg>
        <span>Daftar dengan Akun Google</span>
    </a>
        @endif
    <!-- Tautan Login -->
    <div class="text-center pt-1">
        <p class="font-body-md text-body-md text-on-surface-variant">
            Sudah punya akun?
            <a class="font-label-md text-jk-blue font-bold hover:underline transition-colors ml-1"
                href="{{ route('login') }}">
                Masuk Sekarang
            </a>
        </p>
    </div>
    <!-- Badge Bantuan WhatsApp Admin -->
    <div class="rounded-xl p-space-sm bg-surface-container-low flex items-center justify-between gap-space-sm">
        <div class="flex items-center gap-space-xs text-on-surface-variant">
            <span class="material-symbols-outlined text-jk-green text-[20px]"
                style="font-variation-settings: 'FILL' 1;">support_agent</span>
            <span class="font-label-sm text-label-sm text-on-surface">Butuh bantuan
                daftar?</span>
        </div>
        @if(config('app.whatsapp_number'))<a class="font-label-sm text-label-sm text-jk-blue font-semibold hover:text-jk-navy flex items-center gap-1 transition-colors"
            href="https://wa.me/{{ config('app.whatsapp_number') }}" rel="noopener noreferrer" target="_blank">
            <span>Hubungi WA Admin</span>
            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
        </a>@endif
    </div>
    <script>
        // Toggle visibility untuk kedua field password
        function setupPasswordToggle(buttonId, inputId, iconId) {
            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!button || !input || !icon) return;
            button.addEventListener('click', () => {
                const hidden = input.type === 'password';
                input.type = hidden ? 'text' : 'password';
                icon.textContent = hidden ? 'visibility' : 'visibility_off';
            });
        }
        setupPasswordToggle('togglePassword', 'password', 'eyeIcon');
        setupPasswordToggle('toggleConfirmPassword', 'password_confirmation', 'confirmEyeIcon');

        // Validasi kecocokan password di browser
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        function validatePasswordMatch() {
            confirmation.setCustomValidity(confirmation.value && password.value !== confirmation.value
                ? 'Konfirmasi kata sandi tidak cocok.' : '');
        }
        password.addEventListener('input', validatePasswordMatch);
        confirmation.addEventListener('input', validatePasswordMatch);
    </script>
</div>
