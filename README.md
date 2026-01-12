# PSB SMA Gembala Baik

Aplikasi **Penerimaan Siswa Baru (PSB)** berbasis web menggunakan **Laravel** untuk SMA Gembala Baik Tahun Ajaran **2026 / 2027**.

Project ini dibuat sebagai **Proyek Uji Kompetensi Keahlian (UKK)** pada skema **Junior Web Developer**.

## 🎯 Tujuan Project (UKK)

-   Menerapkan konsep **CRUD Laravel**
-   Mengimplementasikan **validasi form**
-   Mengelola **upload file**
-   Menghubungkan aplikasi dengan **database MySQL**
-   Membuat antarmuka web yang rapi dan fungsional

## ✨ Fitur Utama

-   Form pendaftaran siswa baru
-   Validasi data server-side
-   Upload pas foto & bukti pembayaran
-   Penyimpanan data ke database
-   Feedback error & sukses menggunakan SweetAlert
-   UI sederhana dan responsif (Bootstrap)

## 🛠️ Teknologi

-   Laravel
-   PHP
-   MySQL
-   Blade Template
-   Bootstrap
-   SweetAlert2

## 📋 Alur Pendaftaran

1. Calon siswa mengisi form PSB
2. Sistem memvalidasi data
3. File disimpan ke storage
4. Data pendaftar disimpan ke database
5. Notifikasi berhasil / gagal ditampilkan

## 📁 Struktur Penting

-   `app/Models/Registrant.php` → Model pendaftar
-   `app/Http/Controllers/RegistrantController.php` → Logic pendaftaran
-   `database/migrations/` → Struktur tabel registrant
-   `resources/views/` → Tampilan form PSB
-   `routes/web.php` → Routing aplikasi

## 🚀 Instalasi Singkat

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
