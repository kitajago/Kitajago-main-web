# DESIGN.md — Kitajago

Dokumen ini adalah acuan tetap untuk seluruh tampilan web Kitajago (landing page sekarang, platform belajar nanti). Semua keputusan warna, font, spasi, dan komponen di bawah ini **sudah ditetapkan**. Jangan menambah warna atau font di luar dokumen ini tanpa persetujuan tim.

---

## 1. Ringkasan Brand

| Hal | Keterangan |
|---|---|
| Produk | Platform kelas belajar. Program pertama: Matematika & Numerasi. Program lain (misalnya IT dan Robotik) ditambahkan bertahap |
| Format kelas | Webinar, private class, offline course |
| Audiens | Pelajar dan orang tua yang membayar program |
| Tugas utama halaman | Membuat calon peserta paham bahwa Kitajago adalah tempat belajar berbagai kelas, lalu mendaftar ke kelas yang tersedia lewat WhatsApp admin |
| Kesan yang dicari | Cerdas, tepercaya, bersemangat, tidak kaku, dan terasa bisa terus bertumbuh |
| Prinsip posisi | Brand dan desain **tidak terikat ke satu mata pelajaran**. Matematika & Numerasi hanyalah kelas pertama, bukan identitas brand |
| Bahasa | Indonesia, santai tapi rapi. Kalimat aktif, huruf kapital hanya di awal kalimat |

**Satu elemen yang diingat orang:** bentuk diagonal pada logo "K" dan pola berpetak (grid). Grid bersifat netral: bisa dibaca sebagai kertas hitung sekarang, dan sebagai papan sirkuit atau denah robot nanti. Semua dekorasi lain dibuat tenang agar dua hal ini menonjol.

---

## 2. Warna

Sumber: Brief Pattern logo Kitajago.

### 2.1 Palet inti

| Token | Hex | Peran |
|---|---|---|
| `--jk-blue` | `#03359a` | Warna utama: navbar, hero, heading, tombol sekunder, link |
| `--jk-lime` | `#97de2e` | Aksen: tombol CTA utama, highlight, badge, penanda penting |
| `--jk-bg` | `#f9fbfd` | Latar halaman dan kartu terang |
| `--jk-navy` | `#1b466d` | Section gelap, footer, teks sekunder, teks paragraf |
| `--jk-green` | `#5d9a65` | Pendukung: ikon, garis, status "tersedia", hover halus |

### 2.2 Turunan yang diizinkan

Hanya boleh dibuat dari warna inti di atas (campur dengan putih/transparansi), bukan warna baru.

| Token | Nilai | Pemakaian |
|---|---|---|
| `--jk-blue-90` | `#03359a` pada opasitas 90% | Overlay |
| `--jk-blue-08` | `rgba(3, 53, 154, 0.08)` | Latar ikon, chip, hover kartu |
| `--jk-lime-20` | `rgba(151, 222, 46, 0.20)` | Latar highlight teks |
| `--jk-line` | `rgba(27, 70, 109, 0.14)` | Garis tipis, border kartu |
| `--jk-white` | `#ffffff` | Teks di atas biru/navy, permukaan kartu |

### 2.3 Pasangan warna yang aman (kontras)

| Teks | Latar | Rasio perkiraan | Boleh untuk |
|---|---|---|---|
| `#03359a` | `#f9fbfd` | ± 10 : 1 | Semua teks |
| `#1b466d` | `#f9fbfd` | ± 9 : 1 | Semua teks |
| `#ffffff` | `#03359a` | ± 11 : 1 | Semua teks |
| `#ffffff` | `#1b466d` | ± 9 : 1 | Semua teks |
| `#03359a` | `#97de2e` | ± 6 : 1 | Teks tombol lime |
| `#97de2e` | `#03359a` | ± 6 : 1 | Teks/ikon aksen di atas biru |
| `#5d9a65` | `#f9fbfd` | ± 3 : 1 | **Hanya** ikon, garis, teks besar (≥ 24px). Jangan untuk paragraf |
| `#ffffff` | `#5d9a65` | ± 3 : 1 | **Hanya** teks besar atau ikon |

### 2.4 Aturan pemakaian

