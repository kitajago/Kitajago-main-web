<div class="flex flex-col w-full">
<!-- Toast Feedback Component -->
<div class="fixed bottom-6 right-6 z-50 transform translate-y-32 opacity-0 pointer-events-none transition-all duration-300 ease-out flex items-start gap-space-md p-space-md bg-surface-container-lowest rounded-xl shadow-xl max-w-md" id="toastNotification">
<div class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[24px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="flex flex-col flex-1">
<span class="font-title-md text-title-md text-primary leading-tight">Perubahan Berhasil Disimpan!</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-normal">Data profil kamu telah berhasil diperbarui ke sistem Kitajago.</p>
</div>
<button aria-label="Tutup notifikasi" class="text-outline hover:text-on-surface transition-colors p-1" onclick="hideToast()" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Header & Overview Block -->
<div class="flex flex-col gap-space-lg w-full mb-space-xl">
<!-- Breadcrumb & Titles -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-outline font-label-sm text-label-sm mb-1">
<a class="hover:text-primary transition-colors" href="#">Beranda</a>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Portal Siswa</a>
<span class="material-symbols-outlined text-[16px] text-outline-variant">chevron_right</span>
<span class="text-primary font-semibold">Profil &amp; Akun</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Profil &amp; Pengaturan Akun</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">Kelola informasi data diri, foto profil, dan keamanan akun belajarmu di Kitajago.</p>
</div>
<!-- Student Quick Overview Banner -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="relative">
<div class="w-16 h-16 rounded-full bg-primary-container flex items-center justify-center text-jk-lime font-title-md text-headline-sm shadow-md">
            RP
          </div>
<div class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-secondary-container flex items-center justify-center" title="Akun Terverifikasi">
<span class="material-symbols-outlined text-primary text-[14px] font-bold">verified</span>
</div>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs flex-wrap">
<span class="font-title-md text-title-md text-primary">Rina Pratama</span>
<span class="px-3 py-0.5 rounded-full font-label-sm text-label-sm bg-jk-lime-20 text-jk-navy font-semibold">Siswa Aktif</span>
</div>
<span class="font-label-sm text-label-sm text-outline mt-0.5">ID Siswa: #KJ-STU-8821 • Matematika &amp; Numerasi Fondasi</span>
</div>
</div>
<!-- Quick Security Metric -->
<div class="flex flex-col bg-surface-container-low p-space-md rounded-xl w-full lg:w-80">
<div class="flex items-center justify-between font-label-sm text-label-sm mb-1.5">
<span class="text-on-surface-variant font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-jk-green">security</span>
            Skor Keamanan Akun
          </span>
<span class="font-bold text-primary">85% (Kuat)</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-high overflow-hidden">
<div class="h-full bg-secondary-container rounded-full transition-all duration-500" style="width: 85%;"></div>
</div>
</div>
</div>
</div>
<!-- Interactive Tab Controls -->
<div class="flex items-center gap-space-sm mb-space-lg">
<button class="flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all bg-primary-container text-on-primary shadow-md" id="tabBtnPersonal" onclick="switchTab('personal')" type="button">
<span class="material-symbols-outlined text-[20px]">badge</span>
<span>Data Diri</span>
</button>
<button class="flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container hover:text-on-surface" id="tabBtnSecurity" onclick="switchTab('security')" type="button">
<span class="material-symbols-outlined text-[20px]">shield_lock</span>
<span>Keamanan Akun</span>
<span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-jk-lime-20 text-jk-navy font-semibold ml-1">Aman</span>
</button>
</div>
<!-- TAB CONTENT 1: DATA DIRI -->
<div class="flex flex-col gap-space-lg w-full" id="tabContentPersonal">
<!-- Avatar Management Card -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="relative shrink-0">
<div class="w-24 h-24 rounded-full bg-surface-container flex items-center justify-center overflow-hidden shadow-inner">
<img class="w-full h-full object-cover" data-alt="A brightly lit portrait of a 13-year-old Indonesian female student with cheerful expression, wearing a tidy polo shirt against an energetic academic cyan and deep blue background in high definition." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5Rr3a5QJQMMbQw6K3TKlHdOb0JXPVADVZN3EBjteQBm0qsdTYXTbuwixW6f51CvnZZjWsgs_QyS7qlsbTLqDr-LvCO81SYApy0CaKFdFcTr6_jWf44VVhoxy9kp_aLOBzI0bSlem62qnkDc45frEM1LgEA9p5sT2EqRnqgjQ1Hih3C_df9tg4bJm6ZQy04MGiyVKcwWKLgjLf8b7m-dApaOvaS35ARACrFAzmQtY"/>
</div>
<div class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center cursor-pointer shadow-md hover:bg-jk-blue transition-colors" title="Ganti Foto">
<span class="material-symbols-outlined text-[16px]">photo_camera</span>
</div>
</div>
<div class="flex flex-col">
<span class="font-title-md text-title-md text-primary">Foto Profil Kamu</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 max-w-md">Format JPG, PNG atau WebP. Maksimal ukuran berkas 2 MB. Disarankan rasio 1:1.</p>
<div class="flex items-center gap-space-sm mt-3">
<button class="px-space-md py-2 rounded-xl bg-surface-container-low text-primary hover:bg-surface-container font-label-md text-label-md transition-colors font-semibold" onclick="triggerToast('Foto profil berhasil diunggah')" type="button">Unggah Foto Baru</button>
<button class="px-space-md py-2 rounded-xl text-error hover:bg-error-container/20 font-label-md text-label-md transition-colors" onclick="triggerToast('Foto profil dihapus')" type="button">Hapus</button>
</div>
</div>
</div>
</div>
<!-- Personal Profile Form Details -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div>
<h2 class="font-title-md text-title-md text-primary">Informasi Data Pribadi</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Perbarui informasi utama untuk keperluan administrasi kelas dan sertifikat.</p>
</div>
<span class="hidden sm:inline-flex items-center gap-1 font-label-sm text-label-sm text-jk-green bg-jk-lime-20 px-3 py-1 rounded-full font-semibold">
<span class="material-symbols-outlined text-[16px]">check</span> Terdata Sinkron
        </span>
</div>
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-lg" id="profileForm" onsubmit="event.preventDefault(); triggerToast();">
<!-- Full Name -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputFullName">Nama Lengkap Siswa</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="inputFullName" required="" type="text" value="Rina Pratama"/>
<span class="material-symbols-outlined absolute right-3 text-jk-green text-[20px]">check_circle</span>
</div>
<div class="flex items-center gap-1 font-label-sm text-label-sm text-jk-green mt-0.5">
<span class="material-symbols-outlined text-[14px]">info</span>
<span>Nama ini akan dicetak resmi pada sertifikat kelulusan kelas.</span>
</div>
</div>
<!-- Email Address -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-primary" for="inputEmail">Alamat Email Siswa</label>
<span class="flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold bg-jk-lime-20 px-2 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[14px] text-jk-navy">verified</span> Terverifikasi
            </span>
</div>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md cursor-not-allowed transition-all" id="inputEmail" readonly="" type="email" value="rina.pratama@gmail.com"/>
<span class="material-symbols-outlined absolute right-3 text-outline text-[20px]">lock</span>
</div>
<span class="font-label-sm text-label-sm text-outline mt-0.5">Email utama untuk menerima tautan live Zoom, jadwal, dan bukti bayar.</span>
</div>
<!-- Phone / WhatsApp -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputPhone">Nomor WhatsApp Siswa</label>
<div class="flex items-center h-12 rounded-xl bg-surface-container-low overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:bg-surface-container-lowest transition-all">
<span class="px-space-md font-label-lg text-label-lg text-outline bg-surface-container-high h-full flex items-center shrink-0">+62</span>
<input class="w-full h-full px-space-md bg-transparent text-on-surface font-body-md text-body-md focus:outline-none" id="inputPhone" type="tel" value="812-3456-7890"/>
</div>
<span class="font-label-sm text-label-sm text-outline mt-0.5">Digunakan tutor untuk grup WhatsApp kelas dan pengingat jadwal ujian.</span>
</div>
<!-- Birth Date & Education Level -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputBirthDate">Tanggal Lahir</label>
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="inputBirthDate" type="text" value="14 Mei 2011"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputGrade">Jenjang Pendidikan</label>
<select class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all cursor-pointer" id="inputGrade">
<option value="SD Kelas 4">SD Kelas 4</option>
<option value="SD Kelas 5">SD Kelas 5</option>
<option value="SD Kelas 6">SD Kelas 6</option>
<option selected="" value="SMP Kelas 7">SMP Kelas 7</option>
<option value="SMP Kelas 8">SMP Kelas 8</option>
<option value="SMP Kelas 9">SMP Kelas 9</option>
</select>
</div>
</div>
<!-- Parent/Guardian Info -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputParentName">Nama Wali / Orang Tua</label>
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="inputParentName" type="text" value="Bambang Pratama (Ayah)"/>
<span class="font-label-sm text-label-sm text-outline mt-0.5">Kontak penanggung jawab belajar dan konsultasi perkembangan.</span>
</div>
<!-- Parent Contact -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="inputParentPhone">Kontak No. HP / WA Wali</label>
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="inputParentPhone" type="text" value="+62 811-9876-5432"/>
<span class="font-label-sm text-label-sm text-outline mt-0.5">Admin akan mengirimkan laporan kemajuan bulanan ke kontak ini.</span>
</div>
<!-- Form Submit Bar -->
<div class="col-span-1 md:col-span-2 flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-md mt-space-sm bg-surface-container-low/40 p-space-md rounded-xl">
<div class="flex items-center gap-space-xs text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">schedule</span>
<span>Terakhir diperbarui: 15 Februari 2025, 14:30 WIB</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto">
<button class="w-1/2 sm:w-auto px-space-lg py-3 rounded-xl bg-surface-container text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" type="button">Batal</button>
<button class="w-1/2 sm:w-auto px-space-lg py-3 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg hover:brightness-105 active:scale-[0.99] transition-all font-bold shadow-md" type="submit">Simpan Perubahan</button>
</div>
</div>
</form>
</div>
</div>
<!-- TAB CONTENT 2: KEAMANAN AKUN -->
<div class="hidden flex flex-col gap-space-lg w-full" id="tabContentSecurity">
<!-- Password Update Card -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">key</span>
</div>
<div class="flex flex-col">
<h2 class="font-title-md text-title-md text-primary">Perbarui Kata Sandi</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pastikan kata sandi baru menggunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
</div>
</div>
<form class="max-w-2xl flex flex-col gap-space-md" id="passwordForm" onsubmit="event.preventDefault(); triggerToast('Kata sandi berhasil diperbarui');">
<!-- Old Password -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="pwdOld">Kata Sandi Saat Ini</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md pr-12 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="pwdOld" required="" type="password" value="PasswordLama123"/>
<button class="absolute right-3 text-outline hover:text-on-surface p-1" onclick="togglePasswordVisibility('pwdOld', this)" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- New Password -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="pwdNew">Kata Sandi Baru</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md pr-12 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="pwdNew" required="" type="password" value="KitajagoJuara2025!"/>
<button class="absolute right-3 text-outline hover:text-on-surface p-1" onclick="togglePasswordVisibility('pwdNew', this)" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<!-- Password Strength Indicator Meter -->
<div class="flex flex-col gap-1.5 mt-2 p-space-sm bg-surface-container-low rounded-xl">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="text-on-surface-variant font-medium">Tingkat Keamanan:</span>
<span class="font-bold text-jk-green">Kuat (3/4 Indikator)</span>
</div>
<div class="grid grid-cols-4 gap-1.5 w-full h-1.5">
<div class="h-full bg-secondary-container rounded-full"></div>
<div class="h-full bg-secondary-container rounded-full"></div>
<div class="h-full bg-secondary-container rounded-full"></div>
<div class="h-full bg-surface-container-high rounded-full"></div>
</div>
<!-- Checklist Criteria -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-1 mt-1 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center gap-1 text-jk-green">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Minimal 8 karakter</span>
</div>
<div class="flex items-center gap-1 text-jk-green">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Huruf besar &amp; kecil</span>
</div>
<div class="flex items-center gap-1 text-jk-green">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Mengandung angka</span>
</div>
<div class="flex items-center gap-1 text-outline">
<span class="material-symbols-outlined text-[14px]">radio_button_unchecked</span>
<span>Karakter simbol unik</span>
</div>
</div>
</div>
</div>
<!-- Confirm Password -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-primary" for="pwdConfirm">Konfirmasi Kata Sandi Baru</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md pr-12 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" id="pwdConfirm" required="" type="password" value="KitajagoJuara2025!"/>
<button class="absolute right-3 text-outline hover:text-on-surface p-1" onclick="togglePasswordVisibility('pwdConfirm', this)" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
<span class="font-label-sm text-label-sm text-jk-green flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">check</span> Kata sandi cocok
          </span>
</div>
<div class="flex justify-end pt-space-xs">
<button class="px-space-lg py-3 rounded-xl bg-jk-lime text-primary font-label-lg text-label-lg hover:brightness-105 active:scale-[0.99] transition-all font-bold shadow-md" type="submit">
            Perbarui Password
          </button>
</div>
</form>
</div>
<!-- 2FA & Active Sessions Multi-block -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg">
<!-- 2-Factor Authentication -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-primary font-title-md text-title-md">
<span class="material-symbols-outlined text-jk-blue text-[24px]">phonelink_lock</span>
<h3>Autentikasi Dua Langkah (2FA)</h3>
</div>
<span class="px-2.5 py-0.5 rounded-full font-label-sm text-label-sm bg-jk-lime-20 text-jk-navy font-semibold">Aktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
            Lindungi akun dari akses yang tidak dikenal dengan verifikasi kode OTP setiap kali masuk dari peramban baru.
          </p>
<div class="mt-space-md flex flex-col gap-space-xs bg-surface-container-low p-space-md rounded-xl">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-primary font-semibold">
<span class="material-symbols-outlined text-[18px] text-jk-green">mark_chat_unread</span>
<span>WhatsApp OTP (+62 812-3456-7890)</span>
</div>
<!-- Simulated interactive Toggle -->
<button class="w-12 h-6 rounded-full bg-secondary-container p-0.5 flex items-center transition-colors" onclick="toggleSwitch(this)" type="button">
<div class="w-5 h-5 rounded-full bg-primary shadow-sm transform translate-x-6 transition-transform"></div>
</button>
</div>
<span class="font-label-sm text-label-sm text-outline">Kode 6 digit akan dikirimkan otomatis ke WhatsApp siswa saat login.</span>
</div>
</div>
</div>
<!-- Active Sessions List -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-sm flex flex-col justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-primary font-title-md text-title-md">
<span class="material-symbols-outlined text-jk-blue text-[24px]">devices</span>
<h3>Sesi Perangkat Aktif</h3>
</div>
<span class="font-label-sm text-label-sm text-outline">2 Perangkat</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
            Daftar aplikasi dan peramban yang saat ini memiliki akses resmi ke akun belajarmu.
          </p>
<div class="mt-space-sm flex flex-col gap-2">
<!-- Session 1 -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low rounded-xl">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">laptop_mac</span>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-on-surface font-semibold">Chrome di macOS</span>
<span class="px-2 py-0.2 rounded-full font-label-sm text-label-sm bg-jk-lime-20 text-jk-navy font-bold">Sesi Ini</span>
</div>
<span class="font-label-sm text-label-sm text-outline">Jakarta, Indonesia • Aktif Sekarang</span>
</div>
</div>
</div>
<!-- Session 2 -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low rounded-xl">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-outline text-[24px]">smartphone</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Safari di iPhone 14</span>
<span class="font-label-sm text-label-sm text-outline">Bandung, Indonesia • 2 jam yang lalu</span>
</div>
</div>
<button class="text-error hover:text-on-error-container font-label-sm text-label-sm font-semibold p-1 hover:bg-error-container/20 rounded-lg transition-colors" onclick="triggerToast('Sesi perangkat iPhone 14 dikeluarkan')" type="button">
                Keluar
              </button>
</div>
</div>
</div>
<div class="pt-space-xs">
<button class="w-full py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container text-error font-label-md text-label-md transition-colors font-semibold" onclick="triggerToast('Berhasil keluar dari seluruh perangkat lainnya')" type="button">
            Keluar dari Semua Perangkat Lain
          </button>
</div>
</div>
</div>
</div>
<script>
    function switchTab(tabName) {
      const btnPersonal = document.getElementById('tabBtnPersonal');
      const btnSecurity = document.getElementById('tabBtnSecurity');
      const contentPersonal = document.getElementById('tabContentPersonal');
      const contentSecurity = document.getElementById('tabContentSecurity');

      if (tabName === 'personal') {
        contentPersonal.classList.remove('hidden');
        contentSecurity.classList.add('hidden');

        btnPersonal.className = 'flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all bg-primary-container text-on-primary shadow-md';
        btnSecurity.className = 'flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container hover:text-on-surface';
      } else {
        contentPersonal.classList.add('hidden');
        contentSecurity.classList.remove('hidden');

        btnSecurity.className = 'flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all bg-primary-container text-on-primary shadow-md';
        btnPersonal.className = 'flex items-center gap-space-xs px-space-md py-3 rounded-xl font-label-lg text-label-lg transition-all text-on-surface-variant hover:bg-surface-container hover:text-on-surface';
      }
    }

    function togglePasswordVisibility(inputId, btnElement) {
      const input = document.getElementById(inputId);
      const icon = btnElement.querySelector('.material-symbols-outlined');
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
      } else {
        input.type = 'password';
        icon.textContent = 'visibility';
      }
    }

    let toastTimer;
    function triggerToast(customMsg) {
      const toast = document.getElementById('toastNotification');
      if (customMsg) {
        toast.querySelector('p').textContent = customMsg;
      } else {
        toast.querySelector('p').textContent = 'Data profil kamu telah berhasil diperbarui ke sistem Kitajago.';
      }
      
      toast.classList.remove('translate-y-32', 'opacity-0', 'pointer-events-none');
      toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        hideToast();
      }, 4000);
    }

    function hideToast() {
      const toast = document.getElementById('toastNotification');
      toast.classList.add('translate-y-32', 'opacity-0', 'pointer-events-none');
      toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
    }

    function toggleSwitch(btn) {
      const dot = btn.querySelector('div');
      if (dot.classList.contains('translate-x-6')) {
        dot.classList.remove('translate-x-6');
        dot.classList.add('translate-x-0');
        btn.classList.remove('bg-secondary-container');
        btn.classList.add('bg-surface-container-high');
        triggerToast('2FA WhatsApp dinonaktifkan sementara');
      } else {
        dot.classList.remove('translate-x-0');
        dot.classList.add('translate-x-6');
        btn.classList.remove('bg-surface-container-high');
        btn.classList.add('bg-secondary-container');
        triggerToast('2FA WhatsApp diaktifkan');
      }
    }
  </script>
</div>
