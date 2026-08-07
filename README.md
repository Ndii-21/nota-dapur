# NotaDapur — Sistem Informasi Penjualan & Manajemen Stok UMKM Kuliner

Implementasi Laravel + MySQL sesuai rancangan pada jurnal "Sistem Informasi Analisis
Penjualan dan Manajemen Stok Barang Berbasis Web pada UMKM Kuliner Skala Mikro"
(model Waterfall, PHP/Laravel/MySQL, 7 tabel: users, kategori, produk, bahan_baku,
resep, transaksi, detail_transaksi).

## Catatan penting

Kode pada paket ini adalah **lapisan aplikasi sungguhan** (migration, model, controller,
middleware, route, dan Blade view) — bukan hanya prototipe front-end. Namun paket ini
**tidak menyertakan folder `vendor/` dan berkas inti Laravel** (seperti `bootstrap/app.php`,
`public/index.php`, `config/*.php` bawaan, `app/Http/Middleware/Authenticate.php`, dsb.),
karena berkas tersebut dihasilkan otomatis oleh Composer dari Packagist saat instalasi —
dan lingkungan tempat paket ini dibuat tidak memiliki akses ke Packagist. Ikuti langkah
instalasi di bawah agar kerangka Laravel resminya terpasang lengkap, lalu salin isi paket
ini ke atasnya.

## Cara instalasi

1. **Buat proyek Laravel baru** (butuh PHP ^8.1, Composer, dan akses internet):
   ```bash
   composer create-project laravel/laravel nota-dapur "^10.10"
   cd nota-dapur
   ```

2. **Salin seluruh isi paket ini ke dalam proyek**, timpa berkas yang sama:
   ```bash
   cp -r app/Models/*        <proyek>/app/Models/
   cp -r app/Http/Controllers/*  <proyek>/app/Http/Controllers/
   cp -r app/Http/Middleware/EnsureRole.php  <proyek>/app/Http/Middleware/
   cp -r database/migrations/*  <proyek>/database/migrations/
   cp -r database/seeders/*     <proyek>/database/seeders/
   cp -r resources/views/*      <proyek>/resources/views/
   cp routes/web.php            <proyek>/routes/web.php
   ```
   Untuk `app/Http/Kernel.php`: **jangan menimpa file bawaan begitu saja** — cukup buka
   `Kernel.php` proyek baru Anda dan tambahkan satu baris berikut ke dalam array
   `$middlewareAliases` (atau `$routeMiddleware` pada Laravel 9 ke bawah):
   ```php
   'role' => \App\Http\Middleware\EnsureRole::class,
   ```
   (Berkas `Kernel.php` pada paket ini disertakan hanya sebagai referensi lengkap.)

3. **Hapus migration bawaan yang bentrok** (`cache`, `jobs` boleh tetap ada, tapi migration
   `create_users_table` bawaan Laravel perlu diganti dengan versi pada paket ini yang
   menambahkan kolom `username` dan `role`). Pastikan hanya ada satu migration users.

4. **Konfigurasi database** di `.env` (contoh nilai ada di `.env.example` pada paket ini):
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=nota_dapur
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Buat database MySQL-nya: `CREATE DATABASE nota_dapur;`

5. **Migrasi & seeding data demo:**
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

6. **Jalankan server:**
   ```bash
   php artisan serve
   ```
   Buka `http://localhost:8000`.

## Akun demo (dibuat oleh UserSeeder)

| Peran         | Username  | Password    |
|---------------|-----------|--------------|
| Kasir         | `kasir`   | `kasir123`   |
| Pemilik Usaha | `pemilik` | `pemilik123` |

## Struktur basis data (7 tabel sesuai jurnal)

- `users` — akun Kasir & Pemilik Usaha (kolom `role`)
- `kategoris` — kategori menu (Makanan Utama, Minuman, Camilan)
- `produks` — daftar menu & harga
- `bahan_bakus` — stok bahan baku, satuan, ambang minimum
- `resep` — pivot produk ⇄ bahan_baku beserta jumlah pemakaian per porsi
- `transaksis` — header transaksi penjualan (kasir, total, waktu)
- `detail_transaksis` — item per transaksi (produk, qty, subtotal)

## Alur bisnis utama

- **POS (`/pos`)** — Kasir memilih menu, sistem membuat `Transaksi` + `DetailTransaksi`
  dalam satu `DB::transaction`, lalu mengurangi `bahan_bakus.stok` sesuai `resep`
  (dengan `lockForUpdate()` untuk mencegah race condition saat pengurangan stok).
- **Dashboard (`/dashboard`, khusus Pemilik Usaha)** — pendapatan & jumlah transaksi
  hari ini, tren pendapatan 7 hari, kontribusi kategori menu, dan daftar bahan baku
  yang stoknya di bawah ambang minimum.
- **Stok (`/stok`, khusus Pemilik Usaha)** — daftar bahan baku dengan status
  Aman/Menipis otomatis, serta pencatatan penerimaan barang dari Supplier.

## Route utama

| Method | URL                     | Middleware       | Keterangan               |
|--------|-------------------------|------------------|---------------------------|
| GET    | `/login`                | guest            | Form login                |
| POST   | `/login`                | guest            | Proses login               |
| GET    | `/pos`                  | auth             | Halaman POS                |
| POST   | `/pos`                  | auth             | Simpan transaksi (JSON)    |
| GET    | `/dashboard`            | auth, role:pemilik | Dashboard analisis       |
| GET    | `/stok`                 | auth, role:pemilik | Manajemen stok           |
| POST   | `/stok/{bahanBaku}/terima` | auth, role:pemilik | Terima barang supplier |

## Pengembangan lanjutan (sesuai saran pada jurnal)

- Integrasi pembayaran digital (QRIS)
- Modul prediksi permintaan (demand forecasting)
- Versi aplikasi mobile & optimasi untuk koneksi internet terbatas