- Proporsi halaman: **±60% `--jk-bg`**, **±25% biru/navy**, **±10% lime**, **±5% hijau**.
- Lime hanya untuk hal yang ingin diklik atau disorot. Jangan dipakai untuk latar section besar.
- Jangan taruh teks lime di atas latar terang. Lime di atas terang hanya sebagai blok warna (tombol, badge) dengan teks biru.
- Hitam murni (`#000`) tidak dipakai. Teks gelap memakai `--jk-blue` atau `--jk-navy`.
- Hindari gradien dekoratif. Satu-satunya gradien yang boleh: biru `#03359a` ke navy `#1b466d` pada hero atau banner CTA.

---

## 3. Tipografi

| Peran | Font | Bobot | Fallback |
|---|---|---|---|
| Heading (H1–H3), angka besar | **Montserrat** | 700, 800 | `system-ui, sans-serif` |
| Subjudul, tombol, label, navigasi, body | **Poppins** | 400, 500, 600 | `system-ui, sans-serif` |
| Kutipan testimoni (opsional) | **Times New Roman** | 400 italic | `Georgia, serif` |

Google Fonts:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
```

### 3.1 Skala ukuran

Gunakan `clamp()` agar menyesuaikan layar.

| Gaya | Font | Ukuran | Line-height | Letter-spacing |
|---|---|---|---|---|
| Display (hero H1) | Montserrat 800 | `clamp(2.25rem, 5vw + 1rem, 4rem)` | 1.1 | -0.02em |
| H2 (judul section) | Montserrat 700 | `clamp(1.75rem, 3vw + 0.75rem, 2.75rem)` | 1.2 | -0.01em |
| H3 (judul kartu) | Montserrat 700 | `1.25rem` – `1.5rem` | 1.3 | 0 |
| Subjudul | Poppins 500 | `1.125rem` – `1.25rem` | 1.6 | 0 |
| Body | Poppins 400 | `1rem` (16px) | 1.7 | 0 |
| Body kecil / caption | Poppins 400 | `0.875rem` | 1.6 | 0 |
| Tombol | Poppins 600 | `1rem` | 1 | 0.01em |
| Angka statistik | Montserrat 800 | `clamp(2.5rem, 4vw, 3.5rem)` | 1 | -0.02em |

### 3.2 Aturan tipografi

- Panjang baris paragraf maksimal **65 karakter** (`max-width: 65ch`).
- Heading rata kiri. Rata tengah hanya untuk judul section pendek dan banner CTA.
- Hindari huruf kapital semua untuk label. Gunakan sentence case.
- Jangan mewarnai satu kata saja di dalam headline. Kalau perlu penekanan, gunakan highlight lime-20 di belakang **frasa** pendek, maksimal satu kali di hero.
- Teks paragraf memakai `--jk-navy`, heading memakai `--jk-blue` (atau putih di atas gelap).

---

## 4. Logo

- Bentuk: kotak biru (`#03359a`) sudut membulat dengan huruf **K** bergaya sudut tajam berwarna lime (`#97de2e`) dan putih, disertai tulisan "Kitajago" di sebelahnya.
- **Pakai file logo asli** yang diekspor dari Canva (SVG/PNG transparan). Sementara file belum ada, pakai placeholder dan beri komentar `<!-- GANTI DENGAN LOGO ASLI -->`.
- Ruang bebas di sekeliling logo minimal setinggi huruf K.
- Tinggi minimum: 32px (navbar), 40px (footer).
- Di atas latar biru/navy: pakai versi logo dengan kotak lime atau garis tepi putih. Jangan menaruh kotak biru di atas latar biru.
- Dilarang: memutar, meregangkan, mengganti warna, atau menambah bayangan pada logo.

---

## 5. Layout dan Spasi

### 5.1 Grid

| Hal | Nilai |
|---|---|
| Lebar konten maksimal | `1160px`, di tengah |
| Padding samping | `20px` (mobile), `32px` (tablet), `40px` (desktop) |
| Kolom | 4 (mobile), 8 (tablet), 12 (desktop) |
| Gap kolom | `24px` (mobile), `32px` (desktop) |
| Breakpoint | `640px`, `900px`, `1200px` |
| Pendekatan | Mobile-first |

### 5.2 Skala spasi (kelipatan 4px)

`4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 · 96 · 128`

- Jarak antar section: `64px` (mobile), `96px` (desktop). Hero boleh `128px` di atas.
- Jarak judul section ke isi: `32px` – `48px`.
- Padding dalam kartu: `24px` (mobile), `32px` (desktop).

### 5.3 Radius

Radius **berjenjang menurut ukuran**, bukan satu nilai untuk semuanya.

| Elemen | Radius |
|---|---|
| Chip, badge | `999px` (pil) |
| Tombol | `12px` |
| Input | `12px` |
| Kartu | `20px` |
| Section/banner besar | `28px` |
| Kotak logo | `~22%` dari lebar |

