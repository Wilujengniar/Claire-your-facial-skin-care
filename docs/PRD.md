# Product Requirements Document (PRD) — Claire

> Dokumen ini disusun berdasarkan **implementasi aktual** di repository `revou/claire` (reverse-engineering dari kode, migrasi, route, controller, event, dan tampilan). Statusnya adalah *as-built PRD* yang bisa dipakai sebagai acuan pengembangan lanjutan.

| Informasi | Nilai |
| --- | --- |
| **Nama produk** | Claire Beauty — Aplikasi Pemesanan Perawatan Facial |
| **Versi dokumen** | 1.0 |
| **Tanggal** | 16 Desember 2026 |
| **Status** | Draft / As-built |
| **Repository** | `revou/claire` |
| **Stack** | Laravel 13 (PHP 8.3), SQLite/MySQL, Laravel Reverb + Laravel Echo (Pusher JS), Tailwind CSS v4, Vite 8 |
| **Pola arsitektur** | Server-rendered Blade + AJAX partial refresh + WebSocket broadcasting |

---

## 1. Ringkasan Eksekutif

Claire Beauty adalah platform web untuk pemesanan layanan perawatan wajah (facial) yang melibatkan tiga peran:

- **Customer** — membuat booking perawatan, melihat status pesanan dan notifikasi, serta berchat dengan terapis.
- **Therapist / Worker** — menerima atau menolak penugasan, mengatur status ketersediaan, melihat kalender jadwal, menyelesaikan treatment, dan berchat dengan customer.
- **Admin** — melihat semua booking, menugaskan terapis, menyetujui/menolak penugasan maupun booking, dan memantau jadwal seluruh terapis.

Nilai utama produk adalah **alur persetujuan dua lapis** (terapis menerima → admin menyetujui) yang divisualisasikan secara **real-time** di dashboard admin dan terapis, ditambah validasi bentrok jadwal otomatis saat penugasan. Dashboard customer saat ini masih memuat notifikasi saat halaman dimuat (*page-load*), bukan WebSocket.

---

## 2. Tujuan Produk

### 2.1 Tujuan (Goals)

1. Memungkinkan customer memesan perawatan facial secara mandiri dengan harga transparan.
2. Menggantikan koordinasi manual (chat/telepon) dengan alur penugasan terapis yang terstruktur dan real-time.
3. Mencegah bentrok jadwal terapis melalui validasi slot 2 jam otomatis.
4. Memberikan visibilitas status booking dan notifikasi kepada customer (saat ini melalui halaman notifikasi yang dimuat ulang).
5. Menyediakan kanal chat customer–terapis yang aman dan berakhir otomatis setelah treatment selesai.
6. Memberikan admin kontrol penuh atas persetujuan booking dan penugasan.

### 2.2 Non-Tujuan (Non-Goals)

- Pembayaran online / verifikasi bukti transfer (saat ini hanya metadata `payment_method`).
- Penjadwalan otomatis (admin masih memilih terapis secara manual).
- Sistem ulasan/rating atau program loyalitas.
- Aplikasi mobile native / notifikasi push eksternal (email/SMS/WA).
- Manajemen akun terapis & admin lewat UI (saat ini akun dibuat manual/seed).

---

## 3. Pengguna & Persona

| Peran | Deskripsi | Kebutuhan utama |
| --- | --- | --- |
| **Customer** | Pengguna umum yang mendaftar sendiri (role default `customer`) | Memesan treatment, cek status, menerima notifikasi, chat dengan terapis |
| **Therapist** | Tenaga perawatan, akun dibuat oleh admin/seed | Melihat tugas masuk, terima/tolak, lihat jadwal, tandai selesai, chat |
| **Admin** | Pengelola operasional klinik | Mengelola booking, menugaskan terapis, menyetujui/menolak, monitoring jadwal |

---

## 4. Inventaris Fitur

### 4.1 Customer

