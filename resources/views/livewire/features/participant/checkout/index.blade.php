<div class="w-full px-8 py-6">
  <div class="flex flex-col w-full">
    <!-- Centered Content Wrapper -->
    <div class="w-full max-w-[1160px] mx-auto flex flex-col gap-8 pb-16">
      <!-- BREADCRUMB & STEP INDICATOR SECTION -->
      <div class="flex flex-col gap-6">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
          <a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
            <span class="material-symbols-outlined text-[18px]">home</span>
            <span>Beranda</span>
          </a>
          <span class="text-outline-variant">/</span>
          <a class="hover:text-primary transition-colors" href="#">Jelajahi Kelas</a>
          <span class="text-outline-variant">/</span>
          <a class="hover:text-primary transition-colors" href="#">Matematika &amp; Numerasi</a>
          <span class="text-outline-variant">/</span>
          <span class="text-jk-navy font-semibold">Checkout</span>
        </nav>
        <!-- Stepper Indicator -->
        <div
          class="bg-surface-container-lowest rounded-2xl p-4 sm:p-5 shadow-[0_1px_8px_rgba(0,0,0,0.03)] flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
          <!-- Step 1: Completed -->
          <div class="flex items-center gap-3.5 flex-1">
            <div class="w-9 h-9 rounded-full bg-jk-green/15 text-jk-green flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]"
                style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span
                class="font-label-sm text-label-sm text-jk-green uppercase tracking-wider font-semibold">Selesai</span>
              <span class="font-title-md text-[15px] leading-snug text-jk-navy truncate">1. Pilih Batch</span>
            </div>
          </div>
          <!-- Connector 1 -->
          <div class="hidden md:block w-12 h-[2px] bg-secondary-fixed shrink-0"></div>
          <!-- Step 2: Active -->
          <div class="flex items-center gap-3.5 flex-1 bg-jk-blue-08 md:bg-transparent p-3 md:p-0 rounded-xl">
            <div
              class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-[0_4px_12px_rgba(3,53,154,0.25)]">
              <span class="font-headline-sm text-[15px] font-bold">2</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span
                class="inline-flex items-center gap-1 font-label-sm text-label-sm text-jk-blue font-bold uppercase tracking-wider">
                Langkah Aktif
              </span>
              <span class="font-title-md text-[15px] leading-snug text-primary truncate">2. Konfirmasi &amp;
                Checkout</span>
            </div>
          </div>
          <!-- Connector 2 -->
          <div class="hidden md:block w-12 h-[2px] bg-surface-container-highest shrink-0"></div>
          <!-- Step 3: Upcoming -->
          <div class="flex items-center gap-3.5 flex-1 opacity-60">
            <div
              class="w-9 h-9 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center shrink-0 font-label-md text-label-md font-bold">
              3
            </div>
            <div class="flex flex-col min-w-0">
              <span
                class="font-label-sm text-label-sm text-outline uppercase tracking-wider font-medium">Berikutnya</span>
              <span class="font-title-md text-[15px] leading-snug text-on-surface-variant truncate">3. Pembayaran
                Gateway</span>
            </div>
          </div>
        </div>
        <!-- Page Headline -->
        <div class="flex flex-col gap-1.5 mt-1">
          <h1 class="font-headline-md text-headline-md text-jk-navy tracking-tight">Konfirmasi Pesanan &amp; Checkout
          </h1>
          <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
            Periksa kembali detail batch dan selesaikan pembayaran untuk mengamankan kursimu secara instan.
          </p>
        </div>
      </div>
      <!-- MAIN TWO-COLUMN LAYOUT -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- LEFT COLUMN (Approx 62% - 7 cols on lg, up to 7 cols on 12-col grid) -->
        <div class="lg:col-span-7 flex flex-col gap-6">
          <!-- 1. Ringkasan Pesanan Card -->
          <div
            class="bg-surface-container-lowest rounded-[20px] p-6 sm:p-8 shadow-[0_4px_24px_rgba(27,70,109,0.06)] flex flex-col gap-6">
            <!-- Card Header -->
            <div
              class="flex items-center justify-between pb-4 bg-surface-container-low/40 -mx-6 sm:-mx-8 -mt-6 sm:-mt-8 px-6 sm:px-8 pt-6 sm:pt-7 rounded-t-[20px]">
              <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-6 bg-primary rounded-full"></span>
                <h2 class="font-headline-sm text-headline-sm text-jk-navy">Program &amp; Batch Terpilih</h2>
              </div>
              <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-jk-blue font-bold group transition-colors"
                href="#">
                <span>Ganti Batch</span>
                <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
              </a>
            </div>
            <!-- Course Summary Box -->
            <div class="bg-jk-bg rounded-2xl p-5 flex flex-col gap-5">
              <!-- Course Hero Banner / Subject Header -->
              <div
                class="relative overflow-hidden rounded-xl bg-gradient-to-r from-primary-container to-jk-navy p-5 text-on-primary">
                <div
                  class="absolute -right-6 -bottom-6 w-32 h-32 bg-secondary-fixed/15 rounded-full blur-xl pointer-events-none">
                </div>
                <div class="relative z-10 flex flex-col gap-2.5">
                  <div class="flex items-center justify-between flex-wrap gap-2">
                    <span
                      class="px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold tracking-wide">
                      Program Unggulan
                    </span>
                    <div class="flex items-center gap-1 text-tertiary-fixed font-label-sm text-label-sm">
                      <span class="material-symbols-outlined text-[16px]">calculate</span>
                      <span>Matematika &amp; Numerasi</span>
                    </div>
                  </div>
                  <h3 class="font-headline-sm text-headline-sm text-jk-white leading-tight">
                    Matematika &amp; Numerasi Fondasi SD-SMP
                  </h3>
                </div>
              </div>
              <!-- Batch Details Grid -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Detail Item: Batch Code -->
                <div class="flex items-start gap-3 bg-surface-container-lowest p-3.5 rounded-xl">
                  <div class="w-8 h-8 rounded-lg bg-jk-blue-08 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">event_seat</span>
                  </div>
                  <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Pilihan Kelas</span>
                    <span class="font-label-md text-label-md font-bold text-jk-navy truncate">Batch 3 — Reguler
                      Sore</span>
                    <span class="font-label-sm text-[11px] text-outline font-mono">#BTC-MAT-03</span>
                  </div>
                </div>
                <!-- Detail Item: Tutor -->
                <div class="flex items-start gap-3 bg-surface-container-lowest p-3.5 rounded-xl">
                  <div
                    class="w-8 h-8 rounded-lg bg-secondary-fixed/20 text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">school</span>
                  </div>
                  <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Tutor Utama</span>
                    <span class="font-label-md text-label-md font-bold text-jk-navy truncate">Dr. Hendra W., M.Sc</span>
                    <span class="inline-flex items-center gap-1 font-label-sm text-[11px] text-jk-green font-semibold">
                      <span class="material-symbols-outlined text-[12px]"
                        style="font-variation-settings: 'FILL' 1;">verified</span>
                      Tutor Terverifikasi
                    </span>
                  </div>
                </div>
                <!-- Detail Item: Periode -->
                <div class="flex items-start gap-3 bg-surface-container-lowest p-3.5 rounded-xl">
                  <div class="w-8 h-8 rounded-lg bg-jk-blue-08 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">calendar_month</span>
                  </div>
                  <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Periode Belajar</span>
                    <span class="font-label-md text-label-md font-bold text-jk-navy">10 Mar – 10 Jul 2025</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">4 Bulan • 16 Sesi Terjadwal</span>
                  </div>
                </div>
                <!-- Detail Item: Jadwal Waktu -->
                <div class="flex items-start gap-3 bg-surface-container-lowest p-3.5 rounded-xl">
                  <div class="w-8 h-8 rounded-lg bg-jk-blue-08 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                  </div>
                  <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Jadwal Pertemuan</span>
                    <span class="font-label-md text-label-md font-bold text-jk-navy">Selasa &amp; Kamis</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">16.00 – 17.30 WIB (via
                      Zoom)</span>
                  </div>
                </div>
              </div>
              <!-- Quota Notice Badge -->
              <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-jk-lime-20 text-on-secondary-container">
                <span class="material-symbols-outlined text-[20px] text-secondary shrink-0">local_fire_department</span>
                <span class="font-label-md text-label-md font-semibold text-jk-navy">
                  Sisa <strong class="text-secondary font-bold">8 kursi lagi</strong> dari total 50 kuota batch ini.
                  Amankan posisimu sekarang!
                </span>
              </div>
            </div>
            <!-- What's Included Checklist -->
            <div class="flex flex-col gap-3 pt-2">
              <h4 class="font-title-md text-title-md text-jk-navy">Fasilitas &amp; Keuntungan Termasuk:</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  <span class="font-body-sm text-body-sm text-on-surface"><strong>16 Sesi Live</strong> Interaktif (60m
                    Konsep + 30m Evaluasi Kuis)</span>
                </div>
                <div class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  <span class="font-body-sm text-body-sm text-on-surface"><strong>Akses rekaman</strong> seumur hidup
                    &amp; modul latihan PDF resmi</span>
                </div>
                <div class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  <span class="font-body-sm text-body-sm text-on-surface"><strong>Grup koordinasi WhatsApp</strong>
                    eksklusif bersama tutor &amp; operator</span>
                </div>
                <div class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5"
                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  <span class="font-body-sm text-body-sm text-on-surface"><strong>E-Sertifikat kelulusan</strong> resmi
                    berstandar Kitajago</span>
                </div>
              </div>
            </div>
          </div>
          <!-- 2. Security & Information Note Card -->
          <div
            class="bg-surface-container-low rounded-[20px] p-6 sm:p-7 shadow-[0_2px_12px_rgba(27,70,109,0.04)] flex flex-col sm:flex-row gap-5 items-start">
            <div
              class="w-12 h-12 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-md">
              <span class="material-symbols-outlined text-[24px]">verified_user</span>
            </div>
            <div class="flex flex-col gap-3 min-w-0">
              <h3 class="font-title-md text-title-md text-jk-navy">Informasi Transaksi &amp; Aktivasi Otomatis</h3>
              <ul class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
                <li class="flex items-start gap-2">
                  <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">lock</span>
                  <span>Pembayaran diproses secara aman melalui Payment Gateway berlisensi resmi (dukungan Virtual
                    Account BCA, Mandiri, BNI, BRI, QRIS, dan Kartu Kredit).</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">bolt</span>
                  <span>Kelas dan akses portal siswa akan <strong>aktif secara otomatis</strong> sesaat setelah
                    konfirmasi pembayaran berhasil tanpa perlu konfirmasi manual.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">mark_chat_read</span>
                  <span>Tautan grup WhatsApp angkatan serta materi perdana akan langsung dapat diakses di menu
                    <strong>Kelas Saya</strong>.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <!-- RIGHT COLUMN (Approx 38% - 5 cols on lg, sticky) -->
        <div class="lg:col-span-5 sticky top-24">
          <div
            class="bg-surface-container-lowest rounded-[20px] p-6 sm:p-8 shadow-[0_12px_32px_rgba(3,53,154,0.08)] flex flex-col gap-6">
            <!-- Card Title -->
            <div class="flex items-center justify-between pb-2">
              <h2 class="font-headline-sm text-headline-sm text-jk-navy">Rincian Pembayaran</h2>
              <span
                class="px-2.5 py-1 rounded-full bg-jk-blue-08 text-primary font-label-sm text-label-sm font-semibold uppercase tracking-wider">
                IDR
              </span>
            </div>
            <!-- Price Breakdown Table -->
            <div class="flex flex-col gap-3.5 text-on-surface font-body-sm text-body-sm">
              <div class="flex items-center justify-between">
                <span class="text-on-surface-variant">Harga Kursus (4 Bulan / 16 Sesi)</span>
                <span class="font-label-md text-label-md font-semibold text-jk-navy">Rp 1.200.000</span>
              </div>
              <div class="flex items-center justify-between text-jk-green">
                <div class="flex items-center gap-1.5">
                  <span>Promo Spesial Batch 3</span>
                  <span
                    class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] font-bold">
                    Early Bird
                  </span>
                </div>
                <span class="font-label-md text-label-md font-bold">- Rp 250.000</span>
              </div>
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 text-on-surface-variant">
                  <span>Biaya Layanan &amp; Gateway</span>
                  <span class="material-symbols-outlined text-[16px] text-outline cursor-help"
                    title="Biaya pemrosesan transaksi otomatis terenkripsi">info</span>
                </div>
                <span class="font-label-md text-label-md font-medium text-jk-navy">Rp 4.500</span>
              </div>
              <div class="hidden items-center justify-between text-jk-green" id="voucher-discount-row">
                <div class="flex items-center gap-1.5">
                  <span id="voucher-code-applied">Voucher KITAJAGOHEMAT</span>
                  <button class="text-error hover:underline text-[12px]" id="remove-voucher-btn"
                    type="button">Hapus</button>
                </div>
                <span class="font-label-md text-label-md font-bold">- Rp 50.000</span>
              </div>
            </div>
            <!-- Promo Code Input Group -->
            <div class="flex flex-col gap-2 pt-1">
              <label class="font-label-sm text-label-sm text-on-surface-variant font-medium" for="promo-input">Punya
                Kode Promo?</label>
              <div class="flex items-center gap-2">
                <div class="relative flex-1">
                  <span
                    class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[18px]">sell</span>
                  <input
                    class="w-full h-12 pl-10 pr-3 rounded-xl bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20 uppercase tracking-wider"
                    id="promo-input" placeholder="Masukkan kode promo" type="text" value="KITAJAGOHEMAT" />
                </div>
                <button
                  class="h-12 px-5 rounded-xl bg-jk-blue-08 text-primary hover:bg-primary hover:text-on-primary font-label-md text-label-md font-bold transition-all shrink-0"
                  id="apply-promo-btn" type="button">
                  Terapkan
                </button>
              </div>
              <p class="font-label-sm text-[12px] text-jk-green flex items-center gap-1 mt-0.5" id="promo-msg">
                <span class="material-symbols-outlined text-[14px]">check</span>
                Kupon <strong>KITAJAGOHEMAT</strong> berhasil diterapkan!
              </p>
            </div>
            <!-- Divider -->
            <div class="w-full h-[1px] bg-surface-container-high my-1"></div>
            <!-- Total Payment Row -->
            <div class="flex flex-col gap-1">
              <div class="flex items-baseline justify-between">
                <span class="font-label-lg text-label-lg font-bold text-jk-navy">Total Pembayaran</span>
                <div class="flex flex-col items-end">
                  <span
                    class="font-display-lg text-[28px] sm:text-[32px] font-extrabold text-jk-blue tracking-tight leading-none"
                    id="total-payment-amount">
                    Rp 904.500
                  </span>
                  <span class="text-outline line-through text-[12px] font-medium mt-1">Rp 1.204.500</span>
                </div>
              </div>
              <span class="font-label-sm text-label-sm text-on-surface-variant text-right">
                Termasuk seluruh materi &amp; evaluasi sertifikasi
              </span>
            </div>
            <!-- Terms & Condition Checkbox -->
            <div class="pt-2">
              <label class="flex items-start gap-3 cursor-pointer group select-none">
                <input checked=""
                  class="w-4 h-4 mt-1 rounded text-primary focus:ring-primary cursor-pointer accent-primary"
                  id="terms-checkbox" type="checkbox" />
                <span class="font-body-sm text-[13px] leading-relaxed text-on-surface-variant">
                  Saya menyetujui <a class="text-primary font-semibold hover:underline" href="#">Syarat &amp;
                    Ketentuan</a> serta <a class="text-primary font-semibold hover:underline" href="#">Kebijakan
                    Privasi</a> Kitajago terkait program belajar interaktif.
                </span>
              </label>
            </div>
            <!-- Primary Action CTA Button -->
            <div class="flex flex-col gap-3 pt-1">
              <button
                class="w-full min-h-[54px] py-3.5 px-6 rounded-xl bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg font-bold hover:bg-secondary-container active:scale-[0.99] transition-all shadow-[0_6px_20px_rgba(151,222,46,0.35)] flex items-center justify-center gap-2"
                id="pay-now-btn" type="button">
                <span>Bayar Sekarang</span>
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
              </button>
              <!-- Trust Badges -->
              <div
                class="flex items-center justify-center flex-wrap gap-x-4 gap-y-2 pt-2 text-outline font-label-sm text-[11px] leading-tight text-center">
                <span class="inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-jk-navy">lock</span>
                  <span>Terkonfirmasi 256-Bit</span>
                </span>
                <span>•</span>
                <span class="inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-jk-green">speed</span>
                  <span>Akses Instan</span>
                </span>
                <span>•</span>
                <span class="inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-jk-navy">support_agent</span>
                  <span>CS Siaga 24/7</span>
                </span>
              </div>
            </div>
            <!-- Supported Payment Methods Micro Badge -->
            <div class="bg-surface-container p-3 rounded-xl flex flex-col items-center gap-2">
              <span
                class="font-label-sm text-[11px] text-on-surface-variant uppercase tracking-wider font-semibold">Metode
                Pembayaran Tersedia</span>
              <div class="flex items-center justify-center gap-3 text-jk-navy opacity-80 flex-wrap">
                <span
                  class="font-title-md text-[11px] bg-surface-container-lowest px-2 py-0.5 rounded font-mono font-bold">BCA
                  VA</span>
                <span
                  class="font-title-md text-[11px] bg-surface-container-lowest px-2 py-0.5 rounded font-mono font-bold">MANDIRI</span>
                <span
                  class="font-title-md text-[11px] bg-surface-container-lowest px-2 py-0.5 rounded font-mono font-bold">BRI</span>
                <span
                  class="font-title-md text-[11px] bg-surface-container-lowest px-2 py-0.5 rounded font-mono font-bold">QRIS</span>
                <span
                  class="font-title-md text-[11px] bg-surface-container-lowest px-2 py-0.5 rounded font-mono font-bold">VISA/MC</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Interactive Client-side Script -->
    <script>
      (function () {
        const applyBtn = document.getElementById('apply-promo-btn');
        const promoInput = document.getElementById('promo-input');
        const promoMsg = document.getElementById('promo-msg');
        const voucherRow = document.getElementById('voucher-discount-row');
        const removeVoucherBtn = document.getElementById('remove-voucher-btn');
        const totalAmount = document.getElementById('total-payment-amount');
        const payBtn = document.getElementById('pay-now-btn');
        const termsCheckbox = document.getElementById('terms-checkbox');

        let discountActive = true;

        function updateUI() {
          if (discountActive) {
            voucherRow.classList.remove('hidden');
            voucherRow.classList.add('flex');
            promoMsg.classList.remove('hidden');
            totalAmount.textContent = 'Rp 904.500';
            applyBtn.textContent = 'Tersimpan';
            applyBtn.disabled = true;
            applyBtn.classList.add('opacity-50', 'cursor-not-allowed');
          } else {
            voucherRow.classList.add('hidden');
            voucherRow.classList.remove('flex');
            promoMsg.classList.add('hidden');
            totalAmount.textContent = 'Rp 954.500';
            applyBtn.textContent = 'Terapkan';
            applyBtn.disabled = false;
            applyBtn.classList.remove('opacity-50', 'cursor-not-allowed');
          }
        }

        applyBtn.addEventListener('click', function () {
          const val = promoInput.value.trim().toUpperCase();
          if (val === 'KITAJAGOHEMAT') {
            discountActive = true;
            updateUI();
          } else if (val === '') {
            promoMsg.textContent = 'Silakan isi kode promo.';
            promoMsg.className = 'font-label-sm text-[12px] text-error flex items-center gap-1 mt-0.5';
            promoMsg.classList.remove('hidden');
          } else {
            discountActive = false;
            updateUI();
            promoMsg.innerHTML = '<span class="material-symbols-outlined text-[14px]">error</span> Kode promo tidak valid atau sudah kadaluarsa.';
            promoMsg.className = 'font-label-sm text-[12px] text-error flex items-center gap-1 mt-0.5';
            promoMsg.classList.remove('hidden');
          }
        });

        removeVoucherBtn.addEventListener('click', function (e) {
          e.preventDefault();
          discountActive = false;
          promoInput.value = '';
          updateUI();
        });

        termsCheckbox.addEventListener('change', function () {
          if (!this.checked) {
            payBtn.disabled = true;
            payBtn.classList.add('opacity-50', 'cursor-not-allowed');
          } else {
            payBtn.disabled = false;
            payBtn.classList.remove('opacity-50', 'cursor-not-allowed');
          }
        });

        payBtn.addEventListener('click', function () {
          if (!termsCheckbox.checked) {
            showSweetAlert('Harap setujui Syarat & Ketentuan terlebih dahulu.', 'error', 'Validasi gagal');
            return;
          }
          payBtn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span><span>Memproses...</span>';
          setTimeout(() => {
            showSweetAlert('Mengalihkan ke gateway pembayaran terenkripsi...', 'info', 'Informasi');
            payBtn.innerHTML = '<span>Bayar Sekarang</span><span class="material-symbols-outlined text-[20px]">arrow_forward</span>';
          }, 1200);
        });

        updateUI();
      })();
    </script>
  </div>
</div>