### 5.4 Bayangan dan garis

Prioritaskan **garis tipis** daripada bayangan.

| Token | Nilai | Pakai untuk |
|---|---|---|
| `--shadow-1` | `0 1px 2px rgba(3, 53, 154, 0.06)` | Kartu diam |
| `--shadow-2` | `0 12px 32px rgba(3, 53, 154, 0.12)` | Kartu saat hover, dropdown |
| Border kartu | `1px solid var(--jk-line)` | Semua kartu terang |

Bayangan memakai warna biru (bukan abu/hitam) agar menyatu dengan palet.

### 5.5 Penyusunan section

Urutan halaman dan latar section (selang-seling supaya ritme tidak monoton):

| # | Section | Latar |
|---|---|---|
| 1 | Navbar (sticky) | Putih `#fff` + border bawah `--jk-line` |
| 2 | Hero | Gradien biru → navy, teks putih |
| 3 | Tentang + statistik | `--jk-bg` |
| 4 | Kelas kami (kartu kelas, lihat 7.3) | `--jk-bg` |
| 5 | Cara belajar | Putih `#fff` |
| 6 | Keunggulan | `--jk-bg` |
| 7 | Jadwal dan harga | Putih `#fff` |
| 8 | Cara daftar | `--jk-bg` |
| 9 | Testimoni | Putih `#fff` |
| 10 | FAQ | `--jk-bg` |
| 11 | CTA penutup | Banner biru → navy dengan sudut 28px |
| 12 | Footer | `--jk-navy`, teks putih |

Wireframe hero (desktop):

```
┌───────────────────────────────────────────────────────┐
│ [K] Kitajago   Program  Keunggulan  Jadwal  FAQ  [Daftar] │
├───────────────────────────────────────────────────────┤
│  (latar biru + grid petak halus)                      │
│                                                       │
│  Headline besar rata kiri        ┌──────────────┐    │
│  Subjudul 2 baris                │ Visual angka │    │
│  [Daftar Webinar] [Lihat Program]│ & grafik     │    │
│  Badge: Kuota terbatas 50 peserta└──────────────┘    │
└───────────────────────────────────────────────────────┘
```

Mobile: satu kolom, visual di bawah teks, tombol selebar penuh.

---

## 6. Gaya Visual dan Dekorasi

### 6.1 Motif khas: pola berpetak (grid)

- Pola grid halus (garis 1px, jarak 32px) memakai `rgba(255,255,255,0.08)` di atas biru, dan `rgba(3,53,154,0.06)` di atas terang.
- Dipakai di hero, banner CTA, dan satu-dua section lain. Jangan di semua section.

### 6.2 Motif khas: potongan diagonal

- Terinspirasi sudut tajam huruf K pada logo.
- Pakai untuk pemisah hero ke section berikutnya (`clip-path` miring 2–4°) dan sudut kartu "Webinar" (kartu unggulan).
- Satu arah miring saja di seluruh situs.

### 6.3 Simbol dekorasi

- Dekorasi bersifat **per kelas**, bukan per brand. Halaman umum memakai bentuk geometris netral (kotak, garis, titik).
- Kelas Matematika & Numerasi: `+ − × ÷ π √ ∑ %` dan grafik garis sederhana.
- Kelas masa depan: IT memakai `</> { } #`, Robotik memakai roda gigi dan sirkuit sederhana. Gaya garis dan opasitas sama dengan simbol matematika.
- Hero halaman utama jangan hanya berisi simbol matematika. Campur bentuk netral supaya tidak terkesan khusus satu mapel.
- Opasitas 6–12%, ukuran besar, diletakkan di tepi section, tidak menutupi teks.
- Maksimal 5 simbol per layar.

### 6.4 Ikon

- Inline SVG, stroke `1.75px`, ujung membulat, ukuran 24px (dalam kartu) atau 20px (dalam teks).
- Warna ikon: `--jk-blue` di atas terang, `--jk-lime` di atas gelap. `--jk-green` untuk ikon status "tersedia".
- Satu keluarga ikon saja (gaya outline).

### 6.5 Foto dan ilustrasi

- Jika memakai foto: orang belajar atau mengajar yang natural, bukan stok yang terlalu mengilap. Beri overlay biru 10% agar seragam.
- Ilustrasi: bentuk geometris datar memakai warna palet saja.
- Semua gambar wajib memiliki `alt` yang jelas.

