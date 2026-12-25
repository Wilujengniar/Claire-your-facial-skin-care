# UI/UX Design Specification — CLAIRE

> **Dokumen:** As-built design specification (reverse engineering dari kode aktual)
> **Proyek:** `revou/claire` — aplikasi booking perawatan facial CLAIRE
> **Tanggal:** 17 Desember 2026
> **Versi:** 1.0
> **Status:** Dokumentasi observasi — **tidak ada perubahan kode** yang dilakukan saat penyusunan.

---

## 0. Metode, Ruang Lingkup & Cara Baca Dokumen

### 0.1 Sumber observasi
Seluruh spesifikasi diambil langsung dari file berikut (tanpa modifikasi):

| Kategori | File |
| --- | --- |
| Styling landing page | `public/style.css` (1.730 baris), `public/script.js` (232 baris) |
| Styling dashboard lama (tidak dimuat) | `public/admin.css` (212 baris), `public/admin.js` (22 baris) |
| Styling inti Tailwind v4 | `resources/css/app.css`, `vite.config.js`, `package.json` |
| JavaScript realtime | `resources/js/app.js`, `resources/js/echo.js` |
| Landing / customer dashboard | `resources/views/welcome.blade.php` |
| Autentikasi | `resources/views/login.blade.php`, `resources/views/register.blade.php` |
| Booking | `resources/views/booking.blade.php` |
| Admin | `resources/views/admin.blade.php`, `resources/views/therapist-schedules.blade.php`, `resources/views/partials-booking-row.blade.php` |
| Terapis | `resources/views/therapist.blade.php`, `resources/views/partials-therapist-assignment-card.blade.php`, `resources/views/partials-therapist-calendar.blade.php` |
| Notifikasi & chat | `resources/views/notifications.blade.php`, `resources/views/chat-show.blade.php` |
| Profil | `resources/views/profile.blade.php`, `resources/views/profiladmin.blade.php`, `resources/views/profilworker.blade.php` |
| Routing | `routes/web.php`, `app/Http/Controllers/*.php` |

### 0.2 Konvensi penandaan
- **Nilai tanpa catatan** = tercantum eksplisit di kode (HEX, `px`, `rem`, class CSS, atau class utilitas).
- **`estimasi`** = nilai yang disimpulkan dari pola/konvensi, bukan ditulis eksplisit.
- **`tidak identifiable`** = tidak ditemukan di kode (misalnya footer pada dashboard, pagination pada tabel admin).
- Satuan default adalah **`px`** untuk CSS vanilla, dan **Tailwind spacing unit** (`1 = 4px`, `p-4 = 16px`, dll.) untuk class utilitas.

### 0.3 Temuan paling krusial (wajib dibaca sebelum implementasi ulang)
Proyek ini **tidak memiliki satu sistem desain tunggal**. Terdapat **5 "family" styling yang hidup berdampingan**, masing-masing dengan font, palet, dan teknologi berbeda:

| Family | Halaman | Teknologi | Font | Brand hijau utama |
| --- | --- | --- | --- | --- |
| **A. Landing** | `welcome` | CSS vanilla `public/style.css` + Tailwind CDN | Raleway + Nanum Myeongjo | `#2d5a27` (CSS), `#24442f` (panel notifikasi) |
| **B. Dashboard admin** | `admin`, `therapist-schedules` | CSS vanilla inline `<style>` + CSS variables | Instrument Sans + Fraunces | `#24442f` + latar krem `#f4f1ea`, **dark mode otomatis** |
| **C. Terapis & booking** | `therapist`, `booking` | CSS vanilla inline `<style>` + CSS variables | Plus Jakarta Sans | `#2b7a5f` / `#4a8f7b`, aksen lime `#a6d65e` |
| **D. Autentikasi & profil & notifikasi** | `login`, `register`, `profile`, `profiladmin`, `profilworker`, `notifications` | CSS vanilla inline `<style>` | Poppins | `#24442f`, aksen gold `#c18a4d` / `#d7a86e` |
| **E. Chat** | `chat-show` | CSS vanilla inline `<style>` | Raleway + Nanum Myeongjo | `#24442f` |

Catatan teknis penting:
- Tailwind v4 terpasang lewat `@tailwindcss/vite` dan `resources/css/app.css` dengan `@theme { --font-sans: 'Instrument Sans', ... }`, tetapi **hanya di-inline di halaman yang memakai `@vite('resources/js/app.js')`** (`admin`, `therapist`, `chat-show`). Hampir seluruh tampilan dibangun dengan CSS vanilla, bukan utility Tailwind.
- `welcome.blade.php` memuat **Tailwind CDN** (`https://cdn.tailwindcss.com`) dengan konfigurasi warna kustom `claireGreen`, `claireDark`, `claireGold`, `claireLight`. Warna-warna ini **hanya berlaku di halaman landing**, bukan di halaman lain (tidak ada di `resources/css/app.css`).
- `public/admin.css` dan `public/admin.js` **tidak direferensikan oleh view mana pun** (verbatim: hanya `style.css` yang di-`asset()` di `welcome.blade.php`). Keduanya adalah artefak lama; spesifikasinya tetap didokumentasikan sebagai referensi historis di §8.
- Customer dashboard (`/dashboard`) **memakai view `welcome` yang sama** dengan halaman landing (lihat `DashboardController::index()`), hanya dengan data `$bookings` dan `$notifications`.

---

## 1. Design Overview

### 1.1 Konsep desain
CLAIRE adalah brand perawatan wajah (facial / skin care) yang diposisikan sebagai **premium tapi hangat**. Konsep visualnya memadukan:

- **Naturals & wellness** — hijau daun sebagai warna identitas, latar krem/putih bersih, fotografi wajah/spa.
- **Elegansi editorial** — tipografi serif (`Nanum Myeongjo`, `Fraunces`) untuk judul dan logo, dipasangkan dengan sans-serif geometris (`Raleway`, `Instrument Sans`, `Plus Jakarta Sans`, `Poppins`) untuk teks antarmuka.
- **Sentuhan feminin** — aksen gold (`#d4af37`, `#c18a4d`, `#d7a86e`) dan pink (`#e8a5b8`, `#d96c86`, `#d89ba7`) pada elemen landing/auth.
- **Klinis & operasional** — dashboard admin/terapis memakai pendekatan *clean enterprise*: kartu, tabel, badge status, dan grid kalender dengan informasi padat.

Karakter yang konsisten di semua family: **rounded, lembut, low-contrast shadow, dan tidak ada sudut tajam**.

### 1.2 Identitas visual aplikasi
| Elemen | Spesifikasi aktual |
| --- | --- |
| Nama brand | `CLAIRE` (huruf kapital semua) |
| Tagline yang dipakai | *Your Facial Skin Care*, *Reveal Your Natural Beauty*, *Glow With Confidence* |
| Logo landing | Teks `CLAIRE`, font `Nanum Myeongjo`, **28px**, `letter-spacing: 6px`, warna `#333333` (di header); di hero/footnote memakai `claireGreen` `#2c4a3e` / `#24442f` |
| Logo admin | `CLAIRE` + label kecil `ADMIN`, font `Fraunces` **22px**, weight 600, `letter-spacing: 0.2em`; label 11px/500 uppercase `letter-spacing: 0.14em` |
| Logo terapis & booking | Huruf "C" dalam kotak hijau (`--brand` `#2b7a5f`) + teks `CLAIRE` weight 800 `letter-spacing: 0.22em` (booking); di chat logo `CLAIRE` `Nanum Myeongjo` 29px `letter-spacing: 4px` putih di atas navbar hijau |
| Warna tanda tangan | Hijau hutan `#24442f` (paling dominan, 60 kemunculan), hijau daun `#2d5a27` / `#2b7a5f` / `#4a8f7b`, emas `#d4af37`, lime `#a6d65e` |
| Fotografi | Unsplash (treatment, login), aset lokal `public/asset/` (hero, promo, moisturizer) |
| Kontak (footer landing) | Jl. Kecantikan No. 123 Jakarta Selatan; `hello@Claire.com`; +62 812-3456-7890 |
| Ikon | Font Awesome 6.5.0 (landing), SVG inline (dashboard, chat, form), symbol sprite SVG (booking) |

### 1.3 Gaya desain yang digunakan
1. **Soft/rounded UI** — radius dominan `12–25px`; pill `999px` untuk badge, chip, dan tombol CTA landing.
2. **Elevated card** — kartu putih dengan bayangan sangat halus (`rgba(0,0,0,0.03–0.08)`).
3. **Flat-with-accent** — dashboard memakai latar krem `#f4f1ea` dengan kartu `#fcfaf6` dan garis `#e6e1d6` (bukan bayangan tebal).
4. **Gradient hero & CTA** — landing/auth/booking memakai gradient (hijau, pink, krem, lime) untuk menarik perhatian.
5. **Dense-but-scannable data UI** — tabel admin dan kalender terapis mengutamakan hierarchy tipografi kecil (11–13px), uppercase label, dan status pill.
6. **Motion-friendly** — animasi reveal saat scroll, micro-interaction hover/transform, transisi tema 0.7s pada booking, dan dukungan `prefers-reduced-motion` di halaman booking, landing, dan terapis.

### 1.4 Prinsip desain keseluruhan
- **Konsistensi hierarchi:** judul memakai serif, isi memakai sans-serif; label kecil uppercase dengan `letter-spacing` positif.
- **Status selalu divisualisasikan:** setiap booking memiliki status pill dengan pasangan warna teks/latar yang konsisten (kuning=pending, hijau=approved, merah=rejected, biru=completed) — kecuali family C yang memakai kuning/hijau/merah/biru dengan HEX berbeda (lihat §2.1).
- **Umpan balik langsung:** perubahan treatment di form booking langsung mengubah warna tema, harga, progress, dan animasi (tanpa reload).
- **Mobile-first fallback:** hampir semua halaman punya `@media (max-width: …)` untuk menyusun ulang grid menjadi satu kolom.
- **Aksesibilitas dasar:** `aria-label`, `aria-expanded`, `aria-hidden`, `role="dialog"`, `:focus-visible`, `prefers-reduced-motion` hadir di landing dan booking. Belum merata di halaman lain (**tidak identifiable** di admin/terapis).

---

## 2. Design System

### 2.1 Palet warna lengkap (HEX)

#### 2.1.1 Warna inti lintas halaman (paling sering dipakai)
| Peran | HEX | Catatan |
| --- | --- | --- |
| Hijau brand utama | `#24442f` | 60 kemunculan; navbar chat, tombol, status approved, header notifikasi, sidebar lama |
| Hijau hover gelap | `#173527` | Gradient notifikasi panel, hover `see-all`, hover notif trigger |
| Hijau medium | `#355c40` / `#355d40` | Hover tombol di halaman notifikasi & chat |
| Hijau daun landing | `#2d5a27` | `--primary-green` di `public/style.css` |
| Hijau tua landing | `#1a2e25` | `claireDark` (Tailwind CDN config) |
| Hijau treatment | `#2c4a3e` | `claireGreen` (Tailwind CDN config) |
| Hijau aksi booking | `#2b7a5f` | `--brand` booking, fokus input |
| Hijau kartu terapis | `#4a8f7b` | `--card` terapis, `--c1` booking |
| Hijau gelap booking | `#2f6f68` | `--c2` booking |
| Emas | `#d4af37` | `claireGold`; badge modal landing, count notifikasi |
| Emas muda | `#d7a86e` | Focus login, aksen |
| Emas tua | `#c18a4d` | Tautan login |
| Lime | `#a6d65e` | Harga, progress, tombol submit booking; `--lime` terapis |
| Lime gelap (teks) | `#37652a` | `--lime-ink` |
| Putih | `#ffffff` / `#fff` | Kartu, panel, teks di atas hijau |

#### 2.1.2 Family A — Landing (`public/style.css` + Tailwind CDN)
| Token / peran | HEX |
| --- | --- |
| `--primary-green` | `#2d5a27` |
| `--text-dark` | `#333333` |
| `--text-gray` | `#777777` |
| Hero background | `#f9f9f9` |
| Hero heading | `#1a1a1a` |
| Hero subtitle | `#666666` |
| Stat label | `#888888` |
| Stat divider | `#dddddd` |
| Promo background | `#cfd8d3` |
| Review background | `#fdfdfd` |
| Review border | `#f0f0f0` |
| Star | `#ffc107` |
| Profile icon | `#cfd8d3` |
| Product box | `#fdfdfd`, border `#eeeeee`, image bg `#f4f4f4` |
| Footer border | `#e0dcd0`, copyright `#999999` |
| Sign-in gradient | `#e8a5b8` → `#d96c86` |
| FAB main | `#d89ba7` |
| Notifikasi panel | `#fbfcfa`; border `rgba(36,68,47,.10)`; header gradient `#24442f` → `#173527` |
| Count pill | `#d4af37` pada teks `#1a2e25` |
| Status pending | `#a16207` pada `#fef3c7` |
| Status approved | `#15803d` pada `#dcfce7` |
| Status rejected | `#b91c1c` pada `#fee2e2` |
| Status completed | `#1d4ed8` pada `#dbeafe` |
| Aksen kiri item | pending `#d97706`, approved `#15803d`, rejected `#b91c1c`, completed `#1d4ed8` |
| Empty state | `#f3f8f3` → `#ffffff`, icon `#e8f3ea` |
| Tailwind CDN custom | `claireGreen #2c4a3e`, `claireDark #1a2e25`, `claireGold #d4af37`, `claireLight #f7f9f8` |
| **Variabel tidak terdefinisi** | `--soft-beige`, `--dark-text`, `--light-text` dipakai di `.footer` tetapi **tidak dideklarasikan** di `:root` → fallback ke nilai awal browser (estimasi: hitam/transparan). Ini adalah inkonsistensi aktual yang harus diperbaiki saat adopsi. |

#### 2.1.3 Family B — Admin & jadwal terapis (CSS variables + dark mode)
| Token | Light | Dark (`prefers-color-scheme: dark`) |
| --- | --- | --- |
| `--bg` | `#f4f1ea` | `#121712` |
| `--surface` | `#fcfaf6` | `#1a211b` |
| `--line` | `#e6e1d6` | `#2a332b` |
| `--ink` | `#1d2a22` | `#e9e6dc` |
| `--muted` | `#76786d` | `#8e9488` |
| `--brand` | `#24442f` | `#8fc19d` |
| `--brand-ink` | `#f4f1ea` | `#12190f` |
| `--accent` | `#b8794e` | `#d29a72` |
| `--wait` / `--wait-bg` | `#9a6a12` / `#f6ead0` | `#e3b765` / `#3a2f16` |
| `--ok` / `--ok-bg` | `#24442f` / `#dfe9dc` | `#9fd0ac` / `#1f3325` |
| `--done` / `--done-bg` | `#36526b` / `#e1e8ee` | `#9db8d0` / `#1f2b36` |
| `--bad` / `--bad-bg` | `#9b3a2e` / `#f3dcd7` | `#e49a8d` / `#3b1f1a` |
| Overlay drawer | `rgba(0, 0, 0, 0.35)` | sama |
| Fallback inline | `--border, #eee` → `#eee` (`--border` tidak didefinisikan) | — |

Catatan: `therapist-schedules.blade.php` memakai token yang sama **tetapi tidak mendefinisikan `--wait` dan `--wait-bg`** (tidak dipakai di markup).

#### 2.1.4 Family C — Terapis & booking
| Token | HEX | Peran |
| --- | --- | --- |
| `--white` | `#ffffff` | Permukaan |
| `--soft` | `#f6f8f6` | Kartu masuk, input |
| `--line` | `#edf0ed` | Border |
| `--ink` | `#1f2a24` | Teks utama |
| `--muted` | `#8d9690` | Teks sekunder |
| `--brand` | `#2b7a5f` | Fokus, aksi |
| `--card` | `#4a8f7b` | Kartu |
| `--lime` / `--lime-ink` | `#a6d65e` / `#37652a` | Aksen utama |
| `--coral` | `#ee8b7c` | Event pending, avatar |
| `--violet` | `#8c8cf0` | Event selesai, avatar |
| `--leaf` / hijau daun | `#9bd672` / `#7cc255` | Event approved, avatar |
| `--blue` | `#5fb0d4` | Avatar |
| `--link` | `#ee6a56` | Tautan |
| `--wait` / `--wait-bg` | `#a16207` / `#fdf0cf` | Status menunggu |
| `--ok` / `--ok-bg` | `#1f6b3a` / `#dcf0e1` | Status diterima |
| `--done` / `--done-bg` | `#4a49b8` / `#e6e6fb` | Status selesai |
| `--bad` / `--bad-bg` | `#b03a2e` / `#fbe3df` | Status ditolak |
| Event rejected | `#d9604f` | Kalender terapis |
| Gradient halaman | `#e3eee6` → `#f1f6f2` → `#e0ece4` | Background terapis |
| Avatar palette | `#ee8b7c`, `#8c8cf0`, `#7cc255`, `#5fb0d4` | Dipilih via `booking_id % 4` (juga di `echo.js`) |
| Booking `--c1/--c2` | `#4a8f7b`/`#2f6f68` (default), `#3d8f9a`/`#2c6482`, `#d9902f`/`#b8662a`, `#3f8fd0`/`#2f62b5`, `#8a6fc9`/`#5e49a8`, `#d0708c`/`#9c4670` | Tema per treatment (dinamis via `@property`) |
| Booking `--bg-1/--bg-2` | `#e3eee6` / `#f4f8f5` | Gradient body |
| Booking `--soft`/`--line`/`--ink`/`--muted` | `#f6f8f6` / `#e6ece7` / `#1f2a24` / `#86908a` | Permukaan & teks |
| Booking `--bad`/`--bad-bg` | `#b03a2e` / `#fbe3df` | Alert error |
| Booking glow radial | `#cfe6d7`, `#e6f1c9` | Background dekoratif |
| Gradient submit | `#a6d65e` → `#8fcb45` | Tombol konfirmasi |
| Tanggal aktif | `#e8f4dc`, teks `#37652a` | Step badge |

