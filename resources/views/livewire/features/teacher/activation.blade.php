<div>
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 max-w-[1160px] mx-auto px-margin md:px-margin-desktop flex items-center justify-between"><div class="flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-jk-blue flex items-center justify-center shadow-sm"><div class="relative flex items-center justify-center w-full h-full font-headline-md text-headline-sm font-bold"><span class="text-jk-white">K</span><span class="text-jk-lime absolute translate-x-1.5 -translate-y-1.5 text-label-sm">•</span></div></div><div class="flex flex-col"><span class="font-headline-sm text-title-md text-primary tracking-tight leading-none">Kitajago</span><span class="font-label-sm text-label-sm text-outline tracking-wider uppercase mt-space-xs">Education</span></div></div><div class="flex items-center gap-gutter"><nav data-active-classes="bg-jk-blue-08 text-primary font-label-md"><a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors flex items-center gap-space-xs py-space-xs px-space-sm rounded-lg" href="{{ route('landing') }}">Kembali ke Beranda</a></nav><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="w-full pt-16 flex-grow flex flex-col items-center justify-center bg-surface"><div class="flex flex-col w-full">
<!-- Subtle Background Grid Patterns & Ambient Blurs -->
<div class="relative w-full min-h-[calc(100vh-4rem)] flex flex-col items-center justify-center py-10 px-margin overflow-hidden bg-jk-bg">
<!-- Ambient Blur Circles -->
<div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-jk-blue-08 filter blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-jk-lime-20 filter blur-3xl pointer-events-none"></div>
<!-- State Switcher Bar (Interactive preview controller) -->
<div class="w-full max-w-[560px] mb-6 flex items-center justify-between bg-surface-container-lowest px-4 py-2.5 rounded-xl shadow-sm border border-jk-line/60">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-jk-blue">tune</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Mode Pratinjau Tautan:</span>
</div>
<div class="flex items-center gap-1.5 p-1 bg-surface-container rounded-lg">
<button class="px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all bg-jk-blue text-jk-white shadow-xs" id="btn-state-active" onclick="switchState('active')" type="button">
          Undangan Aktif
        </button>
<button class="px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all text-on-surface-variant hover:text-jk-blue" id="btn-state-expired" onclick="switchState('expired')" type="button">
          Kedaluwarsa (Expired)
        </button>
</div>
</div>
<!-- MAIN CARD CONTAINER (max 560px) -->
<div class="w-full max-w-[560px] bg-jk-white rounded-[20px] shadow-[0_12px_36px_rgba(3,53,154,0.06)] border border-jk-line overflow-hidden transition-all duration-300">
<!-- ================= STATE A: ACTIVE FORM ================= -->
<div class="p-6 md:p-8 flex flex-col" id="state-active-container">
<!-- Header Card -->
<div class="flex flex-col items-center text-center">
<div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-jk-blue-08 text-jk-blue font-label-sm text-label-sm font-semibold mb-3">
<span class="w-1.5 h-1.5 rounded-full bg-jk-blue animate-pulse"></span>
            Undangan Pengajar Baru
          </div>
<h1 class="font-headline-md text-headline-md text-jk-blue font-bold tracking-tight">
            Aktivasi Akun Guru
          </h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-md">
            Selamat datang di tim pengajar Kitajago! Lengkapi informasi profil dan buat kata sandi untuk mulai mengelola batch kelas dan modul ajar kamu.
          </p>