---

## 7. Komponen

### 7.1 Tombol

| Varian | Latar | Teks | Border | Hover |
|---|---|---|---|---|
| Primer (CTA) | `--jk-lime` | `--jk-blue` | none | Lime sedikit lebih gelap (`#86c925`), naik 2px |
| Sekunder | transparan | `--jk-blue` | 2px `--jk-blue` | Latar `--jk-blue-08` |
| Sekunder di gelap | transparan | putih | 2px putih | Latar putih 12% |
| Teks/tautan | none | `--jk-blue` | garis bawah saat hover | Warna `--jk-navy` |

- Tinggi minimum `48px`, padding horizontal `24px`–`32px`.
- Tidak ada tanda panah `→` otomatis di setiap tombol.
- Teks tombol menyebut aksi: "Daftar webinar", "Lihat program", "Amankan kursimu".
- Hanya **satu** tombol primer per layar.

### 7.2 Navbar

- Tinggi `72px` (desktop), `64px` (mobile). Sticky, latar putih 92% + `backdrop-filter: blur(8px)`.
- Menu: Program, Keunggulan, Jadwal, Cara daftar, FAQ. Tautan aktif ditandai garis lime `3px` di bawahnya.
- Mobile: hamburger membuka panel penuh dari atas; tutup dengan tombol X atau tekan Esc.

### 7.3 Kartu kelas

Kartu ini dipakai untuk setiap kelas (mata pelajaran), sekarang dan nanti. Satu kartu = satu kelas. Format (webinar, private class, offline) ditampilkan sebagai chip di dalam kartu atau di halaman detail kelas.

- Latar putih, border `--jk-line`, radius 20px, padding 32px.
- Terdiri dari: ikon di kotak `--jk-blue-08` (48px), judul H3, deskripsi 2–3 baris, daftar poin singkat, badge status, tautan aksi.
- Kartu kelas yang sedang buka pendaftaran (sekarang: **Matematika & Numerasi**) adalah unggulan: border `--jk-blue` 2px dan potongan diagonal di pojok kanan atas.
- Kartu kelas yang belum buka (misalnya IT, Robotik) memakai gaya yang sama tetapi tanpa border tebal, badge "Segera hadir", dan tombol "Kabari saya" (menuju WhatsApp). Jangan menampilkan harga atau tanggal untuk kelas ini.
- Semua kartu kelas memakai palet yang sama. Pembeda antar kelas hanya **ikon** dan **judul**, bukan warna baru.
- Grid kartu: 1 kolom (mobile), 2 kolom (tablet), 3 kolom (desktop). Kartu baru otomatis masuk ke baris berikutnya.

### 7.4 Badge status

| Status | Latar | Teks |
|---|---|---|
| Buka pendaftaran | `--jk-lime` | `--jk-blue` |
| Segera hadir | `--jk-blue-08` | `--jk-blue` |
| Kelas baru | `--jk-lime-20` | `--jk-blue` |
| Mulai Februari | `--jk-blue-08` | `--jk-navy` |
| Kuota terbatas | `--jk-lime-20` | `--jk-blue` |

Badge berbentuk pil, tinggi 28px, Poppins 600 `0.8125rem`.

### 7.3b Statistik

- Angka Montserrat 800 warna `--jk-blue`, label Poppins 400 `--jk-navy` di bawahnya.
- Tiga angka: **4** bulan program, **50** kuota per batch, **90** menit per pertemuan.
- Dipisahkan garis vertikal tipis `--jk-line`, tanpa kartu.

### 7.5 Timeline pertemuan 90 menit

- Satu batang horizontal dibagi dua: 60 menit (biru, "Materi") dan 30 menit (lime, "Kuis dan evaluasi"), lebar proporsional 2 : 1.
- Label menit di dalam atau di atas batang. Di mobile ditumpuk vertikal.

### 7.6 Stepper cara daftar

Ini benar-benar urutan, jadi boleh bernomor.

1. Bagikan info ke 3 grup WA / 5 orang, atau tag 5 teman di Instagram
2. Screenshot buktinya
3. Kirim ke admin
4. Terima link pembayaran
5. Gabung komunitas WhatsApp

- Desktop: horizontal dengan garis penghubung. Mobile: vertikal.
- Lingkaran nomor: 40px, latar `--jk-blue`, angka putih. Langkah terakhir: latar lime, angka biru.

### 7.7 Kartu batch (jadwal dan harga)

