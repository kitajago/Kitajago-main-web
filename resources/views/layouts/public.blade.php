<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>{{ $title ?? 'Kitajago — Program Belajar Matematika & Numerasi Interaktif' }}</title>
  <meta content="Program belajar Matematika &amp; Numerasi via webinar live dan private class intensif bersama Kitajago. Kuota terbatas 50 peserta per batch!" name="description"/>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}"/>
  <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}"/>

  <!-- Google Fonts: Montserrat & Poppins -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&amp;family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&amp;display=swap" rel="stylesheet"/>

  <!-- Tailwind CSS CDN & Custom Configuration -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#03359a',
            accent: '#97de2e',
            'bg-page': '#f9fbfd',
            secondary: '#1b466d',
            'secondary-green': '#5d9a65',
            'text-dark': '#0f172a',
            'text-body': '#334155',
            'text-muted': '#64748b',
            'surface-white': '#ffffff',
            'border-light': '#e2e8f0',
          },
          fontFamily: {
            heading: ['Montserrat', 'sans-serif'],
            body: ['Poppins', 'sans-serif'],
            quote: ['"Times New Roman"', 'serif'],
          },
          boxShadow: {
            'custom-sm': '0 2px 8px rgba(3, 53, 154, 0.05)',
            'custom-md': '0 8px 24px -4px rgba(3, 53, 154, 0.08), 0 4px 12px -2px rgba(3, 53, 154, 0.04)',
            'custom-lg': '0 16px 36px -6px rgba(3, 53, 154, 0.12), 0 8px 16px -4px rgba(3, 53, 154, 0.06)',
            'glow': '0 0 24px rgba(151, 222, 46, 0.35)',
          },
          borderRadius: {
            'custom-sm': '10px',
            'custom-md': '16px',
            'custom-lg': '24px',
          }
        }
      }
    }
  </script>

  <!-- Minimal Custom CSS untuk State Dinamis JS & Animasi Presisi -->
  <style type="text/tailwindcss">
    @layer base {
      body {
        @apply bg-bg-page text-text-body font-body leading-[1.6] antialiased overflow-x-hidden;
      }
      h1, h2, h3, h4, h5, h6 {
        @apply font-heading text-text-dark leading-[1.25] font-extrabold;
      }
    }

    /* Animasi Scroll Fade-In */
    .fade-up {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .fade-up.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* State Scrolled Navbar */
    #navbar.scrolled {
      box-shadow: 0 4px 20px rgba(3, 53, 154, 0.08);
    }

    /* State Mobile Drawer */
    #mobileDrawer.active {
      display: flex;
    }

    /* State Accordion FAQ */
    .faq-item.active {
      @apply border-primary shadow-custom-sm;
    }
    .faq-item.active .faq-icon-cross {
      transform: rotate(180deg);
    }
    .faq-item.active .faq-icon-cross::after {
      transform: rotate(90deg);
      opacity: 0;
    }
    .faq-item.active .faq-body {
      padding-bottom: 22px;
      max-height: 300px;
    }
  </style>
  @livewireStyles