#### 2.1.5 Family D — Auth, profil, notifikasi
| Peran | HEX |
| --- | --- |
| Body login | `#f8f5f2` |
| Body register | gradient `#fdf7f3` → `#f7ebe5` |
| Body profil | `#f5f7f9` |
| Body notifikasi | `#f5f7f5`, teks `#26332a` |
| Kartu | `#ffffff` |
| Teks utama | `#1f1f1f` (login), `#333333` (info value) |
| Teks sekunder | `#777777`, `#858b86`, `#666666` |
| Border | `#dddddd`, `#edf0ed` |
| Hijau brand | `#24442f` |
| Gold fokus/tautan | `#d7a86e`, `#c18a4d` |
| Tombol login | `#111111` |
| Tombol logout | `#dc2626`, hover `#b91c1c` |
| Status pill | pending `#a16207`/`#fef3c7`; approved `#15803d`/`#dcfce7`; rejected `#b91c1c`/`#fee2e2`; completed `#1d4ed8`/`#dbeafe` |
| Delete hover | `#dc2626` |
| Empty icon | `#edf3ee` pada `#24442f` |

#### 2.1.6 Family E — Chat
| Peran | HEX |
| --- | --- |
| Body | `#f5f7f4`, teks `#26382b` |
| Navbar & chat header | `#24442f`, teks `#ffffff` |
| Avatar | `#e5eee5` pada `#24442f` |
| Sub-teks header | `#d3e0d4`, `#dcebdc` |
| Status dot | `#8bd49b` |
| Area pesan | `#fbfcfa` |
| Bubble terkirim | `#24442f` / `#ffffff` |
| Bubble diterima | `#edf1ec` / `#26382b` |
| Border | `#e8ede8`, `#edf0ed`, `#e1e7e0` |
| Focus input | `#52765a`, shadow `rgba(36,68,47,.06)` |
| Hover kirim | `#355d40` |
| Empty text | `#9aa39a` |
| Page subtitle | `#7a857c` |

### 2.2 Typography

| Family | Font (Google Fonts) | Weight yang dimuat | Stack CSS | Ukuran khas |
| --- | --- | --- | --- | --- |
| Landing | Raleway + Nanum Myeongjo | Raleway 300/400/500/700/800; Nanum Myeongjo 700 | `'Raleway', sans-serif` / `'Nanum Myeongjo', serif` | 10–56px |
| Admin & jadwal | Instrument Sans + Fraunces | Instrument Sans 400/500/600; Fraunces 500/600 (`opsz 9..144`) | `"Instrument Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif` / `"Fraunces", Georgia, "Times New Roman", serif` | base 14px; display 22–34px |
| Terapis | Plus Jakarta Sans | 400/500/600/700 | `"Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif` | base 14px |
| Booking | Plus Jakarta Sans | 400/500/600/700/800 | `"Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif` | base 14.5px; title 38px |
| Auth/profil/notifikasi | Poppins | 300/400/500/600/700 | `'Poppins', sans-serif` | 10–58px |
| Chat | Raleway + Nanum Myeongjo | Raleway 400/500/600/700/800; Nanum Myeongjo 400/700 | `'Raleway', sans-serif` / `'Nanum Myeongjo', serif` | 10–30px |
| Tailwind inti (`app.css`) | Instrument Sans via Bunny Fonts | 400/500/600 | `--font-sans: 'Instrument Sans', ui-sans-serif, system-ui, …` | — |

Ringkasan skala tipografi aktual (dikelompokkan per peran):

| Peran | Ukuran contoh (sumber) |
| --- | --- |
| Display hero | `clamp(32px, 5vw, 56px)` (landing), 58px (login), 38px (booking), 34px (admin h1) |
| Judul section | 30px (admin card), 26px (drawer/calendar), 24px (table header), 22px (landing treatment), 20px (booking section), 19px (booking `.section-title`), 18px (footer h3), 17px (notif h4), 16px (notif treatment) |
| Nama/isi penting | 16px (notif treatment), 15px (person name), 14.5px (booking body), 14px (body admin/terapis/chat) |
| Teks pendukung | 13px (chat message, navbar link landing, toolbar), 12.5px (booking hint, td small), 12px (status, label), 11.5px (thead, weekday, detail group), 11px (chip), 10px (event status, product category) |
| Micro label | 10px uppercase tracking-wider (modal landing), 9px (countdown mobile) |
| Tracking khas | `0.22em` (booking brand), `0.2em` (admin logo), `0.14em` (admin logo small), `0.08em` (detail group), `0.07em` (thead, weekday), `0.06em` (landing brand), `0.04em` (card h3, stage tag), `0.01em` (notif h4), `-0.01em`/`-0.02em` (judul serif) |
| Uppercase | `.logo small`, `.card h3`, `thead th`, `.weekday`, `.detail-group h3`, `.status`, `.stat-label`, `.product-category`, CTA modal landing |

### 2.3 Spacing system
Tidak ada token spacing terpusat. Pola yang terulang (nilai aktual):

| Besaran | Nilai | Pemakaian tipikal |
| --- | --- | --- |
| Micro | 2px, 3px, 4px, 5px, 6px, 7px, 8px, 9px, 10px | gap ikon, border, padding status pill, `detail-row` |
| Small | 12px, 13px, 14px, 15px, 16px, 18px | padding input, kartu stat, toolbar, form-group |
| Medium | 20px, 22px, 24px, 25px, 26px, 28px, 30px | gap section, padding halaman, margin-bottom header |
| Large | 32px, 35px, 40px, 45px, 48px, 60px | padding main admin, login/landing section |
| Xlarge | 65px, 80px, 100px, 110px | footer, landing promo, empty state, reservasi mobile bar |

Spacing pada Tailwind CDN (landing modal hanya): `p-3`/`sm:p-4`, `p-5`/`sm:p-8`, `p-6`, `px-2.5 py-1`, `py-3.5`, `gap-4`, `space-y-6`, `mb-2`, `mt-1.5`.

Grid gap yang terpakai: `6px` (chips), `8px` (calendar), `10px` (toolbar, time grid, month nav), `12px` (booking opt grid), `14px` (section head, navbar), `15px` (chat messages), `16px` (mobile bar, job info header), `18px` (booking sections), `20px` (reviews, product, stats), `24px` (stage), `28px` (booking layout, admin header), `30px` (landing grid, promo), `40px` (footer).

### 2.4 Border radius
| Radius | Dipakai pada |
| --- | --- |
| `3px` | Sudut bubble chat tertentu (`border-bottom-right-radius: 3px` / `border-bottom-left-radius: 3px`) |
| `6px` | `.status` lama di `style.css`, event status, `.btn-complete` kalender, separator |
| `8px` | Input toolbar admin, tombol admin, chip, drawer close, search field chat, `.note-box`, form `register` tidak (12px) |
| `10px` | `.status` panel notifikasi landing, `.nav-badge` sidebar terapis, `.event-status` kalender terapis, `.product-category` landing |
| `11px` | Step badge booking, logo icon chat, notifikasi heading icon |
| `12px` | Kartu admin cards, tabel, kalender admin, `.card` booking lama, input login/register, bubble chat, `.chip` booking, `.btn-accept` |
| `13px` | Icon box booking `.opt .icon` |
| `14px` | Kartu incoming terapis, `.btn` profil, input booking, `.alert` booking, see-all notifikasi, `.reject-form` |
| `15px` | `.card` admin.css (historis), product box, chat container |
| `16px` | `.notification` (notifikasi), `.opt .body` (booking), `.notif-item` (panel notifikasi landing) |
| `18px` | Header notifikasi, total box booking, empty notifikasi, `.btn-submit` mobile, `.summary` sub-box |
| `20px` | Review card, treatment card, promo image box, stat card profil, notifikasi panel |
| `22px` | Booking `.section`, `.stage` |
| `25px` | `.content` promo, kartu register, profile header & info section |
| `26px` | Booking `.summary` |
| `30px` | Logo brand landing (di footer `CLA<span>IRE</span>`) — bukan radius |
| `35px` | Container login |
| `50px` | Badge landing (`border-radius: 50px`), tombol promo & treatment |
| `999px` / `50%` | Status pill, chip, avatar, FAB, count pill, see-all (14px), tombol sign-in, dot indikator, step circle |

### 2.5 Shadow & elevation
| Shadow | Konteks |
| --- | --- |
| `0 2px 10px rgba(0,0,0,.1)` | Kartu `admin.css` (historis) |
| `0 4px 15px rgba(0,0,0,.05)` | Header landing |
| `0 4px 10px rgba(0,0,0,.05)` | Badge hero |
| `0 5px 20px rgba(0,0,0,.04)` | Header notifikasi, empty state |
| `0 6px 18px rgba(0,0,0,.08)` | Back button profil |
| `0 8px 20px rgba(217,108,134,.25)` | Sign-in |
| `0 8px 20px rgba(36,68,47,.12)` | Notif trigger hover |
| `0 8px 24px rgba(40,90,65,.08)` | Terapis `--shadow` (kartu hover) |
| `0 8px 30px rgba(36,68,47,.07)` | Chat container |
| `0 10px 20px rgba(0,0,0,.1)` | Promo image box |
| `0 10px 25px rgba(0,0,0,.03)` | Review card; `0 15px 35px rgba(0,0,0,.08)` saat hover |
| `0 10px 30px rgba(0,0,0,.08)` | Login/register/profile card; booking `rgba(40,90,65,.06)` |
| `0 12px 25px rgba(217,108,134,.35)` | Sign-in hover |
| `0 14px 28px rgba(143,203,69,.38)` | Booking submit (hover `0 18px 34px rgba(143,203,69,.45)`) |
| `0 18px 36px rgba(0,0,0,.14)` | Booking stage |
| `0 24px 50px rgba(0,0,0,.18)` | Booking summary |
| `0 25px 60px rgba(0,0,0,.08)` | Login container |
| `-18px 0 45px rgba(23,53,39,.18), 0 12px 32px rgba(23,53,39,.10)` | Panel notifikasi landing |
| `-5px 0 20px rgba(0,0,0,.2)` | Panel notifikasi versi lama |
| `0 -10px 30px rgba(40,90,65,.1)` | Mobile bottom bar booking |
| `inset 0 0 0 1px var(--line)` | Sidebar aktif admin; `inset 0 0 0 2px var(--brand)` hari ini kalender terapis |
| `inset 0 1px 0 rgba(255,255,255,.65)` | Highlight atas panel notifikasi |

### 2.6 Icon system
| Sumber | Halaman | Keterangan |
| --- | --- | --- |
| Font Awesome 6.5.0 CDN | `welcome` | `fa-bell`, `fa-magnifying-glass`, `fa-user`, `fa-cart-shopping`, `fa-xmark`, `fa-chevron-right`, `fa-arrow-right`, `fa-bell-slash`, `fa-star`, `fa-star-half-stroke`, `fa-regular fa-star`, `fa-circle-user`, `fa-plus`, `fa-solid fa-check` tidak dipakai |
| SVG inline (`<svg class="ic">`) | `therapist`, partial kartu, `chat-show`, `booking`, `notifications`, `profile` | Pattern umum: `fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; width:20px; height:20px; flex-shrink:0` |
| SVG `<symbol>` sprite | `booking` | Id: `i-drop`, `i-shield`, `i-sun`, `i-wave`, `i-clock`, `i-diamond`; `viewBox="0 0 24 24"`, `<use href="#i-…">` dipakai untuk treatment stage & summary |
| Teks unicode | `notifications` | `&#128276;` (🔔) sebagai empty icon |
| Karakter | landing hamburger | `☰` / `✕` (diubah via JS) |
| Tidak ada ikon | sidebar admin & jadwal terapis | Menu hanya teks + badge angka (**tidak identifiable**) |

### 2.7 Background & penggunaan warna
| Halaman | Background |
| --- | --- |
| Landing | Header putih; hero `#f9f9f9` + foto; review `#fdfdfd`; treatment/product putih; promo `#cfd8d3`; footer krem (variabel tidak terdefinisi) |
| Admin | `--bg #f4f1ea`; kartu `--surface #fcfaf6`; dark mode `--bg #121712` |
| Jadwal terapis | Sama seperti admin |
| Terapis | `linear-gradient(135deg, #e3eee6 0%, #f1f6f2 50%, #e0ece4 100%)`; kartu `--soft #f6f8f6` |
| Booking | `radial-gradient(900px 400px at 10% -5%, #cfe6d7 0%, transparent 60%)`, `radial-gradient(700px 400px at 100% 0%, #e6f1c9 0%, transparent 55%)`, `linear-gradient(180deg, #e3eee6, #f4f8f5)`; `background-attachment: fixed` |
| Login | `#f8f5f2`; panel kiri gradient gelap `rgba(0,0,0,.35)` + foto |
| Register | `linear-gradient(135deg,#fdf7f3,#f7ebe5)` |
| Profil | `#f5f7f9` |
| Notifikasi | `#f5f7f5` |
| Chat | `#f5f7f4`; area pesan `#fbfcfa`; navbar `#24442f` |

### 2.8 Motion token (observasi)
- `--transition: all 0.3s ease` (landing).
- Booking: transisi warna tema `transition: --c1 0.7s ease, --c2 0.7s ease` via `@property`.
- Durasi umum: `.2s` (admin/terapis/booking), `.25s` (drawer admin, notifikasi), `.35s` (FAB), `.38s cubic-bezier(.22,1,.36,1)` (panel notifikasi), `.4s` (review card, hover gambar), `.5s` (gambar promo), `.6s` (gambar treatment), `.8s cubic-bezier(.175,.885,.32,1.275)` (reveal).
- Easing lain: `cubic-bezier(0.34,1.56,0.64,1)` (pop booking), `cubic-bezier(.2,.8,.3,1)` (spark booking).
- `prefers-reduced-motion: reduce` ditangani di `public/style.css`, `booking.blade.php`, `therapist.blade.php` — **tidak ada** di admin, notifikasi, chat, profil.

---

## 3. Layout Specification

### 3.1 Peta struktur layout per halaman
| Halaman | Sidebar | Navbar/Header | Main | Footer | Container |
| --- | --- | --- | --- | --- | --- |
| Landing / customer dashboard | Tidak ada | `<header>` sticky + panel notifikasi kanan | Hero → Review → Promo → Treatments → 6 modal → Products | Ada (4 kolom) | `max-width: 1400px` (header/review/product), `1200px` (promo/footer), `95%`/`90%` responsif |
| Admin | Ada, `232px`, sticky | `.navbar` dalam `.main` | Stat cards → toolbar → tabel | Tidak ada | `.main` padding `32px 40px 48px`, tanpa max-width |
| Jadwal terapis | Tidak ada | `.header` dalam `.container` | Kalender + daftar terapis (CSS saja) | Tidak ada | `max-width: 1400px`, padding `32px 40px 48px` |
| Terapis | Ada (lihat §5.11) | Ada di dalam main | Ringkasan → tugas masuk → jadwal → chat | Tidak ada | Lihat §5.11 |
| Booking | Tidak ada | `.topbar` + `.page-head` | Grid 2 kolom: form + summary | Tidak ada | `max-width: 1160px` |
| Notifikasi | Tidak ada | `.header` kartu | Daftar notifikasi | Tidak ada | `max-width: 1000px` |
| Profil (3 varian) | Tidak ada | Tombol back | Profile header → stats → info | Tidak ada | `max-width: 1000px` |
| Chat | Tidak ada | `.navbar` `75px` | Page title + chat container `650px` | Tidak ada | `max-width: 1050px` |
| Login | Tidak ada | — | Kartu 2 kolom (foto + form) | Tidak ada | `max-width: 1200px`, `min-height: 700px` |
| Register | Tidak ada | — | Kartu wizard | Tidak ada | `max-width: 500px` |