- Empat kartu: Batch 1–4. Isi: nama batch, tanggal `[TANGGAL BATCH]`, harga `[HARGA]`, opsi bayar (lunas 4 bulan / bulanan), tombol "Pilih batch".
- Placeholder harga dan tanggal ditulis dalam kurung siku dan ditandai highlight lime-20 supaya mudah dicari saat finalisasi.

### 7.8 FAQ (accordion)

- Item: pertanyaan Poppins 600, garis pemisah `--jk-line`, ikon `+` yang berputar menjadi `×` saat terbuka.
- Gunakan elemen `<details>/<summary>` atau tombol dengan `aria-expanded`.
- Hanya satu item terbuka pada satu waktu (opsional).

### 7.9 Testimoni

- Kartu putih, kutipan memakai Times New Roman italic 1.125rem, nama dan peran Poppins 600.
- Selama belum ada testimoni asli, tampilkan `[TESTIMONI]` sebagai placeholder. Jangan mengarang kutipan.

### 7.10 Banner CTA penutup

- Latar gradien biru → navy, pola grid halus, radius 28px, teks putih rata tengah.
- Satu tombol primer lime: "Amankan kursimu".

### 7.11 Footer

- Latar `--jk-navy`, teks putih 85%, tautan putih.
- Isi: logo, deskripsi satu kalimat, tautan Instagram, TikTok, WhatsApp, hak cipta.
- Ikon sosial 24px, area klik 44px.

---

## 8. Gerak (Motion)

Prinsip: **sedikit, jelas, berguna.**

- Satu animasi masuk saat halaman dimuat: headline hero, subjudul, lalu tombol muncul berurutan (total ≤ 600ms).
- Tidak ada animasi fade-in di setiap section.
- Respons terhadap aksi pengguna boleh: hover tombol, buka/tutup accordion, buka menu mobile.
- Durasi: `150ms` (hover), `250ms` (buka/tutup), easing `cubic-bezier(0.2, 0.7, 0.2, 1)`.
- Wajib menghormati `prefers-reduced-motion: reduce` (matikan semua animasi non-esensial).

---

## 9. Aksesibilitas

- Kontras minimal WCAG AA (lihat tabel 2.3).
- Fokus keyboard terlihat: `outline: 3px solid #97de2e; outline-offset: 3px` di atas gelap, `outline: 3px solid #03359a` di atas terang.
- Area sentuh minimal 44 × 44px.
- Gunakan elemen semantik: `header`, `nav`, `main`, `section`, `footer`, urutan heading H1 → H2 → H3 tanpa loncat.
- Satu `H1` per halaman.
- Semua tombol dan tautan bisa dijangkau dengan keyboard; menu mobile bisa ditutup dengan Esc.
- Jangan menyampaikan informasi hanya lewat warna (status selalu ada teks).
- `lang="id"` pada tag `<html>`.

---

## 10. Gaya Penulisan

- Sapaan: "kamu". Kalimat pendek, kata kerja aktif.
- Tulis Kitajago sebagai tempat kelas, bukan "bimbel Matematika". Sebut Matematika & Numerasi sebagai **kelas pertama**, dan jangan menjanjikan kelas baru dengan tanggal sebelum tim memastikan.
- Sebut manfaat yang dimengerti pelajar dan orang tua, bukan istilah teknis ("belajar dua kali seminggu", bukan "sesi sinkron").
- Nama aksi konsisten: tombol "Daftar webinar" menghasilkan halaman/pesan "Pendaftaran webinar".
- Jangan mengarang harga, tanggal, atau testimoni. Semua data belum final memakai placeholder `[ ... ]`.
- Contoh nada:
  - Hero: "Belajar sampai benar-benar jago." Subjudul: "Kelas pertama kami Matematika dan Numerasi. Kelas lain menyusul."
  - CTA: "Daftar webinar", "Lihat program", "Amankan kursimu".
  - Kesalahan: jelaskan apa yang salah dan cara memperbaikinya, tanpa meminta maaf berlebihan.

---

## 11. Token CSS (salin langsung)

