# DonasiPeduli — Modul Bank & Rekening Donasi (Laravel)

Aplikasi Laravel untuk mengelola rekening bank dan e-wallet penerima donasi. Tampilan mengikuti file HTML/CSS dari tugas yang diberikan, dengan backend Laravel dan database MySQL.

## Fitur
- Menampilkan total rekening, rekening aktif, dan jenis pembayaran.
- Menambah rekening baru.
- Mengedit data rekening.
- Menghapus rekening dengan konfirmasi.
- Mencari berdasarkan nama bank, nomor rekening, atau pemilik.
- Validasi input dan penyimpanan permanen di MySQL.
- Data contoh BCA, BRI, dan DANA melalui seeder.

## Persyaratan
- PHP 8.2 atau lebih baru dan ekstensi PHP standar Laravel.
- Composer 2.
- MySQL/MariaDB (misalnya dari XAMPP).

## Instalasi di Windows (XAMPP + VS Code)
1. Extract ZIP ini.
2. Buka folder `donasipeduli-laravel` di VS Code.
3. Jalankan Apache dan MySQL dari XAMPP.
4. Buka phpMyAdmin (`http://localhost/phpmyadmin`) lalu buat database bernama `donasipeduli` dengan collation `utf8mb4_unicode_ci`.
5. Buka terminal pada folder project dan jalankan:

   ```bash
   composer install
   ```

6. Salin `.env.example` menjadi `.env` (Windows CMD: `copy .env.example .env`; PowerShell: `Copy-Item .env.example .env`).
7. Pastikan konfigurasi database di `.env` seperti berikut:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=donasipeduli
   DB_USERNAME=root
   DB_PASSWORD=
   ```

8. Jalankan perintah:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

9. Buka `http://127.0.0.1:8000`.

## Catatan
- `composer install` mengunduh framework Laravel dan dependensinya. Folder `vendor` tidak disertakan dalam ZIP agar ukuran paket tetap ringan.
- Jika database sudah pernah dimigrasikan dan ingin mengulang dari awal dengan data contoh, gunakan `php artisan migrate:fresh --seed`. Perintah ini menghapus seluruh tabel aplikasi pada database tersebut.
- Data rekening contoh hanya untuk demonstrasi tugas, bukan rekening pembayaran sungguhan.