### 3.2 Sidebar

#### 3.2.1 Sidebar admin (`admin.blade.php`)
- Lebar tetap **`232px`**, `position: sticky; top: 0; height: 100vh`, `border-right: 1px solid var(--line)`, padding `28px 20px`, flex column `gap: 32px`.
- Background: tidak didefinisikan eksplisit → mengikuti `body` (`--bg #f4f1ea`). (Catatan: `public/admin.css` yang tidak dipakai menetapkan sidebar `#24442f` — **konflik dengan implementasi aktual**.)
- Menu: flex column `gap: 2px`; item `padding: 9px 12px`, `border-radius: 8px`, background transparent, warna `--muted`, weight 500, transisi `.2s`; hover → `--ink`; aktif → background `--surface`, warna `--ink`, `box-shadow: inset 0 0 0 1px var(--line)`.
- Urutan menu: Dashboard (aktif), Treatments (disabled), Bookings + badge pending, Customers (disabled), Kalender Terapis, Messages (disabled), Reviews (disabled), Logout.
- Badge: `<span class="badge" id="pendingBookingBadge">`, disembunyikan via `style="display:none"` saat count 0; diperbarui realtime oleh `resources/js/echo.js`.
- Footer sidebar: `.admin-info`, `margin-top:auto`, border-top `1px solid var(--line)`, padding-top `16px`, 13px `--muted`, `<b>Administrator</b>` + `CLAIRE Admin`.
- **Tidak ada ikon, tidak ada tombol collapse/hamburger** di halaman admin aktual.
- Responsif: `≤900px` sidebar berubah menjadi **strip horizontal scroll** (`flex-direction: row`, `overflow-x: auto`, `padding: 16px 20px`), `.admin-info` disembunyikan. Bukan collapse drawer.

#### 3.2.2 Sidebar terapis
Lihat §5.11. Ringkasannya: sidebar ikon **`92px`** (sticky, `top:24px`, tinggi `calc(100vh - 48px)`) berisi logo "C" 42×42 + 4 tautan ikon 46×46 (Dashboard, Chat, Jadwal, Profil) +Logout; `data-label` menghasilkan tooltip CSS; `data-spy` dipakai untuk scroll-spy. Tidak ada tombol collapse/hamburger; pada `≤800px` sidebar menjadi sticky horizontal scroll.

#### 3.2.3 Sidebar lama (`public/admin.css`, tidak dimuat)
Lebar `260px`, background `#24442f`, warna putih, padding `30px`, transisi `.3s`; `.logo` 30px margin-bottom 40; `li` padding 15, margin-bottom 10, radius 10, hover/active `rgba(255,255,255,.15)`. Di `≤768px`: `position:fixed; left:-260px; height:100%; z-index:100`, `.show → left:0`; `#menuBtn` muncul; `admin.js` meng-toggle `.show` (klik di luar menutup).

### 3.3 Navbar & header
| Halaman | Detail |
| --- | --- |
| Landing | `header`: background `#ffffff`, padding `15px 5%`, `position: sticky; top:0; z-index:1000`, shadow `0 4px 15px rgba(0,0,0,.05)`. `.header-container`: flex space-between, max `1400px`. Kiri: brand `CLAIRE`. Kanan: nav links + ikon (guest: `Sign In`; auth: bell/search/user/cart) + hamburger. |
| Admin | `.navbar`: flex space-between, `align-items:flex-end`, `gap:16px`, `flex-wrap:wrap`, `margin-bottom:28px`. Kiri: h1 serif 34px, p 14px muted, `p.today` 13px/600 dengan dot 6px `#b8794e`, tautan "Profil Saya". Kanan: `.admin-label` 12.5px/600. |
| Jadwal terapis | `.header`: flex space-between align-end, gap 16, wrap, margin-bottom 28; h1 serif 34px; p muted; tombol `.back-button` bg `--brand` padding `10px 16px` radius 8 font 13.5/600. |
| Terapis | Lihat §5.11. |
| Booking | `.topbar`: flex, gap 12, margin-bottom 26; `.logo` 20px/800 bg `--brand` + `.brand-name` 800 tracking .22em. `.page-head` margin-bottom 26; h1 38px/800 tracking -0.02em. |
| Notifikasi | `.header` kartu: flex space-between gap 20, padding `28px 32px`, margin-bottom 30, bg white, border `1px #edf0ed`, radius 18, shadow `0 5px 20px rgba(0,0,0,.04)`. |
| Profil | Tombol `.back-btn` inline-flex gap 8, padding `12px 18px`, radius 12, weight 600, shadow `0 6px 18px rgba(0,0,0,.08)`, margin-bottom 20; hover bg hijau + teks putih + `translateX(-3px)`. (Blok CSS ini **duplikat** di `profile.blade.php` baris 199–271.) |
| Chat | `.navbar` height 75px, bg `#24442f`, padding `0 7%`, flex space-between, putih; logo 29px tracking 4; `.back-link` 13px/600 gap 8. |

### 3.4 Main content
- **Admin:** `.main { padding: 32px 40px 48px; min-width: 0; }`, grid column `1fr`.
- **Terapis:** lihat §5.11.
- **Booking:** `.layout` grid `minmax(0,1fr) 380px`, gap 28, `align-items: start`; form `.booking-card` flex column gap 18; `.summary` sticky `top:20px`.
- **Landing:** seksi bertumpuk penuh lebar; tiap container dengan `width: 90–95%` dan `max-width: 1200–1400px`.
- **Chat:** `.chat-container` flex column height 650px; `.chat-messages` `flex:1` overflow-y auto.
- **Profil/notifikasi:** container `max-width:1000px`, margin auto.

### 3.5 Footer
- **Hanya ada di halaman landing** (`footer.footer`). Empat kolom: Brand & Bio, Belanja, Dukungan, Lokasi & Kontak; `.footer-bottom` berisi © 2026.
- Background `var(--soft-beige)` (**variabel tidak terdefinisi**), border-top `1px solid #e0dcd0`, padding `80px 20px 30px`, font Poppins.
- Container `max-width:1200px`, flex wrap space-between gap 40; kolom `flex:1; min-width:220px`.
- Footer logo 24px/700 tracking 2, `span` hijau weight 300; heading 18px dengan underline 30×2px hijau; link 14px/1.7; social pill border hijau, padding `6px 14px`, radius 999, 13px.
- Responsif `≤768px`: column, center, gap 35; `≤350px`: padding `50px 15px 25px`, logo 20px.
- **Tidak identifiable** di semua halaman lain (admin, terapis, booking, notifikasi, chat, profil, auth).

### 3.6 Grid system & pembagian ruang
| Konteks | Grid |
| --- | --- |
| Admin body | `grid-template-columns: 232px 1fr` |
| Stat cards admin | `repeat(4, 1fr)` → `1fr 1fr` @≤1000 → `1fr` @≤380 |
| Tabel admin | 7 kolom, `min-width: 780px` dalam `.table-scroll` overflow-x auto |
| Jadwal terapis (admin) | `repeat(7, minmax(0,1fr))`, `min-width:700px` @≤768 |
| Kalender terapis | `repeat(7, minmax(0,1fr))`, gap 8 → flex column @≤800 |
| Booking | `minmax(0,1fr) 380px` → `1fr` @≤960 |
| Booking option grid | `repeat(2, minmax(0,1fr))` (treatment/gender/location/payment); payment tetap 2 kolom @≤640 |
| Booking time grid | `repeat(auto-fill, minmax(86px, 1fr))`, gap 10 |
| Landing treatment | `repeat(3,1fr)` → `repeat(2,1fr)` @≤1024 → `1fr` @≤600 |
| Landing review/product | Flex horizontal scroll-snap; kartu `flex: 0 0 320px` / `280px` |
| Login | Kartu flex 2 kolom (`flex:1` tiap sisi) → column @≤900 |
| Stats profil | `repeat(auto-fit, minmax(220px, 1fr))`, gap 20 |

---

### 3.7 Peta Tata Letak Visual (Wireframe Teks)

Bagian ini memetakan **tampilan dari atas ke bawah** beserta **foto / ikon / elemen** yang benar-benar ada di kode.
Legenda: `[FOTO: …]` = gambar, `[IKON: …]` = ikon, `[TEKS: …]` = teks, `[KARTU: …]` = wadah, `[TOMBOL]`, `[BAWAH]` = elemen paling bawah halaman.

#### 3.7.1 Landing / Customer Dashboard (`welcome.blade.php`) — desktop
```
┌───────────────────────────────────────────────────────────────────────────┐
│ HEADER (putih, sticky, 15px 5%, max 1400px)                              │
│  [TEKS: CLAIRE 28px]      [HOME PAGE][NEW LAUNCH][TREATMENTS][OUR BLOGS]  │
│                           [IKON: bell][magnifying-glass][user][cart]      │
│                           [TOMBOL: Sign In]  /  [IKON: ☰ hamburger]      │
│                           └─ PANEL NOTIFIKASI (geser dari kanan, 380px):  │
│                              [IKON: bell] "Notifikasi" + count gold       │
│                              [KARTU: treatment, tanggal, status pill]     │
│                              [TOMBOL: Lihat Semua Notifikasi]             │
├───────────────────────────────────────────────────────────────────────────┤
│ HERO `.awal` (85vh, latar #f9f9f9)                                       │
│  KIRI (60%, padding-left 10%):                                            │
│    [ badge: ● GLOW WITH CONFIDENCE ] [FAST HANDLING] [MORE CONFIDENT]     │
│    [TEKS: YOUR FACIAL SKIN CARE clamp(32–56px)]                          │
│    [TEKS: Discover our new collection 18px]                              │
│    [STAT: 500+ Treatments | 15,000+ Products Sold]                       │
│  KANAN: [FOTO: spa-skincare-beauty-asian-woman-…jpg] (full, object-fit)   │
├───────────────────────────────────────────────────────────────────────────┤
│ [FAB mobile, kanan-bawah] ⊕ → bell / search / user / cart (hanya @auth)   │
├───────────────────────────────────────────────────────────────────────────┤
│ REVIEW (bg #fdfdfd)                                                      │
│  [TEKS: What Our Customers Say]                                          │
│  [KARTU ×6, scroll horizontal]: [IKON: fa-circle-user] [nama] [★★★★★]    │
│                                  [TEKS: review italic]                   │
│  [DOT ×2]                                                                │
├───────────────────────────────────────────────────────────────────────────┤
│ PROMO (bg #cfd8d3, radius 20, max 1200)                                  │
│  [FOTO kiri: pexels-monirathnak-15108320.jpg]  ← dip-flip (scaleX(-1))   │
│  [TENGAH: "Special Saving" / "Summer Glow Deals" / "50% off"]             │
│  [COUNTDOWN: 3 Days : 9 Hours : 11 Mins : 02 Secs]                       │
│  [TOMBOL: MORE INFO]                                                     │
│  [FOTO kanan: pexels-monirathnak-15108320.jpg] (sama dengan kiri)        │
├───────────────────────────────────────────────────────────────────────────┤
│ TREATMENTS (bg putih, max 1200, grid 3 kolom)                            │
│  [TEKS: Our Signature Treatments]                                        │
│  ┌ 6 kartu ──────────────────────────────────────────────┐               │
│  │ [FOTO 250px] Deep Cleansing Facial / Glow Brightening │               │
│  │ / Anti-Aging / Acne Clear / Hydro-Boost / Laser       │               │
│  │ [TEKS: deskripsi 13px] [TOMBOL: MORE INFO]            │               │
│  └────────────────────────────────────────────────────────┘               │
│  klik MORE INFO → 6 MODAL: [FOTO 224px + gradient] + badge gold +        │
│  [Durasi/Harga] + [Tentang Perawatan] + [Jenis Kulit] + [TOMBOL BOOKING]  │
├───────────────────────────────────────────────────────────────────────────┤
│ PRODUCTS (scroll horizontal, kartu 280px)                                │
│  [TEKS: Our Products]                                                    │
│  [FOTO 320px ×8]: Gentle Hydrating Wash, Vitamin C Glow Serum,            │
│  Barrier Repair Cream (asset/3323178.jpg), Daily UV Shield SPF 50 ×5     │
│  tiap kartu: [CLEANSER/SERUM/…] [nama produk]                            │
├───────────────────────────────────────────────────────────────────────────┤
│ [BAWAH] FOOTER (4 kolom, bg krem, max 1200)                              │
│  CLA<span>IRE</span> + [TEKS: bio] + [social: Instagram/Facebook/TikTok] │
│  Belanja | Dukungan | Lokasi & Kontak                                    │
│  © 2026 CLAIRE Indonesia. Seluruh hak cipta dilindungi.                  │
└───────────────────────────────────────────────────────────────────────────┘
```
**Foto di landing (inventaris aktual):** 1 hero (lokal), 2 promo (lokal, file sama dipakai dua kali), 6 treatment (Unsplash), 6 modal (Unsplash, pasangan treatment yang sama), 8 produk (Unsplash + 1 lokal; sunscreen dipakai 5×). Review **tidak memakai foto**, hanya ikon `fa-circle-user`. Footer **tidak ada foto**.

#### 3.7.2 Login
```
┌───────────────────────────────────────────────────────────────────────────┐
│ KARTU max 1200 × min 700, radius 35 (body bg #f8f5f2, padding 30)        │
│ ┌─ KIRI (flex 1, padding 60) ───────┬─ KANAN (flex 1, padding 60) ─────┐ │
│ │ [FOTO: Unsplash photo-151537790…] │ [TEKS: Welcome Back 34px]        │ │
│ │ overlay gelap rgba(0,0,0,.35)     │ [TEKS: subtitle #777]            │ │
│ │ [TEKS: CLAIRE 18px tracking 8]    │ [Label + input Email]            │ │
│ │ [TEKS: Reveal Your Natural        │ [Label + input Password]         │ │
│ │        Beauty 58px]               │ [checkbox Remember Me]           │ │
│ │ [TEKS: paragraf 17px]             │ [link Forgot Password?]          │ │
│ │                                   │ [TOMBOL: Login #111]             │ │
│ │                                   │ [TEKS: OR + garis]               │ │
│ │                                   │ [TOMBOL: Google][TOMBOL: Apple]  │ │
│ │                                   │ [BAWAH: Don't have an account?   │ │
│ │                                   │        Register]                 │ │
│ └───────────────────────────────────┴───────────────────────────────────┘ │
└───────────────────────────────────────────────────────────────────────────┘
```
Foto hanya di separuh kiri. Tidak ada footer.

#### 3.7.3 Register (wizard 3 langkah)
```
┌───────────────────────────────────────┐
│ [TEKS: CLAIRE 32px hijau, center]     │
│ [PROGRESS: ■□□ 8px, 33% hijau]        │
│ [ERROR (jika ada)]                    │
│ STEP 1: "What's your name?"           │
│         [input Full Name]             │
│         [TOMBOL: Continue]            │
│ STEP 2: "What's your email?"          │
│         [input Email Address]         │
│         [TOMBOL: Continue]            │
│ STEP 3: "Create Password"             │
│         [input Password]              │
│ [BAWAH: TOMBOL Create Account]        │
└───────────────────────────────────────┘
```
Tidak ada foto, tidak ada ikon, tidak ada footer.

#### 3.7.4 Admin Dashboard
```
┌──────────────┬────────────────────────────────────────────────────────────┐
│ SIDEBAR 232px│ MAIN (padding 32px 40px 48px)                             │
│ [LOGO CLAIRE │ [TEKS: Admin Dashboard 34px] + [tanggal live]             │
│  + ADMIN]    │ [TEKS: Selamat datang…] + [link Profil Saya]               │
│ ─────────    │ [ALERT success/error]                                     │
│ Dashboard*   │ ┌── 4 KARTU STAT: Total Bookings | Total Customers | ──┐  │
│ Treatments   │ │ Pending | Completed (angka serif 30px + garis gold)  │  │
│ Bookings ③   │ └──────────────────────────────────────────────────────┘  │
│ Customers    │ [CHIP: Semua* | Pending | Approved | Rejected | Completed]│
│ Kalender     │ [SELECT: Semua lokasi/Klinik/Home]  [INPUT: Cari…]        │
│ Terapis      │ ┌ TABEL 7 KOLOM (min 780px) ──────────────────────────┐  │
│ Messages     │ │ Customer | Treatment | Jadwal | Location | Status |  │  │
│ Reviews      │ │ Terapis | Total Price                              │  │  │
│ ─────────    │ │ baris = partial-booking-row → klik buka DRAWER      │  │
│ [LOGOUT]     │ └──────────────────────────────────────────────────────┘  │
│ [BAWAH:      │ [BAWAH: tabel / "Belum ada booking." /                  │
│  Administrator│        "Tidak ada pesanan yang cocok."]                 │
│  CLAIRE Admin]│                                                          │
└──────────────┴────────────────────────────────────────────────────────────┘
 DRAWER kanan 480px: [status] [nama] [Treatment/Customer/Jadwal/Payment/
 Notes/Assign Therapist/Riwayat Penugasan/Action] + overlay gelap
```
**Tidak ada foto, tidak ada ikon sidebar, tidak ada footer.** Badge angka di sidebar diperbarui realtime.

