<!DOCTYPE html>

<html class="scroll-smooth" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>JagoKita — Program Belajar Matematika &amp; Numerasi Interaktif</title>
<meta content="Program belajar Matematika &amp; Numerasi via webinar live dan private class intensif bersama JagoKita. Kuota terbatas 50 peserta per batch!" name="description"/>
<!-- Favicon Placeholder -->
<link href="data:image/svg+xml,&lt;svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22&gt;&lt;rect width=%22100%22 height=%22100%22 rx=%2224%22 fill=%22%2303359a%22/&gt;&lt;text x=%2250%22 y=%2268%22 font-family=%22Montserrat,sans-serif%22 font-size=%2258%22 font-weight=%22900%22 fill=%22%2397de2e%22 text-anchor=%22middle%22&gt;K&lt;/text&gt;&lt;/svg&gt;" rel="icon"/>
<!-- Google Fonts: Montserrat & Poppins -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&amp;family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&amp;display=swap" rel="stylesheet"/>
<style>
    /* ==========================================================================
       CSS VARIABLES & THEME CONFIGURATION
       Warna dan spesifikasi identitas visual JagoKita
       ========================================================================== */
    :root {
      --primary: #03359a;        /* Biru tua utama */
      --accent: #97de2e;         /* Hijau lime CTA & highlight */
      --bg-page: #f9fbfd;        /* Background utama bersih */
      --secondary: #1b466d;      /* Biru kelam section gelap & teks */
      --secondary-green: #5d9a65;/* Hijau pendukung & border */
      --text-dark: #0f172a;      /* Teks judul gelap */
      --text-body: #334155;      /* Teks paragraf */
      --text-muted: #64748b;     /* Teks sekunder/keterangan */
      --surface-white: #ffffff;  /* Warna kartu & kontainer putih */
      --border-light: #e2e8f0;   /* Garis pemisah halus */
      --shadow-sm: 0 2px 8px rgba(3, 53, 154, 0.05);
      --shadow-md: 0 8px 24px -4px rgba(3, 53, 154, 0.08), 0 4px 12px -2px rgba(3, 53, 154, 0.04);
      --shadow-lg: 0 16px 36px -6px rgba(3, 53, 154, 0.12), 0 8px 16px -4px rgba(3, 53, 154, 0.06);
      --shadow-glow: 0 0 24px rgba(151, 222, 46, 0.35);
      --radius-sm: 10px;
      --radius-md: 16px;
      --radius-lg: 24px;
      --radius-full: 9999px;
      --font-heading: 'Montserrat', sans-serif;
      --font-body: 'Poppins', sans-serif;
      --font-quote: 'Times New Roman', serif;
    }

    /* Reset dasar & layout */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-page);
      color: var(--text-body);
      font-family: var(--font-body);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--font-heading);
      color: var(--text-dark);
      line-height: 1.25;
      font-weight: 800;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    button {
      font-family: var(--font-body);
      border: none;
      background: none;
      cursor: pointer;
    }

    img, svg {
      display: block;
      max-width: 100%;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
      padding-left: 24px;
      padding-right: 24px;
    }

    /* Utilitas Tombol */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 14px 28px;
      font-size: 15px;
      font-weight: 700;
      border-radius: var(--radius-full);
      transition: all 0.25s ease;
      cursor: pointer;
      text-align: center;
    }

    .btn-lime {
      background-color: var(--accent);
      color: var(--primary);
      box-shadow: 0 4px 14px rgba(151, 222, 46, 0.4);
    }
    .btn-lime:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(151, 222, 46, 0.55);
      background-color: #a4eb39;
    }

    .btn-outline-white {
      border: 2px solid rgba(255, 255, 255, 0.7);
      color: #ffffff;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(8px);
    }
    .btn-outline-white:hover {
      border-color: #ffffff;
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
    }

    .btn-primary {
      background-color: var(--primary);
      color: #ffffff;
    }
    .btn-primary:hover {
      background-color: #022a7e;
      transform: translateY(-2px);
    }

    /* Badges */
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: var(--radius-full);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.3px;
    }
    .badge-lime {
      background: rgba(151, 222, 46, 0.2);
      color: #2b5403;
      border: 1px solid rgba(151, 222, 46, 0.5);
    }
    .badge-lime-on-dark {
      background: rgba(151, 222, 46, 0.16);
      color: var(--accent);
      border: 1px solid rgba(151, 222, 46, 0.35);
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

    /* ==========================================================================
       SECTION 1: NAVBAR
       ========================================================================== */
    .navbar-wrapper {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(3, 53, 154, 0.08);
      transition: box-shadow 0.3s ease;
    }
    .navbar-wrapper.scrolled {
      box-shadow: 0 4px 20px rgba(3, 53, 154, 0.08);
    }
    .nav-container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 78px;
    }

    /* LOGO KOMPONEN
       Ganti SVG/div di bawah dengan file logo asli jika sudah tersedia
       Contoh: <img src="assets/logo.png" alt="JagoKita Logo" class="brand-logo-img">
    */
    .logo-brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 800;
      font-size: 22px;
      color: var(--primary);
    }
    .logo-box {
      width: 42px;
      height: 42px;
      background: var(--primary);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(3, 53, 154, 0.25);
    }
    .logo-box span {
      font-family: var(--font-heading);
      font-size: 26px;
      font-weight: 900;
      color: var(--accent);
      line-height: 1;
    }
    .logo-brand .brand-text {
      letter-spacing: -0.5px;
    }
    .logo-brand .brand-text span {
      color: var(--secondary-green);
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 32px;
      list-style: none;
    }
    .nav-menu a {
      font-weight: 500;
      font-size: 15px;
      color: var(--text-dark);
      transition: color 0.2s ease;
      position: relative;
    }
    .nav-menu a:hover {
      color: var(--primary);
    }
    .nav-menu a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: var(--accent);
      transition: width 0.25s ease;
      border-radius: 2px;
    }
    .nav-menu a:hover::after {
      width: 100%;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .mobile-toggle {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 6px;
    }
    .mobile-toggle span {
      width: 24px;
      height: 3px;
      background-color: var(--primary);
      border-radius: 3px;
      transition: all 0.3s ease;
    }

    /* Mobile Nav Overlay */
    .mobile-menu-drawer {
      display: none;
      position: fixed;
      top: 78px;
      left: 0;
      right: 0;
      background: #ffffff;
      padding: 24px;
      box-shadow: 0 20px 30px rgba(0,0,0,0.1);
      flex-direction: column;
      gap: 18px;
      border-bottom: 2px solid var(--border-light);
    }
    .mobile-menu-drawer.active {
      display: flex;
    }
    .mobile-menu-drawer a {
      font-size: 16px;
      font-weight: 600;
      color: var(--text-dark);
      padding: 8px 0;
    }

    /* ==========================================================================
       SECTION 2: HERO SECTION
       ========================================================================== */
    .hero-section {
      background: linear-gradient(135deg, #022368 0%, #03359a 50%, #0f4bbd 100%);
      color: #ffffff;
      padding: 84px 0 100px;
      position: relative;
      overflow: hidden;
    }
    /* Latar belakang elemen matematika dekoratif */
    .math-bg-symbol {
      position: absolute;
      user-select: none;
      pointer-events: none;
      font-family: var(--font-heading);
      color: rgba(255, 255, 255, 0.05);
      font-weight: 900;
      z-index: 1;
    }
    .symbol-1 { top: 12%; left: 4%; font-size: 120px; transform: rotate(-15deg); }
    .symbol-2 { bottom: 15%; left: 8%; font-size: 140px; transform: rotate(10deg); }
    .symbol-3 { top: 18%; right: 42%; font-size: 90px; color: rgba(151, 222, 46, 0.08); }
    .symbol-4 { bottom: 8%; right: 12%; font-size: 160px; transform: rotate(18deg); }
    .symbol-5 { top: 48%; left: 46%; font-size: 80px; }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      align-items: center;
      gap: 48px;
      position: relative;
      z-index: 2;
    }
    .hero-content h1 {
      color: #ffffff;
      font-size: 48px;
      font-weight: 900;
      letter-spacing: -0.5px;
      margin: 18px 0 20px;
      line-height: 1.15;
    }
    .hero-content h1 .highlight-lime {
      color: var(--accent);
      position: relative;
      display: inline-block;
    }
    .hero-content p {
      font-size: 18px;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 34px;
      font-weight: 400;
      max-width: 560px;
    }
    .hero-cta-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 16px;
    }
    .hero-card-visual {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: var(--radius-lg);
      padding: 36px 30px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
      position: relative;
    }
    .hero-badge-tag {
      background: var(--accent);
      color: var(--primary);
      font-weight: 800;
      font-size: 12px;
      padding: 4px 12px;
      border-radius: var(--radius-full);
      display: inline-block;
      margin-bottom: 16px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .visual-calc-header {
      font-family: var(--font-heading);
      font-size: 20px;
      color: #ffffff;
      margin-bottom: 18px;
    }
    .visual-metric-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .metric-row {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 16px;
      background: rgba(255, 255, 255, 0.06);
      border-radius: var(--radius-sm);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .metric-icon {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: var(--accent);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 18px;
      flex-shrink: 0;
    }
    .metric-text strong {
      display: block;
      font-size: 14px;
      color: #ffffff;
    }
    .metric-text span {
      font-size: 12px;
      color: rgba(255, 255, 255, 0.7);
    }

    /* ==========================================================================
       SECTION 3: TENTANG JAGOKITA
       ========================================================================== */
    .about-section {
      padding: 80px 0;
      background: #ffffff;
    }
    .section-header-center {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 52px;
    }
    .section-eyebrow {
      display: inline-block;
      font-size: 13px;
      font-weight: 800;
      color: var(--secondary-green);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 8px;
    }
    .section-title {
      font-size: 36px;
      margin-bottom: 14px;
      color: var(--text-dark);
    }
    .section-desc {
      font-size: 16px;
      color: var(--text-muted);
    }

    .about-stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-top: 40px;
    }
    .stat-card {
      background: var(--bg-page);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 36px 24px;
      text-align: center;
      transition: all 0.3s ease;
    }
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
      border-color: rgba(3, 53, 154, 0.2);
    }
    .stat-number {
      font-family: var(--font-heading);
      font-size: 46px;
      font-weight: 900;
      color: var(--primary);
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
    }
    .stat-number span.accent-dot {
      color: var(--accent);
    }
    .stat-label {
      font-size: 17px;
      font-weight: 700;
      color: var(--text-dark);
      margin-bottom: 6px;
    }
    .stat-sub {
      font-size: 14px;
      color: var(--text-muted);
    }

    /* ==========================================================================
       SECTION 4: PROGRAM KAMI
       ========================================================================== */
    .programs-section {
      padding: 90px 0;
      background: var(--bg-page);
    }
    .programs-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
    }
    .program-card {
      background: #ffffff;
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-light);
      padding: 34px 28px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      box-shadow: var(--shadow-sm);
      transition: all 0.3s ease;
    }
    .program-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
      border-color: rgba(3, 53, 154, 0.25);
    }
    .program-card.featured {
      border: 2px solid var(--primary);
      box-shadow: 0 12px 30px rgba(3, 53, 154, 0.12);
    }
    .program-card.featured::before {
      content: 'PILIHAN UTAMA';
      position: absolute;
      top: -13px;
      right: 24px;
      background: var(--primary);
      color: var(--accent);
      font-size: 11px;
      font-weight: 800;
      padding: 3px 12px;
      border-radius: var(--radius-full);
      letter-spacing: 0.5px;
    }
    .program-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: var(--radius-full);
      margin-bottom: 20px;
      align-self: flex-start;
    }
    .status-open {
      background: #eefad8;
      color: #2b5403;
      border: 1px solid #c7f27c;
    }
    .status-warning {
      background: #eff6ff;
      color: #1e40af;
      border: 1px solid #bfdbfe;
    }
    .status-soon {
      background: #f1f5f9;
      color: #475569;
      border: 1px solid #cbd5e1;
    }
    .program-title {
      font-size: 22px;
      margin-bottom: 12px;
      color: var(--text-dark);
    }
    .program-desc {
      font-size: 14px;
      color: var(--text-muted);
      margin-bottom: 24px;
      line-height: 1.6;
    }
    .program-features {
      list-style: none;
      margin-bottom: 30px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      border-top: 1px dashed var(--border-light);
      padding-top: 20px;
    }
    .program-features li {
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--text-body);
    }
    .feature-check {
      color: var(--secondary-green);
      flex-shrink: 0;
    }

    /* ==========================================================================
       SECTION 5: CARA BELAJAR (TIMELINE 90 MENIT & KURIKULUM)
       ========================================================================== */
    .how-it-works-section {
      padding: 90px 0;
      background: #ffffff;
    }
    .timeline-split-box {
      background: var(--bg-page);
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-light);
      padding: 40px;
      margin-top: 40px;
    }
    .timeline-flow-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 36px;
      border-bottom: 1px solid var(--border-light);
      padding-bottom: 24px;
    }
    .timeline-pill {
      background: var(--primary);
      color: #ffffff;
      padding: 8px 18px;
      border-radius: var(--radius-full);
      font-size: 14px;
      font-weight: 700;
    }
    .session-breakdown-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    .session-step-card {
      background: #ffffff;
      border-radius: var(--radius-md);
      padding: 28px;
      border: 1px solid var(--border-light);
      position: relative;
    }
    .session-step-card.step-1 {
      border-left: 6px solid var(--primary);
    }
    .session-step-card.step-2 {
      border-left: 6px solid var(--accent);
    }
    .step-time-badge {
      font-family: var(--font-heading);
      font-size: 28px;
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 8px;
    }
    .step-time-badge span {
      font-size: 15px;
      font-weight: 600;
      color: var(--text-muted);
    }
    .step-card-title {
      font-size: 18px;
      margin-bottom: 8px;
      color: var(--text-dark);
    }

    .key-metrics-pills {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-top: 30px;
    }
    .metric-pill-item {
      background: #ffffff;
      padding: 16px;
      border-radius: var(--radius-md);
      border: 1px solid var(--border-light);
      text-align: center;
    }
    .metric-pill-item h4 {
      font-size: 16px;
      color: var(--primary);
      margin-bottom: 4px;
    }
    .metric-pill-item p {
      font-size: 13px;
      color: var(--text-muted);
    }

    /* ==========================================================================
       SECTION 6: KEUNGGULAN
       ========================================================================== */
    .benefits-section {
      padding: 90px 0;
      background: var(--bg-page);
    }
    .benefits-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 26px;
    }
    .benefit-item {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 30px 24px;
      transition: all 0.3s ease;
    }
    .benefit-item:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
      border-color: var(--secondary-green);
    }
    .benefit-icon-box {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: rgba(151, 222, 46, 0.18);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }
    .benefit-item h3 {
      font-size: 18px;
      margin-bottom: 10px;
      color: var(--text-dark);
    }
    .benefit-item p {
      font-size: 14px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    /* ==========================================================================
       SECTION 7: JADWAL & HARGA (4 BATCH CARDS)
       ========================================================================== */
    .pricing-section {
      padding: 90px 0;
      background: #ffffff;
    }
    .batch-cards-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 40px;
    }
    .batch-card {
      background: var(--bg-page);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 28px 20px;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .batch-card:hover {
      transform: translateY(-5px);
      border-color: var(--primary);
      box-shadow: var(--shadow-md);
    }
    .batch-card.active-batch {
      border: 2px solid var(--primary);
      background: #ffffff;
      position: relative;
    }
    .batch-status-tag {
      font-size: 11px;
      font-weight: 800;
      padding: 4px 10px;
      border-radius: var(--radius-full);
      display: inline-block;
      margin-bottom: 12px;
    }
    .tag-open {
      background: #eefad8;
      color: #2b5403;
    }
    .tag-upcoming {
      background: #f1f5f9;
      color: #475569;
    }
    .batch-title {
      font-size: 20px;
      margin-bottom: 8px;
    }
    .batch-date-box {
      font-size: 13px;
      font-weight: 600;
      color: var(--primary);
      background: rgba(3, 53, 154, 0.06);
      padding: 6px 12px;
      border-radius: 8px;
      margin: 10px 0 16px;
    }
    .batch-price {
      font-family: var(--font-heading);
      font-size: 24px;
      font-weight: 900;
      color: var(--text-dark);
      margin-bottom: 4px;
    }
    .batch-period {
      font-size: 12px;
      color: var(--text-muted);
      margin-bottom: 20px;
    }

    .payment-options-banner {
      background: linear-gradient(135deg, rgba(3, 53, 154, 0.05) 0%, rgba(151, 222, 46, 0.1) 100%);
      border: 1px dashed var(--secondary-green);
      border-radius: var(--radius-md);
      padding: 24px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }
    .payment-info h4 {
      font-size: 17px;
      color: var(--primary);
      margin-bottom: 4px;
    }
    .payment-info p {
      font-size: 14px;
      color: var(--text-body);
    }

    /* ==========================================================================
       SECTION 8: CARA DAFTAR (STEPPER)
       ========================================================================== */
    .steps-section {
      padding: 90px 0;
      background: var(--bg-page);
    }
    .stepper-container {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
      position: relative;
      margin-top: 40px;
    }
    .step-card {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 24px 18px;
      text-align: center;
      position: relative;
      z-index: 2;
      transition: all 0.3s ease;
    }
    .step-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
      border-color: var(--primary);
    }
    .step-bubble {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: var(--primary);
      color: var(--accent);
      font-family: var(--font-heading);
      font-size: 18px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
      box-shadow: 0 4px 12px rgba(3, 53, 154, 0.2);
    }
    .step-card h3 {
      font-size: 15px;
      margin-bottom: 8px;
      color: var(--text-dark);
    }
    .step-card p {
      font-size: 12.5px;
      color: var(--text-muted);
      line-height: 1.5;
    }

    /* ==========================================================================
       SECTION 9: TESTIMONI / SOCIAL PROOF
       ========================================================================== */
    .testimonials-section {
      padding: 90px 0;
      background: #ffffff;
    }
    .testimonials-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }
    .testimonial-card {
      background: var(--bg-page);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-lg);
      padding: 32px 26px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: all 0.3s ease;
      position: relative;
    }
    .testimonial-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-md);
    }
    .quote-mark {
      font-family: var(--font-quote);
      font-size: 60px;
      color: var(--secondary-green);
      line-height: 0.6;
      opacity: 0.3;
      margin-bottom: 12px;
    }
    .quote-text {
      font-family: var(--font-quote);
      font-size: 16px;
      font-style: italic;
      color: var(--text-body);
      line-height: 1.7;
      margin-bottom: 24px;
    }
    .user-profile {
      display: flex;
      align-items: center;
      gap: 14px;
      border-top: 1px solid var(--border-light);
      padding-top: 18px;
    }
    .avatar-circle {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(3, 53, 154, 0.1);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 16px;
    }
    .user-info h4 {
      font-size: 14px;
      font-weight: 700;
      color: var(--text-dark);
    }
    .user-info span {
      font-size: 12px;
      color: var(--text-muted);
    }

    /* ==========================================================================
       SECTION 10: FAQ (ACCORDION)
       ========================================================================== */
    .faq-section {
      padding: 90px 0;
      background: var(--bg-page);
    }
    .faq-wrapper {
      max-width: 820px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .faq-item {
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      overflow: hidden;
      transition: all 0.25s ease;
    }
    .faq-item.active {
      border-color: var(--primary);
      box-shadow: var(--shadow-sm);
    }
    .faq-header {
      width: 100%;
      text-align: left;
      padding: 20px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: var(--font-heading);
      font-size: 16px;
      font-weight: 700;
      color: var(--text-dark);
      cursor: pointer;
    }
    .faq-icon-cross {
      width: 20px;
      height: 20px;
      position: relative;
      flex-shrink: 0;
      transition: transform 0.3s ease;
    }
    .faq-icon-cross::before, .faq-icon-cross::after {
      content: '';
      position: absolute;
      background-color: var(--primary);
      border-radius: 2px;
    }
    .faq-icon-cross::before {
      top: 9px;
      left: 2px;
      right: 2px;
      height: 2px;
    }
    .faq-icon-cross::after {
      left: 9px;
      top: 2px;
      bottom: 2px;
      width: 2px;
      transition: transform 0.3s ease;
    }
    .faq-item.active .faq-icon-cross::after {
      transform: rotate(90deg);
      opacity: 0;
    }
    .faq-item.active .faq-icon-cross {
      transform: rotate(180deg);
    }
    .faq-body {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.35s ease, padding 0.3s ease;
      padding: 0 24px;
      color: var(--text-body);
      font-size: 14.5px;
      line-height: 1.7;
    }
    .faq-item.active .faq-body {
      padding: 0 24px 22px;
      max-height: 300px;
    }

    /* ==========================================================================
       SECTION 11: CTA PENUTUP
       ========================================================================== */
    .cta-banner-section {
      padding: 80px 0;
      background: #ffffff;
    }
    .cta-banner-box {
      background: linear-gradient(135deg, #022670 0%, #03359a 100%);
      border-radius: var(--radius-lg);
      padding: 64px 40px;
      text-align: center;
      color: #ffffff;
      position: relative;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(3, 53, 154, 0.25);
    }
    .cta-banner-box h2 {
      color: #ffffff;
      font-size: 40px;
      margin-bottom: 16px;
    }
    .cta-banner-box p {
      font-size: 17px;
      color: rgba(255, 255, 255, 0.88);
      max-width: 620px;
      margin: 0 auto 34px;
    }

    /* ==========================================================================
       SECTION 12: FOOTER
       ========================================================================== */
    .footer-section {
      background: var(--secondary);
      color: rgba(255, 255, 255, 0.85);
      padding: 70px 0 30px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 1.5fr 1fr 1fr 1fr;
      gap: 40px;
      margin-bottom: 50px;
    }
    .footer-brand p {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 16px;
      max-width: 320px;
      line-height: 1.6;
    }
    .footer-col h4 {
      color: #ffffff;
      font-size: 16px;
      margin-bottom: 20px;
      font-weight: 700;
    }
    .footer-links {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .footer-links a {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.75);
      transition: color 0.2s ease;
    }
    .footer-links a:hover {
      color: var(--accent);
    }
    .social-pills {
      display: flex;
      gap: 12px;
      margin-top: 10px;
    }
    .social-btn {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      transition: all 0.25s ease;
    }
    .social-btn:hover {
      background: var(--accent);
      color: var(--primary);
      transform: translateY(-2px);
    }
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 26px;
      text-align: center;
      font-size: 13px;
      color: rgba(255, 255, 255, 0.55);
    }

    /* ==========================================================================
       RESPONSIVE MOBILE-FIRST BREAKPOINTS
       ========================================================================== */
    @media (max-width: 1024px) {
      .hero-grid {
        grid-template-columns: 1fr;
        text-align: center;
      }
      .hero-content p {
        margin-left: auto;
        margin-right: auto;
      }
      .hero-cta-group {
        justify-content: center;
      }
      .programs-grid, .about-stats-grid, .benefits-grid, .testimonials-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .batch-cards-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .stepper-container {
        grid-template-columns: repeat(3, 1fr);
      }
      .key-metrics-pills {
        grid-template-columns: repeat(2, 1fr);
      }
      .footer-grid {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 768px) {
      .nav-menu, .nav-actions .btn {
        display: none;
      }
      .mobile-toggle {
        display: flex;
      }
      .hero-content h1 {
        font-size: 34px;
      }
      .section-title {
        font-size: 28px;
      }
      .programs-grid, .about-stats-grid, .benefits-grid, .testimonials-grid {
        grid-template-columns: 1fr;
      }
      .session-breakdown-grid {
        grid-template-columns: 1fr;
      }
      .batch-cards-grid {
        grid-template-columns: 1fr;
      }
      .stepper-container {
        grid-template-columns: 1fr;
      }
      .key-metrics-pills {
        grid-template-columns: 1fr;
      }
      .footer-grid {
        grid-template-columns: 1fr;
      }
      .cta-banner-box {
        padding: 40px 20px;
      }
      .cta-banner-box h2 {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
<!-- ==========================================================================
       1. NAVBAR STICKY
       ========================================================================== -->
<header class="navbar-wrapper" id="navbar">
<div class="container nav-container">
<!-- LOGO JAGOKITA
           Tempat ganti logo: Ganti .logo-brand di bawah dengan <img src="URL_LOGO" alt="JagoKita">
      -->
<a aria-label="JagoKita Beranda" class="logo-brand" href="#hero">
<div class="logo-box">
<span>K</span>
</div>
<div class="brand-text">Jago<span>Kita</span></div>
</a>
<!-- Desktop Navigation Menu -->
<nav aria-label="Navigasi Utama">
<ul class="nav-menu">
<li><a href="#program">Program</a></li>
<li><a href="#keunggulan">Keunggulan</a></li>
<li><a href="#cara-belajar">Cara Belajar</a></li>
<li><a href="#jadwal">Jadwal</a></li>
<li><a href="#cara-daftar">Cara Daftar</a></li>
<li><a href="#faq">FAQ</a></li>
</ul>
</nav>
<!-- CTA Tombol Navbar -->
<div class="nav-actions">
<!-- LINK WHATSAPP PLACEHOLDER: Ganti [NOMOR_ADMIN] dengan nomor WhatsApp asli -->
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20mendaftar%20program%20belajar!" rel="noopener noreferrer" target="_blank">
          Daftar Sekarang
        </a>
<button aria-label="Buka Menu" class="mobile-toggle" id="mobileToggle">
<span></span>
<span></span>
<span></span>
</button>
</div>
</div>
<!-- Mobile Drawer Menu -->
<div class="mobile-menu-drawer" id="mobileDrawer">
<a class="mobile-nav-link" href="#program">Program Belajar</a>
<a class="mobile-nav-link" href="#keunggulan">Keunggulan</a>
<a class="mobile-nav-link" href="#cara-belajar">Cara Belajar</a>
<a class="mobile-nav-link" href="#jadwal">Jadwal &amp; Biaya</a>
<a class="mobile-nav-link" href="#cara-daftar">Cara Daftar</a>
<a class="mobile-nav-link" href="#faq">FAQ</a>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20mendaftar!" rel="noopener noreferrer" style="margin-top: 10px; width: 100%;" target="_blank">
        Daftar Sekarang via WhatsApp
      </a>
</div>
</header>
<main>
<!-- ==========================================================================
         2. HERO SECTION
         ========================================================================== -->
<section class="hero-section" id="hero">
<!-- Ornamen Dekoratif Matematika Background -->
<div class="math-bg-symbol symbol-1">+</div>
<div class="math-bg-symbol symbol-2">×</div>
<div class="math-bg-symbol symbol-3">π</div>
<div class="math-bg-symbol symbol-4">÷</div>
<div class="math-bg-symbol symbol-5">√</div>
<div class="container hero-grid">
<div class="hero-content fade-up"><div class="badge badge-lime-on-dark">
<svg fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewbox="0 0 24 24" width="14"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            Kuota Terbatas: 50 Peserta per Batch
          </div>
<h1>
            Belajar sampai <span class="highlight-lime">benar-benar jago.</span>
</h1>
<p>
            Kelas pertama kami Matematika dan Numerasi. Kelas lain seperti IT &amp; Robotik segera menyusul. Dampingi proses belajarmu dengan tutor berpengalaman dan kurikulum terstruktur.
          </p>
<div class="hero-cta-group">
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20daftar%20kelas%20Matematika!" rel="noopener noreferrer" target="_blank">
<svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewbox="0 0 24 24" width="18"><line x1="22" x2="11" y1="2" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
              Daftar Kelas Matematika
            </a>
<a class="btn btn-outline-white" href="#program">
              Lihat Kelas
            </a>
</div></div>
<div class="hero-visual fade-up">
<div class="hero-card-visual">
<span class="hero-badge-tag">JagoKita Live Experience</span>
<div class="visual-calc-header">Ruang Belajar Numerasi Modern</div>
<div class="visual-metric-list">
<div class="metric-row">
<div class="metric-icon">∑</div>
<div class="metric-text">
<strong>Fondasi Konsep Kuat</strong>
<span>Bukan sekadar hafalan rumus cepat</span>
</div>
</div>
<div class="metric-row">
<div class="metric-icon">90'</div>
<div class="metric-text">
<strong>Sesi Live Terfokus</strong>
<span>60 mnt pendalaman materi + 30 mnt latihan</span>
</div>
</div>
<div class="metric-row">
<div class="metric-icon">🎯</div>
<div class="metric-text">
<strong>Evaluasi Real-time</strong>
<span>Kuis interaktif langsung dinilai tutor</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ==========================================================================
         3. TENTANG JAGOKITA
         ========================================================================== -->
<section class="about-section" id="tentang">
<div class="container">
<div class="section-header-center fade-up"><span class="section-eyebrow">Mengenal JagoKita</span>
<h2 class="section-title">Tempat Belajar Terstruktur yang Terus Berkembang</h2>
<p class="section-desc">
            JagoKita adalah platform belajar yang mengutamakan pemahaman konsep mendalam dan keterampilan aplikatif. Kami memulai langkah pertama dari fondasi terpenting: Matematika &amp; Literasi Numerasi.
          </p></div>
<div class="about-stats-grid"><div class="stat-card fade-up">
<div class="stat-number">
<span style="font-size:36px;">🧭</span>
</div>
<div class="stat-label">Belajar Terarah</div>
<div class="stat-sub">Kurikulum sistematis per jenjang, dari fondasi konsep hingga penyelesaian soal tingkat lanjut.</div>
</div>
<div class="stat-card fade-up">
<div class="stat-number">
<span style="font-size:36px;">📊</span>
</div>
<div class="stat-label">Ada Evaluasi</div>
<div class="stat-sub">Kuis berkala dan umpan balik langsung di setiap sesi agar pemahaman benar-benar terukur.</div>
</div>
<div class="stat-card fade-up">
<div class="stat-number">
<span style="font-size:36px;">👥</span>
</div>
<div class="stat-label">Komunitas Peserta</div>
<div class="stat-sub">Grup diskusi interaktif bersama sesama siswa dan tutor untuk tanya jawab di luar jam kelas.</div>
</div></div>
</div>
</section>
<!-- ==========================================================================
         4. PROGRAM KAMI (3 KARTU)
         ========================================================================== -->
<section class="programs-section" id="program">
<div class="container"><div class="section-header-center fade-up">
<span class="section-eyebrow">Katalog Kelas</span>
<h2 class="section-title">Pilihan Kelas di JagoKita</h2>
<p class="section-desc">
            Fokus menguasai satu bidang sampai tuntas dengan kurikulum terarah dan mentor terdedikasi.
          </p>
</div>
<!-- 1. Katalog Kelas Preview: Kelas Matematika & Teaser Kelas Baru -->
<div class="programs-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 56px;">
<!-- Kelas 1: Matematika & Numerasi (Flagship) -->
<div class="program-card featured fade-up">
<div>
<span class="program-badge status-open">● Buka Pendaftaran — Kelas Utama</span>
<h3 class="program-title" style="font-size: 26px;">Matematika &amp; Numerasi</h3>
<p class="program-desc">
                Program perdana JagoKita. Menumbuhkan logika berpikir angka, penalaran analitis, dan kepercayaan diri tanpa rumus hafalan buta.
              </p>
<ul class="program-features">
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
<strong>Format:</strong> Webinar Live, Private Class (Februari), Offline Course (Januari)
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
<strong>Durasi:</strong> Program 4 bulan komprehensif
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
<strong>Metode:</strong> 90 menit per sesi (60 mnt materi + 30 mnt kuis &amp; evaluasi)
                </li>
</ul>
</div>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20daftar%20kelas%20Matematika!" rel="noopener noreferrer" style="width: 100%;" target="_blank">
              Daftar Kelas Matematika
            </a>
</div>
<!-- Kelas Mendatang: Teaser IT & Robotik -->
<div class="program-card fade-up" style="border-style: dashed; background: #fafcff;">
<div>
<span class="program-badge status-soon">● Segera Hadir</span>
<h3 class="program-title" style="font-size: 26px; color: var(--secondary);">Kelas Baru Segera Hadir</h3>
<p class="program-desc">
                JagoKita terus berinovasi menyiapkan bidang kompetensi masa depan yang paling diminati generasi muda.
              </p>
<ul class="program-features">
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
<strong>IT &amp; Pemrograman Dasar:</strong> Logika algoritma &amp; web development
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
<strong>Robotik &amp; Otomasi:</strong> Kreativitas logika rekayasa perangkat keras
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Dapatkan notifikasi prioritas saat kuota angkatan pertama dibuka
                </li>
</ul>
</div>
<a class="btn" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20kabari%20saya%20jika%20kelas%20baru%20sudah%20buka!" rel="noopener noreferrer" style="background:#e2e8f0; color:#475569; width: 100%;" target="_blank">
              Kabari Saya via WhatsApp
            </a>
</div>
</div>
<!-- 2. Tiga Format Belajar Matematika -->
<div class="section-header-center fade-up" style="margin-bottom: 36px;">
<span class="section-eyebrow">Pilihan Format</span>
<h3 class="section-title" style="font-size: 28px;">3 Pilihan Format Belajar</h3>
<p class="section-desc">Pilih cara belajar Matematika &amp; Numerasi yang paling sesuai dengan gaya belajarmu.</p>
</div>
<div class="programs-grid">
<!-- Format 1: Webinar Live -->
<div class="program-card featured fade-up">
<div>
<span class="program-badge status-open">● Buka Pendaftaran</span>
<h3 class="program-title">Webinar Live Interaktif</h3>
<p class="program-desc">
                Sesi tatap maya interaktif via Google Meet/Zoom [platform belum final]. Belajar bersama teman seangkatan dengan diskusi hidup.
              </p>
<ul class="program-features">
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  2x pertemuan live per minggu [belum final]
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Akses rekaman sesi beresolusi HD seumur hidup
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Grup komunitas diskusi tanya jawab WhatsApp
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Kuota ketat maksimal 50 peserta per batch
                </li>
</ul>
</div>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20daftar%20Webinar%20Matematika!" rel="noopener noreferrer" style="width: 100%;" target="_blank">
              Daftar Webinar
            </a>
</div>
<!-- Format 2: Private Class -->
<div class="program-card fade-up">
<div>
<span class="program-badge status-warning">● Mulai Februari</span>
<h3 class="program-title">Private Class Intensif</h3>
<p class="program-desc">
                Bimbingan 1-on-1 atau kelompok sangat kecil. Kecepatan dan materi disesuaikan sepenuhnya dengan kurikulum atau kesulitan siswa.
              </p>
<ul class="program-features">
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Jadwal fleksibel disepakati bersama tutor
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Sistem absensi &amp; monitoring kehadiran resmi
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Laporan berkala hasil perkembangan belajar
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Fasilitas konsultasi tugas &amp; PR sekolah
                </li>
</ul>
</div>
<a class="btn btn-primary" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20mau%20booking%20Private%20Class!" rel="noopener noreferrer" style="width: 100%;" target="_blank">
              Booking Private
            </a>
</div>
<!-- Format 3: Offline Course -->
<div class="program-card fade-up">
<div>
<span class="program-badge status-soon">● Rencana Buka Januari</span>
<h3 class="program-title">Offline Course (Tatap Muka)</h3>
<p class="program-desc">
                Kelas tatap muka langsung dengan kelompok kecil 5-10 murid. Pilihan program jangka panjang 6 dan 12 bulan.
              </p>
<ul class="program-features">
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Program 6 &amp; 12 bulan pilihan fleksibel
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Kelas privat mini 5-10 murid per kelas
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Free konsultasi mingguan di luar jam tatap muka
                </li>
<li>
<svg class="feature-check" fill="none" height="18" stroke="currentColor" stroke-width="2.5" viewbox="0 0 24 24" width="18"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  Modul &amp; worksheet cetak fisik eksklusif
                </li>
</ul>
</div>
<a class="btn" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20ingin%20info%20Offline%20Course!" rel="noopener noreferrer" style="background:#e2e8f0; color:#475569; width: 100%;" target="_blank">
              Join Waiting List
            </a>
</div>
</div></div>
</section>
<!-- ==========================================================================
         5. CARA BELAJAR (TIMELINE 90 MENIT)
         ========================================================================== */ -->
<section class="how-it-works-section" id="cara-belajar">
<div class="container">
<div class="section-header-center fade-up"><span class="section-eyebrow">Cara Belajar Matematika</span>
<h2 class="section-title">Metode Belajar 90 Menit per Pertemuan</h2>
<p class="section-desc">
            Struktur pertemuan yang dirancang khusus oleh pengajar JagoKita agar konsentrasi tetap tinggi dan pemahaman langsung teruji.
          </p></div>
<div class="timeline-split-box fade-up">
<div class="timeline-flow-header">
<div>
<h3 style="font-size: 20px; color: var(--text-dark); margin-bottom: 4px;">Alur Sesi Belajar Interaktif</h3>
<p style="font-size: 14px; color: var(--text-muted);">Setiap pertemuan berlangsung selama 90 menit tanpa rasa bosan</p>
</div>
<div class="timeline-pill">2x Pertemuan / Minggu [jadwal belum final]</div>
</div>
<div class="session-breakdown-grid">
<div class="session-step-card step-1">
<div class="step-time-badge">60 <span>MENIT PERTAMA</span></div>
<h4 class="step-card-title">Pemaparan Materi &amp; Konsep Kunci</h4>
<p style="font-size: 14px; color: var(--text-body);">
                Tutor menjelaskan logika berpikir matematika dengan visualisasi sederhana, analogi dunia nyata, dan studi kasus praktis tanpa rumus hafalan buta.
              </p>
</div>
<div class="session-step-card step-2">
<div class="step-time-badge">30 <span>MENIT KEDUA</span></div>
<h4 class="step-card-title">Kuis Live &amp; Evaluasi Langsung</h4>
<p style="font-size: 14px; color: var(--text-body);">
                Latihan soal interaktif di tempat, pembacaan hasil kilat, pembahasan soal-soal tersulit, dan sesi tanya jawab langsung sampai tuntas.
              </p>
</div>
</div>
<div class="key-metrics-pills"><div class="metric-pill-item">
<h4>Durasi 4 Bulan</h4>
<p>Kurikulum komprehensif berkesinambungan</p>
</div>
<div class="metric-pill-item">
<h4>2x Sesi / Minggu</h4>
<p>Total intensif [jumlah pertemuan belum final]</p>
</div>
<div class="metric-pill-item">
<h4>Rekaman Sesi HD</h4>
<p>Akses seumur hidup jika berhalangan hadir</p>
</div>
<div class="metric-pill-item">
<h4>Kuis Tiap Sesi</h4>
<p>Umpan balik langsung 30 menit kedua</p>
</div></div>
</div>
</div>
</section>
<!-- ==========================================================================
         6. KEUNGGULAN
         ========================================================================== -->
<section class="benefits-section" id="keunggulan">
<div class="container">
<div class="section-header-center fade-up">
<span class="section-eyebrow">Kenapa Memilih Kami</span>
<h2 class="section-title">Keunggulan Utama Belajar di JagoKita</h2>
<p class="section-desc">
            Komitmen kami memberikan ekosistem belajar yang ramah, jelas arah tujuannya, dan berorientasi hasil nyata.
          </p>
</div>
<div class="benefits-grid"><!-- 1 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
</div>
<h3>Kuota Kelas Kecil</h3>
<p>Maksimal 50 peserta per batch, menjamin setiap peserta dapat berinteraksi langsung dan pertanyaan dibahas oleh tutor.</p>
</div>
<!-- 2 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
</div>
<h3>Kurikulum Terstruktur</h3>
<p>Materi 4 bulan disusun bertahap dari pemahaman konsep dasar, logika analitis, hingga pemecahan variasi soal numerasi.</p>
</div>
<!-- 3 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
</div>
<h3>Kuis &amp; Evaluasi Rutin</h3>
<p>Setiap pertemuan disertai 30 menit kuis interaktif dengan pembahasan tuntas agar penguasaan materi dapat diverifikasi langsung.</p>
</div>
<!-- 4 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect height="14" rx="2" ry="2" width="15" x="1" y="5"></rect></svg>
</div>
<h3>Rekaman Sesi Tersedia</h3>
<p>Seluruh rekaman video live tersimpan rapi dan dapat diakses seumur hidup, memudahkan pengulangan materi kapan saja dibutuhkan.</p>
</div>
<!-- 5 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
</div>
<h3>Komunitas WhatsApp Aktif</h3>
<p>Wadah berdiskusi soal, tanya PR sekolah, dan berbagi tips belajar bersama teman seangkatan dan tim pengajar.</p>
</div>
<!-- 6 -->
<div class="benefit-item fade-up">
<div class="benefit-icon-box">
<svg fill="none" height="24" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="24"><rect height="16" rx="2" ry="2" width="22" x="1" y="4"></rect><line x1="1" x2="23" y1="10" y2="10"></line></svg>
</div>
<h3>Pilihan Bayar Fleksibel</h3>
<p>Tersedia opsi bayar lunas 4 bulan dengan diskon khusus atau skema pembayaran bulanan tanpa bunga yang memberatkan.</p>
</div></div>
</div>
</section>
<!-- ==========================================================================
         7. JADWAL & HARGA (4 BATCH)
         ========================================================================== -->
<section class="pricing-section" id="jadwal">
<div class="container">
<div class="section-header-center fade-up">
<span class="section-eyebrow">Investasi &amp; Periode</span>
<h2 class="section-title">Pilihan Jadwal Batch &amp; Biaya</h2>
<p class="section-desc">
            Pilih waktu mulai yang paling cocok dengan agendamu. Kuota setiap batch dikunci tepat 50 peserta.
          </p>
</div>
<div class="batch-cards-grid"><!-- Batch 1 -->
<div class="batch-card active-batch fade-up">
<div>
<span class="batch-status-tag tag-open">Buka Pendaftaran</span>
<h3 class="batch-title">Batch 1</h3>
<div class="batch-date-box">[TANGGAL BATCH 1]</div>
<div class="batch-price">[HARGA BATCH 1]</div>
<div class="batch-period">per program / opsi bulanan</div>
</div>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin,%20saya%20mau%20daftar%20Batch%201!" rel="noopener noreferrer" style="width: 100%;" target="_blank">
              Pilih Batch 1
            </a>
</div>
<!-- Batch 2 -->
<div class="batch-card fade-up">
<div>
<span class="batch-status-tag tag-upcoming">Segera Dibuka</span>
<h3 class="batch-title">Batch 2</h3>
<div class="batch-date-box">[TANGGAL BATCH 2]</div>
<div class="batch-price">[HARGA BATCH 2]</div>
<div class="batch-period">per program / opsi bulanan</div>
</div>
<a class="btn btn-primary" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin,%20saya%20mau%20booking%20Batch%202!" rel="noopener noreferrer" style="width: 100%;" target="_blank">
              Pilih Batch 2
            </a>
</div>
<!-- Batch 3 -->
<div class="batch-card fade-up">
<div>
<span class="batch-status-tag tag-upcoming">Segera Dibuka</span>
<h3 class="batch-title">Batch 3</h3>
<div class="batch-date-box">[TANGGAL BATCH 3]</div>
<div class="batch-price">[HARGA BATCH 3]</div>
<div class="batch-period">per program / opsi bulanan</div>
</div>
<a class="btn" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin,%20saya%20tertarik%20Batch%203!" rel="noopener noreferrer" style="background:#e2e8f0; color:#475569; width: 100%;" target="_blank">
              Pilih Batch 3
            </a>
</div>
<!-- Batch 4 -->
<div class="batch-card fade-up">
<div>
<span class="batch-status-tag tag-upcoming">Segera Dibuka</span>
<h3 class="batch-title">Batch 4</h3>
<div class="batch-date-box">[TANGGAL BATCH 4]</div>
<div class="batch-price">[HARGA BATCH 4]</div>
<div class="batch-period">per program / opsi bulanan</div>
</div>
<a class="btn" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin,%20saya%20tertarik%20Batch%204!" rel="noopener noreferrer" style="background:#e2e8f0; color:#475569; width: 100%;" target="_blank">
              Pilih Batch 4
            </a>
</div></div>
<div class="payment-options-banner fade-up">
<div class="payment-info">
<h4>💡 Fleksibilitas Pembayaran</h4>
<p>Pilih bayar lunas langsung untuk program 4 bulan dengan potongan spesial, atau bayar secara bulanan tanpa beban bunga tambahan.</p>
</div>
<a class="btn btn-primary" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin,%20boleh%20tanya%20skema%20pembayaran%20bulanan?" rel="noopener noreferrer" style="padding: 10px 20px; font-size: 14px;" target="_blank">
            Tanya Skema Bayar
          </a>
</div>
</div>
</section>
<!-- ==========================================================================
         8. CARA DAFTAR (STEPPER)
         ========================================================================== -->
<section class="steps-section" id="cara-daftar">
<div class="container">
<div class="section-header-center fade-up">
<span class="section-eyebrow">Langkah Mudah</span>
<h2 class="section-title">Alur Pendaftaran Peserta</h2>
<p class="section-desc">
            Ikuti 5 langkah sederhana berikut untuk mendapatkan kursi belajarmu di batch terdekat.
          </p>
</div>
<div class="stepper-container"><!-- Step 1 -->
<div class="step-card fade-up">
<div class="step-bubble">1</div>
<h3>Bagikan Info</h3>
<p>Bagikan info program ini ke 3 grup WhatsApp / 5 teman, ATAU tag 5 temanmu di kolom komentar postingan Instagram JagoKita.</p>
</div>
<!-- Step 2 -->
<div class="step-card fade-up">
<div class="step-bubble">2</div>
<h3>Screenshot Bukti</h3>
<p>Ambil tangkapan layar (screenshot) sebagai bukti bahwa kamu telah membagikan info atau menandai teman.</p>
</div>
<!-- Step 3 -->
<div class="step-card fade-up">
<div class="step-bubble">3</div>
<h3>Kirim ke Admin</h3>
<p>Kirimkan screenshot tersebut ke admin via chat WhatsApp resmi kami untuk verifikasi pendaftaran.</p>
</div>
<!-- Step 4 -->
<div class="step-card fade-up">
<div class="step-bubble">4</div>
<h3>Terima Link Bayar</h3>
<p>Dapatkan link pembayaran resmi dan selesaikan pembayaran sesuai opsi pilihanmu (lunas atau bulanan).</p>
</div>
<!-- Step 5 -->
<div class="step-card fade-up">
<div class="step-bubble">5</div>
<h3>Gabung Komunitas</h3>
<p>Kamu akan langsung dimasukkan ke grup WhatsApp peserta dan menerima tautan kelas untuk mulai belajar!</p>
</div></div>
</div>
</section>
<!-- ==========================================================================
         9. TESTIMONI / SOCIAL PROOF
         ========================================================================== -->
<section class="testimonials-section" id="testimoni">
<div class="container">
<div class="section-header-center fade-up">
<span class="section-eyebrow">Apa Kata Mereka</span>
<h2 class="section-title">Cerita Sukses Peserta JagoKita</h2>
<p class="section-desc">
            Pengalaman nyata teman-teman yang telah merasakan kemudahan belajar logika matematika bersama kami.
          </p>
</div>
<div class="testimonials-grid">
<!-- Kartu Testimoni 1 -->
<div class="testimonial-card fade-up">
<div>
<div class="quote-mark">“</div>
<p class="quote-text">
                "[TESTIMONI: Dulu aku selalu cemas kalau lihat soal pecahan dan aljabar. Setelah 2 bulan ikut JagoKita, cara jelasinnya santai banget dan akhirnya dapet nilai 95 di ujian numerasi!]"
              </p>
</div>
<div class="user-profile">
<div class="avatar-circle">A</div>
<div class="user-info">
<h4>[NAMA PESERTA 1]</h4>
<span>[KELAS / ASAL SEKOLAH 1]</span>
</div>
</div>
</div>
<!-- Kartu Testimoni 2 -->
<div class="testimonial-card fade-up">
<div>
<div class="quote-mark">“</div>
<p class="quote-text">
                "[TESTIMONI: Sebagai orang tua, saya senang sekali melihat anak saya kini antusias tiap sesi webinar. Kuis evaluasinya objektif dan rekamannya membantu sekali pas dia mau review.]"
              </p>
</div>
<div class="user-profile">
<div class="avatar-circle">O</div>
<div class="user-info">
<h4>[NAMA ORANG TUA / PESERTA 2]</h4>
<span>[ORANG TUA MURID BATCH 1]</span>
</div>
</div>
</div>
<!-- Kartu Testimoni 3 -->
<div class="testimonial-card fade-up">
<div>
<div class="quote-mark">“</div>
<p class="quote-text">
                "[TESTIMONI: Kuotanya beneran dibatesin 50, jadi tutor bener-bener notice pertanyaan kita. Private class-nya juga super fleksibel pas jadwal les bentrok.]"
              </p>
</div>
<div class="user-profile">
<div class="avatar-circle">R</div>
<div class="user-info">
<h4>[NAMA PESERTA 3]</h4>
<span>[ALUMNI PROGRAM PRIVATE CLASS]</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ==========================================================================
         10. FAQ (ACCORDION)
         ========================================================================== -->
<section class="faq-section" id="faq">
<div class="container">
<div class="section-header-center fade-up">
<span class="section-eyebrow">Pertanyaan Populer</span>
<h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
<p class="section-desc">
            Masih ada hal yang ingin kamu ketahui? Berikut rangkuman jawaban seputar program belajar JagoKita.
          </p>
</div>
<div class="faq-wrapper"><!-- FAQ 1 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Mengapa kelas pertama JagoKita adalah Matematika &amp; Numerasi?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Matematika dan numerasi adalah fondasi berpikir logis yang paling mendasar untuk semua disiplin ilmu lainnya, termasuk pemecahan masalah (problem solving), sains data, dan teknologi komputer. Kami ingin memastikan fondasi utama ini kokoh terlebih dahulu.
            </div>
</div>
<!-- FAQ 2 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Kapan kelas lain seperti IT atau Robotik akan dibuka?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Kelas berikutnya (seperti Logika Pemrograman/IT dan Robotika) saat ini sedang dalam tahap perancangan kurikulum dan uji coba materi. Kamu bisa mendaftar ke daftar tunggu (waiting list) via WhatsApp agar menjadi yang pertama menerima informasi peluncuran.
            </div>
</div>
<!-- FAQ 3 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Platform apa yang digunakan untuk sesi webinar online?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Saat ini direncanakan menggunakan Google Meet atau Zoom [platform belum final]. Tautan ruang kelas interaktif akan dibagikan di grup WhatsApp peserta sebelum setiap sesi dimulai.
            </div>
</div>
<!-- FAQ 4 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Apakah ada rekaman jika saya berhalangan hadir pada sesi live?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Ya, setiap sesi live direkam dengan kualitas definisi tinggi (HD) dan dapat diakses seumur hidup melalui folder arsip kelas sehingga peserta tidak akan ketinggalan materi.
            </div>
</div>
<!-- FAQ 5 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Bagaimana skema pembayaran lunas vs bulanan?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Peserta dapat memilih pembayaran penuh 4 bulan sekaligus untuk mendapatkan potongan harga spesial, atau mencicil per bulan tanpa biaya tersembunyi.
            </div>
</div>
<!-- FAQ 6 -->
<div class="faq-item fade-up">
<button aria-expanded="false" class="faq-header" type="button">
<span>Kenapa kuota peserta dibatasi hanya 50 orang per batch?</span>
<div class="faq-icon-cross"></div>
</button>
<div class="faq-body">
              Kami membatasi jumlah peserta agar interaksi dua arah tetap hidup dan efektif. Tutor dapat merespons pertanyaan di chat/mikrofon serta memantau hasil kuis interaktif 30 menit setiap siswa dengan saksama.
            </div>
</div></div>
</div>
</section>
<!-- ==========================================================================
         11. CTA PENUTUP
         ========================================================================== -->
<section class="cta-banner-section">
<div class="container">
<div class="cta-banner-box fade-up"><div class="badge badge-lime" style="margin-bottom: 20px;">Jangan Sampai Kehabisan Kuota!</div>
<h2>Amankan Kursimu Sekarang</h2>
<p>
            Mulai perjalanan belajarmu dari fondasi Matematika &amp; Numerasi yang kuat bersama tutor berpengalaman. Kuota terbatas 50 peserta per batch.
          </p>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]?text=Halo%20Admin%20JagoKita,%20saya%20siap%20amankan%20kursi%20sekarang!" rel="noopener noreferrer" style="padding: 16px 36px; font-size: 17px;" target="_blank">
            Amankan Kursimu Sekarang
          </a></div>
</div>
</section>
</main>
<!-- ==========================================================================
       12. FOOTER
       ========================================================================== -->
<footer class="footer-section">
<div class="container">
<div class="footer-grid"><!-- Kolom Brand -->
<div class="footer-brand">
<div class="logo-brand">
<div class="logo-box">
<span>K</span>
</div>
<div class="brand-text" style="color: #ffffff;">Jago<span style="color: var(--accent);">Kita</span></div>
</div>
<p>
            Platform belajar terstruktur yang terus berkembang. Belajar sampai benar-benar jago, dimulai dari Matematika &amp; Numerasi.
          </p>
<div class="social-pills">
<!-- Instagram -->
<a aria-label="Instagram" class="social-btn" href="https://instagram.com/[INSTAGRAM_ACCOUNT]" rel="noopener noreferrer" target="_blank">
<svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><rect height="20" rx="5" ry="5" width="20" x="2" y="2"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
</a>
<!-- TikTok -->
<a aria-label="TikTok" class="social-btn" href="https://tiktok.com/@[TIKTOK_ACCOUNT]" rel="noopener noreferrer" target="_blank">
<svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
</a>
<!-- WhatsApp -->
<a aria-label="WhatsApp" class="social-btn" href="https://wa.me/[NOMOR_ADMIN]" rel="noopener noreferrer" target="_blank">
<svg fill="none" height="18" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="18"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
</a>
</div>
</div>
<!-- Kolom Navigasi Kelas -->
<div class="footer-col">
<h4>Katalog Kelas</h4>
<ul class="footer-links">
<li><a href="#program">Matematika &amp; Numerasi</a></li>
<li><a href="#program">IT &amp; Pemrograman (Segera)</a></li>
<li><a href="#program">Robotik &amp; Otomasi (Segera)</a></li>
<li><a href="#cara-belajar">Metode 90 Menit</a></li>
</ul>
</div>
<!-- Kolom Informasi -->
<div class="footer-col">
<h4>Informasi</h4>
<ul class="footer-links">
<li><a href="#tentang">Mengenal JagoKita</a></li>
<li><a href="#keunggulan">Keunggulan Kami</a></li>
<li><a href="#jadwal">Jadwal &amp; Biaya Batch</a></li>
<li><a href="#cara-daftar">Alur Pendaftaran</a></li>
<li><a href="#faq">FAQ</a></li>
</ul>
</div>
<!-- Kolom Kontak / WhatsApp -->
<div class="footer-col">
<h4>Kontak Admin</h4>
<p style="font-size: 13.5px; color: rgba(255,255,255,0.7); margin-bottom: 12px;">
            Ada pertanyaan atau ingin konsultasi materi kelas? Chat admin kami sekarang.
          </p>
<a class="btn btn-lime" href="https://wa.me/[NOMOR_ADMIN]" rel="noopener noreferrer" style="padding: 10px 18px; font-size: 13.5px;" target="_blank">
            Hubungi WhatsApp
          </a>
</div></div>
<div class="footer-bottom">
<p>© 2025 JagoKita. Seluruh hak cipta dilindungi. Program Belajar Matematika &amp; Numerasi Terpercaya.</p>
</div>
</div>
</footer>
<!-- ==========================================================================
       JAVASCRIPT FUNGSIONALITAS
       - Mobile Menu Hamburger Toggle
       - Accordion FAQ
       - Scroll Header Effect
       - Intersection Observer Fade-in Animation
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

        // Tutup mobile drawer saat link diklik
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

          // Tutup item FAQ lain agar rapi
          document.querySelectorAll('.faq-item').forEach(otherItem => {
            otherItem.classList.remove('active');
            const otherHeader = otherItem.querySelector('.faq-header');
            if (otherHeader) otherHeader.setAttribute('aria-expanded', 'false');
          });

          // Toggle klik item saat ini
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
        // Fallback jika browser lawas
        fadeElements.forEach(el => el.classList.add('visible'));
      }
    });
  </script>
</body>
</html>