| Fitur | Keterangan |
| --- | --- |
| Halaman utama (landing) | Nav (Home, New Launch, Treatments, Our Blogs, Sign In / notifikasi, pencarian, profil, keranjang); hero *Your Facial Skin Care*; 6 kartu ulasan berbintang; promo *Summer Glow Deals* dengan hitung mundur; 6 kartu *Our Signature Treatments* + modal detail & tautan booking; katalog produk (Cleanser/Serum/Moisturizer/Sun Care); footer alamat, email, WhatsApp & sosial media |
| Registrasi & login | Registrasi wizard 3 langkah (nama → email → password min. 6 karakter) dengan role `customer`; login mengalihkan ke dashboard sesuai role. UI login menampilkan *Remember Me*, *Forgot Password?*, dan tombol Google/Apple (belum terhubung) |
| Buat booking | Form: jenis kelamin, treatment, nomor telepon, tanggal & jam, lokasi (klinik/rumah), alamat (wajib jika rumah), metode pembayaran, catatan |
| Harga transparan | Harga treatment + biaya layanan Rp 10.000 dihitung otomatis dan ditampilkan |
| Dashboard booking | Daftar booking milik sendiri dengan status (pending / approved / rejected / completed); panel notifikasi di navbar |
| Notifikasi | Daftar booking (milik sendiri), badge status, tombol **Chat Worker** (hanya `approved` & ada terapis), tombol hapus/sembunyikan per booking (`is_hidden`) |
| Profil | Lihat statistik (total, selesai, pending) dan unggah foto profil |
| Chat | Buka ruang chat setelah booking disetujui; kirim pesan real-time ke terapis |

### 4.2 Therapist

| Fitur | Keterangan |
| --- | --- |
| Dashboard | Sidebar (Dashboard, Chat, Jadwal, Profil, Logout); jam/tanggal live; ringkasan cepat (jadwal hari ini, menunggu respons, percakapan); statistik penugasan (total, menunggu respons, diterima, selesai); pencarian dengan shortcut `/`; scroll-spy sidebar |
| Penugasan masuk | Kartu tugas baru (pending) dalam carousel; muncul real-time; tombol **Terima** / **Tolak** (alasan wajib, 5–255 karakter di UI) |
| Pekerjaan terdekat | Kartu bertumpuk dengan badge *Terdekat/Berikutnya*, tombol lihat jadwal & chat |
| Status persetujuan | Melihat apakah tugas sudah disetujui/ditolak admin |
| Ketersediaan | Toggle status **Aktif / Nonaktif** (`is_available`) — hanya terapis aktif yang bisa ditugasi |
| Kalender "My Schedule" | Kalender bulanan (Senin–Minggu) berisi tugas diterima/selesai, navigasi bulan, refresh real-time |
| Selesaikan treatment | Tombol selesai khusus tugas yang sudah disetujui admin; mengubah status booking menjadi `completed` |
| Daftar chat | Daftar customer yang bisa dihubungi (tugas approved / selesai ≤ 24 jam) |
| Profil | Lihat profil & unggah foto (jpg/jpeg/png/webp, maks. 2 MB) |

### 4.3 Admin

| Fitur | Keterangan |
| --- | --- |
| Dashboard booking | 4 kartu statistik (Total Bookings, Total Customers, Pending, Completed); tabel booking (Customer, Treatment, Jadwal, Lokasi, Status, Terapis, Total Price); filter status (Semua/Pending/Approved/Rejected/Completed), filter lokasi (Klinik/Home Service), pencarian nama/treatment/telepon; klik baris membuka drawer detail |
| Penugasan terapis | Pilih terapis aktif lewat dropdown di drawer (opsi nonaktif disabled); validasi bentrok jadwal 2 jam; penugasan lama ditandai `reassigned`; riwayat penugasan menampilkan nama, ID, waktu respons & alasan penolakan |
| Persetujuan penugasan | Tombol **Setujui** / **Tolak penugasan** hanya untuk tugas yang sudah diterima terapis |
| Penolakan booking | Tolak booking customer yang masih `pending` |
| Jadwal terapis | Kalender bulanan agregat seluruh terapis (tugas diterima/selesai), navigasi bulan |
| Notifikasi | Melihat seluruh notifikasi booking |
| Profil | Lihat profil & unggah foto |

---

## 5. Alur Kerja & State Machine

### 5.1 Alur Utama (Happy Path)

```mermaid
sequenceDiagram
    participant C as Customer
    participant A as Admin
    participant T as Therapist

    C->>A: Buat booking (status: pending) + event booking.created
    A->>T: Tugaskan terapis (assignment pending) + event assignment.created
    T->>A: Terima tugas (status accepted, admin_status pending) + event assignment.responded
    A->>T: Setujui penugasan (admin_status approved, booking approved) + event assignment.approved
    C->>T: Chat real-time (setelah approved)
    T->>C: Tandai selesai (booking completed, chat aktif 24 jam)
```

### 5.2 Status Booking

