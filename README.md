# Manajemen Produk — Technical Test Web Development

Aplikasi web sederhana untuk mengelola data **Produk** (CRUD: Create, Read, Update, Delete) menggunakan **Laravel 13**, **Blade Template**, **Tailwind CSS v4**, dan **MySQL**.

## Spesifikasi & Fitur

- **Framework**: Laravel 13 (PHP 8.3+)
- **UI Framework**: Tailwind CSS v4 + Blade Component
- **Database**: MySQL (`tabel: product`)
  - `id` (Primary Key, Auto Increment)
  - `name` (`VARCHAR(100)`, wajib diisi)
  - `description` (`TEXT`, opsional/nullable)
  - `price` (`DECIMAL(10, 2)`, wajib diisi, minimal 0)
  - `stock` (`INT`, default `0`, minimal 0)
  - `created_at` & `updated_at` (Timestamps)
- **Fitur CRUD**:
  - **List Produk**: Tabel daftar produk lengkap dengan ringkasan stok, pencarian nama/deskripsi, badge status stok, dan pagination.
  - **Tambah Produk**: Form pembuatan produk baru dengan validasi `ProductRequest`.
  - **Detail Produk**: Halaman detail produk (`/products/{product}`).
  - **Edit Produk**: Form pembaruan data produk dengan validasi.
  - **Hapus Produk**: Modal konfirmasi sebelum menghapus produk dari database.
- **Seeder**: `ProductSeeder` menyediakan 8 contoh data produk (minimal 5 produk).

## Instalasi & Menjalankan Project

1. **Install dependency PHP & Node.js**:
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan koneksi MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aksesmu_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Lalu generate application key jika belum tersedia:
   ```bash
   php artisan key:generate
   ```

3. **Migrasi & Seeding Database**:
   Pastikan database `aksesmu_db` sudah dibuat di MySQL, kemudian jalankan:
   ```bash
   php artisan migrate --seed
   ```

4. **Build Asset & Jalankan Server**:
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://localhost:8000`.

## Menjalankan Pengujian (Pest)

Pastikan database testing MySQL `aksesmu_db_test` tersedia (sesuai konfigurasi `phpunit.xml`), lalu jalankan:
```bash
php artisan test
```
