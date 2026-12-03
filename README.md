# MeetSpace

MeetSpace adalah aplikasi web untuk mengelola pemesanan ruang rapat. Karyawan dapat melihat ruang dan membuat pemesanan; administrator mengelola ruang, meninjau akun karyawan, memproses pembayaran, dan menerbitkan pengumuman.

Repository: [grewoky/MeetSpaceLSP](https://github.com/grewoky/MeetSpaceLSP)

## Spesifikasi dan Dependensi

### Persyaratan sistem

| Komponen | Persyaratan proyek | Lingkungan yang diverifikasi |
|---|---|---|
| PHP | `^8.3` (PHP 8.3 atau lebih baru, di bawah 9.0) | 8.5.13 |
| Laravel | `^13.17` | 13.44.1 |
| Database | Driver PDO `mysql`; MySQL atau database kompatibel | Server MariaDB 10.4.32 |
| Node.js | Vite 8 memerlukan `^20.19.0` atau `>=22.12.0` | 22.20.0 |
| npm | Digunakan untuk memasang dependensi frontend; versi minimum tidak ditetapkan proyek | 10.7.0 |
| Composer | Digunakan untuk dependensi PHP; versi minimum tidak ditetapkan proyek | 2.11.3 |
| OS | Tidak ditetapkan dalam manifest | Lingkungan pengembangan Windows |
| Browser | Tidak ada versi minimum yang dikunci proyek; gunakan browser modern dengan dukungan JavaScript dan video HTML5 | Versi browser tidak dicatat |

Repository mengatur koneksi melalui driver Laravel `mysql`. Versi minimum MySQL/MariaDB belum ditetapkan secara eksplisit; versi server pada lingkungan yang diperiksa adalah MariaDB 10.4.32.

### Dependensi utama

Versi terpasang di bawah berasal dari lockfile dan pemeriksaan lingkungan; batas versi Composer/npm berasal dari manifest proyek.

| Area | Paket | Batas manifest → versi terpasang |
|---|---|---|
| Backend | `laravel/framework` | `^13.17` → 13.44.1 |
| Backend | `laravel/tinker` | `^3.0` → 3.2.0 |
| Frontend | `bootstrap` | `^5.3.9` → 5.3.9 |
| Frontend | `@popperjs/core` | `^2.11.8` → 2.11.8 |
| Frontend | `tailwindcss`, `@tailwindcss/vite` | `^4.0.0` → 4.3.5 |
| Build | `vite` | `^8.0.0` → 8.3.8 |
| Build | `laravel-vite-plugin` | `^3.1.0` → 3.2.1 |
| Pengembangan | `pestphp/pest` | `^5.3` → 5.3.7 |
| Pengembangan | `pestphp/pest-plugin-laravel` | `^5.0` → 5.0.1 |
| Pengembangan | `fakerphp/faker`, `mockery/mockery` | `^1.23` → 1.24.1; `^1.6` → 1.6.15 |
| Pengembangan | `laravel/pint`, `laravel/boost`, `laravel/pail`, `laravel/pao` | 1.32.3; 2.10.4; 1.3.0; 1.1.6 |

Tailwind tersedia pada konfigurasi build, tetapi stylesheet aplikasi saat ini menggunakan Bootstrap dan CSS khusus. Versi aktual dapat berubah ketika lockfile diperbarui.

## Diagram Kasus Penggunaan

![Diagram Use Case MeetSpace](docs/images/use-case-meetspace.png)

## Fitur dan Kegunaan

### a. Halaman utama dan akses

- Halaman Welcome di `/` (route `home`) dapat diakses tanpa login. Navbar sticky menampilkan tautan ke Beranda, Tentang Kami, Ruangan, dan Pengumuman, serta tombol Login dan Daftar.
- Navbar menggunakan Bootstrap collapse: menu tampil horizontal di desktop dan dapat dibuka atau ditutup melalui toggler pada tablet dan ponsel. Tautan section mengarah ke hero, informasi MeetSpace, pilihan ruangan, dan pengumuman terbaru.
- Welcome menampilkan maksimal enam ruangan dan enam pengumuman yang diambil langsung dari tabel `rooms` dan `announcements`. Ruangan berstatus `available` diprioritaskan; pengumuman diurutkan dari tanggal terbaru. Card menampilkan status, ringkasan, tanggal, dan gambar jika tersedia; empty state ditampilkan jika tabel tidak memiliki data.
- Pengunjung dapat melihat preview tanpa login. Tautan ke daftar lengkap mengikuti akses yang tersedia: pengunjung diarahkan ke login, sedangkan admin dan karyawan menuju halaman sesuai perannya. Landing page tidak menyediakan tombol booking langsung.
- Akun baru mendaftar sebagai karyawan dan menunggu persetujuan administrator.
- Middleware membatasi halaman berdasarkan autentikasi, peran, dan status akun.
- Logo Welcome menggunakan aset MeetSpace yang tersedia; hero menggunakan gambar poster. Halaman autentikasi menampilkan video pengiring.

### b. Autentikasi dan pemulihan akun

- Pendaftaran, login, logout, dan penggantian password.
- Lupa password mengirim tautan reset melalui mailer yang dikonfigurasi.
- Tautan reset berlaku selama 60 menit dan permintaan reset dibatasi 60 detik.
- Password disimpan menggunakan hashing Laravel.

### c. Manajemen ruang

- Administrator dapat membuat, memperbarui, menghapus, dan mengubah ketersediaan ruang.
- Data ruang mencakup nama, deskripsi, kapasitas, status, dan gambar.
- Gambar ruang dapat ditampilkan pada katalog dan halaman terkait.

### d. Pemesanan ruang

- Karyawan memilih ruang, tanggal, jam mulai, dan durasi.
- Jam mulai tersedia dari pukul 08.00; pemesanan dapat berakhir paling lambat pukul 22.00 WIB.
- Durasi pemesanan adalah 1–14 jam, selama masih berada dalam jam operasional.
- Tanggal dan waktu lampau ditolak berdasarkan zona waktu `Asia/Jakarta`.
- Pemesanan yang bertabrakan dengan booking berstatus `pending` atau `approved` ditolak; booking `rejected` tidak memblokir slot.
- Tarif dihitung di server sebesar Rp50.000 per jam dan nominal disimpan pada booking. Bukti serta nominal pembayaran dapat dilihat pada halaman terkait.

### e. Pembayaran

- Karyawan mengunggah bukti pembayaran untuk booking.
- Administrator dapat meninjau bukti dan memperbarui status pembayaran.
- Bukti pembayaran baru disimpan pada disk privat dan hanya disajikan melalui rute yang dilindungi.
- Nominal pada pembayaran yaitu 50.000 untuk 1 jam dan berlaku kelipatan.

### f. Pengumuman

- Administrator dapat membuat, memperbarui, dan menghapus pengumuman.
- Pengumuman dapat menyertakan gambar dan ditampilkan kepada pengguna aplikasi.

### g. Dashboard

- Dashboard karyawan menampilkan ringkasan serta booking miliknya.
- Dashboard administrator menyediakan ringkasan pengguna, booking, pembayaran, dan pengelolaan data.

## Alur Kerja Aplikasi

1. Pengunjung membuat akun karyawan.
2. Administrator meninjau dan menyetujui akun.
3. Karyawan login, memilih ruang yang tersedia, lalu menentukan tanggal, waktu mulai, dan durasi.
4. Server memvalidasi tanggal dan jam, ketersediaan ruang, status akun, bentrok jadwal, lalu menghitung nominal.
5. Karyawan menyelesaikan pembayaran sesuai instruksi aplikasi dan mengunggah bukti.
6. Administrator meninjau booking dan pembayaran, lalu memperbarui status.
7. Pengguna melihat perubahan status dan pengumuman pada halaman aplikasi.

## Peran Komponen Aplikasi

| Komponen | Tanggung jawab |
|---|---|
| `routes/web.php` | Mendefinisikan halaman dan middleware peran; route `home` mengambil preview pengumuman dan ruangan untuk Welcome. |
| `app/Http/Controllers/` | Menangani alur autentikasi, booking, pembayaran, ruang, pengumuman, dan dashboard. |
| `app/Http/Middleware/` | Membatasi akses berdasarkan login, peran, serta status akun. |
| `app/Models/` | Mendefinisikan model dan relasi Eloquent untuk pengguna, ruang, booking, pembayaran, dan pengumuman. |
| `database/migrations/` | Mendefinisikan struktur dan perubahan skema database. |
| `database/seeders/` | Menyiapkan data awal dan akun administrator dari konfigurasi lingkungan. |
| `resources/views/` | Menyediakan halaman Blade pengguna/admin, autentikasi, serta landing page publik dan card preview-nya. |
| `resources/css/`, `resources/js/` | Menyimpan stylesheet dan JavaScript Vite, termasuk gaya landing page serta interaksi navbar Bootstrap. |
| `public/` | Menyimpan entry point dan aset statis publik aplikasi. |
| `storage/` | Menyimpan file unggahan dan data runtime; isi lokal umumnya tidak masuk Git. |
| `tests/Feature/` | Menguji perilaku aplikasi melalui request dan interaksi Laravel. |
| `.env` | Konfigurasi lokal, seperti koneksi database, mailer, dan kredensial; jangan commit file ini. |

Secara umum, request masuk melalui route dan middleware, diproses controller, berinteraksi dengan model/database atau storage, lalu menghasilkan respons melalui view. Validasi penting dan perhitungan nominal dilakukan di server, bukan hanya mengandalkan nilai dari browser.

## Struktur Database

| Tabel | Isi dan relasi utama |
|---|---|
| `users` | Identitas pengguna, email, password, peran, dan status pendaftaran. Email unik. |
| `rooms` | Informasi ruang, kapasitas, status, dan gambar. |
| `bookings` | Relasi pengguna dan ruang, tanggal, jam mulai/selesai, status, serta `amount` yang nullable untuk kompatibilitas data lama. |
| `payments` | Booking terkait, nominal, status, dan informasi bukti pembayaran. |
| `announcements` | Konten pengumuman dan gambar opsional. |
| Tabel Laravel | Tabel pendukung untuk reset password, session, cache, dan antrean sesuai migrasi/configurasi proyek. |

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : creates
    ROOMS ||--o{ BOOKINGS : reserves
    BOOKINGS ||--o{ PAYMENTS : records

    USERS {
        bigint id PK
        string email UK
        string role
        string registration_status
    }
    ROOMS {
        bigint id PK
        string name
        unsignedInteger capacity
        string status
    }
    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint room_id FK
        date booking_date
        time start_time
        time end_time
        decimal amount "nullable"
        string status
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        decimal amount
        string payment_proof "nullable"
        string status
    }
    ANNOUNCEMENTS {
        bigint id PK
        string title
        text content
        string image "nullable"
    }
```

Diagram menggambarkan foreign key pada database. `Booking hasOne Payment` adalah konvensi model aplikasi, tetapi karena `payments.booking_id` belum unik, database secara teknis masih mengizinkan lebih dari satu payment untuk booking yang sama.

Di tingkat model, `User` dan `Room` memiliki banyak booking (`hasMany`), sedangkan `Booking` terkait kembali ke user/ruang (`belongsTo`) dan mendefinisikan `hasOne Payment`. Foreign key pada `bookings.user_id` dan `room_id` menghapus booking terkait ketika parent dihapus; foreign key payment menghapus payment saat booking dihapus.

## Instalasi dan Konfigurasi

### 1. Siapkan dependensi

Pasang PHP beserta ekstensi yang dibutuhkan Laravel, Composer, Node.js/npm, dan MySQL atau MariaDB yang dapat diakses melalui PDO.

### 2. Clone repository

```bash
git clone https://github.com/grewoky/MeetSpaceLSP.git
cd MeetSpaceLSP
```

### 3. Pasang package dan buat konfigurasi lokal

```bash
composer install
npm ci
```

Salin `.env.example` sebagai `.env`.

PowerShell:

```powershell
Copy-Item .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

Buat database kosong, misalnya:

```sql
CREATE DATABASE meetspace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Isi konfigurasi database di `.env` dengan nilai lingkungan lokal:

```dotenv
APP_NAME=MeetSpace
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=meetspace
DB_USERNAME=<username-database>
DB_PASSWORD=<password-database>
```

Gunakan kredensial lokal yang sesuai; jangan menaruh password database atau secret lain di repository.

### 4. Siapkan key, database, dan akun admin

```bash
php artisan key:generate
php artisan migrate
```

Seeder administrator membaca `ADMIN_EMAIL` dan `ADMIN_PASSWORD`. Atur keduanya di `.env` sebelum menjalankan seeder; password minimal 12 karakter.

```dotenv
ADMIN_EMAIL=<email-admin>
ADMIN_PASSWORD=<password-kuat-minimal-12-karakter>
```

Lalu jalankan:

```bash
php artisan db:seed
php artisan storage:link
```

`DatabaseSeeder` memanggil `AdminSeeder`; seeder menggunakan `updateOrCreate`, jadi jalankan dengan konfigurasi admin yang memang dikehendaki.

### 5. Jalankan aplikasi

Jalankan setiap proses pada terminal terpisah:

```bash
php artisan serve
```

```bash
npm run dev
```

Buka URL lokal yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`. Untuk membangun aset produksi:

```bash
npm run build
```

`APP_DEBUG=true` hanya untuk pengembangan lokal. Nonaktifkan debug dan gunakan secret yang dikelola dengan aman pada lingkungan produksi.

## Konfigurasi Email

Mailer pada `.env.example` menggunakan `log`, sehingga email reset tidak dikirim ke inbox sungguhan secara default. Untuk mengirim email, atur mailer SMTP sesuai penyedia email, misalnya:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=<tls-ssl-atau-kosong-sesuai-provider>
MAIL_HOST=<host-smtp>
MAIL_PORT=<port-smtp>
MAIL_USERNAME=<username-smtp>
MAIL_PASSWORD=<password-atau-app-password>
MAIL_FROM_ADDRESS=<alamat-pengirim>
MAIL_FROM_NAME="${APP_NAME}"
```

Gunakan placeholder di atas sebagai panduan, bukan kredensial literal. Simpan password SMTP/app password hanya pada `.env` lokal atau secret manager. Pengaturan DNS, reputasi pengirim, dan delivery bergantung pada penyedia email dan belum diverifikasi sebagai konfigurasi produksi.

## Multimedia dan Penyimpanan File

- Gambar ruang dan pengumuman menggunakan disk publik Laravel. Jalankan `php artisan storage:link` agar file publik dapat diakses melalui `public/storage`.
- Bukti pembayaran baru menggunakan disk lokal privat di `storage/app/private/payments/`; akses file melewati rute administrator yang dilindungi, bukan tautan publik langsung.
- Validasi gambar ruang, pengumuman, dan bukti pembayaran menerima JPG/JPEG, PNG, atau WebP dengan ukuran maksimum 2 MB.
- Halaman autentikasi memakai video MP4 lokal; halaman Welcome menggunakan poster gambar. Pastikan aset yang dirujuk tersedia di `public/`.
- Upload disimpan pada filesystem lokal secara default. Untuk deployment dengan filesystem ephemeral atau banyak instance, atur storage persisten/object storage dan backup secara terpisah.

## Pengujian Aplikasi

Jalankan test suite:

```bash
php artisan test
```

Konfigurasi test memakai SQLite in-memory agar test tidak menulis ke database pengembangan. Cakupan yang tersedia meliputi autentikasi dan status pendaftaran/akses, reset password, seeder administrator, proses booking termasuk validasi waktu dan bentrok, pembayaran/bukti pembayaran, dashboard administrator, navigasi sidebar, serta landing page publik—termasuk preview database, empty state, tautan navbar, dan route daftar sesuai role.

Hasil pemeriksaan terakhir pada lingkungan pengembangan: **50 test passed, 336 assertions**. Hasil ini adalah hasil automated test, bukan klaim bahwa UAT formal atau pengujian lintas browser/produksi telah dilakukan.

Checklist UAT manual yang dapat dijalankan:

1. Akses Welcome tanpa login; periksa preview ruangan/pengumuman, tautan anchor, serta toggler navbar pada desktop dan ponsel.
2. Daftar akun karyawan, pastikan belum dapat mengakses fitur yang membutuhkan persetujuan.
3. Setujui akun melalui admin, lalu login sebagai karyawan.
4. Buat booking dengan durasi berbeda; coba tanggal lampau dan jadwal yang bertabrakan.
5. Unggah bukti pembayaran, lalu periksa status dan akses bukti sebagai karyawan serta admin.
6. Buat pengumuman dan ruang dengan gambar, lalu periksa tampilan di Welcome serta halaman terkait.
7. Uji tautan reset password dengan mailer yang dikonfigurasi.

## Repository dan Struktur Project

```text
app/
  Http/Controllers/       Controller aplikasi
  Http/Middleware/        Middleware autentikasi dan otorisasi
  Models/                 Model Eloquent
database/
  factories/              Factory untuk test/data contoh
  migrations/             Skema dan perubahan database
  seeders/                Seeder data awal
docs/
  diagrams/               Sumber diagram PlantUML
  images/                 Hasil render diagram
public/                   Entry point dan aset publik
resources/
  css/                    Stylesheet
  js/                     JavaScript
  views/                  Template Blade
routes/                   Definisi route Laravel
storage/                  File runtime dan unggahan lokal
tests/
  Feature/                Test perilaku aplikasi
```

File konfigurasi penting: `composer.json`/`composer.lock`, `package.json`/`package-lock.json`, `vite.config.js`, `phpunit.xml`, dan `.env.example`. File `.env` berisi konfigurasi privat dan tidak boleh dimasukkan ke repository.

## Batasan dan Pengembangan Selanjutnya

### Batasan yang diketahui

- Belum ada deployment produksi atau hasil UAT formal yang diverifikasi dalam repository.
- Kapasitas ruang disimpan sebagai informasi ruang; alur booking saat ini tidak mencatat jumlah peserta untuk membandingkannya dengan kapasitas.
- Status pembayaran ditinjau administrator secara manual; integrasi payment gateway/QRIS otomatis belum tersedia.
- Relasi `Booking hasOne Payment` belum diperkuat constraint unik pada database.
- Upload memakai storage lokal secara default; kebutuhan storage persisten, backup, dan akses lintas-instance perlu ditangani sebelum produksi.
- Pengujian database utama memakai SQLite in-memory; perilaku konkurensi dan integrasi khusus MySQL/MariaDB perlu diuji pada server target.

### Arah pengembangan

- Tambahkan jumlah peserta dan validasi terhadap kapasitas ruang.
- Tegakkan aturan satu payment per booking pada database melalui perubahan skema yang aman terhadap data yang sudah ada.
- Tambahkan integrasi pembayaran, notifikasi status, dan rekonsiliasi yang sesuai kebutuhan.
- Siapkan object storage privat, kebijakan retensi, serta backup untuk file dan database.
- Lakukan UAT, pengujian konkurensi pada database target, dan verifikasi konfigurasi email sebelum deployment.