| Status | Arti | Transisi dari |
| --- | --- | --- |
| `pending` | Booking baru, menunggu diproses | Default saat dibuat |
| `approved` | Penugasan disetujui admin | `pending` |
| `rejected` | Ditolak admin | `pending` |
| `completed` | Treatment selesai | `approved` |

### 5.3 Status Penugasan (`booking_assignments.status`)

| Status | Arti |
| --- | --- |
| `pending` | Menunggu respons terapis |
| `accepted` | Diterima terapis, menunggu persetujuan admin |
| `rejected` | Ditolak terapis (wajib alasan) |
| `completed` | Treatment selesai |
| `reassigned` | Penugasan lama digantikan penugasan baru |

Status persetujuan admin (`admin_status`): `pending` → `approved` / `rejected`.

### 5.4 Aturan Bisnis Kritis

1. Booking hanya bisa dibuat untuk tanggal ≥ hari ini dan jam di masa depan.
2. Durasi slot treatment dihitung **2 jam** untuk deteksi bentrok.
3. Terapis hanya bisa ditugasi jika `role = therapist` dan `is_available = true`.
4. Terapis yang sudah punya tugas aktif pada tanggal yang sama dengan rentang waktu bertumpang tidak boleh ditugasi ulang.
5. Penugasan duplikat untuk booking + terapis yang sama dicegah.
6. Admin hanya bisa menyetujui penugasan saat booking masih `pending`, assignment `accepted`, dan `admin_status = pending`.
7. Menolak penugasan oleh admin melepaskan `therapist_id` agar bisa ditugaskan ulang.
8. Terapis hanya bisa menyelesaikan tugas yang `accepted` **dan** `admin_status = approved` **dan** booking `approved`.
9. Chat hanya tersedia untuk peserta (customer pemilik booking / terapis yang ditugaskan) dan booking berstatus `approved`/`completed`.
10. Chat otomatis kedaluwarsa 24 jam setelah treatment ditandai selesai.
11. Notifikasi bisa disembunyikan oleh customer hanya untuk booking miliknya; admin melihat semua notifikasi.

---

## 6. Persyaratan Fungsional

| ID | Persyaratan | Prioritas |
| --- | --- | --- |
| FR-01 | Pengguna dapat registrasi (role `customer`) dan login; redirect sesuai role | Must |
| FR-02 | Customer dapat membuat booking dengan validasi lengkap dan harga otomatis | Must |
| FR-03 | Admin melihat daftar & statistik booking secara real-time | Must |
| FR-04 | Admin dapat menugaskan terapis dengan validasi ketersediaan & bentrok jadwal | Must |
| FR-05 | Terapis menerima penugasan secara real-time dengan kartu tugas | Must |
| FR-06 | Terapis dapat menerima/menolak penugasan (alasan wajib jika tolak) | Must |
| FR-07 | Admin dapat menyetujui/menolak penugasan dan menolak booking | Must |
| FR-08 | Terapis dapat toggle status ketersediaan | Must |
| FR-09 | Terapis & admin melihat kalender jadwal bulanan | Should |
| FR-10 | Terapis dapat menandai treatment selesai | Must |
| FR-11 | Customer & terapis dapat bertukar pesan real-time dalam chat per booking | Should |
| FR-12 | Chat hanya aktif 24 jam setelah selesai dan hanya untuk peserta | Must |
| FR-13 | Customer & admin melihat notifikasi; customer dapat menyembunyikannya | Should |
| FR-14 | Setiap peran dapat melihat profil & mengunggah foto profil | Should |
| FR-15 | Dashboard menampilkan statistik sesuai peran | Should |
| FR-16 | Perubahan status booking/penugasan tersinkron real-time di dashboard admin & terapis; pesan chat real-time di kedua peserta (WebSocket) | Must |

### 6.1 Kesenjangan Fungsional dengan UI

- FR-16 belum berlaku untuk dashboard customer (notifikasi masih *page-load*).
- Elemen UI login (Remember Me, Forgot Password, Google/Apple) dan menu keranjang/Treatments/Customers/Messages/Reviews belum memiliki backend.
- Harga yang ditampilkan di form booking belum sesuai dengan harga yang disimpan (lihat 8.6 & 13.1).

---

## 7. Daftar Halaman & Route