#### 3.7.5 Kalender Jadwal Terapis (Admin)
```
┌───────────────────────────────────────────────────────────────────────────┐
│ [TEKS: Kalender Jadwal Terapis]  [TOMBOL: ← Kembali ke Dashboard]        │
│ [KARTU .calendar-card, radius 12]                                       │
│  [« Sebelumnya] [TEKS: {Bulan Tahun}] [Berikutnya »]                     │
│  ┌──────┬──────┬──────┬──────┬──────┬──────┬──────┐                      │
│  │ Senin│Selasa│Rabu  │Kamis │Jumat │Sabtu │Minggu│  ← weekday           │
│  ├──────┼──────┼──────┼──────┼──────┼──────┼──────┤                      │
│  │ [27] │ [28] │ [01] │ [02] │ [03] │ [04] │ [05] │  ← 27×27 today       │
│  │      │      │ [KARTU EVENT hijau:]                        │          │
│  │      │      │  [jam] - [treatment]                        │          │
│  │      │      │  Pelanggan: … / Terapis: …                  │          │
│  │      │      │  [badge: Diterima | Selesai]                │          │
│  └──────┴──────┴──────┴──────┴──────┴──────┴──────┘                      │
│ [BAWAH: "Belum ada jadwal terapis pada bulan ini." (jika kosong)]        │
└───────────────────────────────────────────────────────────────────────────┘
```
Tidak ada foto, tidak ada sidebar, tidak ada footer. Navigasi bulan = link `?month=` (reload).

#### 3.7.6 Booking
```
┌───────────────────────────────────────────────────────────────────────────┐
│ [IKON: C] [TEKS: CLAIRE]        ← .topbar                                │
│ [TEKS: Book Your Treatment 38px] [subtitle]  ← .page-head                │
├──────────────────────────────────────┬────────────────────────────────────┤
│ FORM (kiri, fleksibel)               │ SUMMARY (kanan 380px, sticky)     │
│ [ALERT error]                        │ [IKON/opsional FOTO 56px]         │
│ ┌ 1. Treatment Selection ─────────┐ │ "Booking Summary"                 │
│ │ [STAGE gradient 170px + 1fr]:   │ │ [PROGRESS: 0 dari 4 data wajib]   │
│ │   [IKON SVG 62px / opsional     │ │ ────────────────────────────────  │
│ │    FOTO treatment] + judul +    │ │ Treatment: - / Date: - / Time: -  │
│ │    deskripsi + [Rp…] lime       │ │ Location / Payment                │
│ │ 6 [RADIO CARD]: ikon + nama +   │ │ Harga Treatment / Service Fee    │
│ │   harga + [●]                   │ │ ┌ TOTAL: Rp0 (28px lime) ──────┐ │
│ └──────────────────────────────────┘ │ └───────────────────────────────┘ │
│ 2. Personal Info: gender + telepon   │                                    │
│ 3. Schedule: [input tanggal] +       │                                    │
│    14 [CHIP JAM] 07:00…20:00         │                                    │
│ 4. Location: Klinik / Home Service   │                                    │
│    → [textarea Alamat] (muncul)      │                                    │
│ 5. Payment: Transfer/E-Wallet/QRIS/  │                                    │
│    Cash (2 kolom)                    │                                    │
│ 6. Notes: [textarea]                 │                                    │
│ [TOMBOL: Confirm Booking →]          │                                    │
├──────────────────────────────────────┴────────────────────────────────────┤
│ [BAWAH desktop: tombol submit] / [BAWAH mobile ≤900px: fixed bar putih:  │
│  "Total Rp…" + TOMBOL Confirm Booking]                                   │
└───────────────────────────────────────────────────────────────────────────┘
```
**Foto:** `public/images/treatments/{slug}.{jpg,jpeg,png,webp}` **opsional dan saat ini tidak ada** (folder tidak ditemukan) → stage & summary memakai ikon SVG (`#i-drop`, `#i-shield`, `#i-sun`, `#i-wave`, `#i-clock`, `#i-diamond`).

#### 3.7.7 Dashboard Terapis
```
┌────────┬─────────────────────────────────────────────┬────────────────────┐
│ 92px   │ MAIN (padding 38/30/40/18)                  │ RIGHT 350px        │
│ [C]    │ [TEKS: Dashboard Terapis 30px] [jam live]   │ [IKON: bell 🔴]    │
│ [grid] │ [SEARCH 54px + kbd /]                      │ [FOTO 36px] nama   │
│ [chat] │ [ALERT]                                    │ ─────────          │
│ [kal]  │ [CHIP: n jadwal | n menunggu | n chat]      │ [pill: Aktif]      │
│ [user] │ ┌ Pekerjaan Masuk ────────────────────────┐ │ [TOMBOL toggle]    │
│ ─────  │ │ [count pill] [◀][▶]                    │ │ ─────────          │
│ [logout]│ │ [KARTU 300px ×n, scroll horizontal]:  │ │ [STATistik 4 bar]  │
│        │ │  [FOTO avatar] nama + phone            │ │ Total ████████    │
│        │ │  Treatment/Tanggal/Jam/Alamat          │ │ Menunggu ███      │
│        │ │  [badge Menunggu Respons]              │ │ Diterima █████    │
│        │ │  [TOMBOL: Terima] [TOMBOL: Tolak ▾]    │ │ Selesai ██        │
│        │ └─────────────────────────────────────────┘ │ ─────────          │
│        │ ┌ Pekerjaan Terdekat (stack 382px) ──────┐ │ [Jadwal Hari Ini]  │
│        │ │ [KARTU gradient hijau]: [FOTO 52px]    │ │ [FOTO 38px] nama   │
│        │ │ [badge Terdekat] [TOMBOL: Lihat Jadwal]│ │ jam + lokasi       │
│        │ │ [TOMBOL bulat: chat]   [◀ 1/n ▶]       │ │ [TOMBOL: Buka      │
│        │ └─────────────────────────────────────────┘ │  Kalender]         │
│        │ ┌ Chat ───────────────────────────────────┐ │ ─────────          │
│        │ │ [FOTO 38px] nama [→ hijau]              │ │ [BAWAH: Notifikasi │
│        │ └─────────────────────────────────────────┘ │  Terbaru]          │
│        │ ┌ My Schedule ────────────────────────────┐ │                    │
│        │ │ [‹] [{Bulan Tahun}] [›] [Hari Ini]      │ │                    │
│        │ │ [grid 7 kolom, event coral/hijau/ungu]  │ │                    │
│        │ │ [BAWAH: "Belum ada jadwal pada bulan   │ │                    │
│        │ │  ini."] + legenda                       │ │                    │
│        │ └─────────────────────────────────────────┘ │                    │
└────────┴─────────────────────────────────────────────┴────────────────────┘
```
**Foto:** hanya avatar pengguna (foto profil; jika gagal dimuat, `onerror` menghapus `<img>` dan menampilkan inisial). Tidak ada banner/gambar dekoratif. **Bagian paling bawah:** kalender "My Schedule" di kolom tengah dan "Notifikasi Terbaru" di kolom kanan.

#### 3.7.8 Notifikasi
```
┌───────────────────────────────────────────────────────────────────────────┐
│ [KARTU header]: "Notifications" + subtitle  [TOMBOL: ← Back to Dashboard]│
│ [KARTU notifikasi ×n]:                                                  │
│  │garis hijau 5px│ [TEKS: treatment 16px] [badge status]                 │
│                   [TEKS: {tanggal} | {jam}]                              │
│                   ────────────────────────────────────                    │
│                   [TOMBOL: 💬 Chat Worker]   [TOMBOL: Delete Notification]│
│ [BAWAH: card "No Notifications Available" + 🔔 65px (jika kosong)]        │
└───────────────────────────────────────────────────────────────────────────┘
```
Tidak ada foto. Empty state memakai emoji `&#128276;`, bukan gambar.

#### 3.7.9 Profil (customer / admin / terapis)
```
┌─────────────────────────────────────────┐
│ [TOMBOL: ← Back]                        │
│ ┌ PROFILE HEADER (center) ────────────┐ │
│ │ [FOTO 140×140, border hijau 5px]    │ │
│ │ [TEKS: Change Photo]                │ │
│ │ [TEKS: Nama 28px] [Email]           │ │
│ │ [badge Role] ← hanya admin/terapis  │ │
│ └─────────────────────────────────────┘ │
│ ┌ STATS (3 kartu) ────────────────────┐ │
│ │ Total | Completed | Pending (32px) │ │
│ └─────────────────────────────────────┘ │
│ ┌ ACCOUNT INFORMATION ────────────────┐ │
│ │ [box: Status] [box: Full Name]      │ │
│ │ [box: Email] [box: Role] [box: Since]│ │
│ │ [BAWAH: TOMBOL: Logout merah]       │ │
│ └─────────────────────────────────────┘ │
└─────────────────────────────────────────┘
```
**Foto:** satu avatar 140px; fallback `ui-avatars.com` dengan inisial dan latar `#24442f`.

#### 3.7.10 Chat Consultation
```
┌───────────────────────────────────────────────────────────────────────────┐
│ NAVBAR 75px hijau: [CLAIRE 29px]        [← Kembali]                      │
│ [TEKS: Chat Consultation 30px] + subtitle                               │
│ ┌ CHAT CONTAINER 650px ─────────────────────────────────────────────────┐ │
│ │ HEADER hijau: [avatar inisial 43px] [nama 14px] [role 11px]            │ │
│ │               [● Chat Consultation]                                   │ │
│ │ MESSAGES (bg #fbfcfa, scroll):                                        │ │
│ │   [bubble kanan hijau: pesan saya + jam]                              │ │
│ │   [bubble kiri abu: pesan lawan bicara + jam]                         │ │
│ │   (kosong: "Belum ada pesan. Mulai percakapan sekarang.")             │ │
│ │ [BAWAH: FOOTER putih] [input "Ketik pesan Anda…"] [TOMBOL: SEND]       │ │
│ └────────────────────────────────────────────────────────────────────────┘
```
Tidak ada foto profil di chat — avatar hanya berupa **inisial huruf pertama** (warna `#e5eee5`, teks hijau).

#### 3.7.11 Ringkasan "apa yang ada di bawah"
| Halaman | Elemen paling bawah |
| --- | --- |
| Landing | Footer 4 kolom + baris copyright (di mobile: kolom bertumpuk, social center) |
| Login | Tautan "Don't have an account? Register" |
| Register | Tombol "Create Account" |
| Admin | Tabel booking (atau pesan kosong); drawer menyala di atasnya saat dibuka |
| Kalender admin | Pesan "Belum ada jadwal…" jika kosong; tidak ada footer |
| Booking | Tombol submit; pada ≤900px digantikan fixed bottom bar (Total + submit) |
| Terapis | Kalender "My Schedule" (tengah) + "Notifikasi Terbaru" (kanan) |
| Notifikasi | Tombol "Delete Notification" tiap kartu / empty state 🔔 |
| Profil | Tombol "Logout" merah di dalam kartu Account Information |
| Chat | Kolom input pesan + tombol SEND |

---

## 4. Component Specification

> Semua nilai di bawah adalah nilai aktual dari kode. Jika sebuah komponen tidak memiliki varian tertentu (mis. disabled), dinyatakan langsung.

### 4.1 Button
| Varian | Halaman | Spesifikasi |
| --- | --- | --- |
| `.btn-login` | Login | width 100%, padding 18px, border none, radius 14px, bg `#111`, teks white, 15px/600, transition .3s; hover `translateY(-2px)` |
| `.btn` register | Register | width 100%, padding 15px, border none, radius 12px, bg `#24442f`, white, 16px; hover `opacity:.9` |
| `.btn-promo` | Landing | padding `15px 45px`, radius 50px, border `2px solid #2d5a27`, bg white, teks hijau, 600; hover bg hijau + teks putih + `translateY(-3px)` |
| `.btn-treatment` | Landing | padding `10px 25px`, border `2px solid #2d5a27`, transparent, radius 50px, hijau, 700, 11px, tracking 1px; hover bg hijau/white |
| CTA modal (`a`) | Landing | block w-full, bg `#2c4a3e`, white, 12px tracking-widest uppercase 500, padding `14px` (`py-3.5`), radius 999, shadow-lg, hover `#1a2e25`, duration 300 |
| `.sign-in` | Landing | gradient `135deg #e8a5b8 → #d96c86`, white, padding `10px 24px`, radius 999, 600, shadow `0 8px 20px rgba(217,108,134,.25)`; hover translateY(-2px) + shadow lebih besar |
| `.btn` admin | Admin | padding `9px 14px`, margin `2px 2px 2px 0`, border 1px transparent, radius 8, teks `--brand-ink`, 12.5px/600, nowrap, transition .2s; hover opacity .88 |
| `.btn-approve` | Admin | bg `--brand`; `.btn-reject` transparent, teks `--bad`, border `--line`, hover bg `--bad-bg`; `.btn-complete` bg `--done`, teks `--surface` (didefinisikan, tidak dipakai di admin) |
| `.back-button` / `.month-button` | Jadwal terapis | padding `10px 16px`, radius 8, 13.5px/600, transition .2s; back bg `--brand` teks `--brand-ink`; month transparent border `--line`, hover bg `--bg` |
| `.btn-accept` | Terapis | width 100%, padding `12px 14px`, border `1.5px solid transparent`, radius 12, bg `#a6d65e`, teks `#37652a`, 13px/700, shadow `0 6px 14px rgba(166,214,94,.35)`; hover translateY(-1) + shadow `0 8px 18px rgba(166,214,94,.5)`; active translateY(0) |
| `.btn-reject` | Terapis | bg white, teks `#b03a2e`, border `#f1c4be`; hover bg `#fbe3df`, border `#b03a2e`; saat `<details open>` bg `#fbe3df` |
| `.btn-reject-confirm` | Terapis | width 100%, padding 11px, border none, radius 10, bg `#b03a2e`, white, 12.5px/700; hover opacity .9 + translateY(-1) |
| `.btn-complete` | Kalender terapis | width 100%, margin-top 8, padding `8px 6px`, border none, radius 6, bg white, teks `#37652a`, 11.5px/700; hover opacity .88 |
| `.btn-submit` | Booking | width 100%, padding 18px, border none, radius 18, gradient `135deg #a6d65e → #8fcb45`, teks `#37652a`, 17px/800, shadow `0 14px 28px rgba(143,203,69,.38)`; hover translateY(-2) + `0 18px 34px rgba(143,203,69,.45)`; loading `opacity:.6; pointer-events:none` |
| `.chat-btn` | Notifikasi | padding `9px 15px`, border `1px solid #24442f`, bg `#24442f`, white, radius 9, 11px/600, gap 8; hover `#355c40` + translateY(-2); svg 15×15 |
| `.delete-btn` | Notifikasi | padding `9px 15px`, border `1px solid #e5e7eb`, bg white, teks `#737a74`, radius 9, 11px/500; hover bg/border `#dc2626`, teks white |
| `.back-btn` | Notifikasi | padding `12px 19px`, bg `#24442f`, white, radius 10, 13px/500; hover `#355c40` + translateY(-2) |
| `.back-btn` | Profil | padding `12px 18px`, bg white, teks `#24442f`, radius 12, 600, shadow `0 6px 18px rgba(0,0,0,.08)`; hover bg hijau/white + translateX(-3) |
| `.edit-btn` / `.logout-btn` | Profil | flex 1, min-width 180, border none, radius 14, padding 15, 15px/600; edit `#24442f`/white (hover .9), logout `#dc2626`/white (hover `#b91c1c`) |
| `.send-button` | Chat | height 46, padding `0 24px`, bg `#24442f`, border none, radius 8, white, 12px/700, transition .2s; hover `#355d40`; disabled `opacity:.5; cursor:not-allowed` |
| `.fab-main` | Landing (mobile) | 48×48, radius 50, bg `#d89ba7`, white, 22px, shadow `0 8px 25px rgba(0,0,0,.2)` |
| `.notif-trigger` | Landing | 38×38, radius 999, transparent, teks `#24442f`, icon 19px; hover/active bg `#edf5ef`, teks `#173527`, shadow `0 8px 20px rgba(36,68,47,.12)`, hover translateY(-1) |
| `.notif-close` | Landing | 34×34, radius 10, border `1px solid rgba(255,255,255,.16)`, bg `rgba(255,255,255,.10)`, white; hover bg .18 + rotate(4deg) |