```css
:root {
  /* Warna inti */
  --jk-blue: #03359a;
  --jk-lime: #97de2e;
  --jk-bg: #f9fbfd;
  --jk-navy: #1b466d;
  --jk-green: #5d9a65;

  /* Turunan */
  --jk-white: #ffffff;
  --jk-lime-hover: #86c925;
  --jk-blue-08: rgba(3, 53, 154, 0.08);
  --jk-lime-20: rgba(151, 222, 46, 0.20);
  --jk-line: rgba(27, 70, 109, 0.14);

  /* Font */
  --font-heading: "Montserrat", system-ui, sans-serif;
  --font-body: "Poppins", system-ui, sans-serif;
  --font-quote: "Times New Roman", Georgia, serif;

  /* Radius */
  --radius-pill: 999px;
  --radius-sm: 12px;
  --radius-md: 20px;
  --radius-lg: 28px;

  /* Bayangan */
  --shadow-1: 0 1px 2px rgba(3, 53, 154, 0.06);
  --shadow-2: 0 12px 32px rgba(3, 53, 154, 0.12);

  /* Spasi */
  --space-1: 4px;   --space-2: 8px;   --space-3: 12px;
  --space-4: 16px;  --space-5: 24px;  --space-6: 32px;
  --space-7: 48px;  --space-8: 64px;  --space-9: 96px;  --space-10: 128px;

  /* Layout */
  --container: 1160px;
  --ease: cubic-bezier(0.2, 0.7, 0.2, 1);
}

/* Pola kertas berpetak (di atas biru) */
.grid-bg {
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
  background-size: 32px 32px;
}

@media (prefers-reduced-motion: reduce) {
  * { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
}
```

---

## 12. Checklist sebelum rilis

- [ ] Hanya memakai 5 warna inti dan turunannya
- [ ] Tidak ada teks atau visual yang menyiratkan Kitajago hanya untuk Matematika (kecuali di dalam kartu/halaman kelas Matematika)
- [ ] Menambah kelas baru cukup dengan menambah satu kartu, tanpa mengubah layout
- [ ] Heading Montserrat, teks lain Poppins, Times New Roman hanya di testimoni
- [ ] Logo asli sudah menggantikan placeholder
- [ ] Hanya satu tombol primer lime per layar
- [ ] Tidak ada teks hijau `#5d9a65` untuk paragraf
- [ ] Semua placeholder `[HARGA]`, `[TANGGAL BATCH]`, `[NOMOR_ADMIN]`, `[TESTIMONI]` sudah diganti atau sengaja dibiarkan
- [ ] Tampilan benar di lebar 360px, 768px, dan 1280px
- [ ] Fokus keyboard terlihat, `prefers-reduced-motion` dihormati
- [ ] Skor Lighthouse Accessibility ≥ 90

---

## 13. Hal yang belum final (ikuti keputusan tim)

| Hal | Status |
|---|---|
| Logo final | Masih dibahas, pakai placeholder |
| Daftar kelas berikutnya | IT dan Robotik masih rencana, belum ada jadwal. Tampilkan sebagai "Segera hadir" hanya jika tim setuju |
| Harga webinar | Target ditentukan minggu depan |
| Jumlah pertemuan per bulan | Perlu konfirmasi (4 per bulan atau 2 per minggu) |
| Platform kelas | Google Meet atau Zoom, belum final |
| Akun sosmed | Instagram dan TikTok, handle belum ada |
| Nomor WhatsApp admin | Belum ada |

---

## 14. Skalabilitas: menambah kelas baru

Kitajago akan bertambah kelas seiring berjalan. Aturan agar desain tidak perlu diubah:

1. **Dua sumbu yang terpisah.** *Kelas* (Matematika & Numerasi, IT, Robotik, ...) dan *Format* (webinar, private class, offline course). Jangan menggabungkannya di navigasi atau judul.
2. **Navigasi.** Menu utama memakai label umum: Kelas, Keunggulan, Jadwal, Cara daftar, FAQ. Ganti label "Program" menjadi "Kelas" jika dipakai di navbar.
3. **Satu kelas, satu data.** Setiap kelas punya: nama, ikon, deskripsi singkat, format yang tersedia, status, harga, jadwal batch, tautan daftar. Struktur ini sama untuk semua kelas, sehingga bisa dibuat dari satu array data di kode.
4. **Halaman detail kelas (tahap berikutnya).** Pola: hero kelas, kurikulum, jadwal dan harga, FAQ kelas. Memakai komponen yang sudah ada di dokumen ini.
5. **Warna tetap.** Kelas baru tidak mendapat warna baru. Pembeda hanya ikon dan simbol dekorasi (lihat 6.3).
6. **Bagian yang spesifik Matematika** (statistik "4 bulan", "50 kuota", timeline 60/30 menit, jadwal batch) hanya tampil di dalam bagian kelas Matematika & Numerasi. Jangan ditaruh sebagai klaim umum untuk seluruh Kitajago.
