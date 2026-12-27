# Thovalea POS

Sistem **Point of Sale (POS) & Manajemen Inventori Multi-Cabang** modern yang dibangun dengan **Laravel**, **Inertia.js v3**, **Vue 3 (TypeScript)**, **Tailwind CSS v4**, dan **PostgreSQL**.

---

## Fitur Utama

- **Kasir (POS)**
  - Katalog produk real-time per cabang dengan pencarian cepat (`F2`), filter kategori, dan indikator stok menipis.
  - Keranjang interaktif dengan diskon (`%` / `Rp` via `F7`), toggle `PPN 11%`, metode pembayaran (`Tunai`, `QRIS`, `Debit`), dan modal konfirmasi pembayaran (`F9`) lengkap dengan kalkulasi kembalian.
  - Proteksi race-condition stok menggunakan `lockForUpdate()` dan transaksi database (`DB::beginTransaction()`).
- **Barang & Stok**
  - CRUD produk lengkap dengan upload gambar ke Laravel Storage (`public/storage/products`), barcode, harga beli/jual, stok awal, dan minimum stok.
  - Peringatan otomatis untuk barang dengan stok di bawah batas minimum.
  - Audit trail mutasi stok (`stock_movements`) setiap penjualan atau penyesuaian stok.
- **Riwayat Transaksi**
  - Daftar transaksi real-time dengan filter periode (`Hari ini`, `7 hari terakhir`, `Bulan ini`), pencarian, ringkasan total penjualan & laba kotor, serta modal detail struk.
- **Laporan Keuangan**
  - 4 kartu metrik utama (`Total transaksi`, `Total pendapatan`, `Total pengeluaran`, `Laba kotor`).
  - Grafik garis harian interaktif, grafik donat metode pembayaran, dan grafik batang perbandingan pendapatan vs pengeluaran.
- **Pengeluaran Toko**
  - Pencatatan dan manajemen biaya operasional (`Listrik`, `Gaji`, `Perlengkapan`, `Sewa`, `Lainnya`) per cabang.
- **Pengaturan Toko, RBAC & Multi-Cabang**
  - Konfigurasi profil toko, pajak, format nomor transaksi, dan printer.
  - **Role-Based Access Control (RBAC)**: Manajemen pengguna, CRUD Role, dan matriks hak akses dinamis per role (`Owner`, `Admin`, `Kasir`, atau role kustom).
  - **Multi-Cabang**: Manajemen cabang + *Branch Switcher* di topbar untuk Owner agar dapat berpindah cabang secara instan.
- **Landing Page & Autentikasi**
  - Landing page responsif dan halaman login split-card (registrasi publik dinonaktifkan; akun karyawan dikelola oleh Owner/Admin).

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel, Inertia.js Laravel, Laravel Fortify
- **Frontend:** Vue 3, TypeScript, Inertia.js Vue 3, Tailwind CSS v4, Lucide Icons, Vue Sonner
- **Database:** PostgreSQL (custom schema `pos`)
- **Build Tool:** Vite

---

## Instalasi Lokal

### 1. Clone & Install Dependencies
```bash
git clone <url-repo-anda>
cd thovalea-pos
composer install
npm install
```

### 2. Konfigurasi Environment
Salin `.env.example` menjadi `.env` lalu sesuaikan koneksi PostgreSQL:
```bash
cp .env.example .env
php artisan key:generate
```

Pastikan konfigurasi database di `.env` menggunakan PostgreSQL dengan schema `pos`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pos
DB_SEARCH_PATH=pos
DB_USERNAME=postgres
DB_PASSWORD=secretpassword
```

### 3. Buat Schema PostgreSQL, Storage Link, Migrate & Seed
```bash
php artisan tinker --execute="DB::statement('CREATE SCHEMA IF NOT EXISTS pos');"
php artisan storage:link
php artisan migrate:fresh --seed
```

### 4. Jalankan Aplikasi
Buka 2 terminal:
```bash
# Terminal 1 — Laravel server
php artisan serve

# Terminal 2 — Vite dev server
npm run dev
```

Akses aplikasi di `http://localhost:8000`.

---

## Akun Default (Seeder)

| Role | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Owner** | `owner@sumberrezeki.id` | `password` | Akses penuh + pindah semua cabang |
| **Kasir** | `kasir@sumberrezeki.id` | `password` | Kasir cabang pusat (`CBG-001`) |

---

## Struktur Project

```text
app/
├── Http/
│   ├── Controllers/        # Thin controllers dengan DB transaction & error logging
│   ├── Middleware/         # EnsureHasPermission (RBAC) & Inertia shared props
│   └── Requests/           # Form Request validation
├── Models/                 # Eloquent models (multi-cabang & RBAC)
└── Services/               # Business logic (PosCheckoutService, InventoryService, dll.)

docs/
└── database-design.md      # Dokumentasi lengkap ERD & skema database

resources/js/
├── components/
│   ├── auth/               # Komponen halaman Login
│   ├── landing/            # Komponen Landing Page
│   └── pos/                # Komponen POS yang di-slice per fitur & UI primitives
├── layouts/                # PosLayout (sidebar responsif & topbar)
└── pages/                  # Halaman Inertia (Welcome, Dashboard, BarangStok, dll.)
```

---

## Dokumentasi Tambahan

- [Desain Database & ERD](docs/database-design.md)