| Method | Route | Peran | Fungsi |
| --- | --- | --- | --- |
| GET | `/` | Publik | Halaman utama + notifikasi booking pending |
| GET/POST | `/login` | Guest | Login / autentikasi |
| GET/POST | `/register` | Guest | Registrasi customer |
| POST | `/logout` | Auth | Logout |
| GET | `/admin` | Admin | Dashboard booking |
| GET | `/admin/therapist-schedules` | Admin | Jadwal seluruh terapis |
| GET | `/admin/notifications` | Admin | Notifikasi |
| GET | `/admin/profile` | Admin | Profil admin |
| POST | `/admin/profile/photo` | Admin | Unggah foto profil |
| GET | `/admin/bookings/{booking}/row` | Admin | AJAX refresh baris booking |
| POST | `/booking/{id}/approve` | Admin | Setujui penugasan |
| POST | `/booking/{id}/reject-assignment` | Admin | Tolak penugasan |
| POST | `/booking/{id}/reject` | Admin | Tolak booking |
| POST | `/booking/{id}/assign-therapist` | Admin | Tugaskan terapis |
| GET | `/dashboard` | Customer | Dashboard booking |
| GET | `/booking` | Customer | Form booking |
| POST | `/booking/store` | Customer | Simpan booking |
| GET | `/notifications` | Customer | Notifikasi |
| POST | `/notifications/{id}/hide` | Customer | Sembunyikan notifikasi |
| GET | `/profile` | Customer | Profil |
| POST | `/profile/photo` | Customer | Unggah foto profil |
| GET | `/therapist` | Therapist | Dashboard terapis |
| POST | `/therapist/toggle-availability` | Therapist | Ubah ketersediaan |
| POST | `/therapist/assignment/{id}/accept` | Therapist | Terima tugas |
| POST | `/therapist/assignment/{id}/reject` | Therapist | Tolak tugas |
| POST | `/therapist/assignment/{id}/complete` | Therapist | Selesaikan treatment |
| GET | `/therapist/assignment/{id}/card` | Therapist | AJAX kartu tugas |
| GET | `/therapist/schedule/calendar` | Therapist | AJAX kalender jadwal |
| GET | `/therapist/profile` | Therapist | Profil terapis |
| POST | `/therapist/profile/photo` | Therapist | Unggah foto profil |
| GET | `/chat/booking/{bookingId}` | Auth | Buka/buat ruang chat |
| GET | `/chat/{chat}/messages` | Auth | Ambil daftar pesan |
| POST | `/chat/{chat}/messages` | Auth | Kirim pesan |

---

## 8. Model Data

### 8.1 `users`
`id`, `name`, `email`, `password`, `role` (`admin`/`customer`/`therapist`, default `customer`), `photo`, `is_available` (terapis), timestamps.

### 8.2 `bookings`
`id`, `user_id` (customer), `therapist_id` (nullable, `ON DELETE SET NULL`), `gender`, `treatment`, `phone`, `booking_date`, `booking_time`, `place` (`clinic`/`home`), `address`, `payment_method`, `price`, `service_fee`, `total_price`, `notes`, `status`, `is_hidden`, timestamps.

### 8.3 `booking_assignments`
`id`, `booking_id`, `therapist_id`, `status` (`pending`/`accepted`/`rejected`/`completed`/`reassigned`), `admin_status` (`pending`/`approved`/`rejected`), `rejection_reason`, `responded_at`, `admin_responded_at`, timestamps. Index: `(therapist_id, status)`.

### 8.4 `chats`
`id`, `booking_id`, `booking_assignment_id` (unique), `customer_id`, `therapist_id`, `completed_at`, `expires_at`, timestamps.

### 8.5 `chat_messages`
`id`, `chat_id`, `sender_id`, `message` (maks. 5000 karakter), timestamps.

### 8.6 Daftar Treatment & Harga

| Treatment | Harga di controller (`BookingController::store`) | Harga di UI form booking |
| --- | --- | --- |
| Deep Cleansing Facial | Rp 150.000 | Rp 250.000 |
| Acne Facial | Rp 200.000 | Rp 280.000 |
| Brightening Facial | Rp 250.000 | Rp 320.000 |
| Hydrafacial | Rp 300.000 | Rp 300.000 |
| Anti Aging Treatment | Rp 350.000 | Rp 350.000 |
| Premium Glow Facial | Rp 400.000 | Rp 400.000 |

> ⚠️ **Catatan:** Terdapat ketidaksesuaian harga antara tampilan form booking dan nilai yang disimpan untuk 3 treatment pertama. Harga yang **benar-benar tersimpan di database** adalah kolom controller. Perlu diselaraskan (lihat Gap Analysis).