</div>
<!-- Read-only Email Callout -->
<div class="mt-6 p-3.5 rounded-xl bg-surface-container-low border border-jk-line flex items-center justify-between gap-3">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-8 h-8 rounded-lg bg-jk-blue/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px] text-jk-blue">verified_user</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider text-[11px] leading-tight">Email Terdaftar (Terkunci oleh Kurikulum)</span>
<span class="font-label-md text-label-md font-semibold text-on-surface truncate">budi.santoso@guru.kitajago.id</span>
</div>
</div>
<span class="material-symbols-outlined text-[18px] text-outline shrink-0" title="Email terverifikasi dari undangan resmi">lock</span>
</div>
<!-- Form Elements -->
<form class="mt-6 flex flex-col gap-4" onsubmit="event.preventDefault(); simulateSubmit();">
<!-- Field 1: Nama Lengkap -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-label-sm font-semibold text-jk-navy flex items-center justify-between" for="full_name">
<span>Nama Lengkap &amp; Gelar</span>
<span class="text-outline font-normal text-[11px]">Sesuai KTP / Ijazah</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-[20px] text-outline">badge</span>
<input class="w-full h-12 pl-11 pr-4 rounded-xl bg-jk-white border border-jk-line font-body-md text-body-md text-on-surface placeholder:text-outline-variant focus:outline-none focus:border-jk-blue focus:ring-2 focus:ring-jk-blue-08 transition-all" id="full_name" name="full_name" placeholder="cth. Budi Santoso, M.Kom" required="" type="text" value="Budi Santoso, M.Kom"/>
</div>
</div>
<!-- Field 2: No WhatsApp / HP -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-label-sm font-semibold text-jk-navy flex items-center justify-between" for="phone_number">
<span>Nomor WhatsApp Aktif</span>
<span class="text-outline font-normal text-[11px]">Untuk jadwal &amp; presensi</span>
</label>
<div class="relative flex items-center">
<div class="absolute left-3.5 flex items-center gap-1 text-jk-navy font-label-md text-label-md font-semibold pr-2 border-r border-jk-line">
<span class="text-sm">🇮🇩</span>
<span>+62</span>
</div>
<input class="w-full h-12 pl-24 pr-4 rounded-xl bg-jk-white border border-jk-line font-body-md text-body-md text-on-surface placeholder:text-outline-variant focus:outline-none focus:border-jk-blue focus:ring-2 focus:ring-jk-blue-08 transition-all" id="phone_number" name="phone_number" placeholder="812-3456-7890" required="" type="tel"/>
</div>
</div>
<!-- Field 3: Kata Sandi Baru -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-label-sm font-semibold text-jk-navy" for="password">
              Buat Kata Sandi Baru
            </label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-[20px] text-outline">key</span>
