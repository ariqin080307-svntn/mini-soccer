Website pemesanan lapangan minisoccer (Laravel 13 + MySQL + Bootstrap 5).

## Setup (lokal)

1. `composer install`
2. Buat database kosong `minisoccer` di MySQL (XAMPP / phpMyAdmin).
3. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` bila perlu.
4. `php artisan key:generate` (jika APP_KEY kosong)
5. `php artisan migrate --seed`
6. `php artisan serve` lalu buka http://localhost:8000

Login admin: **admin@minisoccer.test** / **admin123**

## Cara cepat (Windows)

Jalankan `jalankan.bat` (klik dua kali). Skrip akan memasang dependensi, menyiapkan database, menyalakan server localhost, lalu menyalakan Cloudflare Tunnel dan menampilkan URL publiknya. MySQL di XAMPP harus menyala dulu.

## Fitur

- **Halaman publik:** beranda daftar lapangan, form pesan lapangan dengan estimasi total otomatis.
- **Login admin:** area `/admin` hanya bisa diakses setelah login.
- **Dashboard admin:** ringkasan jumlah lapangan, booking hari ini, pending, dan pendapatan.
- **CRUD lapangan dan booking** (admin). Lapangan yang masih punya booking tidak bisa dihapus.
- **Aturan booking:** total harga = harga per jam × durasi; jadwal yang bentrok di lapangan sama ditolak; booking dari publik selalu berstatus pending.
- **Responsive** untuk HP dan desktop.