Biaya layanan: **Rp 10.000** (flat). Total = harga treatment + biaya layanan.

Metode pembayaran: Bank Transfer, E-Wallet, QRIS, Cash.

Landing page juga menampilkan 6 *signature treatments* dengan nama & harga berbeda (Deep Cleansing Facial, Glow Brightening, Anti-Aging, Acne Clear Solution, Hydro-Boost Therapy, Laser Rejuvenation — Rp 250.000–600.000) yang bersifat **konten marketing**, bukan entitas di database.

---

## 9. Real-time & Notifikasi

Menggunakan **Laravel Reverb** + **Laravel Echo**. Semua event mengimplementasikan `ShouldBroadcastNow` (langsung, tanpa antrean broadcast) dan memakai **private channel** dengan otorisasi di `routes/channels.php`.

| Event | Channel | Nama event Echo | Penerima | Efek di UI |
| --- | --- | --- | --- | --- |
| `BookingCreated` | `admin.bookings` | `.booking.created` | Admin | Baris booking baru + statistik diperbarui |
| `AssignmentCreated` | `worker.assignments.{id}` | `.assignment.created` | Terapis | Kartu tugas baru muncul di dashboard |
| `AssignmentResponded` | `admin.assignments` | `.assignment.responded` | Admin | Baris booking diperbarui (status respons terapis) |
| `AssignmentApproved` | `worker.assignments.{id}` | `.assignment.approved` | Terapis | Kartu diperbarui, kalender & daftar chat diperbarui |
| `ChatMessageSent` | `chat.{chatId}` | `.chat.message.sent` | Customer & terapis | Pesan baru muncul (`toOthers()`) |

Otorisasi channel: `admin.*` hanya role admin; `worker.assignments.{id}` hanya terapis bersangkutan; `chat.{id}` hanya customer/terapis peserta chat.

---

## 10. Persyaratan Non-Fungsional

| Kategori | Persyaratan |
| --- | --- |
| **Keamanan** | Middleware `auth` + `role` pada semua route privat; validasi server untuk setiap input; otorisasi channel broadcast; CSRF token pada form; password di-hash; akses chat hanya peserta |
| **Konsistensi data** | Transaksi DB + `lockForUpdate()` pada operasi approve/reject/assign/accept/complete untuk mencegah race condition |
| **Real-time** | Update status tanpa reload halaman; partial HTML diambil via AJAX (`fetch`) lalu disisipkan ke DOM |
| **Performa** | Index pada `(therapist_id, status)`; query booking dibatasi per user/per bulan untuk kalender |
| **Usability** | Status ditampilkan dalam badge; navigasi bulan kalender; harga & total otomatis; pesan error validasi dalam Bahasa Indonesia |
| **Kompatibilitas** | Browser modern dengan dukungan WebSocket; fallback tampilan tetap server-rendered jika WS tidak aktif |
| **Upload** | Foto profil maks. 2 MB; admin/terapis hanya jpg/jpeg/png/webp; foto lama dihapus saat diganti |
| **Lokal** | Halaman publik/customer berbahasa Inggris (*Reveal Your Natural Beauty*), dashboard admin & terapis berbahasa Indonesia |

---

## 11. Asumsi & Ketergantungan

1. Akun **admin** dan **therapist** dibuat manual/seed (registrasi publik hanya membuat customer).
2. Server **Reverb** berjalan (`php artisan reverb:start`) dan variabel `VITE_REVERB_*` terkonfigurasi.
3. Driver broadcast `reverb`, queue `database`, session `database` (lihat `.env.example`).
4. Database default SQLite untuk lokal; migrasi `sync_bookings_schema` menjaga kompatibilitas MySQL.
5. Jam operasional klinik tidak dibatasi secara eksplisit; hanya validasi waktu > sekarang dan slot 2 jam.
6. Pembayaran dicatat sebagai metode saja, bukan transaksi nyata.

---

## 12. Metrik Keberhasilan

| Metrik | Target |
| --- | --- |
| Booking dibuat tanpa error validasi | ≥ 95% percobaan berhasil |
| Notifikasi real-time diterima < 2 detik | ≥ 95% event |
| Tidak ada terapis dengan jadwal bertumpang | 0 bentrok |
| Persetujuan booking (pending → approved) | < 1 jam kerja |
| Chat aktif pada booking approved | 100% |
| Foto profil berhasil diunggah | ≥ 98% |