**Focus state umum:** landing `:focus-visible { outline: 2px solid #24442f; outline-offset: 3px; }`; booking `outline: 2px solid #2b7a5f; outline-offset: 2px`; chat fokus input memakai border + ring, bukan outline.

### 4.2 Input & form
| Elemen | Spesifikasi |
| --- | --- |
| Input login | width 100%, padding 16px, border `1px solid #ddd`, radius 14, font 15, outline none, transition .3s; focus border `#d7a86e`, shadow `0 0 0 5px rgba(215,168,110,.15)` |
| Input register | width 100%, padding 14px, border `1px solid #ddd`, radius 12, margin-bottom 20; focus outline none, border `#24442f` |
| Input booking | width 100%, padding `14px 16px`, border `1.5px solid #e6ece7`, radius 14, bg `#f6f8f6`, font inherit (14.5px), transition .2s; focus bg white, border `#2b7a5f`, shadow `0 0 0 4px rgba(43,122,95,.12)` |
| Textarea booking | `resize:none; height:110px; line-height:1.6`; alamatconditionally required |
| Radio card `.opt` booking | Hidden radio `opacity:0; inset:0; width/height 100%`; `.body` flex gap 12, padding `15px 16px`, border `1.5px solid #e6ece7`, radius 16, bg `#f6f8f6`; hover border `#bcd8c6`, bg white, translateY(-2); checked border `#2b7a5f`, bg `#f0f9f3`, ring 4px `rgba(43,122,95,.1)`, animasi `pick .5s`; focus-visible outline 2px offset 2 |
| `.tick` booking | 22×22, radius 50, border 2px `#cfd8d2`, bg white; checked bg `#2b7a5f`, dot 10px `scale(1)` dengan cubic-bezier bounce |
| `.chip` (time slot) | span padding `12px 6px`, border `1.5px solid #e6ece7`, radius 12, bg `#f6f8f6`, weight 700, tabular-nums; hover border `#bcd8c6`, bg white; checked bg/border `#2b7a5f`, white, shadow `0 8px 18px rgba(43,122,95,.28)`; disabled bg `#f1f3f1`, teks `#b9c0bb`, line-through |
| Select admin (assign) | width 100%, padding `10px 12px`, border `1px solid #e6e1d6`, radius 8, bg `#f4f1ea`; focus border `#24442f`; opsi nonaktif `disabled` |
| Toolbar input/select admin | border `1px solid #e6e1d6`, bg `#fcfaf6`, radius 8, padding `8px 12px`; search width 220px, `margin-left:auto` |
| Alasan penolakan terapis | `<textarea rows="3" minlength="5" maxlength="255" required>`, padding `11px 12px`, border `1px solid #edf0ed`, radius 10, bg white, font 12.5, resize none, min-height 78; focus border `#b03a2e` + shadow `0 0 0 3px rgba(176,58,46,.12)`; placeholder `#b9c0bb` |
| Chat input | height 46, flex 1, border `1px solid #e1e7e0`, radius 8, padding `0 15px`, font 13; focus border `#52765a`, shadow `0 0 0 3px rgba(36,68,47,.06)` |
| Upload foto profil | `<input type="file" accept="image/*" hidden>` dalam `<label class="change-photo">`; validasi: jpg/jpeg/png/webp ≤ 2 MB (**aturan ini berasal dari PRD/controller**, bukan CSS) |

**Tidak ada** `<select>` di halaman booking (semua pilihan memakai radio card). **Tidak ada** checkbox selain "Remember Me" di login.

### 4.3 Card
| Varian | Spesifikasi |
| --- | --- |
| `.card` admin stat | Grid 4 kolom dalam container border `1px solid var(--line)`, radius 12, bg `--surface`; tiap kartu padding `18px 20px`, border-right `1px solid var(--line)`; h3 12px/500 uppercase tracking .04em muted; h2 serif 30px/500; `.card-line` 28×3px bg `--accent` margin-top 12 |
| `.section` booking | bg white, border `1px solid #e6ece7`, radius 22, padding `26px 28px`, shadow `0 10px 30px rgba(40,90,65,.06)`; @≤640 padding `20px 16px`, radius 18 |
| `.stage` booking | grid `170px minmax(0,1fr)`, gap 24, padding `26px 28px`, radius 22, gradient `135deg var(--c1) → var(--c2)`, shadow `0 18px 36px rgba(0,0,0,.14)`, warna putih, overflow hidden |
| `.summary` booking | sticky top 20, radius 26, padding 30, gradient `150deg var(--c1) → var(--c2)`, shadow `0 24px 50px rgba(0,0,0,.18)`, overflow hidden |
| `.incoming-card` terapis | `flex: 0 0 300px`, scroll-snap-align start, flex column, padding 18, border `1px solid #edf0ed`, radius 14, bg `#f6f8f6`; hover bg white, shadow `0 8px 24px rgba(40,90,65,.08)`, translateY(-3); @≤800 `flex-basis:85%` |
| `.review-card` | flex `0 0 85%`, min 260, max 350; bg white, padding `clamp(20px,5vw,30px)`, radius 20, shadow `0 10px 25px rgba(0,0,0,.03)`, border `1px solid #f0f0f0`; hover translateY(-8) + shadow `0 15px 35px rgba(0,0,0,.08)` + border hijau; desktop `flex:0 0 320px` |
| `.treatment-card` | white, radius 20, shadow `0 10px 30px rgba(0,0,0,.05)`, border `1px solid #f0f0f0`, flex column, hover translateY(-10); gambar 250px hover scale 1.1; info padding 25 center |
| `.product-card` | flex `0 0 280px`, scroll-snap-align start; box bg `#fdfdfd`, border `1px solid #eee`, radius 15; gambar 320px bg `#f4f4f4`; info padding 20 center; @≤480 card 220, gambar 250 |
| `.calendar-card` (admin) | bg `--surface`, border `1px solid var(--line)`, radius 12, padding 24; @≤768 padding 12 + overflow-x auto |
| `.stat-card` / `.profile-header` / `.info-section` profil | white, radius 20/25/25, padding 25/40/30, shadow `0 8px 20px rgba(0,0,0,.08)` / `0 10px 30px rgba(0,0,0,.08)` |
| `.notification` | flex, margin-bottom 16, bg white, border `1px solid #edf0ed`, radius 16, shadow `0 4px 15px rgba(0,0,0,.035)`; hover translateY(-3) + shadow `0 10px 25px rgba(0,0,0,.07)`; aksen kiri 5px `#24442f` |
| `.chat-container` | white, radius 15, border `1px solid #e8ede8`, shadow `0 8px 30px rgba(36,68,47,.07)`, height 650, flex column |
| Kartu login | container max 1200, min-height 700, bg white, radius 35, shadow `0 25px 60px rgba(0,0,0,.08)`; 2 kolom `flex:1` |
| Kartu register | max 500, bg white, padding 40, radius 25, shadow `0 10px 30px rgba(0,0,0,.08)` |

### 4.4 Table
- Hanya ada di **admin dashboard** (`admin.blade.php` + `partials-booking-row.blade.php`).
- Wrapper `.table-scroll`: border `1px solid var(--line)`, radius 12, bg `--surface`, `overflow-x: auto`, `-webkit-overflow-scrolling: touch`.
- `table`: width 100%, `min-width: 780px`, `border-collapse: collapse`.
- `thead th`: text-align left, 11.5px/600, tracking .07em, uppercase, muted, padding `14px 18px`, border-bottom 1px, nowrap.
- `tbody td`: padding `15px 18px`, border-bottom 1px, vertical-align middle; baris terakhir tanpa border.
- `tbody tr[data-status]`: `cursor:pointer`; hover bg `--bg`. `.num`/`th.num`: text-align right, tabular-nums.
- Kolom: **Customer, Treatment, Jadwal, Location, Status, Terapis, Total Price** (7).
- Empty state: `<tr id="emptyBookingRow"><td colspan="7" style="text-align:center;padding:30px;">Belum ada booking.</td></tr>`; filter kosong: `.empty` padding 40 center muted "Tidak ada pesanan yang cocok."
- **Pagination tidak identifiable** — tabel menampilkan semua data tanpa paginator (meski `app.css` memiliki `@source` untuk view pagination Laravel).

### 4.5 Modal & dialog
| Tipe | Halaman | Spesifikasi |
| --- | --- | --- |
| Modal treatment (6 buah) | Landing | Overlay: `hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 overflow-y-auto`. Panel: `bg-white rounded-3xl max-w-2xl w-full max-h-[92vh] overflow-y-auto shadow-2xl relative flex flex-col`. Close: `w-8 h-8 rounded-full bg-white/80 backdrop-blur shadow`, teks gray-600 hover `#1a2e25`, ikon 20×20. Foto `h-48 sm:h-56`, gradient `from-black/60 via-black/20 to-transparent`, badge gold 10px uppercase, judul serif 24/30px. Konten `p-5 sm:p-8 space-y-6`; info box `bg #f7f9f8 p-3 rounded-2xl border gray-100`; CTA pill hijau penuh. Buka/tutup via `openModal()/closeModal()`; klik backdrop & scroll lock `document.body.style.overflow`. |
| Drawer detail booking | Admin | Overlay `position:fixed; inset:0; rgba(0,0,0,.35); opacity 0 → 1; transition .2s; z-index:50`. Drawer `position:fixed; top/right/bottom:0; width:min(480px,100%); bg --surface; border-left 1px; transform:translateX(100%) → none; transition .25s; overflow-y:auto; padding:28px; z-index:60`. Konten diambil dari `<template class="detail">` pada baris tabel. Tutup via tombol `#btnClose`, klik overlay, atau `Escape`. |
| Details disclosure | Terapis | `<details class="reject-box">` (alasan tolak) dan `<details class="booking-details">` (kalender). `summary { list-style:none }`, marker webkit disembunyikan. `.reject-form` animasi `rejectIn .2s ease`. |
| Panel notifikasi | Landing | Bukan modal: `role="dialog" aria-modal="false"`, panel geser kanan (detail §4.11). Tidak ada `<dialog>` native di proyek. |

### 4.6 Dropdown
- **Select native** di drawer admin (`assign-form select`) dan toolbar filter lokasi (`#filterPlace`): border `1px solid --line`, radius 8, padding `8–12px`, bg `--surface`/`--bg`.
- Opsi terapis nonaktif memakai atribut `disabled` dan suffix teks `(Nonaktif)`.
- **Tidak ada** dropdown kustom/combobox di halaman lain. Menu navigasi memakai tautan biasa.

### 4.7 Badge & status
| Varian | Spesifikasi |
| --- | --- |
| Admin status pill | padding `3px 10px`, radius 999, 12px/600, nowrap; `.status-pending` bg `#f6ead0` teks `#9a6a12`; approved `#dfe9dc`/`#24442f`; rejected `#f3dcd7`/`#9b3a2e`; completed `#e1e8ee`/`#36526b` |
| Terapis assignment status | padding `4px 11px`, radius 999, 11.5px/600; pending `#fdf0cf`/`#a16207`; rejected `#fbe3df`/`#b03a2e` |
| Kalender terapis event status | padding `3px 8px`, radius 999, 10px/600, bg `rgba(255,255,255,.3)`, warna inherits; variasi `completed/view` memakai teks "Selesai", "Disetujui Admin", "Menunggu Persetujuan Admin", "Ditolak Admin" |
| Notifikasi & landing status pill | padding `7px 14px` (notifikasi) / `5px 9px` (panel landing), radius 30/999, 10px/600 uppercase tracking .4px; pending `#fef3c7`/`#a16207`; approved `#dcfce7`/`#15803d`; rejected `#fee2e2`/`#b91c1c`; completed `#dbeafe`/`#1d4ed8` |
| Badge sidebar admin | `<span class="badge" id="pendingBookingBadge">`, angka pending; style tidak didefinisikan di `<style>` admin (turunan dari aturan generik), disembunyikan saat 0; update realtime via Echo |
| Count notifikasi landing | min 26px tinggi, padding `0 8px`, radius 999, bg `#d4af37`, teks `#1a2e25`, 12px/800, shadow `0 6px 14px rgba(212,175,55,.25)` |
| Status dokter (jadwal admin) | `.therapist-status.active` bg `--ok-bg` teks `--ok`; `.inactive` bg `--bad-bg` teks `--bad` (CSS ada, markup tidak identifiable) |
| Badge hero landing | `.badge`: bg `rgba(255,255,255,.8)`, blur 5, padding `10px 20px`, radius 50, 12px/700, tracking 1, dot 10px hijau |
| Badge modal landing | `bg-claireGold text-white text-[10px] tracking-widest uppercase px-2.5 py-1 rounded-full font-medium` |

### 4.8 Navigation menu
- **Landing nav** (`nav#navbar`): link 13px/500, opacity .6, tracking 1.5, margin `0 15px`; hover opacity 1 + hijau; ≤1070px menjadi menu vertikal绝对 di bawah header (putih, padding 20, shadow `0 10px 15px rgba(0,0,0,.1)`), di-toggle hamburger (`☰` ↔ `✕`), smooth scroll ke anchor dengan offset `header.offsetHeight + 14`, `history.pushState`.
- **Admin sidebar**: daftar tautan + `<span class="sidebar-link" aria-disabled="true">` untuk menu belum tersedia (Treatments, Customers, Messages, Reviews); `.active` menandai halaman saat ini; Bookings menuju anchor `#bookings`.
- **Terapis sidebar**: lihat §5.11 (menu Dashboard, Chat, Jadwal, Profil, Logout; scroll-spy; shortcut `/` untuk pencarian — dari PRD/JS aktual).
- **Jadwal terapis**: tombol "Kembali ke Dashboard" + navigasi bulan berupa `<a>` dengan query `?month=` (full reload).
- **Chat**: `.back-link` menjalankan `javascript:history.back()`.

### 4.9 Pagination
- **Tidak identifiable** sebagai komponen tabel/admin/chat.
- Satu-satunya mekanisme mirip pagination: **dot indikator review** di landing (`.review-dots`): 2 dot 8px `#ddd`, `.active` hijau + `scale(1.3)`; diperbarui saat scroll grid (`Math.round(scrollLeft / (clientWidth / 1.5))`).
- Navigasi bulan kalender (admin & terapis) berupa tautan Sebelumnya/Berikutnya, bukan pagination numerik.

