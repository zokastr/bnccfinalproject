# PT ChipiChapa - Aplikasi Pendataan Barang

Final Project Back-End (BNCC LnT) - Laravel 9, MySQL, Blade.

Aplikasi web pendataan & penjualan barang dengan dua role: **admin** (CRUD barang + foto) dan **user** (katalog, keranjang/faktur, cetak & simpan faktur).

## Menjalankan

Kebutuhan: PHP >= 8.0.2 (ekstensi `gd`, `pdo_mysql`), Composer, MySQL/MariaDB (mis. XAMPP).

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# buat database kosong bernama "chipichapa" di MySQL, atau ubah DB_DATABASE di .env
php artisan migrate --seed
php artisan storage:link      # supaya foto barang bisa tampil
php artisan serve
```

Buka http://127.0.0.1:8000

> Tanpa MySQL: di `.env` ganti `DB_CONNECTION=sqlite`, hapus baris `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD`, lalu buat file kosong `database/database.sqlite`.

### Akun dari seeder

| Role  | Email             | Password   |
|-------|-------------------|------------|
| Admin | admin@gmail.com   | admin123   |
| User  | user@gmail.com    | user123    |

Admin hanya ada **satu** (ID Admin `ADM-001`) dan tidak bisa mendaftar lewat halaman Register, hanya lewat database/seeder. Seeder juga membuat 5 kategori, contoh barang (satu barang sengaja stok 0 untuk demo validasi "barang habis"), dan 5 user acak dari factory.

Menjalankan test: `php artisan test` (memakai SQLite in-memory, tidak menyentuh database MySQL).

## Fitur & letak kodenya

| Kebutuhan | Implementasi |
|---|---|
| Relasi Kategori - Barang | `Category hasMany Item`, `Item belongsTo Category` (`app/Models`, migration `items.category_id` foreign key) |
| Seeder & factory user, admin, kategori | `database/seeders/*`, `UserFactory` (state `admin()`), `CategoryFactory`, plus `ItemFactory` |
| Login & Register user biasa | `AuthController`, `RegisterRequest`, `LoginRequest`, view `auth/*` |
| Middleware role | `AdminMiddleware` (alias `admin`): user biasa yang membuka halaman CRUD di-redirect ke katalog (`/catalog`) |
| CRUD barang + foto (admin) | `Admin\ItemController`, `ItemRequest`, view `admin/items/*`; foto disimpan di `storage/app/public/items` |
| Katalog user (kategori, nama, harga `Rp.`, jumlah, foto, tombol tambah ke faktur) | `CatalogController`, view `catalog/index` |
| Validasi barang habis | pesan "Barang sudah habis, silakan tunggu hingga barang di-restock ulang." di katalog, saat tambah ke faktur, dan saat simpan faktur |
| Halaman faktur | `InvoiceController`: nomor invoice otomatis (`INV-YYYYMMDD-00001`), kategori, nama barang x kuantitas (bisa diatur), alamat, kode pos, subtotal per barang, total (Σ harga × kuantitas), simpan faktur, halaman cetak |

### Aturan validasi

- **Barang**: kategori wajib & harus ada; nama 5-80 karakter; harga integer (tampil `Rp. 25.000`); jumlah integer; foto jpg/jpeg/png/webp maks 2 MB.
- **Register**: nama 3-40; email harus `@gmail.com` & unik; password 6-12; HP diawali `08`, hanya angka (10-14 digit).
- **Faktur**: alamat 10-100 karakter; kode pos tepat 5 digit angka (disimpan sebagai string); kuantitas tidak boleh melebihi stok.
- Simpan faktur berjalan dalam satu database transaction: stok dikunci, divalidasi ulang, lalu dikurangi. Data nama/kategori/harga disalin ke `invoice_items` sehingga faktur lama tetap utuh walau barang diubah atau dihapus.

## Struktur singkat

```
app/Http/Controllers   AuthController, CatalogController, CartController, InvoiceController, Admin/ItemController
app/Http/Middleware    AdminMiddleware
app/Http/Requests      RegisterRequest, LoginRequest, ItemRequest, InvoiceRequest
app/Models             User, Category, Item, Invoice, InvoiceItem
app/Services/Cart.php  keranjang berbasis session
database/              migrations, factories, seeders
resources/views        layouts, auth, catalog, admin/items, invoices
tests/                 Feature & Unit test
```
