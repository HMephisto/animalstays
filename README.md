# AnimalStays

AnimalStays adalah aplikasi web pemesanan penginapan hewan peliharaan berbasis Laravel. Aplikasi menyediakan katalog kamar, panel pelanggan untuk mengelola hewan dan pemesanan, serta panel admin untuk mengelola operasional penginapan.

## Fitur

- **Pengunjung:** melihat daftar dan detail kamar, melakukan registrasi, dan masuk ke aplikasi.
- **Pelanggan:** menambah, mengubah, dan menghapus data hewan peliharaan; membuat pemesanan; melihat daftar dan detail pemesanan; serta membatalkan pemesanan sesuai ketentuan aplikasi.
- **Admin:** mengakses dasbor, mengelola kamar, melihat dan menghapus pemesanan, memperbarui status pemesanan, serta melihat daftar dan detail pelanggan.
- **Kontrol akses:** pemisahan akses berdasarkan peran admin dan pelanggan.

## Teknologi

- PHP 8.1 atau lebih baru yang kompatibel dengan dependensi proyek.
- Laravel 10.
- MySQL.
- Bootstrap 5.3 dan Sass.
- Vite 5 untuk pengembangan dan build aset frontend.

## Prasyarat

Siapkan PHP beserta ekstensi yang dibutuhkan Laravel, Composer, Node.js 18 atau lebih baru yang kompatibel dengan Vite 5, npm, dan MySQL. XAMPP dapat digunakan untuk menyediakan PHP dan MySQL. Pastikan perintah `php`, `composer`, dan `npm` dapat dijalankan dari terminal.

## Instalasi Lokal

Contoh perintah berikut menggunakan **PowerShell**. Jalankan dari direktori proyek, misalnya `D:\Xampp\htdocs\animalstays`.

1. **Pasang dependensi dan siapkan konfigurasi awal.**

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   composer install
   npm ci
   ```

   Untuk instalasi baru yang belum memiliki `.env`, jalankan:

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Jangan menimpa `.env` atau membuat ulang kunci aplikasi pada instalasi yang sudah digunakan.

2. **Siapkan basis data.**

   Aktifkan MySQL, lalu buat basis data kosong bernama `animalstays`, misalnya melalui phpMyAdmin. Sesuaikan konfigurasi berikut di `.env` dengan kredensial MySQL lokal:

   ```dotenv
   # Lokasi berkas: D:\Xampp\htdocs\animalstays\.env
   APP_URL=http://localhost:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=animalstays
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Contoh tersebut menggunakan konfigurasi lokal XAMPP; gunakan kredensial yang sesuai dengan lingkungan Anda. Jangan unggah berkas `.env` ke repositori.

3. **Buat tabel basis data.**

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   php artisan migrate
   ```

4. **Buat tautan penyimpanan publik.**

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   php artisan storage:link
   ```

   Perintah ini membuat tautan `public/storage` ke `storage/app/public` agar berkas pada penyimpanan publik, seperti foto kamar yang diunggah, dapat diakses melalui browser. Jika tautan sudah tersedia, tidak perlu dibuat ulang. Jika Windows menolak pembuatan tautan karena izin, aktifkan Developer Mode atau jalankan terminal sebagai administrator, lalu ulangi perintah tersebut.

5. **Jalankan aplikasi.**

   Jalankan Laravel pada terminal pertama:

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   php artisan serve
   ```

   Jalankan Vite pada terminal kedua:

   ```powershell
   # Direktori kerja: D:\Xampp\htdocs\animalstays
   npm run dev
   ```

   Biarkan kedua terminal berjalan, lalu buka [http://localhost:8000](http://localhost:8000).

## Build Aset Final

Untuk menjalankan aplikasi lokal dengan aset hasil build tanpa server pengembangan Vite, hentikan `npm run dev`, lalu jalankan:

```powershell
# Direktori kerja: D:\Xampp\htdocs\animalstays
npm run build
php artisan serve
```

Setelah build selesai, akses aplikasi melalui [http://localhost:8000](http://localhost:8000). Jalankan ulang `npm run build` setiap kali aset frontend diubah. Langkah ini merupakan build aset, bukan panduan deployment produksi.

## Halaman Utama

| Halaman | Alamat | Akses |
| --- | --- | --- |
| Beranda | `/` | Publik |
| Daftar kamar | `/rooms` | Publik |
| Registrasi | `/register` | Pengunjung yang belum masuk |
| Login | `/login` | Pengunjung yang belum masuk |
| Hewan peliharaan | `/pets` | Pelanggan |
| Pemesanan | `/bookings` | Pelanggan |
| Dasbor admin | `/admin` | Admin |

## Pemecahan Masalah

- **Foto unggahan tidak muncul:** pastikan `php artisan storage:link` sudah dijalankan, berkas foto tersedia di `storage/app/public`, dan `APP_URL` sesuai dengan alamat aplikasi.
- **Koneksi basis data gagal:** pastikan MySQL aktif, basis data sudah dibuat, dan konfigurasi `DB_*` di `.env` sudah benar.
- **Perubahan konfigurasi belum terbaca:** jalankan `php artisan config:clear` setelah memperbarui `.env`.
- **Aset CSS atau JavaScript tidak termuat:** jalankan `npm run dev` selama pengembangan atau `npm run build` untuk menggunakan aset hasil build.