### 4.10 Komponen lainnya
| Komponen | Spesifikasi ringkas |
| --- | --- |
| Avatar | Terapis: 46×46, radius 50, grid center, white 17px/700, warna dari palette `['#ee8b7c','#8c8cf0','#7cc255','#5fb0d4']` berbasis `booking_id % 4`, `<img>` absolute inset 0 object-fit cover dengan `onerror="this.remove()"`. Chat: 43×43, bg `#e5eee5`, hijau, 17px/800. Profil: 140×140, radius 50, border `5px solid #24442f`, fallback ui-avatars.com background `24442f`. |
| Alert | Booking: padding `14px 18px`, radius 14, bg `#fbe3df`, teks `#b03a2e`, border-left 4px, 13.5px. Admin: padding `12px 16px`, radius 8, 13px, border-left 3px; success `--ok`/`--ok-bg`, error `--bad`/`--bad-bg`. Flash landing: Tailwind `fixed top-4 right-4 z-50 max-w-sm rounded-lg px-4 py-3 shadow-lg` hijau `#16a34a`/merah `#dc2626`. |
| Empty state | Notifikasi: padding `65px 25px`, icon 65×65 bg `#edf3ee`, h3 17px, p 12px/1.8. Panel notifikasi landing: dashed border, radius 18, gradient white→`#f3f8f3`, icon 58×58 bg `#e8f3ea`. Admin: `.empty` padding 40 center muted. Kalender: `.empty-message` padding 36 center muted; `.calendar-empty-note` padding 16 radius 12 bg soft. |
| Chips filter | Admin `.chip`: border `1px solid --line`, bg transparent, radius 999, padding `6px 14px`, muted/500; `.active` bg `--ink`, teks `--bg`. Urutan: Semua, Pending, Approved, Rejected, Completed. |
| Step indicator | Booking: 34×34, radius 11, bg `#e8f4dc`, teks `#37652a`, 15px/800. Register: progress bar 8px tinggi, 33% lebar, bg `#eee`, fill `#24442f`, transition .3s. |
| Carousel / scroll-snap | Review & produk landing: `overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:none`; kartu `scroll-snap-align:center/start`. Tugas masuk terapis: `display:flex; overflow-x:auto; scroll-snap-type:x mandatory; gap:14px; padding:4px 2px 14px`. |
| FAB | Landing mobile: fixed right 20 bottom 60, z 9999; 4 item 48×48; transform saat active (`translateY(-80px)`, `translate(-60px,-60px)`, `translateX(-80px)`, `translate(-60px,60px)`); hidden `@media (min-width:992px)`. |
| Countdown | Promo landing: 4 unit (`Days/Hours/Mins/Secs`), angka `clamp(24px,5vw,50px)` / `clamp(24px,6vw,48px)` 800, separator `:`, label 10–14px uppercase; JS hitung mundur menit/detik tiap 1000ms dari nilai awal `3, 9, 11, 02`. |
| Progress | Booking `.progress-bar`: tinggi 8, radius 99, bg `rgba(255,255,255,.25)`, fill `#a6d65e`, transition width .4s; label "n dari 4 data wajib terisi" (atau 5 jika alamat wajib). |
| Detail row (drawer admin) | flex space-between, gap 20, padding 9px 0, border-bottom dashed `--line`; label muted flex-shrink 0; value text-align right 500 overflow-wrap anywhere; `.total` serif 20px, border-top 1px `--ink`, value `--brand`. |
| Riwayat penugasan | `.detail-row` inline `style="align-items:flex-start; gap:12px; padding:10px 0; border-bottom:1px solid var(--border,#eee)"`; blok alasan memakai class Tailwind `mt-2 p-2 rounded-lg bg-red-50 border border-red-200` (HEX red-* tidak identifiable tanpa kompilasi Tailwind). |
| Chat bubble | max-width 70% (85% @≤600), padding `12px 15px`, radius 12, 13px/1.6; sent kanan `#24442f`/white sudut kanan-bawah 3px; received kiri `#edf1ec`/`#26382b` sudut kiri-bawah 3px; timestamp 10px opacity .7 text-align right. |
| Calendar day (terapis) | min-height 150px, padding 8, radius 12, bg soft; today bg white + inset ring 2px brand; other-month transparent + dashed border; `.day-number` 28×28 radius 50 12.5px/600; event padding `9px 10px` radius 8 warna per status. |
| Tooltip | **Tidak identifiable** — hanya atribut `title="Tutup"` pada tombol close modal. |

---

## 5. Page-by-Page Specification

### 5.1 Halaman: Landing / Customer Dashboard (`welcome.blade.php`)
**Route:** `/` (guest & auth) dan `/dashboard` (customer, memakai view yang sama).

**Tujuan:** Menampilkan brand, katalog treatment & produk, promo, testimoni, serta—untuk user login—panel notifikasi booking dan akses cepat ke profil/chat.

**Struktur layout (urutan atas → bawah):**
1. Flash message (success/error/errors) — Tailwind `fixed top-4 right-4 z-50 max-w-sm rounded-lg px-4 py-3 shadow-lg`.
2. `<header>` sticky: brand `CLAIRE` → `nav#navbar` (HOME PAGE, NEW LAUNCH, TREATMENTS, OUR BLOGS, Sign In) → ikon (bell, search, user, cart) → `#hamburger` → panel `#notifPanel`.
3. `<main>`:
   - `.awal` hero (tinggi `85vh`, latar `#f9f9f9`, foto `object-fit:cover`): `.badge` ×3 (desktop-only ×2), `h2` "YOUR FACIAL SKIN CARE", `p.motivasi`, `.counter-stats` (500+, 15.000+).
   - `.fab-container` (hanya `@auth`, mobile <992px).
   - `.reviews-section`: judul "What Our Customers Say", `.reviews-grid` 6 `.review-card`, `.review-dots` 2 dot.
   - `.promo`: `.image-box.left` + `.content` (subtitle, h2, desc, countdown 4 unit, `.btn-promo`) + `.image-box.right`.
   - `.treatment-section#treatment-section`: judul + 6 `.treatment-card` + tombol `MORE INFO`.
   - 6 modal treatment (`#modal-deep-cleansing`, `#modal-glow-brightening`, `#modal-anti-aging`, `#modal-acne-clear`, `#modal-hydro-boost`, `#modal-laser-rejuvenation`).
   - `.product-section`: judul + `.product-grid` 8 `.product-card` (3 duplikat "Daily UV Shield SPF 50").
4. `<footer class="footer">` 4 kolom + `.footer-bottom`.
5. `<script src="{{ asset('script.js') }}">`.

**Posisi & ukuran kunci:** header padding `15px 5%`; container `max-width:1400px`; hero content `padding-left:10%; width:60%` (≤1200px → 100%, center, gradient putih bawah); promo `width:90%; max-width:1200px; margin:50px auto`; treatment container `90%/1200px`; review container `95%/1400px`; produk card `flex:0 0 280px`; treatment card image `250px`.

**Warna & styling:** lihat §2.1.2, §2.3–2.7. CTA hijau `#2d5a27`/`#2c4a3e`, emas `#d4af37`, pink sign-in/FAB, panel notifikasi `#fbfcfa` dengan header gradient hijau.

**Interaksi:**
- Hamburger toggle `navbar.active`, ikon `☰` ↔ `✕`, smooth scroll dengan offset `header.offsetHeight + 14`, `history.pushState`.
- IntersectionObserver (`threshold: 0.1`) menambah/menghapus `.active` pada `.reveal` (opacity 0 → 1, translateY 30→0, scale .95→1).
- Dot review mengikuti posisi scroll horizontal.
- Countdown menit/detik tiap 1000ms.
- `openModal()/closeModal()`, klik backdrop, scroll lock.
- Panel notifikasi: klik bell → `.active`, klik luar → tutup, `Escape` → tutup + focus kembali ke tombol; `aria-expanded`/`aria-hidden` diperbarui.
- FAB: `toggleFab()` → `.active`, item menyebar dengan transform.

**Responsive:** `@media ≤1200px` hero content center + badge hidden; `≤1070px` nav jadi dropdown vertikal, ikon header hidden, hamburger muncul; `≤1024px` treatment 2 kolom; `≤768px` footer column/center; `≤600px` promo column + image hidden, treatment 1 kolom, counter vertikal; `≤520px` panel notifikasi full-width; `≤480px` brand 20px, hero h2 26px, product card 220px; `≤350px` footer kompak; `≤300px` hero 70vh; `≥992px` FAB hidden; `prefers-reduced-motion` mematikan smooth scroll & transisi panel.

---

### 5.2 Halaman: Login (`login.blade.php`)
**Route:** `GET/POST /login` (guest).

**Tujuan:** Autentikasi user; mengalihkan ke dashboard sesuai role.

**Struktur & urutan:** `<body>` flex center (padding 30px) → `.container` (max 1200, min-height 700, radius 35, shadow `0 25px 60px rgba(0,0,0,.08)`) → `.left` (foto + overlay: brand 18px tracking 8, h1 58px, p 17px) → `.right` (padding 60) → `.login-box` (max 420): "Welcome Back" 34px/700, subtitle 14px `#777`, form email & password, `.option` (Remember Me + Forgot Password), `.btn-login`, `.divider` "OR", `.social` (Google, Apple), `.register` link.

**Warna:** body `#f8f5f2`; overlay `rgba(0,0,0,.35)` + Unsplash; fokus input `#d7a86e` ring `rgba(215,168,110,.15)`; tombol `#111`; tautan `#c18a4d`.

**Interaksi:** fokus input berubah border + ring; submit POST `/login` dengan `@csrf`; Remember Me / Forgot Password / Google / Apple **hanya UI, belum terhubung backend** (sesuai PRD).

**Responsive:** `≤900px` container `flex-direction:column`, `.left` min-height 300px, h1 42px. Tidak ada breakpoint lain.

---

### 5.3 Halaman: Register (`register.blade.php`)
**Route:** `GET/POST /register` (guest).

**Tujuan:** Registrasi customer melalui wizard 3 langkah.

**Struktur & urutan:** `<body>` (padding 20, gradient `#fdf7f3 → #f7ebe5`) → `.card` (max 500, padding 40, radius 25) → logo `CLAIRE` 32px/700 `#24442f` → `.progress` (8px, fill 33%) → `.error` (jika ada) → form 3 `.step`: (1) name, (2) email, (3) password min 6 → tombol Continue/Create Account.

**Interaksi:** `nextStep()` memvalidasi name/email (native `alert()`), menghapus `.active` dari step saat ini, menambah ke step berikutnya, dan mengatur `progressBar.style.width = ((currentStep+1)*33.33)+"%"`. Submit terakhir POST `/register`.

**Responsive:** tidak ada media query — kartu tetap `max-width:500px` dan body flex-center.

---

### 5.4 Halaman: Admin Dashboard (`admin.blade.php`)
**Route:** `GET /admin` (auth, role admin).

**Tujuan:** Memantau seluruh booking, filter/cari, menugaskan terapis, menyetujui/menolak penugasan & pesanan, melihat detail booking via drawer.

**Struktur & urutan (dalam grid `232px 1fr`):**
1. `<aside class="sidebar" id="sidebar">`: `.logo` "CLAIRE" + `ADMIN` → `ul` 8 menu → form Logout → `.admin-info`.
2. `<main class="main">` (padding `32px 40px 48px`):
   - `.navbar`: h1 serif 34px "Admin Dashboard", p 14px, `p.today#todayText` 13px/600 + dot, tautan "Profil Saya", `.admin-label` "Administrator".
   - Flash `.alert.success` / `.alert.error`.
   - `.cards`: 4 kartu statistik (`#totalBookingsCount`, `#totalCustomersCount`, `#pendingBookingsCount`, `#completedBookingsCount`), masing-masing h3 12px uppercase + h2 serif 30px + garis 28×3px `#b8794e`.
   - `.toolbar`: `.chips#chips` (Semua/Pending/Approved/Rejected/Completed) + `#filterPlace` + `#searchInput`.
   - `.table-scroll` → `table` 7 kolom → `tbody#bookingRows` (data-row-url template `__ID__`) → baris dari `partials-booking-row`.
   - `#emptyMessage` (filter tidak cocok).
3. `<div class="overlay" id="overlay">` + `<aside class="drawer" id="drawer">` (`#drawerBody`, `#btnClose`).
4. `<script>` filter, drawer, tanggal.

**Warna & styling:** family B (§2.1.3), termasuk dark mode otomatis. Tidak ada footer, tidak ada ikon sidebar, tidak ada pagination.

**Interaksi:**
- Filter: `applyFilter()` membaca `data-status`, `data-place`, `data-search`; diekspos sebagai `window.applyBookingFilter()` untuk dipanggil ulang oleh Echo.
- Klik chip mengubah `.active`; search/filter place memicu `applyFilter()`.
- Klik baris (kecuali pada `button, a, form, select, input, textarea, label`) membuka drawer dengan mengambil HTML dari `<template class="detail">`.
- Tutup drawer: `#btnClose`, klik overlay, `Escape`.
- `updateToday()` format `id-ID`, dijalankan tiap 60.000 ms.
- Realtime (`echo.js`): `.booking.created` dan `.assignment.responded` mengambil partial baris baru, `replaceWith`/`prepend`, memperbarui 3 angka statistik dan badge sidebar, lalu `applyBookingFilter()`.

**Responsive:** `≤1000px` main padding 24, cards 2 kolom; `≤900px` grid 1 kolom, sidebar jadi strip horizontal scroll; `≤600px` main `18px 16px 40px`, h1 26px, `.admin-label` hidden, search full width, drawer padding `22px 18px`; `≤380px` cards 1 kolom. Tabel tetap `min-width:780px` dengan scroll horizontal.

---

### 5.5 Halaman: Kalender Jadwal Terapis (Admin) (`therapist-schedules.blade.php`)
**Route:** `GET /admin/therapist-schedules` (auth, role admin).

**Tujuan:** Monitoring agregat jadwal seluruh terapis per bulan.

**Struktur & urutan:** `<body>` padding `32px 40px 48px` → `.container` (max 1400) → `.header` (h1 serif 34px, p, `.back-button`) → `.calendar-card` (radius 12, padding 24):
1. `.calendar-header`: h2 serif 26px `text-transform:capitalize` (nama bulan dari `locale('id')`), `.month-navigation` (Sebelumnya/Berikutnya).
2. `.calendar-grid` 7 kolom: 7 `.weekday` (Senin–Minggu), sel `.calendar-day` min-height 145px dengan `.day-number` 27×27 (hari ini bg brand).
3. Tiap event: `.booking-event` bg `--ok-bg`, border-left 3px brand, radius 6, 11.5px; `strong` jam + treatment; `span` Pelanggan & Terapis; badge `.event-status` "Diterima"/"Selesai".
4. `.empty-message` jika tidak ada jadwal.
5. `.therapist-list` CSS-only (markup tidak identifiable).

**Interaksi:** navigasi bulan berupa `<a>` dengan query `?month=` → **full page reload**. Tidak ada `<script>` sama sekali. `prefers-color-scheme: dark` didukung.

**Responsive:** `≤768px` body padding `18px 14px 40px`, h1 26px, calendar-card padding 12 + overflow-x auto, `.calendar-grid{min-width:700px}`, `.calendar-day{min-height:120px}`, h2 20px.

---

### 5.6 Halaman: Booking (`booking.blade.php`)
**Route:** `GET /booking` (auth, role customer) → POST `/booking/store`.

**Tujuan:** Form pemesanan 6 seksi dengan ringkasan harga real-time.

**Struktur & urutan (grid `minmax(0,1fr) 380px`, gap 28, container max 1160):**
1. SVG `<symbol>` sprite (6 ikon treatment).
2. `.topbar` (logo "C" + CLAIRE) dan `.page-head` (h1 "Book Your Treatment" 38px/800 + subtitle 15.5px).
3. `<form class="booking-card" id="bookingForm">`:
   - `.alert` (jika error validasi).
   - **Seksi 1 Treatment Selection**: `.stage` animasi (grid 170px/1fr, gradient dinamis, lingkaran＋gelembung, glyph SVG 62px) + `.opt-grid.two` 6 radio treatment.
   - **Seksi 2 Personal Information**: gender (radio card) + telepon.
   - **Seksi 3 Schedule**: input date + `.time-grid` 14 chip (07:00–20:00) + helper.
   - **Seksi 4 Treatment Location**: radio Klinik/Home Service + textarea alamat (tersembunyi default).
   - **Seksi 5 Payment Method**: 4 radio (Bank Transfer/E-Wallet/QRIS/Cash).
   - **Seksi 6 Additional Notes**: textarea opsional.
   - `.btn-submit.desktop` "Confirm Booking" + arrow SVG.
4. `<aside class="summary">` sticky: thumb + judul, progress bar, 7 baris ringkasan, `.total` (harga + biaya layanan Rp10.000).
5. `.mobile-bar` (fixed bottom, ≤900px): total + tombol submit.
6. `<script>`: theme engine, money animation, validasi, submit guard.

**Warna & styling:** family C booking (§2.1.4). Tema per treatment mengubah `--c1`/`--c2` pada `:root` dengan transisi 0.7s.

**Interaksi:**
- Pilih treatment → `applyTreatment()` mengubah warna stage & summary, ikon (`<use href="#i-…">`), teks, harga (animasi `setMoney` 550ms), dan memicu `burst()` 14 spark.
- `updateSummary()` dipanggil pada event `input`/`change`: tanggal diformat `id-ID` panjang, jam + " WIB", lokasi "At Home"/"At Clinic", payment, progress "n dari 4/5 data wajib terisi".
- Alamat muncul/hilang + `required` mengikuti pilihan Home Service.
- Tanggal minimum = hari ini (`getLocalDate()`); jam yang sudah lewat di hari ini di-`disabled` dan di-uncheck; helper menampilkan alasan.
- Submit: validasi tanggal/jam (native `alert()`), lalu `.is-loading` pada semua tombol submit.
- `prefers-reduced-motion`: animasi dimatikan, angka langsung final.

**Responsive:** `≤960px` grid 1 kolom + summary dipindah ke atas (`order:-1`); `≤900px` summary & tombol desktop hidden, mobile bar fixed, body padding-bottom 110px; `≤640px` section padding `20px 16px` radius 18, stage 1 kolom center, opsi 2 kolom → 1 kolom (kecuali payment tetap 2), title 26px.

---

### 5.7 Halaman: Notifikasi (`notifications.blade.php`)
**Route:** `GET /notifications` (customer) / `/admin/notifications` (admin).

**Tujuan:** Daftar semua booking + status, akses chat, hapus notifikasi (customer).