<input class="w-full h-12 pl-11 pr-11 rounded-xl bg-jk-white border border-jk-line font-body-md text-body-md text-on-surface placeholder:text-outline-variant focus:outline-none focus:border-jk-blue focus:ring-2 focus:ring-jk-blue-08 transition-all" id="password" name="password" oninput="evaluatePassword(this.value)" placeholder="Masukkan kata sandi baru" required="" type="password"/>
<button aria-label="Tampilkan / Sembunyikan Sandi" class="absolute right-3.5 text-outline hover:text-jk-blue p-1 transition-colors" onclick="togglePasswordVisibility('password', 'toggle-icon-1')" type="button">
<span class="material-symbols-outlined text-[20px]" id="toggle-icon-1">visibility</span>
</button>
</div>
<!-- Password Strength Bar Meter -->
<div class="mt-1 flex flex-col gap-1">
<div class="flex items-center justify-between text-[11px] font-label-sm">
<span class="text-outline">Kekuatan Sandi:</span>
<span class="font-semibold text-outline" id="strength-label">Belum terisi</span>
</div>
<div class="grid grid-cols-4 gap-1.5 h-1.5 w-full">
<div class="h-full rounded-full bg-surface-container-high transition-colors" id="bar-1"></div>
<div class="h-full rounded-full bg-surface-container-high transition-colors" id="bar-2"></div>
<div class="h-full rounded-full bg-surface-container-high transition-colors" id="bar-3"></div>
<div class="h-full rounded-full bg-surface-container-high transition-colors" id="bar-4"></div>
</div>
</div>
<!-- Requirement Checklist Pills -->
<div class="grid grid-cols-2 gap-1.5 mt-2">
<div class="flex items-center gap-1.5 text-[11px] font-label-sm text-outline" id="req-len">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Min. 8 karakter</span>
</div>
<div class="flex items-center gap-1.5 text-[11px] font-label-sm text-outline" id="req-case">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Huruf besar &amp; kecil</span>
</div>
<div class="flex items-center gap-1.5 text-[11px] font-label-sm text-outline" id="req-num">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Mengandung angka</span>
</div>
<div class="flex items-center gap-1.5 text-[11px] font-label-sm text-outline" id="req-sym">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>Simbol (@, #, $, dll)</span>
</div>
</div>
</div>
<!-- Field 4: Konfirmasi Kata Sandi -->
<div class="flex flex-col gap-1.5 mt-1">
<label class="font-label-sm text-label-sm font-semibold text-jk-navy" for="confirm_password">
              Konfirmasi Kata Sandi
            </label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-[20px] text-outline">lock_reset</span>
<input class="w-full h-12 pl-11 pr-11 rounded-xl bg-jk-white border border-jk-line font-body-md text-body-md text-on-surface placeholder:text-outline-variant focus:outline-none focus:border-jk-blue focus:ring-2 focus:ring-jk-blue-08 transition-all" id="confirm_password" name="confirm_password" oninput="validateMatch()" placeholder="Ulangi kata sandi baru" required="" type="password"/>
<button aria-label="Tampilkan / Sembunyikan Sandi" class="absolute right-3.5 text-outline hover:text-jk-blue p-1 transition-colors" onclick="togglePasswordVisibility('confirm_password', 'toggle-icon-2')" type="button">
<span class="material-symbols-outlined text-[20px]" id="toggle-icon-2">visibility</span>
</button>
</div>
<div class="text-[11px] font-label-sm text-error hidden items-center gap-1 mt-0.5" id="match-feedback">
<span class="material-symbols-outlined text-[13px]">cancel</span>
<span>Konfirmasi kata sandi belum sama.</span>
</div>
</div>
<!-- Term Agreement Checkbox -->
<div class="mt-2 flex items-start gap-2.5">
<input class="mt-1 w-4 h-4 rounded text-jk-blue focus:ring-jk-blue border-jk-line cursor-pointer" id="terms_agree" required="" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant cursor-pointer select-none leading-snug" for="terms_agree">
              Saya menyetujui <a class="text-jk-blue font-semibold hover:underline" href="#">Ketentuan Pengajar Eksternal</a>, <a class="text-jk-blue font-semibold hover:underline" href="#">Kode Etik Guru</a>, dan <a class="text-jk-blue font-semibold hover:underline" href="#">Kebijakan Privasi Kitajago</a>.
            </label>
</div>
<!-- Main CTA Submit Button (Lime accent with Blue Text) -->
<button class="mt-3 w-full h-12 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold hover:brightness-95 active:scale-[0.99] transition-all shadow-[0_4px_16px_rgba(151,222,46,0.35)] flex items-center justify-center gap-2 cursor-pointer" id="btn-submit" type="submit">
<span>Aktifkan Akun Guru</span>
<span class="material-symbols-outlined text-[20px] font-bold">arrow_forward</span>
</button>
</form>
<!-- Technical Assistance Helper Footer -->
<div class="mt-6 pt-5 border-t border-jk-line/60 flex items-center justify-center gap-1.5 text-center">
<span class="material-symbols-outlined text-[16px] text-outline">help</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Butuh bantuan teknis?</span>
<a class="font-label-sm text-label-sm font-semibold text-jk-blue hover:underline" href="#">Hubungi Tim Kurikulum &amp; Operasional</a>
</div>
</div>
<!-- ================= STATE B: EXPIRED / INVALID ================= -->
<div class="p-6 md:p-10 flex flex-col items-center text-center hidden" id="state-expired-container">
<!-- Expired Warning Icon Box -->
<div class="w-16 h-16 rounded-2xl bg-error-container text-on-error-container flex items-center justify-center shadow-xs mb-4">
<span class="material-symbols-outlined text-[32px] text-error">hourglass_disabled</span>
</div>
<!-- Headline & Description -->
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container/60 text-error font-label-sm text-label-sm font-semibold mb-2">
          Token Aktivasi Tidak Berlaku
        </div>
<h2 class="font-headline-md text-headline-md text-jk-blue font-bold tracking-tight">
          Tautan Undangan Kedaluwarsa
        </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed max-w-md">
          Tautan aktivasi akun guru ini sudah melewati batas waktu berlaku (<strong class="text-on-surface">72 jam</strong>) atau telah digunakan sebelumnya demi keamanan data pengajar Kitajago.
        </p>
<!-- Expired Info Callout Box -->
<div class="w-full mt-6 p-4 rounded-xl bg-surface-container-low border border-jk-line flex flex-col items-center gap-1">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider text-[11px]">Email Tujuan Undangan</span>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-outline">mail</span>
<span class="font-label-md text-label-md font-semibold text-on-surface">budi.santoso@guru.kitajago.id</span>
</div>
<p class="text-[12px] font-body-sm text-outline mt-1">
            Dikeluarkan oleh: <span class="text-jk-navy font-medium">Biro Akademik &amp; HR Pengajar Kitajago</span>
</p>
</div>
<!-- Call to Action Buttons for Expired State -->
<div class="w-full mt-6 flex flex-col gap-2.5">
<!-- WhatsApp Admin Curriculum CTA -->
<a class="w-full h-12 rounded-xl bg-jk-lime text-jk-blue font-label-lg text-label-lg font-bold hover:brightness-95 active:scale-[0.99] transition-all shadow-[0_4px_14px_rgba(151,222,46,0.3)] flex items-center justify-center gap-2" href="#">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Minta Tautan Baru via WhatsApp</span>
</a>
<!-- Back to Login Page -->
<a class="w-full h-12 rounded-xl bg-surface-container-low text-jk-navy font-label-md text-label-md font-semibold hover:bg-surface-container transition-all flex items-center justify-center gap-2 border border-jk-line" href="#">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Kembali ke Halaman Login</span>
</a>
</div>
<!-- Helpdesk Information -->
<div class="mt-6 text-center">
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Jika kamu merasa ini adalah kekeliruan sistem, kirim email ke <a class="text-jk-blue font-semibold hover:underline" href="mailto:kurikulum@kitajago.id">kurikulum@kitajago.id</a>
</p>
</div>
</div>
</div>
<!-- Security & Trust Microcopy Footnote -->
<div class="mt-6 flex items-center gap-2 text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Jalur Enkripsi Terproteksi TLS 1.3 • Kitajago Educator Portal</span>
</div>
</div>
</div>
<script>
  // State Switcher (Active vs Expired)
  function switchState(state) {
    const activeCont = document.getElementById('state-active-container');
    const expiredCont = document.getElementById('state-expired-container');
    const btnActive = document.getElementById('btn-state-active');
    const btnExpired = document.getElementById('btn-state-expired');

    if (state === 'active') {
      activeCont.classList.remove('hidden');
      expiredCont.classList.add('hidden');
      btnActive.className = "px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all bg-jk-blue text-jk-white shadow-xs";
      btnExpired.className = "px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all text-on-surface-variant hover:text-jk-blue";
    } else {
      activeCont.classList.add('hidden');
      expiredCont.classList.remove('hidden');
      btnActive.className = "px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all text-on-surface-variant hover:text-jk-blue";
      btnExpired.className = "px-3 py-1 font-label-sm text-label-sm font-semibold rounded-md transition-all bg-jk-blue text-jk-white shadow-xs";
    }
  }

  // Toggle Password Show/Hide
  function togglePasswordVisibility(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (!field || !icon) return;

    if (field.type === 'password') {
      field.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      field.type = 'password';
      icon.textContent = 'visibility';
    }
  }

  // Evaluate Password Strength & Requirements
  function evaluatePassword(val) {
    const hasLength = val.length >= 8;
    const hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSymbol = /[^a-zA-Z0-9]/.test(val);

    updateReq('req-len', hasLength);
    updateReq('req-case', hasCase);
    updateReq('req-num', hasNumber);
    updateReq('req-sym', hasSymbol);

    let score = 0;
    if (val.length > 0) {
      if (hasLength) score++;
      if (hasCase) score++;
      if (hasNumber) score++;
      if (hasSymbol) score++;
    }

    const b1 = document.getElementById('bar-1');
    const b2 = document.getElementById('bar-2');
    const b3 = document.getElementById('bar-3');
    const b4 = document.getElementById('bar-4');
    const lbl = document.getElementById('strength-label');

    // Reset all bars
    [b1, b2, b3, b4].forEach(b => {
      b.className = 'h-full rounded-full bg-surface-container-high transition-colors';
    });

    if (score === 0) {
      lbl.textContent = 'Belum terisi';
      lbl.className = 'font-semibold text-outline';
    } else if (score === 1) {
      lbl.textContent = 'Sangat Lemah';
      lbl.className = 'font-semibold text-error';
      b1.className = 'h-full rounded-full bg-error transition-colors';
    } else if (score === 2) {
      lbl.textContent = 'Cukup';
      lbl.className = 'font-semibold text-amber-500';
      b1.className = 'h-full rounded-full bg-amber-500 transition-colors';
      b2.className = 'h-full rounded-full bg-amber-500 transition-colors';
    } else if (score === 3) {
      lbl.textContent = 'Kuat';
      lbl.className = 'font-semibold text-jk-navy';
      b1.className = 'h-full rounded-full bg-jk-navy transition-colors';
      b2.className = 'h-full rounded-full bg-jk-navy transition-colors';
      b3.className = 'h-full rounded-full bg-jk-navy transition-colors';
    } else if (score === 4) {
      lbl.textContent = 'Sangat Kuat';
      lbl.className = 'font-semibold text-secondary';
      b1.className = 'h-full rounded-full bg-jk-lime transition-colors';
      b2.className = 'h-full rounded-full bg-jk-lime transition-colors';
      b3.className = 'h-full rounded-full bg-jk-lime transition-colors';
      b4.className = 'h-full rounded-full bg-jk-lime transition-colors';
    }

    validateMatch();
  }

  function updateReq(id, isValid) {
    const el = document.getElementById(id);
    if (!el) return;
    if (isValid) {
      el.classList.remove('text-outline');
      el.classList.add('text-secondary', 'font-semibold');
    } else {
      el.classList.remove('text-secondary', 'font-semibold');
      el.classList.add('text-outline');
    }
  }

  // Validate confirmation field match
  function validateMatch() {
    const p1 = document.getElementById('password').value;
    const p2 = document.getElementById('confirm_password').value;
    const fb = document.getElementById('match-feedback');

    if (p2.length > 0 && p1 !== p2) {
      fb.classList.remove('hidden');
      fb.classList.add('flex');
    } else {
      fb.classList.remove('flex');
      fb.classList.add('hidden');
    }
  }

  function simulateSubmit() {
    const btn = document.getElementById('btn-submit');
    const p1 = document.getElementById('password').value;
    const p2 = document.getElementById('confirm_password').value;

    if (p1 !== p2) {
      showSweetAlert('Konfirmasi kata sandi belum cocok dengan kata sandi baru.', 'error', 'Validasi gagal');
      return;
    }

    btn.disabled = true;
    btn.innerHTML = `
      <span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span>
      <span>Mengaktifkan Akun Pengajar...</span>
    `;

    setTimeout(() => {
      showSweetAlert('Selamat! Akun Guru berhasil diaktifkan. Anda akan dialihkan ke Portal Pengajar Kitajago.');
      btn.disabled = false;
      btn.innerHTML = `
        <span class="material-symbols-outlined text-[20px]">check</span>
        <span>Aktivasi Selesai!</span>
      `;
    }, 1200);
  }
</script></main><footer class="w-full bg-surface-container-low"><div class="max-w-[1160px] mx-auto px-margin md:px-margin-desktop py-space-xl flex flex-col md:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-surface-variant text-center md:text-left">© 2025 Kitajago Education Platform. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-gutter"><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Pusat Bantuan</a><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Kebijakan Privasi</a><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Syarat &amp; Ketentuan</a></div></div></footer>
</div>