---

## 13. Roadmap & Kesenjangan (Gap Analysis)

### 13.1 Prioritas Tinggi (Segera)

- [ ] Tambah validasi registrasi (nama, email unik, konfirmasi password) — saat ini `register()` langsung `User::create()` tanpa validasi.
- [ ] Seed akun admin & terapis default agar alur bisa dicoba tanpa intervensi DB manual.
- [ ] Batasi periode notifikasi & hapus data lama (retensi) agar tabel booking tidak membengkak.
- [ ] Tambah pengaman agar admin tidak dapat menyetujui booking yang sudah memiliki penugasan aktif lain.
- [ ] **Selaraskan harga treatment** antara form booking (Rp 250rb/280rb/320rb) dan controller (Rp 150rb/200rb/250rb) — beda Rp 100.000 per booking.
- [ ] **Samakan validasi alasan penolakan**: UI membatasi 5–255 karakter, controller mengizinkan hingga 1.000 karakter.
- [ ] Tambah validasi ukuran foto 2 MB di halaman profil customer (sudah ada di profil admin/terapis).
- [ ] Implementasi atau hapus elemen UI yang belum berfungsi: *Remember Me*, *Forgot Password?*, tombol Google/Apple, ikon keranjang, serta menu Treatments/Customers/Messages/Reviews yang masih dinonaktifkan.
- [ ] Landing page masih memakai Tailwind CDN + `public/script.js`; pertimbangkan migrate ke pipeline Vite agar konsisten dengan halaman lain.

### 13.2 Prioritas Menengah

- [ ] Unggah bukti pembayaran + verifikasi admin.
- [ ] Notifikasi email/WhatsApp untuk status booking.
- [ ] Pembatalan booking oleh customer dengan alasan.
- [ ] Riwayat penugasan dengan alasan penolakan yang lebih rinci di UI customer.
- [ ] Ekspor jadwal ke format kalender (ICS).

### 13.3 Prioritas Rendah / Ide

- [ ] Rating & ulasan setelah treatment selesai.
- [ ] Manajemen treatment & harga lewat UI admin (saat ini hard-coded).
- [ ] Pengaturan jam operasional & hari libur klinik.
- [ ] Dashboard analitik pendapatan.

---

## 14. Lampiran

### 14.1 Glosarium

| Istilah | Arti |
| --- | --- |
| Booking | Pesanan perawatan yang dibuat customer |
| Penugasan (assignment) | Hubungan antara booking dan terapis yang ditugaskan |
| Worker / Terapis | Pengguna dengan role `therapist` |
| Admin | Pengguna dengan role `admin` yang menyetujui penugasan |
| My Schedule | Kalender jadwal pribadi terapis |
| Home Service | Perawatan di lokasi customer (`place = home`) |

### 14.2 Identitas Visual & Tampilan

| Elemen | Spesifikasi |
| --- | --- |
| Nama brand | **CLAIRE** — *Beauty & Treatment* / *Reveal Your Natural Beauty* / *Your Facial Skin Care* |
| Warna utama | Hijau `#24442f` / `#2b7a5f` / `#2C4A3E`, aksen emas `#d7a86e` / `#D4AF37` atau lime `#a6d65e` |
| Latar | Krem `#f8f5f2` / `#f5f7f5` / `#fdf7f3`, gelap `#1A2E25` |
| Font | Fraunces + Instrument Sans (admin/jadwal), Plus Jakarta Sans (booking/terapis), Poppins (login/profil/notifikasi), Raleway + Nanum Myeongjo (landing/chat) |
| Mode gelap | Didukung di halaman admin & kalender jadwal terapis |
| Logo | Inisial "C" + teks CLAIRE |
| Kontak | Jl. Kecantikan No. 123 Jakarta Selatan, `hello@Claire.com`, +62 812-3456-7890 |
| Aset | `public/script.js`, `public/admin.js`, `public/admin.css`, `public/style.css`, `public/asset/` |

### 14.3 Catatan Implementasi

- File utama: `routes/web.php`, `app/Http/Controllers/*`, `app/Models/*`, `app/Events/*`, `resources/views/*`, `resources/js/echo.js`.
- Seluruh logika harga ada di `BookingController::store()`.
- Validasi bentrok jadwal ada di `BookingController::assignTherapist()`.
- Jalankan seluruh stack dengan `composer dev` (server + reverb + queue + pail + vite).