**Struktur & urutan:** `.container` max 1000 → `.header` (h1 "Notifications" 27px/700 + p 13px, `.back-btn`) → `@forelse($bookings)`:
1. `.notification` (radius 16, border `#edf0ed`) dengan `.accent` 5px hijau.
2. `.content` padding `23px 25px`: `.top-row` (treatment 16px/600 + datetime 12px, status pill) → `.actions` (border-top `#f0f2f0`): `.chat-btn` (hanya `approved` + ada terapis) dan `.delete-btn` (hanya customer, `confirm('Apakah kamu yakin ingin menghapus notifikasi ini?')`).
3. `.empty` dengan icon 🔔 65px.

**Warna:** family D (§2.1.5), status pill konsisten dengan panel notifikasi landing.

**Interaksi:** hover kartu `translateY(-3px)` + shadow lebih dalam; hover delete → merah `#dc2626`; hover chat → `#355c40` + `translateY(-2px)`; submit form hide POST `/notifications/{id}/hide`.

**Responsive:** `≤768px` header column, back-btn full width, content padding `19px 16px`, top-row column, treatment 15px, status 9px; `≤400px` body padding `15px 10px`, header 20px 16px, h1 21px, content `17px 13px`, datetime 11px.

---

### 5.8 Halaman: Profil Customer (`profile.blade.php`)
**Route:** `GET /profile` (auth, role customer).

**Tujuan:** Menampilkan identitas & statistik booking milik customer, mengganti foto, logout.

**Struktur & urutan:** `.container` max 1000 → `.back-btn` (SVG chevron-left 20px + "Back") → `.profile-header` → `.stats` → `.info-section` → `<script>`.
- `.profile-header`: bg white, radius 25, padding 40, center, shadow `0 10px 30px rgba(0,0,0,.08)`, margin-bottom 25. `.profile-image` 140×140, radius 50, `object-fit:cover`, border `5px solid #24442f`; fallback `ui-avatars.com` dengan background `24442f`, warna `fff`, size 200. Label "Change Photo" 14px/600 hijau, hover underline. `.name` 28px/700 hijau, margin-top 20; `.email` `#777`, margin-top 8 (ukuran tidak dideklarasikan → mengikuti default browser, **estimasi 16px**).
- `.stats`: grid `repeat(auto-fit,minmax(220px,1fr))`, gap 20, margin-bottom 25; tiap `.stat-card` bg white radius 20 padding 25 shadow `0 8px 20px rgba(0,0,0,.08)`; `.stat-title` 14px `#888`; `.stat-value` 32px/700 hijau, margin-top 10. Isi: Total Bookings, Completed Treatments, Pending Bookings.
- `.info-section`: bg white radius 25 padding 30 shadow `0 10px 30px rgba(0,0,0,.08)`; h3 "Account Information" warna hijau, margin-bottom 20 (ukuran tidak dideklarasikan → **estimasi 16px**); 3 `.info-box` (bg `#f8f9fb`, radius 15, padding 18, margin-bottom 15) berisi pasangan `.info-label` 13px `#888` / `.info-value` 600 `#333` margin-top 5: Account Status = "Active Member", Email Address, Member Since (`d M Y`).
- `.actions`: flex gap 15 wrap margin-top 25; tombol `.btn` flex 1 min-width 180, radius 14, padding 15, 15px/600; `.edit-btn` hijau (dikomentari di markup), `.logout-btn` `#dc2626` hover `#b91c1c`.

**Warna:** family D (§2.1.5). Body `#f5f7f9`, padding 30px.

**Interaksi:** `previewAndSubmit(input)` — FileReader merender preview ke `#previewImage` lalu `input.form.submit()`; konfirmasi `confirm("Yakin ingin logout?")` pada `#logoutForm`.

**Responsive:** `≤768px` body padding 15, profile-header padding 25, name 24px, `.actions` column + `.btn` width 100%, back-btn `width:fit-content; padding:10px 15px; margin-bottom:15px`.

**Catatan:** blok CSS `.back-btn` ditulis dua kali identik di file ini (baris 199–234 dan 236–271).

### 5.9 Halaman: Profil Admin (`profiladmin.blade.php`)
**Route:** `GET /admin/profile` (auth, role admin).

**Tujuan & struktur:** Sama persis dengan §5.8 (urutan komponen, ukuran, warna, shadow, dan responsive identik). Perbedaan aktual:
- `lang="id"`, `<title>My Profile - CLAIRE</title>`.
- Tombol back memakai `$dashboardUrl` (dinamis, mengarah ke dashboard admin).
- `.profile-header` menambahkan `.role-badge`: `display:inline-block; margin-top:12px; padding:7px 16px; border-radius:30px; background:#eaf1eb; color:#24442f; font-size:13px; font-weight:600` berisi `$roleLabel`.
- `.info-box` berisi Status = "Active", **Full Name**, Email Address, **Account Role** (`$roleLabel`), Member Since (fallback `-`).
- Form unggah memakai `route($photoRoute)`; validasi klien foto maksimal 2 MB dengan `alert('Ukuran foto maksimal 2 MB.')`; error ditampilkan via `$errors->first('photo')`.
- Tidak ada tombol "Edit Profile" (hanya Logout).

### 5.10 Halaman: Profil Terapis (`profilworker.blade.php`)
**Route:** `GET /therapist/profile` (auth, role therapist).

**Tujuan & struktur:** **Identik baris demi baris dengan `profiladmin.blade.php`** (diff kosong). Perbedaan hanya pada nilai yang dilewatkan controller `CustomerController::therapistProfile()`: `$dashboardUrl` mengarah ke `/therapist`, `$photoRoute` = `therapist.profile.photo`, `$roleLabel` = "Therapist". Spesifikasi visual mengikuti §5.9.

---

### 5.11 Halaman: Dashboard Terapis (`therapist.blade.php`)
**Route:** `GET /therapist` (auth, role therapist).

**Tujuan:** Mengelola penugasan masuk (terima/tolak), melihat pekerjaan terdekat, chat customer, kalender "My Schedule", status ketersediaan, dan statistik.

**Struktur layout — `.shell` grid `92px | minmax(0,1fr) | 350px`:**
- `.shell`: max-width 1560px, margin auto, min-height `calc(100vh - 48px)`, bg white, radius 22, shadow `0 20px 60px rgba(40,90,65,.1)`, overflow hidden/clip; body padding 24px + gradient hijau.

**Kolom 1 — sidebar (sticky, `top:24px`, height `calc(100vh - 48px)`, padding `36px 0 30px`, gap 34):**
1. `.logo` "C" 42×42, radius 12, bg `#2b7a5f`, white, 20px/700.
2. `ul.side-nav` 4 tautan 46×46 (gap 14): Dashboard (aktif, `data-spy="top"`), Chat (`data-spy="#chats"`, badge), Jadwal (`data-spy="#bookings"`), Profil Saya. Tooltip CSS dari `data-label` (bg ink, white, 12px/600, padding `6px 11px`, radius 8, opacity 0 → 1 saat hover).
3. `<form>` logout dengan `.logout` (margin-top auto), hover merah.

**Kolom 2 — `.main` (padding `38px 30px 40px 18px`):**
4. `.header`: h1 30px/600 tracking -0.01em + p 15px + `.clock` pill; kanan `.search-box` (height 54, basis 420, radius 14, hotkey `/`).
5. `.alert.success/.error` (dengan tombol close yang disuntik JS; auto-fade 6 detik).
6. `.quick` 3 chip: "n jadwal hari ini", "n menunggu respons" (`.warn`), "n percakapan".
7. `.search-note#searchNote` (hidden default).
8. `.top-row` grid `1.55fr : 1fr` gap 24:
   - Kiri: `.box.incoming-section` padding `26px 28px`, judul 20px + `.count-pill` + `.slider-btn` 34×34; `.incoming-track` kartu `flex:0 0 300px` (partial) atau `.empty-incoming`.
   - Kanan: `.stack` height 382px berisi ≤5 `.feature.stack-card` height 340px, gradient `145deg #55a08a → #4a8f7b → #3f7f6c`, shadow `0 14px 30px rgba(74,143,123,.28)`; badge "Terdekat"/"Berikutnya"; tombol `.btn-lime` dan `.btn-round` 52×52; `.stack-nav` (prev, "1 / n", next). Kosong → `.feature-static` min-height 300px.
9. `.box.chat-section#chats`: judul 17px + count pill, `.chat-list` max-height 290px, item avatar 38px, `.chat-go` 30px hijau, empty state.
10. `.box.calendar-card#bookings` (`data-month`, `data-schedule-url`): `.calendar-top` h2 20px + `.month-navigation` (36×36) + `.today-btn`; `#calendarWrap` memuat partial kalender: `.calendar-grid` 7 kolom gap 8, cell min-height 150px, event `.ev-pending/#ee8b7c`, `.ev-approved/#9bd672`, `.ev-completed/#8c8cf0`, `.ev-rejected/#d9604f`; `<details class="booking-details">` + `.btn-complete`; `.calendar-legend`.

**Kolom 3 — `.right` (padding `38px 30px 40px 12px`, gap 28):**
11. `.right-top`: `.bell` (titik `.has-new` 8px `#ee6a56`) + `.profile-link` (avatar 36px + nama terpotong ellipsis).
12. **Ketersediaan**: `.panel` padding 20 radius 14 → pill "Aktif/Nonaktif" + `.availability-button`.
13. **Statistik Penugasan**: 4 `.stat-row` (Total, Menunggu Respons, Diterima, Selesai) dengan angka 22px/700 dan `.bar` 8px (warna brand/coral/leaf/violet).
14. **Jadwal Hari Ini**: `.today-item` (avatar 38px, meta jam/lokasi, status pill) + `a.btn-wide` lime.
15. **Notifikasi Terbaru**: `.notif` bg soft radius 12, icon leaf.

**Warna & styling:** family C terapis (§2.1.4). Tidak ada dark mode. Tooltip sidebar memakai `content: attr(data-label)`.

**Interaksi (JS inline + Echo):**
- Live search `/` → filter `.incoming-card, .booking-event, .chat-item` berdasarkan `textContent`; `Escape` membersihkan.
- Jam live (`toLocaleDateString`/`toLocaleTimeString` id-ID) tiap 30 detik.
- Alert auto-dismiss; double-submit guard `.is-loading`.
- Scroll-spy `data-spy` (threshold 40% viewport) menyorot menu aktif.
- Slider incoming: `geser(±1)` dengan `scrollBy({behavior:'smooth'})` + scroll-snap.
- Stack card rotation dengan `data-pos` 0–4 dan counter.
- Toggle availability, accept, reject (alasan 5–255 karakter), complete (dengan `confirm('Apakah treatment ini sudah selesai?')`) → POST server.
- Realtime: `.assignment.created` (prepend kartu, scroll kiri, update count), `.assignment.approved` (refresh kartu + kalender + tambah item chat).

**Responsive:** `≤1350px` right rail turun jadi grid 2 kolom, sidebar 84px; `≤1100px` `.top-row` 1 kolom; `≤800px` body padding 0, shell radius 0, sidebar sticky horizontal scroll (tooltip off), main padding `22px 16px 24px`, box padding `20px 16px`, search full width + kbd hidden, h1 25px, stack height 420, incoming card 85%, kalender jadi agenda list (`.weekday` hidden, empty non-today days hidden, `.day-name` muncul); `≤500px` chat timestamp hidden; `prefers-reduced-motion` mematikan animasi.

---

### 5.12 Halaman: Chat Consultation (`chat-show.blade.php`)
**Route:** `GET /chat/booking/{bookingId}` (auth; peserta diverifikasi controller).

**Tujuan:** Percakapan real-time customer–terapis untuk booking yang sudah disetujui.

**Struktur & urutan:** `.navbar` 75px (`CLAIRE` 29px + "← Kembali") → `.page-container` max 1050 (margin 45px auto):
1. `.page-title`: h1 serif 30px "Chat Consultation" + p 13px.
2. `.chat-container` (height 650, radius 15, border `#e8ede8`, shadow `0 8px 30px rgba(36,68,47,.07)`) dengan atribut `data-chat-id`, `data-user-id`, `data-messages-url`, `data-send-url`:
   - `.chat-header` bg hijau, padding `20px 25px`: avatar 43px (inisial), nama 14px/700, peran 11px, status dot 7px `#8bd49b` + teks "Chat Consultation".
   - `.chat-messages` bg `#fbfcfa`, padding 25, gap 15, flex 1 overflow-y auto; empty "Memuat percakapan…".
   - `.chat-footer` padding `17px 22px`: form `.chat-form` gap 12 → input 46px + tombol SEND 46px.

**Interaksi:** `loadMessages()` fetch JSON riwayat; `addMessage()` membuat bubble `sent`/`received` + timestamp `toLocaleTimeString('id-ID')`, dedupe via `Set`; submit kirim POST JSON dengan CSRF & `X-Socket-ID`, disable tombol saat loading; `Echo.private('chat.${id}').listen('.chat.message.sent')` untuk pesan masuk.

**Responsive:** `≤600px` navbar 65px padding `0 20`, logo 23px, container margin 25px auto padding `0 12`, h1 25px, chat height `calc(100dvh - 185px)` min 420 radius 10, header padding 16, messages padding `16px 12`, bubble max 85% font 12, footer padding 12, input 12px, send padding `0 16` font 11, `.online-status` hidden.

---

## 6. Responsive Design

### 6.1 Ringkasan breakpoint aktual
| Halaman | Breakpoint (max-width) | Perubahan utama |
| --- | --- | --- |
| Landing | 1200, 1070, 1024, 768, 600, 520, 480, 350, 300; min 769, min 992 | Hero center, nav hamburger, treatment 2→1 kolom, footer column, promo column, panel notifikasi full-width, FAB hidden |
| Admin | 1000, 900, 600, 380 | Cards 4→2→1, sidebar → strip horizontal, toolbar full width |
| Jadwal terapis | 768 | Kalender scroll horizontal, min-width 700 |
| Terapis | 1350, 1100, 800, 500 | Rail turun & 2 kolom → 1 kolom, nav horizontal sticky, kalender → agenda |
| Booking | 960, 900, 640 | 2 kolom → 1 kolom, summary di atas → hidden + mobile bar |
| Notifikasi | 768, 400 | Header column, tombol full width, status lebih kecil |
| Profil | 768 | Column layout, tombol full width |
| Chat | 600 | Navbar lebih pendek, chat tinggi dinamis `100dvh`, bubble 85% |
| Login | 900 | 2 kolom → column |
| Register | — | Tidak ada media query |

### 6.2 Desktop (≥1024px, estimasi rentang dari breakpoint)
- **Landing:** header penuh dengan nav horizontal, hero 2 lapis (teks kiri 60%, foto kanan), treatment 3 kolom, review & produk carousel horizontal, footer 4 kolom.
- **Admin:** sidebar vertikal 232px + main; cards 4 kolom; tabel lebar penuh.
- **Terapis:** shell 3 kolom (92/1fr/350), kartu incoming 300px, kalender 7 kolom.
- **Booking:** form + sticky summary 380px; tombol submit desktop; tanpa mobile bar.
- **Chat:** container 650px fixed dengan navbar 75px.

### 6.3 Tablet (≈600–1024px)
- **Landing:** `≤1200px` hero content center + gradasi putih, badge hidden; `≤1070px` nav collapse ke hamburger; `≤1024px` treatment 2 kolom.
- **Admin:** `≤1000px` cards 2 kolom; `≤900px` sidebar jadi strip horizontal scroll, grid 1 kolom.
- **Terapis:** `≤1350px` rail turun ke bawah (2 kolom); `≤1100px` top-row 1 kolom; `≤800px` redesign mobile penuh.
- **Booking:** `≤960px` summary naik ke atas form; `≤900px` summary hidden + mobile bar.
- **Notifikasi/profil:** `≤768px` layout column.

### 6.4 Mobile (<600px)
- **Landing:** treatment 1 kolom; promo hanya konten (gambar hidden); counter vertikal; brand 20px; hero h2 22–26px; FAB aktif (<992px); panel notifikasi `calc(100vw - 16px)`.
- **Admin:** cards 1 kolom (`≤380px`), main padding `18px 16px 40px`, h1 26px, tabel tetap scroll horizontal (`min-width:780px`), drawer `width:min(480px,100%)`.
- **Terapis (`≤800px`):** body padding 0, shell tanpa radius, sidebar sticky horizontal scroll dengan backdrop-blur 8px, kalender jadi daftar agenda (hari kosong non-hari-ini disembunyikan), kartu incoming 85% lebar.
- **Booking (`≤640px`):** section padding `20px 16px`, stage 1 kolom center, time chip wrap fleksibel, payment tetap 2 kolom, body padding-bottom 110px untuk mobile bar.
- **Chat (`≤600px`):** tinggi chat `calc(100dvh - 185px)`, bubble 85%, keyboard-friendly input.
- ** Aksesibilitas gerak:** `prefers-reduced-motion: reduce` didukung di landing, booking, terapis — transisi/animasi dimatikan.

