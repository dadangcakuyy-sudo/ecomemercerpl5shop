# TokoKu — E-Commerce PHP + MySQL + Bootstrap

## Cara Instalasi (XAMPP / Laragon)
1. Salin folder `ecomemercerpl5shop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache & MySQL.
3. Buka phpMyAdmin → **Import** → pilih `database.sql` (otomatis membuat database `toko_online`).
4. Cek `config.php` (DB_USER/DB_PASS, dan `BASE_URL` = nama folder, mis. `/ecomemercerpl5shop`).
5. Buka `http://localhost/ecomemercerpl5shop/`.

## Akun Demo
| Peran | Email | Password |
|---|---|---|
| Admin | admin@toko.com | admin123 |
| User | user@toko.com | user123 |

**Segera ganti password admin setelah login pertama** (Admin → Pengguna → Edit).

## Catatan
- Butuh PHP ≥ 7.4 dengan ekstensi `pdo_mysql` dan `fileinfo`.
- Bootstrap dimuat via CDN, jadi perlu koneksi internet saat membuka halaman.
- Folder `uploads/` harus dapat ditulis oleh web server.
- Jika dipasang di root domain, ubah `BASE_URL` menjadi `''`.
- Detail kebutuhan dan arsitektur ada di `PRD.md`.
