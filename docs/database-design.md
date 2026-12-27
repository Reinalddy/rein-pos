# Desain Database — Thovalea POS (Multi-Cabang)

Dokumen ini menjadi referensi skema database **multi-cabang** untuk seluruh fitur aplikasi **Thovalea POS** (`Kasir`, `Barang & Stok`, `Riwayat Transaksi`, `Laporan`, `Pengeluaran`, dan `Pengaturan Toko`).

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    roles ||--o{ users : "dimiliki_oleh"
    branches ||--o{ users : "penempatan"
    branches ||--o{ branch_products : "stok_cabang"
    branches ||--o{ stock_movements : "riwayat_stok"
    branches ||--o{ transactions : "transaksi_cabang"
    branches ||--o{ expenses : "pengeluaran_cabang"

    users ||--o{ transactions : "memproses"
    users ||--o{ expenses : "mencatat"
    users ||--o{ stock_movements : "mengubah"

    categories ||--o{ products : "memiliki"
    products ||--o{ branch_products : "tersedia_di"
    products ||--o{ transaction_items : "terjual_di"
    products ||--o{ stock_movements : "riwayat_stok"

    transactions ||--|{ transaction_items : "berisi"

    expense_categories ||--o{ expenses : "mengelompokkan"

    roles {
        bigint id PK
        string name
        string slug UK "owner | admin | kasir"
        string description
    }

    branches {
        bigint id PK
        string code UK "CBG-001"
        string name
        text address
        string phone
        string whatsapp
        boolean is_active
    }

    users {
        bigint id PK
        bigint role_id FK
        bigint branch_id FK "nullable utk owner"
        string name
        string email UK
        string password
        boolean is_active
        string avatar_path
    }

    store_settings {
        bigint id PK
        bigint branch_id FK "nullable utk global"
        string store_name
        text address
        string phone
        string whatsapp
        string npwp
        string logo_path
        boolean tax_enabled
        decimal tax_rate
        tinyint max_discount_percent
        string price_rounding
        string invoice_format
        string sequence_reset
        string paper_size
        tinyint printer_margin_mm
        boolean auto_print
    }

    categories {
        bigint id PK
        string name
        string slug UK
    }

    products {
        bigint id PK
        bigint category_id FK
        string code UK
        string barcode
        string name
        text description
        string image_path
        string unit
        bigint buy_price
        bigint sell_price
        boolean is_active
    }

    branch_products {
        bigint id PK
        bigint branch_id FK
        bigint product_id FK
        int stock
        int min_stock
        bigint sell_price_override "nullable"
        boolean is_active
    }

    stock_movements {
        bigint id PK
        bigint branch_id FK
        bigint product_id FK
        bigint user_id FK
        string type "in | out | adjustment"
        int quantity
        int stock_before
        int stock_after
        string reference_type
        bigint reference_id
        text notes
    }

    transactions {
        bigint id PK
        bigint branch_id FK
        string invoice_number UK
        bigint user_id FK
        bigint subtotal
        string discount_type "percent | fixed"
        bigint discount_value
        bigint discount_amount
        boolean tax_enabled
        bigint tax_amount
        bigint total_amount
        bigint paid_amount
        bigint change_amount
        bigint total_cost
        string payment_method "tunai | qris | debit"
        string status "paid | cancelled"
        timestamp transacted_at
    }

    transaction_items {
        bigint id PK
        bigint transaction_id FK
        bigint product_id FK
        string product_code
        string product_name
        bigint buy_price
        bigint sell_price
        int quantity
        bigint subtotal
    }

    expense_categories {
        bigint id PK
        string name UK
        string color
    }

    expenses {
        bigint id PK
        bigint branch_id FK
        bigint expense_category_id FK
        bigint user_id FK
        string description
        bigint amount
        timestamp expense_date
    }
```

---

## 2. Detail Struktur Tabel

### 2.1 `roles`
Master role pengguna agar hak akses tidak di-hardcode di tabel `users`.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `name` | `string(50)` | Nama tampilan (`Owner`, `Admin`, `Kasir`) |
| `slug` | `string(50)` (unique) | Identifier sistem (`owner`, `admin`, `kasir`) |
| `description` | `string(255)` (nullable) | Keterangan singkat hak akses |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.2 `branches`
Master data cabang / outlet toko.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `code` | `string(30)` (unique) | Kode cabang (contoh: `CBG-001`) |
| `name` | `string(120)` | Nama cabang (contoh: `Toko Sumber Rezeki - Pusat`) |
| `address` | `text` (nullable) | Alamat lengkap cabang |
| `phone` | `string(30)` (nullable) | Nomor telepon cabang |
| `whatsapp` | `string(30)` (nullable) | Nomor WhatsApp cabang |
| `is_active` | `boolean` | Default `true` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |
| `softDeletes` | `timestamp` | `deleted_at` |

---

### 2.3 `users` *(Modifikasi tabel bawaan Laravel)*
Menyimpan akun pengguna sistem dengan relasi ke `roles` dan `branches`.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `role_id` | `foreignId` | FK → `roles.id` (`restrictOnDelete`) |
| `branch_id` | `foreignId` (nullable) | FK → `branches.id` (`nullOnDelete`) — `null` untuk Owner yang bisa akses semua cabang |
| `name` | `string` | Nama lengkap pengguna |
| `email` | `string` (unique) | Email login |
| `password` | `string` | Hash password |
| `is_active` | `boolean` | Default `true` |
| `avatar_path` | `string` (nullable) | Path foto profil |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.4 `store_settings`
Konfigurasi profil toko, pajak, format nomor transaksi, dan printer. Bisa global (`branch_id = null`) atau spesifik per cabang.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `branch_id` | `foreignId` (nullable, unique) | FK → `branches.id` (`cascadeOnDelete`), `null` = pengaturan global |
| `store_name` | `string` | Nama toko |
| `address` | `text` (nullable) | Alamat lengkap |
| `phone` | `string(30)` (nullable) | Nomor telepon |
| `whatsapp` | `string(30)` (nullable) | Nomor WhatsApp |
| `npwp` | `string(50)` (nullable) | NPWP opsional |
| `logo_path` | `string` (nullable) | Path logo toko |
| `tax_enabled` | `boolean` | Default `true` |
| `tax_rate` | `decimal(5,2)` | Default `11.00` |
| `max_discount_percent` | `unsignedTinyInteger` | Default `100` |
| `price_rounding` | `string(20)` | Default `'none'` (`none`, `100`, `500`, `1000`) |
| `invoice_format` | `string(50)` | Default `'TRX-YYYY-'` |
| `sequence_reset` | `string(20)` | Default `'monthly'` (`daily`, `monthly`, `yearly`, `never`) |
| `paper_size` | `string(20)` | Default `'88mm'` (`58mm`, `88mm`, `a4`) |
| `printer_margin_mm` | `unsignedTinyInteger` | Default `5` |
| `auto_print` | `boolean` | Default `true` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.5 `categories`
Master kategori produk (berlaku untuk semua cabang).

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `name` | `string(100)` | Contoh: `Makanan`, `Minuman`, `Lainnya` |
| `slug` | `string(120)` (unique) | Slug kategori |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |
| `softDeletes` | `timestamp` | `deleted_at` |

---

### 2.6 `products`
Master katalog produk pusat (nama, kode, harga dasar). Stok per cabang disimpan di `branch_products`.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `category_id` | `foreignId` | FK → `categories.id` (`restrictOnDelete`) |
| `code` | `string(50)` (unique) | Kode barang (contoh: `BRG-001`) |
| `barcode` | `string(100)` (nullable, index) | Barcode opsional |
| `name` | `string(150)` | Nama produk |
| `description` | `text` (nullable) | Deskripsi singkat |
| `image_path` | `string` (nullable) | Path gambar produk |
| `unit` | `string(30)` | Satuan (`Pcs`, `Botol`, `Cup`, `Box`, `Kg`) |
| `buy_price` | `unsignedBigInteger` | Harga beli / HPP dasar (Rupiah utuh) |
| `sell_price` | `unsignedBigInteger` | Harga jual default (Rupiah utuh) |
| `is_active` | `boolean` | Default `true` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |
| `softDeletes` | `timestamp` | `deleted_at` |

---

### 2.7 `branch_products`
Menyimpan stok, minimum stok, dan opsional override harga jual untuk masing-masing cabang.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `branch_id` | `foreignId` | FK → `branches.id` (`cascadeOnDelete`) |
| `product_id` | `foreignId` | FK → `products.id` (`cascadeOnDelete`) |
| `stock` | `integer` | Default `0` |
| `min_stock` | `integer` | Default `20` |
| `sell_price_override` | `unsignedBigInteger` (nullable) | Jika `null`, pakai `products.sell_price` |
| `is_active` | `boolean` | Default `true` (aktif/nonaktif di cabang ini) |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |
| **Unique Constraint** | `unique(['branch_id', 'product_id'])` | 1 produk hanya punya 1 record stok per cabang |

---

### 2.8 `stock_movements`
Audit trail perubahan stok per cabang (penjualan, restok, transfer antar cabang, penyesuaian).

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `branch_id` | `foreignId` | FK → `branches.id` (`cascadeOnDelete`) |
| `product_id` | `foreignId` | FK → `products.id` (`cascadeOnDelete`) |
| `user_id` | `foreignId` (nullable) | FK → `users.id` (`nullOnDelete`) |
| `type` | `string(20)` | `in`, `out`, `adjustment` |
| `quantity` | `integer` | Jumlah perubahan |
| `stock_before` | `integer` | Stok sebelum perubahan |
| `stock_after` | `integer` | Stok setelah perubahan |
| `reference_type` | `string(50)` (nullable) | Contoh: `transaction`, `manual`, `transfer` |
| `reference_id` | `unsignedBigInteger` (nullable) | ID referensi terkait |
| `notes` | `text` (nullable) | Catatan |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.9 `transactions`
Header transaksi penjualan per cabang.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `branch_id` | `foreignId` | FK → `branches.id` (`restrictOnDelete`) |
| `invoice_number` | `string(50)` (unique) | Nomor struk (contoh: `TRX-2025-001`) |
| `user_id` | `foreignId` (nullable) | FK → `users.id` (kasir, `nullOnDelete`) |
| `subtotal` | `unsignedBigInteger` | Total sebelum diskon & pajak |
| `discount_type` | `string(10)` | `percent` atau `fixed` |
| `discount_value` | `unsignedBigInteger` | Nilai input diskon |
| `discount_amount` | `unsignedBigInteger` | Nominal diskon (Rupiah) |
| `tax_enabled` | `boolean` | Status PPN transaksi |
| `tax_amount` | `unsignedBigInteger` | Nominal PPN (Rupiah) |
| `total_amount` | `unsignedBigInteger` | Total akhir |
| `paid_amount` | `unsignedBigInteger` | Jumlah dibayar |
| `change_amount` | `unsignedBigInteger` | Kembalian |
| `total_cost` | `unsignedBigInteger` | Total HPP (`sum(buy_price * qty)`) |
| `payment_method` | `string(20)` | `tunai`, `qris`, `debit` |
| `status` | `string(20)` | Default `'paid'` (`paid`, `cancelled`) |
| `transacted_at` | `timestamp` (index) | Waktu transaksi |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.10 `transaction_items`
Detail item per transaksi dengan **snapshot harga & nama produk**.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `transaction_id` | `foreignId` | FK → `transactions.id` (`cascadeOnDelete`) |
| `product_id` | `foreignId` (nullable) | FK → `products.id` (`nullOnDelete`) |
| `product_code` | `string(50)` | Snapshot kode barang |
| `product_name` | `string(150)` | Snapshot nama barang |
| `buy_price` | `unsignedBigInteger` | Snapshot harga beli saat transaksi |
| `sell_price` | `unsignedBigInteger` | Snapshot harga jual saat transaksi |
| `quantity` | `unsignedInteger` | Jumlah item |
| `subtotal` | `unsignedBigInteger` | `sell_price * quantity` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.11 `expense_categories`
Master kategori pengeluaran operasional.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `name` | `string(100)` (unique) | `Listrik`, `Gaji`, `Perlengkapan`, `Sewa`, `Lainnya` |
| `color` | `string(20)` | `amber`, `emerald`, `purple`, `blue`, `neutral` |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

### 2.12 `expenses`
Catatan pengeluaran operasional per cabang.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigIncrements` | Primary Key |
| `branch_id` | `foreignId` | FK → `branches.id` (`restrictOnDelete`) |
| `expense_category_id` | `foreignId` | FK → `expense_categories.id` (`restrictOnDelete`) |
| `user_id` | `foreignId` (nullable) | FK → `users.id` (`nullOnDelete`) |
| `description` | `string(255)` | Deskripsi pengeluaran |
| `amount` | `unsignedBigInteger` | Nominal pengeluaran (Rupiah utuh) |
| `expense_date` | `timestamp` (index) | Tanggal & jam pengeluaran |
| `timestamps` | `timestamp` | `created_at`, `updated_at` |

---

## 3. Prinsip & Best Practices

1. **Role dinamis via `roles` + `users.role_id`**: Memudahkan penambahan role baru atau permission di masa depan tanpa ubah enum database.
2. **Multi-cabang bersih via `branches` + `branch_products`**: Katalog produk cukup diinput sekali di `products`, sedangkan stok, minimum stok, dan override harga dikelola terpisah per cabang.
3. **Owner vs Staff Cabang**: `users.branch_id = null` untuk `Owner` (akses laporan gabungan semua cabang atau switch cabang), sedangkan `Admin`/`Kasir` terikat ke `branch_id` tertentu.
4. **Nominal Rupiah pakai `unsignedBigInteger`**: Menghindari bug pembulatan floating-point.
5. **Snapshot harga di `transaction_items`** + **`total_cost` di `transactions`**: Menjamin laporan keuangan & laba kotor historis tetap akurat walau harga barang berubah.
