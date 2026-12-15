# Skema Database

Proyek menggunakan MySQL melalui Laravel Eloquent dan migration. Daftar tabel aktual dapat dilihat di `database/migrations`.

## Kelompok Tabel

| Kelompok | Tabel |
|---|---|
| Pengguna dan hak akses | `users`, `roles`, `permissions`, tabel relasi role/permission |
| Produk | `categories`, `suppliers`, `products`, `product_price_histories` |
| Persediaan | `stocks`, `stock_movements`, `stock_opnames` |
| Pelanggan | `customers`, `memberships`, `membership_levels`, `customer_points` |
| Penjualan | `sales`, `sale_items`, `discounts`, `promotions`, `bundles`, `bundle_items` |
| Piutang dan hutang | `receivables`, `receivable_payments`, `debts`, `debt_payments` |
| Operasional | `attendances`, `cash_registers`, `notifications`, `audit_logs` |
| Laravel | `cache`, `jobs`, `sessions`, `personal_access_tokens` |

## Relasi Utama

```mermaid
erDiagram
    USERS ||--o{ SALES : membuat
    USERS ||--o{ ATTENDANCES : memiliki
    USERS ||--o{ AUDIT_LOGS : menghasilkan
    USERS ||--o{ RECEIVABLE_PAYMENTS : mencatat

    CATEGORIES ||--o{ PRODUCTS : mengelompokkan
    SUPPLIERS ||--o{ PRODUCTS : memasok
    PRODUCTS ||--o{ STOCKS : memiliki
    PRODUCTS ||--o{ STOCK_MOVEMENTS : mencatat
    PRODUCTS ||--o{ PRODUCT_PRICE_HISTORIES : memiliki

    CUSTOMERS ||--o{ SALES : melakukan
    CUSTOMERS ||--o{ MEMBERSHIPS : memiliki
    CUSTOMERS ||--o{ RECEIVABLES : memiliki
    SALES ||--o{ SALE_ITEMS : berisi
    SALES ||--o{ RECEIVABLES : menghasilkan
    SALE_ITEMS o|--o{ RECEIVABLE_PAYMENTS : dialokasikan_ke

    SUPPLIERS ||--o{ DEBTS : berhubungan
    RECEIVABLES ||--o{ RECEIVABLE_PAYMENTS : dibayar
    DEBTS ||--o{ DEBT_PAYMENTS : dibayar
```

## Struktur Penting

- `sales` menyimpan transaksi, kasir, pelanggan, metode pembayaran, status, dan total.
- `sale_items` menyimpan produk dan harga yang digunakan pada setiap transaksi.
- `attendances` mencatat satu absensi per pengguna per tanggal, termasuk waktu masuk, waktu pulang, status, dan durasi kerja dalam menit.
- `stocks` menyimpan jumlah stok terkini.
- `stock_movements` mencatat perubahan stok beserta jenis dan referensi pergerakannya.
- `receivables` menyimpan nilai tagihan, jumlah dibayar, jumlah sisa terhitung, status, dan jatuh tempo.
- `receivable_payments` menyimpan setiap pembayaran piutang; `sale_item_id` bersifat opsional untuk mengalokasikan pembayaran ke barang tertentu. Pembayaran uang muka awal dan pembayaran seluruh nota dapat tidak terikat ke barang.
- `debts` dan `debt_payments` mencatat hutang serta pembayarannya.
- `product_price_histories` menyimpan perubahan harga untuk keperluan audit.
- `audit_logs` mencatat aktivitas penting pada sistem.

## Perubahan Skema Terkini

- Migrasi `2026_09_21_000001_add_sale_item_id_to_receivable_payments_table` menambahkan `sale_item_id` nullable pada `receivable_payments`, dengan foreign key ke `sale_items` dan aksi `SET NULL` jika barang dihapus.
- Migrasi `2026_12_10_000001_backfill_initial_receivable_payments` tidak mengubah struktur tabel. Migrasi ini menambahkan catatan riwayat uang muka awal yang sebelumnya sudah masuk ke total piutang tetapi belum tercatat sebagai pembayaran.
- Jalankan `php artisan migrate` setelah mengambil pembaruan agar migrasi yang belum diterapkan dijalankan.

## Integritas Data

- Foreign key digunakan untuk relasi antar entitas.
- Tabel utama menggunakan soft delete apabila perlu mempertahankan riwayat.
- Nomor invoice, barcode, SKU, dan identitas unik lainnya dibuat unik.
- Kolom harga menggunakan nilai numerik yang sesuai dengan kebutuhan Rupiah.
- Index digunakan pada foreign key dan kolom pencarian utama.