</head>
<body>

  <!-- ==========================================================================
       1. NAVBAR STICKY
       ========================================================================== -->
  <header class="sticky top-0 z-[1000] bg-white/95 backdrop-blur-[12px] border-b border-primary/[0.08] transition-shadow duration-300" id="navbar" x-data="{ confirmLogout: false }" x-on:keydown.escape.window="confirmLogout = false">
    <div class="w-full max-w-[1200px] mx-auto px-6 flex items-center justify-between h-[78px]">
      <!-- LOGO KITAJAGO -->
      <a aria-label="Kitajago Beranda" class="flex items-center gap-3 font-extrabold text-[22px] text-primary no-underline" href="{{ route('landing') }}#hero">
        <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-[42px] h-[42px] object-contain rounded-[10px] block">
        <div class="tracking-[-0.5px]">Kita<span class="text-secondary-green">jago</span></div>
      </a>

      <!-- Desktop Navigation Menu -->
      <nav aria-label="Navigasi Utama" class="hidden md:block">
        <ul class="flex items-center gap-8 list-none">
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#program">Program</a></li>
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#keunggulan">Keunggulan</a></li>
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#cara-belajar">Cara Belajar</a></li>
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#jadwal">Jadwal</a></li>
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#cara-daftar">Cara Daftar</a></li>
          <li><a class="font-medium text-[15px] text-text-dark hover:text-primary transition-colors duration-200 relative after:content-[''] after:absolute after:w-0 after:h-[2px] after:-bottom-1 after:left-0 after:bg-accent after:transition-all after:duration-250 after:rounded-[2px] hover:after:w-full" href="{{ route('landing') }}#faq">FAQ</a></li>
        </ul>
      </nav>

      <!-- CTA Tombol Navbar -->
      <div class="flex items-center gap-4">
        @auth
          <div class="hidden md:flex items-center gap-3">
            <a class="inline-flex items-center justify-center gap-2 px-6 py-3 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39]" href="{{ route(auth()->user()->dashboardRoute()) }}">
              Dashboard
            </a>
            <button type="button" x-on:click="confirmLogout = true" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center border-2 border-primary/20 text-primary bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200">
              Keluar
            </button>
          </div>
        @else
          <div class="hidden md:flex items-center gap-3">
            <a class="inline-flex items-center justify-center gap-2 px-6 py-3 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center border-2 border-primary/20 text-primary bg-white hover:bg-primary/5 hover:border-primary/40" href="{{ route('login') }}">
              Masuk
            </a>
            <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39]" href="{{ route('register') }}">
              Daftar Sekarang
            </a>
          </div>
        @endauth
        <button aria-label="Buka Menu" class="flex md:hidden flex-col gap-[5px] cursor-pointer p-1.5" id="mobileToggle">
          <span class="w-6 h-[3px] bg-primary rounded-[3px] transition-all duration-300"></span>
          <span class="w-6 h-[3px] bg-primary rounded-[3px] transition-all duration-300"></span>
          <span class="w-6 h-[3px] bg-primary rounded-[3px] transition-all duration-300"></span>
        </button>
      </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div class="hidden fixed top-[78px] left-0 right-0 bg-white p-6 shadow-[0_20px_30px_rgba(0,0,0,0.1)] flex-col gap-[18px] border-b-2 border-border-light" id="mobileDrawer">
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#program">Program Belajar</a>
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#keunggulan">Keunggulan</a>
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#cara-belajar">Cara Belajar</a>
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#jadwal">Jadwal &amp; Biaya</a>
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#cara-daftar">Cara Daftar</a>
      <a class="mobile-nav-link text-[16px] font-semibold text-text-dark py-2" href="{{ route('landing') }}#faq">FAQ</a>
      @auth
        <div class="flex flex-col gap-3 mt-2.5">
          <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39] w-full" href="{{ route(auth()->user()->dashboardRoute()) }}">
            Dashboard
          </a>
          <button type="button" x-on:click="confirmLogout = true" class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center border-2 border-primary/20 text-primary bg-white hover:bg-red-50 hover:text-red-600 hover:border-red-200 w-full">
            Keluar
          </button>
        </div>
      @else
        <div class="flex flex-col gap-3 mt-2.5">
          <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center border-2 border-primary/20 text-primary bg-white hover:bg-primary/5 hover:border-primary/40 w-full" href="{{ route('login') }}">
            Masuk
          </a>
          <a class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 text-[15px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39] w-full" href="{{ route('register') }}">
            Daftar Sekarang
          </a>
        </div>
      @endauth
    </div>

    @auth
      <template x-teleport="body">
        <div
          x-show="confirmLogout"
          style="display: none;"
          role="dialog"
          aria-modal="true"
          aria-labelledby="public-logout-modal-title"
          class="fixed inset-0 z-[1100] bg-primary/30 backdrop-blur-sm flex items-center justify-center p-4"
        >
          <div
            x-on:click.outside="confirmLogout = false"
            class="bg-white rounded-2xl shadow-custom-lg border border-border-light max-w-sm w-full p-6 flex flex-col gap-5"
          >
            <div class="flex flex-col items-center text-center gap-2">
              <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
              </div>
              <h3 id="public-logout-modal-title" class="font-heading text-[18px] font-extrabold text-text-dark">
                Konfirmasi Keluar
              </h3>
              <p class="text-[14px] text-text-body">
                Apakah kamu yakin ingin keluar dari akun <span class="font-semibold text-text-dark">{{ auth()->user()->name }}</span>?
              </p>
            </div>
            <div class="flex items-center gap-3">
              <button
                type="button"
                x-on:click="confirmLogout = false"
                class="flex-1 h-11 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-text-dark text-[14px] font-bold transition-colors cursor-pointer"
              >
                Tidak
              </button>
              <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button
                  type="submit"
                  class="w-full h-11 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-[14px] font-bold transition-colors cursor-pointer"
                >
                  Ya, Keluar
                </button>
              </form>
            </div>
          </div>
        </div>
      </template>
    @endauth
  </header>

  {{ $slot }}

  <!-- ==========================================================================
       12. FOOTER
       ========================================================================== -->
  <footer class="bg-secondary text-white/85 pt-[70px] pb-[30px]">
    <div class="w-full max-w-[1200px] mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr] gap-10 mb-[50px]">
        <!-- Kolom Brand -->
        <div>
          <div class="flex items-center gap-3 font-extrabold text-[22px] text-primary no-underline">
            <img src="{{ asset('images/logo.png') }}" alt="Kitajago" class="w-[42px] h-[42px] object-contain rounded-[10px] block">
            <div class="tracking-[-0.5px] text-white">Kita<span class="text-accent">jago</span></div>
          </div>
          <p class="text-[14px] text-white/70 mt-4 max-w-[320px] leading-[1.6]">
            Platform belajar terstruktur yang terus berkembang. Belajar sampai benar-benar jago, dimulai dari Matematika &amp; Numerasi.
          </p>
          <div class="flex gap-3 mt-2.5">
            <!-- Instagram -->
            <a aria-label="Instagram" class="w-10 h-10 rounded-[10px] bg-white/[0.08] flex items-center justify-center text-white transition-all duration-250 hover:bg-accent hover:text-primary hover:-translate-y-0.5" href="https://instagram.com/[INSTAGRAM_ACCOUNT]" rel="noopener noreferrer" target="_blank">
              <svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><rect height="20" rx="5" ry="5" width="20" x="2" y="2"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
            </a>
            <!-- TikTok -->
            <a aria-label="TikTok" class="w-10 h-10 rounded-[10px] bg-white/[0.08] flex items-center justify-center text-white transition-all duration-250 hover:bg-accent hover:text-primary hover:-translate-y-0.5" href="https://tiktok.com/@[TIKTOK_ACCOUNT]" rel="noopener noreferrer" target="_blank">
              <svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
            </a>
            <!-- WhatsApp -->
            <a aria-label="WhatsApp" class="w-10 h-10 rounded-[10px] bg-white/[0.08] flex items-center justify-center text-white transition-all duration-250 hover:bg-accent hover:text-primary hover:-translate-y-0.5" href="https://wa.me/{{ config('app.whatsapp_number') }}" rel="noopener noreferrer" target="_blank">
              <svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
            </a>
          </div>
        </div>

        <!-- Kolom Navigasi Kelas -->
        <div>
          <h4 class="text-white text-[16px] mb-5 font-bold">Katalog Kelas</h4>
          <ul class="list-none flex flex-col gap-3">
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#program">Matematika &amp; Numerasi</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#program">IT &amp; Pemrograman (Segera)</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#program">Robotik &amp; Otomasi (Segera)</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#cara-belajar">Metode 90 Menit</a></li>
          </ul>
        </div>

        <!-- Kolom Informasi -->
        <div>
          <h4 class="text-white text-[16px] mb-5 font-bold">Informasi</h4>
          <ul class="list-none flex flex-col gap-3">
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#tentang">Mengenal Kitajago</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#keunggulan">Keunggulan Kami</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#jadwal">Jadwal &amp; Biaya Batch</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#cara-daftar">Alur Pendaftaran</a></li>
            <li><a class="text-[14px] text-white/75 transition-colors duration-200 hover:text-accent" href="{{ route('landing') }}#faq">FAQ</a></li>
          </ul>
        </div>

        <!-- Kolom Kontak / WhatsApp -->
        <div>
          <h4 class="text-white text-[16px] mb-5 font-bold">Kontak Admin</h4>
          <p class="text-[13.5px] text-white/70 mb-3">
            Ada pertanyaan atau ingin konsultasi materi kelas? Chat admin kami sekarang.
          </p>
          <a class="inline-flex items-center justify-center gap-2.5 py-2.5 px-[18px] text-[13.5px] font-bold rounded-full transition-all duration-250 cursor-pointer text-center bg-accent text-primary shadow-[0_4px_14px_rgba(151,222,46,0.4)] hover:-translate-y-0.5 hover:shadow-[0_8px_20px_rgba(151,222,46,0.55)] hover:bg-[#a4eb39]" href="https://wa.me/{{ config('app.whatsapp_number') }}" rel="noopener noreferrer" target="_blank">
            Hubungi WhatsApp
          </a>
        </div>
      </div>

      <div class="border-t border-white/10 pt-[26px] text-center text-[13px] text-white/55">
        <p>© {{ date('Y') }} Kitajago. Seluruh hak cipta dilindungi. Program Belajar Matematika &amp; Numerasi Terpercaya.</p>
      </div>
    </div>
  </footer>

  <!-- ==========================================================================
       JAVASCRIPT FUNGSIONALITAS
       ========================================================================== -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // 1. Mobile Menu Toggle
      const mobileToggle = document.getElementById('mobileToggle');
      const mobileDrawer = document.getElementById('mobileDrawer');
      const mobileLinks = document.querySelectorAll('.mobile-nav-link');

      if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
          mobileDrawer.classList.toggle('active');
        });

        mobileLinks.forEach(link => {
          link.addEventListener('click', () => {
            mobileDrawer.classList.remove('active');
          });
        });
      }

      // 2. FAQ Accordion Sederhana
      const faqHeaders = document.querySelectorAll('.faq-header');
      faqHeaders.forEach(header => {
        header.addEventListener('click', () => {
          const item = header.parentElement;
          const isActive = item.classList.contains('active');

          document.querySelectorAll('.faq-item').forEach(otherItem => {
            otherItem.classList.remove('active');
            const otherHeader = otherItem.querySelector('.faq-header');
            if (otherHeader) otherHeader.setAttribute('aria-expanded', 'false');
          });

          if (!isActive) {
            item.classList.add('active');
            header.setAttribute('aria-expanded', 'true');
          } else {
            item.classList.remove('active');
            header.setAttribute('aria-expanded', 'false');
          }
        });
      });

      // 3. Navbar Scrolled Shadow Effect
      const navbar = document.getElementById('navbar');
      window.addEventListener('scroll', () => {
        if (window.scrollY > 30) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });

      // 4. Scroll Reveal Animation (Fade-up)
      const fadeElements = document.querySelectorAll('.fade-up');
      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('visible');
              obs.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.12,
          rootMargin: '0px 0px -40px 0px'
        });

        fadeElements.forEach(el => observer.observe(el));
      } else {
        fadeElements.forEach(el => el.classList.add('visible'));
      }
    });
  </script>
  <x-sweet-alert />
    @livewireScripts
</body>
</html>

