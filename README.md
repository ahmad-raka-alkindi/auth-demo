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

## Anggota Kelompok / Pengembang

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
