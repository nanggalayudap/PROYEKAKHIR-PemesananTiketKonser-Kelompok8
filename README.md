# EVENTRA — Platform Pemesanan Tiket Konser Digital

**EVENTRA** adalah aplikasi web berbasis **Laravel** untuk manajemen acara dan pemesanan tiket konser digital secara *end-to-end*. Platform ini menghubungkan penyelenggara acara (**Event Organizer**), pengelola platform (**Admin**), petugas gerbang (**Scanner**), dan pembeli tiket (**Customer**) dalam satu alur yang terintegrasi, aman, dan responsif.

---

## Tentang Aplikasi

EVENTRA dirancang untuk menyederhanakan proses publikasi konser hingga validasi tiket di lokasi acara:
- **Eksplorasi & Detail Konser:** Pengguna dapat menjelajahi katalog konser, melihat *line-up*, jadwal, lokasi, harga kategori tiket, serta membaca **Syarat & Ketentuan (S&K)** acara.
- **Pemesanan & Pembayaran Instan:** Sistem mengunci kuota tiket secara aman di database (`lockForUpdate`), membuat pesanan dengan batas waktu pembayaran **15 menit** (countdown real-time), dan terhubung dengan **Midtrans Snap** untuk pembayaran instan.
- **E-Ticket & QR Code:** Setelah pembayaran berstatus **Lunas**, E-Ticket lengkap dengan QR Code unik otomatis diterbitkan dan siap dicetak atau disimpan sebagai PDF.
- **Validasi Check-In Gate:** Petugas **Scanner** dapat memindai QR Code atau memasukkan kode tiket secara langsung untuk memverifikasi keabsahan tiket di pintu masuk acara (mencegah pemakaian ulang tiket).
- **Kurasi & Persetujuan Admin:** Pendaftaran **Event Organizer** dan publikasi konser baru harus melewati proses validasi dan persetujuan (**ACC**) Admin terlebih dahulu demi menjaga keamanan dan kualitas acara.

---

## Peran (Role) & Akun Demo

Aplikasi ini memiliki **4 peran utama** dengan pemisahan hak akses (*Role-Based Access Control*):

