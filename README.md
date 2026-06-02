# Auth Demo - Kustomisasi Laravel Breeze (Multi-Role & Validasi No. HP)

Proyek ini adalah tugas praktikum untuk kustomisasi sistem autentikasi bawaan Laravel Breeze dengan menambahkan fitur pengelolaan nomor handphone, validasi ketat, serta implementasi sistem _multi-role_ (User & Admin) menggunakan _middleware_ kustom.

## Fitur Utama

1. **Tugas Mandiri 1: Tambah Kolom & Tampilan No. HP**
    - Menambahkan field `no_hp` pada tabel `users`.
    - Menampilkan data No. HP di halaman Dashboard setelah user berhasil login.
2. **Tugas Mandiri 2: Modifikasi Form Register & Edit Profil**
    - Menyediakan input No. HP pada form registrasi awal.
    - Menyediakan input No. HP pada halaman _Update Profile Information_ agar pengguna bisa mengubah nomor mereka sewaktu-waktu.
3. **Tugas Mandiri 3: Validasi Keamanan Ketat**
    - Field `no_hp` bersifat wajib (`required`).
    - Hanya menerima inputan berupa angka (`numeric`).
    - Panjang karakter minimal 10 digit (`min_digits:10`).
4. **Fitur Tambahan: Sistem Multi-Role (User & Admin)**
    - Menambahkan kolom `role` di database dengan default value `user`.
    - Membuat kustom _middleware_ `IsAdmin` untuk mengamankan rute admin.
    - Menyediakan Dashboard khusus Admin pada rute `/admin/dashboard`.

## Pengembang

- **Nama:** Ahmad Raka Alkindi

## Prasyarat (Prerequisites)

Sebelum menjalankan proyek ini secara lokal, pastikan Anda sudah memasang:

- PHP >= 8.1
- Composer
- XAMPP (MySQL)
- NodeJS & NPM

## Langkah-Langkah Instalasi Lokal

1. **Clone Repositori**
    ```bash
    git clone [https://github.com/USERNAME_LU/auth-demo.git](https://github.com/USERNAME_LU/auth-demo.git)
    cd auth-demo
    ```
2. Install Dependensi PHP & JavaScript
   composer install
   npm install && npm run dev

3. Konfigurasi Environment
    - Salin file .env.example menjadi .env
      cp .env.example .env
    - Sesuaikan konfigurasi database Anda di file .env:
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=laravel
      DB_USERNAME=root
      DB_PASSWORD=

4. Generate Application Key
   php artisan key:generate

5. Jalankan Migrasi Database
   php artisan migrate

6. Jalankan Server Lokal
   php artisan serve
   Akses proyek melalui browser di: http://127.0.0.1:8000

## Akun Pengujian Admin

Untuk menguji fitur Admin:

1. Daftarkan akun baru di halaman /register.
2. Buka phpMyAdmin, cari tabel users di database Anda.
3. Ubah kolom role pada akun tersebut dari user menjadi admin.
4. Akses rute khusus admin di: http://127.0.0.1:8000/admin/dashboard
