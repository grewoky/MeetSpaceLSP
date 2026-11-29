# MeetSpace

MeetSpace adalah aplikasi web untuk mengelola ruang meeting dan mengajukan pemesanan oleh karyawan. Admin mengelola ruang, pendaftaran, pemesanan, pembayaran, dan pengumuman.

## Teknologi

- PHP `^8.3` dan Laravel `^13.17` (versi terpasang saat pengembangan: Laravel 13.44.1).
- MySQL sebagai basis data aplikasi.
- Blade, Bootstrap 5.3.9, JavaScript, dan Vite 8.3.8.
- Pest untuk pengujian.
- Git dan GitHub untuk version control.

Dependensi PHP dan JavaScript tercantum di [composer.json](composer.json) dan [package.json](package.json). Aplikasi tidak memerlukan payment gateway; pembayaran saat ini dikonfirmasi secara manual melalui QRIS dan unggahan bukti.

## Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi yang diminta Laravel.
- Composer.
- Node.js dan npm yang kompatibel dengan Vite 8.
- MySQL dan server web PHP.

## Instalasi lokal

1. Klon repository dan masuk ke direktori project.
2. Pasang dependensi:

   ```powershell
   composer install
   npm install
   ```

3. Salin `.env.example` menjadi `.env`, lalu isi konfigurasi aplikasi dan MySQL. Contoh PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   Pastikan database `meetspace` sudah dibuat. Jangan mengisi atau mengirim kredensial rahasia ke Git.

4. Atur kredensial Admin sebelum menjalankan seeder:

   ```dotenv
   ADMIN_EMAIL=admin@perusahaan.test
   ADMIN_PASSWORD=ganti-dengan-kata-sandi-kuat-minimal-12-karakter
   ```

   Seeder menolak email yang tidak valid atau kata sandi kurang dari 12 karakter. Kredensial Admin tidak lagi disediakan sebagai nilai bawaan di source code.

5. Siapkan aplikasi dan basis data:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

   Jalankan perintah migrasi hanya setelah memeriksa koneksi dan target database. Jangan gunakan `migrate:fresh` pada database yang berisi data.

6. Jalankan aplikasi dan Vite pada terminal terpisah:

   ```powershell
   php artisan serve
   npm run dev
   ```

Buka URL lokal yang ditampilkan Artisan. Untuk lingkungan produksi, atur `APP_ENV=production`, `APP_DEBUG=false`, gunakan HTTPS, rahasiakan `.env`, dan siapkan backup serta prosedur deployment sebelum cutover.

## Alur aplikasi

### Karyawan

1. Daftar akun; akun baru menunggu persetujuan Admin.
2. Periksa status pendaftaran menggunakan alamat email dan kata sandi yang sama melalui tautan **Periksa status pendaftaran**.
3. Setelah disetujui, masuk untuk melihat ruang, mengajukan pemesanan, memantau status, melihat pengumuman, dan mengirim bukti pembayaran.

### Admin

- Menyetujui atau menolak pendaftaran karyawan.
- Mengelola ruang meeting dan pengumuman.
- Menyetujui atau menolak pemesanan dan pembayaran.
- Melihat bukti pembayaran melalui route Admin yang memerlukan autentikasi dan otorisasi.

Percobaan login dan pemeriksaan status pendaftaran dibatasi enam kali per menit untuk kombinasi email dan alamat IP.

## Aturan dan batasan fitur saat ini

- Pemesanan berlangsung selama dua jam; sistem menolak tanggal lampau, jam mulai yang sudah lewat, dan jadwal yang bertabrakan dengan pemesanan menunggu persetujuan atau disetujui.
- Pembayaran menggunakan QRIS statis. Nominal yang ditetapkan aplikasi saat ini Rp50.000; Admin memverifikasi bukti secara manual.
- Foto ruang dan pengumuman merupakan aset publik. Bukti pembayaran baru disimpan pada disk privat dan hanya disajikan melalui route Admin.
- Bukti pembayaran yang diunggah sebelum perubahan penyimpanan privat mungkin masih berada di `storage/app/public/payments`. File lama tersebut tetap dapat diakses melalui URL publik sampai dipindahkan secara terkontrol; buat backup dan batasi aksesnya sebelum pemindahan.
- Video landing/auth memakai aset lokal di `public/videos/meeting-room.mp4`, dengan poster di `public/images/meeting-room-poster.jpg`.
- Pembaruan status tidak menggunakan WebSocket atau mekanisme real-time; pengguna memuat ulang halaman untuk melihat perubahan.

## Pengujian dan pemeriksaan

Jalankan pengujian:

```powershell
php artisan test
```

Konfigurasi PHPUnit menggunakan SQLite in-memory agar pengujian tidak menulis ke database MySQL aplikasi. Uji transaksi dan `lockForUpdate()` tetap perlu diverifikasi terhadap MySQL/InnoDB sebelum menyimpulkan perilaku konkurensi produksi.

Bangun aset frontend:

```powershell
npm run build
```

Pengujian otomatis bukan pengganti UAT oleh pengguna. Catat skenario, hasil, temuan, dan persetujuan pengguna secara terpisah untuk bukti UAT.

## Peta kode

- Route web: [routes/web.php](routes/web.php).
- Controller: [app/Http/Controllers](app/Http/Controllers).
- Model: [app/Models](app/Models).
- Skema basis data: [database/migrations](database/migrations).
- Tampilan Blade: [resources/views](resources/views).
- CSS dan JavaScript: [resources/css](resources/css) dan [resources/js](resources/js).
- Seeder Admin: [database/seeders/AdminSeeder.php](database/seeders/AdminSeeder.php).
- Konfigurasi kredensial seeder: [config/meetspace.php](config/meetspace.php).

## Kesiapan demonstrasi kompetensi

Kode aplikasi dapat menjadi bukti pendukung untuk autentikasi dan otorisasi, CRUD, validasi, penggunaan SQL melalui Eloquent, algoritma pemeriksaan konflik pemesanan, pemrograman multimedia, pengelolaan dependensi, serta pesan kesalahan dan status. Bukti kode saja tidak membuktikan seluruh unit kompetensi.

Siapkan bukti tambahan yang relevan untuk instruksi asesor, khususnya:

- rencana dan catatan cutover, konfigurasi deployment aman, serta pemantauan resource;
- skenario dan hasil UAT, umpan balik pengguna, dan tindak lanjut;
- demonstrasi debugging, analisis dampak perubahan, dan pengujian pada MySQL;
- analisis skalabilitas dan uji konkurensi yang terukur;
- artefak manajemen ruang lingkup, integrasi, dan kualitas proyek;
- demonstrasi khusus pemrograman paralel atau real-time jika diminta.

Pemetaan akhir terhadap 18 unit kompetensi harus mengikuti dokumen skema dan instrumen asesmen LSP yang digunakan asesor. Aplikasi ini belum mengimplementasikan fitur real-time, dan repository saja tidak membuktikan kegiatan cutover, pemantauan produksi, UAT formal, atau manajemen proyek.