| Role | Email | Password | Deskripsi & Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@eventra.com` | `password123` | Mengelola pengguna, menyetujui/menolak pendaftaran EO (`ACC EO`), memoderasi konser (`Published` / `Rejected`), serta memantau transaksi dan pendapatan per konser. |
| **Event Organizer (EO)** | `eo@eventra.com` | `password123` | Mengelola konser & kategori/kuota tiket, memantau daftar penonton & pendapatan per konser, melihat identitas penonton, melakukan check-in gate, serta mengelola akun & kode akses **Scanner**. |
| **Customer** | `customer@eventra.com` | `password123` | Melengkapi profil & identitas, memesan tiket konser, menyelesaikan pembayaran dalam 15 menit, melihat riwayat transaksi, dan mengakses E-Ticket QR Code. |
| **Scanner** | *(dibuat oleh EO)* | *(login via kode akses)* | Petugas lapangan yang masuk melalui `/scanner/login` menggunakan kredensial dan kode akses dari EO untuk memindai QR Code & validasi check-in penonton di gate. |

> **Catatan:** Jangan menggunakan kredensial demo di atas untuk lingkungan produksi nyata tanpa mengganti password terlebih dahulu.

---

## Panduan Login & Registrasi

### A. Cara Login

1. **Login sebagai Customer**
   - Buka halaman **`/login`** (atau klik tombol **Masuk** di header).
   - Masukkan email `customer@eventra.com` (atau email akun yang Anda daftarkan) dan password `password123`.
   - Setelah berhasil masuk, Anda akan diarahkan ke beranda/katalog konser.

2. **Login sebagai Event Organizer (EO)**
   - Buka halaman **`/login`**.
   - Masukkan email `eo@eventra.com` dan password `password123` (atau akun EO baru yang **sudah di-ACC oleh Admin**).
   - Setelah berhasil masuk, Anda akan diarahkan ke **Panel EO** (`/organizer/dashboard`).
   - *Catatan:* Jika akun EO baru masih berstatus `pending` atau `rejected`, sistem akan menahan login dan menampilkan informasi status beserta tombol **Hubungi CP Admin**.

3. **Login sebagai Admin**
   - Buka halaman **`/login`**.
   - Masukkan email `admin@eventra.com` dan password `password123`.
   - Setelah berhasil masuk, Anda akan diarahkan ke **Panel Admin** (`/admin/dashboard`).

4. **Login sebagai Scanner (Petugas Gate)**
   - Buka halaman **`/scanner/login`** (atau klik **Masuk sebagai Scanner** di bagian bawah halaman `/login`).
   - Masukkan email/username petugas scanner beserta **Kode Akses Scanner** yang dibuat oleh EO di menu **Manajemen Scanner**.

---

### B. Cara Registrasi

1. **Registrasi Akun Customer**
   - Klik tombol **Daftar** di header atau buka **`/register`**.
   - Isi **Nama Lengkap** (tidak boleh mengandung angka), **Username** (opsional), **Nomor WhatsApp** (10–15 digit angka), **Email** (format email valid dengan `@`), dan **Password** (minimal 8 karakter).
   - Klik **Daftar Akun Customer** — akun langsung aktif dan otomatis masuk.
   - Sebelum memesan tiket, lengkapi **Tipe & Nomor Identitas** pada halaman **Profil Saya** (`/profile`).

2. **Registrasi Akun Event Organizer (EO)**
   - Buka halaman **`/register/organizer`** (tersedia di tautan **Daftar sebagai Event Organizer** pada footer atau **Daftar Event Organizer** di bagian bawah halaman `/register`).
   - Lengkapi 3 bagian formulir:
     1. **Data Penanggung Jawab & Kontak** (Nama PIC tanpa angka, Username, Nomor WhatsApp 10–15 digit, Email resmi EO).
     2. **Profil Perusahaan / Organisasi** (Nama Organisasi/PT, Alamat Kantor, Deskripsi Singkat Penyelenggara).
     3. **Keamanan Akun** (Password minimal 8 karakter & Konfirmasi Password).
   - Klik **Ajukan Pendaftaran EO**. Akun akan berstatus **Menunggu Persetujuan Admin**.
   - Setelah Admin menyetujui (**ACC EO**) di menu **Admin → Manajemen Pengguna**, EO dapat langsung login melalui `/login`.

---

## Alur Penggunaan Utama

### 1. Alur Customer (Pembeli Tiket)
1. Daftar melalui `/register` atau login di `/login`.
2. Lengkapi data profil di `/profile` (nama lengkap tanpa angka, email valid, nomor WhatsApp aktif 10–15 digit, tipe & nomor identitas) sebelum dapat memesan tiket.
3. Pilih konser dan kategori tiket, isi nama pemegang tiket, centang persetujuan **Syarat & Ketentuan**, lalu konfirmasi pesanan.
4. Selesaikan pembayaran pada halaman pembayaran sebelum batas waktu **15 menit** berakhir.
5. Setelah status transaksi **Lunas**, buka **E-Ticket** untuk menampilkan QR Code atau mencetak PDF.

### 2. Alur Event Organizer (EO)
1. Daftar melalui pintu khusus EO di `/register/organizer` (tersedia di footer & halaman registrasi).
2. Tunggu persetujuan (**ACC**) dari Admin sebelum dapat login (tersedia tautan **Hubungi CP Admin** jika membutuhkan validasi).
3. Setelah disetujui, login dan lengkapi profil EO jika belum lengkap, lalu buat konser beserta kategori & kuota tiketnya.
4. Pantau penonton, pendapatan per konser, dan kelola petugas **Scanner** melalui Panel EO.

### 3. Alur Admin
1. Login melalui `/login` menggunakan akun Admin.
2. Masuk ke menu **Pengguna** untuk memfilter dan menyetujui (**ACC EO**) atau menolak pendaftaran Event Organizer.
3. Masuk ke menu **Konser** untuk meninjau, memublikasikan, atau menolak konser yang diajukan EO.
4. Pantau seluruh transaksi dan pendapatan konser di dashboard Admin.

---

## Teknologi & Keamanan

- **Backend:** Laravel 13, PHP 8.4, Spatie Laravel Permission
- **Database:** PostgreSQL (Supabase) / SQLite (pengujian)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Vite
- **Payment Gateway:** Midtrans Snap API + Webhook signature verification
- **Keamanan Aplikasi:**
  - Validasi ketat di sisi frontend dan backend (`ValidPersonName`, `IndonesianPhoneNumber`, `email:rfc`, relasi `exists`, dan batas kuota/harga).
  - Perlindungan **CSRF**, **Eloquent Parameter Binding** (bebas SQL Injection), **Policy & Gate Authorization** (mencegah IDOR), serta **Middleware** (`organizer.approved`, `profile.complete`, `scanner.active`).
  - **Rate Limiting** pada login, scanner login, reset/ganti password, dan checkout/pembayaran.
  - **Security Headers** (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `X-XSS-Protection`).

---

## Menjalankan Proyek Secara Lokal

### Prasyarat
- **PHP** `>= 8.4` (dengan ekstensi `pdo_pgsql` / `pdo_sqlite` / `pdo_mysql`, `gd`, `mbstring`, `openssl`)
- **Composer**
- **Node.js** & **NPM**
- Database **PostgreSQL** (Supabase/lokal), **MySQL**, atau **SQLite**

### Langkah Instalasi & Menjalankan

1. **Clone repository dan masuk ke folder proyek:**
   ```bash
   git clone <url-repository-anda>
   cd PemesananTicketKonser_UAS
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur file konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan kredensial Midtrans Sandbox (`MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false`) pada file `.env`.

4. **Jalankan migrasi & seeder database:**
   ```bash
   php artisan migrate --seed
   ```
   *(Seeder akan membuat role `admin`, `organizer`, `customer`, `scanner` beserta akun demo di atas).*

5. **Build aset frontend (Tailwind CSS & Vite):**
   ```bash
   npm run build
   ```
   *(Atau gunakan `npm run dev` jika sedang dalam mode pengembangan).*

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

7. **Menjalankan pengujian otomatis (Pest):**
   ```bash
   php artisan test --compact
   ```

---

## Informasi Developer & Anggota Project

Project ini dikerjakan oleh tiga orang anggota dengan pembagian tugas per modul agar beban kerja seimbang dan setiap anggota bertanggung jawab penuh atas bagiannya:

| Nama | NIM | Peran & Modul |
| :--- | :--- | :--- |
| **NANGGALA YUDA PRATAMA** | `250441100081` | Project Manager, Fondasi Sistem, Perancang Alur dan fitur, Integrasi API & Modul Admin |
| **ZAINUL HASAN** | `250441100066` | Modul Event Organizer |
| **ROFIKOTUL KAMALIYA** | `250441100143` | Modul Customer & E-Ticket |

- **Kontak Maintainer:** [@anggaayudapp](https://www.instagram.com/anggaayudapp)
- **Kontak PM Eventr:** `nanggalayudhapratama81@gmail.com` | [WhatsApp Official](https://wa.me/6281232541973?s=t)

