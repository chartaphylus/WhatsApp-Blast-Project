# Web Admin (Dashboard Pengelolaan)

Ini adalah aplikasi web berbasis Laravel yang berfungsi sebagai dashboard atau antarmuka admin untuk mengelola pengiriman pesan, kontak, dan kampanye blast WhatsApp. Sistem ini akan berkomunikasi dengan `wa-engine` melalui API untuk mengeksekusi pengiriman pesan.

## Sistem dan Teknologi
- **PHP & Laravel**: Framework utama aplikasi.
- **Database (MySQL/PostgreSQL)**: Untuk menyimpan data kontak, riwayat pesan, dan pengaturan.
- **Vite & Frontend Stack**: Untuk assets dan tampilan user interface (UI).
- **Composer**: Dependency manager untuk PHP.
- **NPM**: Dependency manager untuk frontend assets.

## Cara Instalasi dan Menjalankan

1. **Persyaratan Sistem**: Pastikan PHP, Composer, Node.js, dan database server (misal MySQL) sudah terinstall.
2. Masuk ke direktori `web-admin`:
   ```bash
   cd web-admin
   ```
3. Install PHP dependencies menggunakan Composer:
   ```bash
   composer install
   ```
4. Install NPM dependencies untuk frontend:
   ```bash
   npm install
   ```
5. Buat salinan konfigurasi environment:
   ```bash
   cp .env.example .env
   ```
6. Buka file `.env` dan atur konfigurasi koneksi database Anda (DB_DATABASE, DB_USERNAME, DB_PASSWORD).
7. Generate application key:
   ```bash
   php artisan key:generate
   ```
8. Jalankan migrasi database untuk membuat tabel-tabel yang dibutuhkan:
   ```bash
   php artisan migrate
   ```
9. Build assets frontend (jika diperlukan untuk production) atau jalankan vite dev server:
   ```bash
   npm run build # atau npm run dev
   ```
10. Jalankan local development server Laravel:
    ```bash
    php artisan serve
    ```
11. Akses aplikasi melalui browser di URL yang diberikan (biasanya `http://localhost:8000`).
