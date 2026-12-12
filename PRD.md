# Product Requirements Document (PRD)
## TokoKu — Aplikasi Web E-Commerce Penjualan

| | |
|---|---|
| Versi | 1.0 |
| Tanggal | 7 Desember 2026 |
| Status | Siap implementasi (MVP) |

## 1. Ringkasan
TokoKu adalah aplikasi web e-commerce sederhana untuk menjual produk secara online. Pengunjung dapat menelusuri produk, memasukkan ke keranjang, dan memesan; admin mengelola produk, kategori, pesanan, dan pengguna melalui dashboard.

## 2. Tujuan & Metrik Keberhasilan
| Tujuan | Indikator |
|---|---|
| Menyediakan etalase produk online yang mudah dipakai | Pengguna dapat menyelesaikan checkout dalam ≤ 5 langkah |
| Memudahkan admin mengelola toko | Semua data utama dapat di-CRUD tanpa menyentuh database |
| Aman dan stabil untuk skala toko kecil | Tidak ada celah SQL Injection/XSS/CSRF umum; stok akurat |

## 3. Ruang Lingkup
**Termasuk (MVP):** autentikasi, katalog, keranjang, checkout, riwayat pesanan, dashboard admin, CRUD produk/kategori/pengguna, manajemen status pesanan.
**Di luar cakupan:** payment gateway, ongkos kirim otomatis, notifikasi email/WhatsApp, ulasan produk, kupon, multi-gambar produk.

## 4. Peran Pengguna
| Peran | Hak akses |
|---|---|
| Pengunjung (guest) | Lihat produk, cari/filter, keranjang, daftar, login |
| User | Pengunjung + checkout, riwayat & pembatalan pesanan, edit profil |
| Admin | Dashboard, CRUD produk/kategori/pengguna, kelola status pesanan |

## 5. Kebutuhan Fungsional
### 5.1 Autentikasi
- FR-01 Registrasi user (nama, email unik, telepon, password ≥ 6 karakter).
- FR-02 Login dengan email & password; redirect sesuai peran (admin → dashboard).
- FR-03 Logout menghancurkan sesi.
- FR-04 Password disimpan dengan hash (`password_hash`).
- FR-05 Halaman admin hanya dapat diakses role `admin`.

### 5.2 Sisi Pelanggan
- FR-10 Katalog produk dengan pencarian, filter kategori, dan paginasi (12/halaman).
- FR-11 Halaman detail produk (gambar, harga, stok, deskripsi).
- FR-12 Keranjang: tambah, ubah jumlah, hapus, kosongkan; jumlah dibatasi stok.
- FR-13 Checkout (wajib login): data penerima + catatan; stok divalidasi dan dikurangi secara transaksional.
- FR-14 Riwayat pesanan beserta status; user dapat membatalkan pesanan berstatus *pending* (stok dikembalikan).
- FR-15 Profil: ubah nama, telepon, alamat, dan password.

### 5.3 Dashboard Admin
- FR-20 Dashboard: total produk, pengguna, pesanan, pendapatan, pesanan terbaru, stok menipis.
- FR-21 **CRUD Produk**: tambah/ubah/hapus, upload gambar (JPG/PNG/WEBP ≤ 2 MB), pencarian.
- FR-22 **CRUD Kategori**: tambah, ubah nama, hapus.
- FR-23 **CRUD Pengguna**: tambah, ubah (termasuk role & reset password), hapus; admin tidak dapat menghapus/menurunkan akun sendiri.
- FR-24 **Kelola Pesanan**: lihat detail, filter status, ubah status (pending → paid → shipped → completed / cancelled), hapus pesanan yang dibatalkan. Pembatalan mengembalikan stok.

## 6. Alur Utama
1. Pengunjung membuka katalog → pilih produk → *Tambah ke keranjang*.
2. Buka keranjang → *Checkout* → (login/daftar jika belum) → isi data pengiriman → *Buat Pesanan*.
3. Pesanan berstatus *pending*; admin mengubah ke *paid → shipped → completed*.

## 7. Kebutuhan Non-Fungsional
| Aspek | Persyaratan |
|---|---|
| Keamanan | PDO prepared statement, escape output (anti-XSS), token CSRF di semua form POST, `session_regenerate_id` saat login, validasi MIME upload, eksekusi PHP di folder upload dinonaktifkan |
| Performa | Halaman < 2 detik pada hosting standar; query terindeks (PK/FK) |
| Responsif | Bootstrap 5, nyaman di mobile & desktop |
| Integritas data | InnoDB + transaksi untuk checkout & perubahan status |
| Kompatibilitas | PHP ≥ 7.4 (disarankan 8.x), MySQL 5.7+/MariaDB 10.3+ |

## 8. Arsitektur & Teknologi
- Bahasa: PHP (native, prosedural-terstruktur), HTML5, CSS3, JavaScript, SQL
- Database: MySQL (akses via PDO)
- Framework UI: Bootstrap 5.3 + Bootstrap Icons (CDN)
- Server: Apache (XAMPP/Laragon/LAMP)

```
ecomemercerpl5shop/
├── config.php            konfigurasi DB & aplikasi
├── database.sql          skema + data awal
├── index.php             katalog        ├── product.php   detail
├── cart.php              keranjang      ├── checkout.php  checkout
├── orders.php            pesanan saya   ├── profile.php   profil
├── login.php / register.php / logout.php
├── includes/             functions, header, footer
├── admin/                dashboard & CRUD
├── assets/css, assets/js
└── uploads/              gambar produk
```

## 9. Model Data
| Tabel | Kolom utama |
|---|---|
| users | id, name, email (unik), password, role (admin/user), phone, address, created_at |
| categories | id, name (unik) |
| products | id, category_id (FK, SET NULL), name, description, price, stock, image, created_at |
| orders | id, user_id (FK, CASCADE), total, status, shipping_name/phone/address, note, created_at |
| order_items | id, order_id (FK, CASCADE), product_id (FK, SET NULL), product_name, price, qty |

Relasi: users 1—N orders; orders 1—N order_items; categories 1—N products. Nama & harga disalin ke `order_items` agar riwayat tidak berubah saat produk diedit/dihapus.

## 10. Kriteria Penerimaan (UAT)
- [ ] Registrasi dengan email duplikat ditolak.
- [ ] User biasa yang membuka `/admin` mendapat 403.
- [ ] Checkout dengan jumlah > stok ditolak, stok tidak berubah.
- [ ] Setelah checkout, stok berkurang; setelah dibatalkan, stok kembali.
- [ ] Admin dapat menambah, mengubah, menghapus produk beserta gambar.
- [ ] Semua form POST ditolak tanpa token CSRF valid.

## 11. Risiko & Pengembangan Lanjutan
| Risiko | Mitigasi |
|---|---|
| Pembayaran manual | Fase 2: integrasi Midtrans/Xendit |
| Tidak ada email notifikasi | Fase 2: PHPMailer / WhatsApp API |
| Gambar besar memperlambat | Fase 2: resize/thumbnail otomatis |

Roadmap: payment gateway, ongkir (RajaOngkir), ulasan produk, kupon, laporan penjualan (grafik/ekspor).