---

## 7. Interaction & Animation

### 7.1 Hover state (ringkasan)
| Elemen | Efek |
| --- | --- |
| Nav link landing | opacity .6 → 1, warna hijau |
| Ikon header landing | warna hijau |
| Sign-in | `translateY(-2px)` + shadow lebih besar |
| Badge reveal card | `translateY(-8px)`, shadow `0 15px 35px rgba(0,0,0,.08)`, border hijau |
| Treatment card | `translateY(-10px)`, gambar `scale(1.1)` |
| Product box | transisi .3s |
| Promo image | gambar `scale(1.1)` (0.5s) |
| Tombol promo/treatment | bg hijau + teks putih; promo `translateY(-3px)` |
| Chip filter admin | opacity .88 |
| Baris tabel admin | bg `--bg` |
| Sidebar link admin | warna `--ink` |
| Incoming card terapis | bg white, shadow, `translateY(-3px)` |
| `.btn-accept` | `translateY(-1px)` + shadow lebih kuat |
| `.btn-reject` | bg merah muda + border merah |
| Quick chip / alert / chat item terapis | bg white/#f3faf4, shadow, `translateY(-2px)` |
| Month nav terapis | bg brand + teks putih |
| Chat-go terapis | bg `#00a94f`, teks white |
| Notifikasi card | `translateY(-3px)` + shadow |
| Delete/chat button notifikasi | merah / hijau tua + `translateY(-2px)` |
| Back button profil | bg hijau, teks putih, `translateX(-3px)` |
| Send button chat | bg `#355d40` |
| Sidebar tooltip terapis | opacity 0 → 1 |

### 7.2 Active state
- `.active` pada nav mobile landing (menu terbuka), dot review, chip filter admin, menu sidebar admin/terapis, step register, panel notifikasi, FAB.
- `.btn-accept:active { transform: translateY(0); }`.
- `<details open>` menampilkan form tolak dengan gaya border merah.
- `.is-loading` pada tombol submit (booking & terapis): `opacity:.6; pointer-events:none`.

### 7.3 Focus state
- Landing & terapis: `:focus-visible { outline: 2px solid #24442f / #2b7a5f; outline-offset: 2–3px; }`.
- Booking: radio `.opt` focus-visible `outline:2px solid #2b7a5f; offset:2`; input focus ring `0 0 0 4px rgba(43,122,95,.12)`; chip serupa.
- Login: fokus input border `#d7a86e` + ring 5px.
- Register: border `#24442f`.
- Chat: border `#52765a` + ring 3px.
- Terapis search: `focus-within` bg white, border brand, ring 4px.
- Terapis reject textarea: border `#b03a2e` + ring 3px.

### 7.4 Loading state
- Booking: angka harga beranimasi 550ms (`setMoney`), tombol `.is-loading`, progress bar transisi width .4s.
- Chat: teks "Memuat percakapan…" saat awal; tombol SEND disabled saat kirim.
- Terapis: tombol submit `.is-loading` via guard; realtime card disuntik tanpa spinner.
- Landing: tidak ada loading state eksplisit (**tidak identifiable**).

### 7.5 Transition & animation
| Animasi | Durasi / easing | Sumber |
| --- | --- | --- |
| `--transition` landing | `all 0.3s ease` | `style.css` |
| Panel notifikasi | `right .38s cubic-bezier(.22,1,.36,1)` | `style.css` |
| Reveal on scroll | `.8s cubic-bezier(.175,.885,.32,1.275)` | `style.css` + IntersectionObserver |
| Countdown | interval 1000ms | `script.js` |
| Tema booking (`--c1/--c2`) | `0.7s ease` via `@property` | `booking.blade.php` |
| `pick` radio card | `.5s ease` | booking |
| `iconPop`, `pop`, `wave`, `slideUp` | `.6–.9s`, `cubic-bezier(.34,1.56,.64,1)` | booking |
| `rise` gelembung | 5.5–9s linear infinite | booking |
| `spin` ring/orbit | 11s / 22s linear infinite | booking |
| `bounce/pulse/tilt/shine/float` | 2–3s ease-in-out infinite | booking |
| `burst` spark | 750–1000ms, `cubic-bezier(.2,.8,.3,1)` | Web Animations API |
| `rejectIn` | `.2s ease` | terapis |
| Stack card | `transform/opacity/filter .35s ease` | terapis |
| Drawer admin | `transform .25s`, overlay `opacity .2s` | admin |
| Alert terapis | `opacity .4s`, auto-hapus 6000ms | terapis |

### 7.6 Sidebar collapse & interaksi lain
- **Admin:** **tidak ada collapse**; pada `≤900px` sidebar berubah jadi strip horizontal scroll (bukan drawer) — `admin.js` (versi lama, tidak dimuat) meng-toggle `.show` untuk sidebar offline.
- **Terapis:** **tidak ada collapse**; pada `≤800px` sidebar menjadi sticky horizontal scroll; menu aktif di-highlight scroll-spy, bukan klik-expand.
- **Landing:** hamburger `☰`/`✕` membuka menu vertikal; FAB expand; notifikasi slide-in kanan; modal treatment.
- **Booking:** treatment change → seluruh tema & ringkasan berubah; alamat conditional; validasi waktu.
- **Drawer admin:** klik baris → geser dari kanan; tutup via tombol/overlay/Escape.
- **Kalender terapis:** `<details>` "Lihat Detail"; navigasi bulan; tombol "Tandai Selesai".
- **Chat:** auto-scroll ke bawah, realtime bubble, kirim dengan Enter (form submit).

---

## 8. Technical Design Reference

### 8.1 Struktur komponen & arsitektur tampilan
- Laravel Blade server-rendered (15 file `.blade.php`), tanpa Blade component class/`@component`/`@slot` — reusable hanya lewat `@include`:
  | Partial | Dipakai di | Fungsi |
  | --- | --- | --- |
  | `partials-booking-row` | `admin.blade.php` | 1 baris tabel + `<template class="detail">` untuk drawer |
  | `partials-therapist-assignment-card` | `therapist.blade.php` | Kartu penugasan masuk (realtime-disuntik via `echo.js`) |
  | `partials-therapist-calendar` | `therapist.blade.php` | Grid kalender "My Schedule" (di-refetch via AJAX) |
- Pola umum: data dari controller → Blade → `$bookings`/`$assignments`; perubahan realtime tidak me-reload penuh, melainkan **fetch partial HTML** lalu `replaceWith`/`prepend`/`innerHTML` (`resources/js/echo.js`).
- Helper PHP di `therapist.blade.php`: `$photoOf()`, `$avatar()`, `$palette`, `$pendingIncoming`, `$todayAssignments`, `$chatCount` (mengembalikan `HtmlString`).

### 8.2 File CSS / styling yang digunakan
| File | Status | Isi |
| --- | --- | --- |
| `public/style.css` | Aktif (landing) | 1.730 baris CSS vanilla; `:root` variables; semua section landing + panel notifikasi + FAB |
| `resources/css/app.css` | Aktif via `@vite` | `@import 'tailwindcss'`, `@source` pagination & compiled views, `@theme --font-sans: Instrument Sans` |
| `public/script.js` | Aktif (landing) | Hamburger, reveal observer, dots, countdown, modal, notifikasi panel, FAB, min date |
| `public/admin.css` | **Tidak direferensikan** | Sidebar 260px hijau, cards, table, responsif 768px — artefak lama |
| `public/admin.js` | **Tidak direferensikan** | Toggle `.show` sidebar + klik luar |
| Inline `<style>` | Aktif | Hampir semua halaman lain (lihat §0.3) |

### 8.3 Library UI & icon
- **Tailwind CSS v4.3.5** (`package-lock.json`) via `@tailwindcss/vite`; **Tailwind CDN** (v3, `https://cdn.tailwindcss.com`) hanya di landing.
- **Font Awesome 6.5.0** CDN (landing).
- **Google Fonts**: Raleway, Nanum Myeongjo, Poppins, Fraunces, Instrument Sans, Plus Jakarta Sans. **Bunny Fonts** (`laravel-vite-plugin/fonts`) untuk Instrument Sans di `vite.config.js`.
- **Laravel Echo 2.6.3 + Pusher JS 8.6.0 + Laravel Reverb** (WebSocket): `resources/js/echo.js`; channel `admin.bookings`, `admin.assignments`, `worker.assignments.{id}`, `chat.{id}`.
- **Vite 8**, `laravel-vite-plugin` 3.1, `@vite('resources/js/app.js')` di admin, terapis, chat.
- **Tidak ada** component library (Bootstrap/MUI/shadcn), tidak ada datepicker/toast/chart pihak ketiga.

### 8.4 Framework
- Laravel 13 / PHP 8.3 (sesuai `docs/PRD.md`), server-rendered Blade.
- CSS vanilla + CSS custom properties sebagai sistem token de facto.
- JavaScript native (ES modules, `fetch`, `requestAnimationFrame`, IntersectionObserver, Web Animations API) — **tanpa framework JS frontend**.

### 8.5 Reusable components (acuan adopsi)
| Komponen | Lokasi definisi | Dapat dipakai ulang dengan |
| --- | --- | --- |
| Design tokens CSS | `:root` di tiap file | Salin token + dark mode (family B) |
| Status pill | `style.css`, `admin.blade.php`, `notifications.blade.php`, `therapist.blade.php` | Satu komponen `StatusBadge` dengan 4 varian + 2 palet warna |
| Radio option card | `booking.blade.php` `.opt` | Satu komponen `OptionCard` (hidden input + `.body/.icon/.text/.tick`) |
| Time chip | `booking.blade.php` `.chip` | `TimeSlotChip` dengan state checked/disabled |
| Stat card | `admin.blade.php` `.card`, `profile*.blade.php` `.stat-card` | `StatCard(label, value, accent)` |
| Empty state | landing/notifikasi/admin/terapis | `EmptyState(icon, title, description)` |
| Drawer | `admin.blade.php` | `DetailDrawer` (template-driven) |
| Avatar | `therapist.blade.php` `$avatar()`, `chat-show`, profil | `Avatar(name, url, color, size)` |
| Scroll-snap carousel | landing review/product, terapis incoming | `SnapCarousel` |
| Alert | admin, terapis, booking, landing | `Alert(type, message, dismissible)` |
| Calendar grid | `therapist-schedules`, partial terapis | `MonthCalendar` (2 varian warna event) |
| Chat bubble | `chat-show` | `ChatMessage(sent, text, time)` |
| FAB | landing | `FloatingActionMenu` |

---

## 9. Design Rules (Aturan Konsistensi untuk Proyek Lain)

Berikut aturan yang harus dipatuhi bila desain ini diterapkan kembali:

1. **Tentukan satu family sebagai dasar sebelum menulis CSS.** Jangan mencampur font, palet, dan teknologi dari family A–E dalam satu halaman. Rekomendasi: pakai **family C (Plus Jakarta Sans + `#2b7a5f`/`#a6d65e`)** untuk aplikasi data-intensif, **family A (Raleway + Nanum Myeongjo + `#2d5a27`)** untuk halaman publik/marketing.
2. **Brand hijau adalah jangkar identitas.** Selalu gunakan `#24442f` sebagai teks/aksi utama pada permukaan terang, dan `#8fc19d` sebagai pengganti saat latar gelap (`prefers-color-scheme: dark`). Jangan menciptakan hijau baru tanpa kebutuhan fungsional.
3. **Status memakai semantik warna tetap:** pending = kuning, approved = hijau, rejected = merah, completed = biru. Dua palet yang diodesain: `{#a16207/#fef3c7, #15803d/#dcfce7, #b91c1c/#fee2e2, #1d4ed8/#dbeafe}` (publik) dan `{#9a6a12/#f6ead0, #24442f/#dfe9dc, #9b3a2e/#f3dcd7, #36526b/#e1e8ee}` (admin). Pilih salah satu, jangan mencampur.
4. **Radius dan shadow mengikuti hierarki:** `8px` untuk kontrol, `12–16px` untuk kartu, `20–26px` untuk panel besar, `999px` untuk pill/avatar. Shadow tidak boleh lebih gelap dari `rgba(0,0,0,.1)` kecuali overlay modal.
5. **Tipografi dua peran:** serif hanya untuk judul/logo/angka besar; sans-serif untuk seluruh teks antarmuka. Label kecil wajib uppercase + `letter-spacing` positif (0.04–0.08em).
6. **Spacing memakai skala 4px** (implisit dari Tailwind & pola CSS aktual): 4/8/12/16/20/24/28/32/40/48/60/80. Hindari nilaiacak seperti 13px 17px untuk layout (kecuali font-size yang memang demikian di kode).
7. **Setiap elemen interaktif wajib memiliki tiga state:** default, hover (perubahan ≤2px transform atau perubahan warna), dan focus-visible (outline 2px + offset 2–3px). Disabled state memakai `opacity:.5–.6` + `cursor:not-allowed`.
8. **Semua perubahan data realtime harus mempertahankan markup yang sama** dengan server-rendered (pattern `echo.js`), agar CSS tidak perlu duplikat. Gunakan atribut `data-*` sebagai kontrak (`data-assignment-id`, `data-row-url`, `data-schedule-url`).
9. **Responsive wajib memuat `prefers-reduced-motion: reduce`** dan menonaktifkan transisi/animasi. Hindari `!important` kecuali untuk utility `.hidden`.
10. **Aksesibilitas minimum:** `aria-label` pada ikon/tombol tanpa teks, `aria-expanded`/`aria-hidden` pada panel, `role="dialog"` bila constitute dialog, judul halaman `<title>`, dan `lang` yang benar (`id` untuk halaman berbahasa Indonesia).
11. **Jangan mengandalkan variabel CSS yang tidak didefinisikan.** Perbaiki `--soft-beige`, `--dark-text`, `--light-text` (landing) dan `--border` (partial admin) sebelum dipakai ulang.
12. **Dokumentasikan estimasi.** Bila detail tidak ada di kode (misalnya pagination, footer dashboard, ikon sidebar), jangan mengisi dengan asumsi — tandai sebagai tidak tersedia agar implementator tidak mengarang UI.

---

## Lampiran A — Inventaris Halaman & Route

| Halaman | File | Route | Role |
| --- | --- | --- | --- |
| Landing / Customer dashboard | `welcome.blade.php` | `/`, `/dashboard` | guest, customer |
| Login | `login.blade.php` | `/login` | guest |
| Register | `register.blade.php` | `/register` | guest |
| Admin dashboard | `admin.blade.php` | `/admin` | admin |
| Kalender jadwal terapis | `therapist-schedules.blade.php` | `/admin/therapist-schedules` | admin |
| Notifikasi admin | `notifications.blade.php` | `/admin/notifications` | admin |
| Profil admin | `profiladmin.blade.php` | `/admin/profile` | admin |
| Booking | `booking.blade.php` | `/booking` | customer |
| Notifikasi customer | `notifications.blade.php` | `/notifications` | customer |
| Profil customer | `profile.blade.php` | `/profile` | customer |
| Dashboard terapis | `therapist.blade.php` | `/therapist` | therapist |
| Profil terapis | `profilworker.blade.php` | `/therapist/profile` | therapist |
| Chat | `chat-show.blade.php` | `/chat/booking/{id}` | customer & therapist |

## Lampiran B — Hal yang Tidak Identifiable / Estimasi
- Footer hanya ada di landing; tidak ada di halaman lain.
- Pagination tidak ada sebagai komponen (dot review & navigasi bulan bukan pagination numerik).
- Hamburger/sidebar collapse tidak ada di admin & terapis (sidebar admin jadi strip horizontal; terapis jadi nav horizontal sticky).
- Ikon sidebar admin & jadwal terapis tidak ada (teks saja).
- Modal khusus hanya di landing; admin memakai drawer, terapis memakai `<details>`, konfirmasi memakai `confirm()` native.
- Tooltip hanya CSS `data-label` di sidebar terapis dan atribut `title="Tutup"` di modal landing.
- Warna HEX untuk `bg-red-50/200`, `text-red-600/700` (Tailwind CDN di partial admin) tidak identifiable tanpa kompilasi.
- Variabel `--soft-beige`, `--dark-text`, `--light-text`, `--border` tidak didefinisikan → fallback browser.
- `public/admin.css` & `public/admin.js` tidak dimuat oleh view mana pun.
- Customer dashboard menggunakan view landing yang sama dengan `/`.
- Semua angka yang tidak tercantum eksplisit (misalnya tinggi header di breakpoint tertentu) ditandai sebagai **estimasi** bila disebut dalam dokumen ini.

