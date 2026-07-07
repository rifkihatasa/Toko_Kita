# Analisis Kebutuhan Laporan & Optimasi Query TokoKita

Dokumen ini menganalisis kebutuhan query untuk 10 jenis laporan bisnis pada platform **TokoKita** dan merancang tabel summary serta indeks tambahan untuk optimasi database.

---

## 1. Analisis Query Laporan (R1 - R10)

### R1: Laporan Ringkasan Status Operasional Toko (Dasbor KPI Penjual)
- **Tujuan**: Menampilkan omzet, pesanan aktif, produk kritis, dan pelanggan unik.
- **SQL Queries**:
  - *Total Pendapatan (Omzet)*:
    ```sql
    SELECT SUM(grand_total) as total_revenue FROM orders 
    WHERE store_id = :store_id AND status = 'completed';
    ```
  - *Pesanan Aktif (perlu diproses)*:
    ```sql
    SELECT COUNT(*) as active_orders FROM orders 
    WHERE store_id = :store_id AND status IN ('pending', 'paid', 'processed', 'shipping');
    ```
  - *Produk Stok Kritis*:
    ```sql
    SELECT COUNT(*) as critical_products FROM products 
    WHERE store_id = :store_id AND stock <= min_stock AND deleted_at IS NULL;
    ```
  - *Total Pelanggan Unik*:
    ```sql
    SELECT COUNT(DISTINCT buyer_id) as total_customers FROM orders 
    WHERE store_id = :store_id;
    ```

### R2: Laporan Daftar Produk Terpopuler & Kritis
- **Tujuan**: Mengetahui produk terlaris (top 5) dan produk yang harus segera di-restock.
- **SQL Queries**:
  - *Produk Terlaris*:
    ```sql
    SELECT p.id, p.name, SUM(oi.quantity) as total_sold 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.store_id = :store_id
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 5;
    ```
  - *Daftar Produk Kritis*:
    ```sql
    SELECT id, name, sku, stock, min_stock FROM products 
    WHERE store_id = :store_id AND stock <= min_stock AND deleted_at IS NULL;
    ```

### R3: Laporan Grafik Tren Penjualan Bulanan
- **Tujuan**: Menganalisis grafik garis penjualan harian selama 30 hari terakhir.
- **SQL Query**:
    ```sql
    SELECT DATE(created_at) as date, SUM(grand_total) as daily_revenue 
    FROM orders 
    WHERE store_id = :store_id AND status = 'completed' 
      AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC;
    ```

### R4: Laporan Grafik Distribusi Kategori Produk Terlaris
- **Tujuan**: Mengisi Pie Chart distribusi kategori produk terlaris.
- **SQL Query**:
    ```sql
    SELECT c.name as category_name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE p.store_id = :store_id
    GROUP BY c.id, c.name
    ORDER BY total_sold DESC;
    ```

### R5: Laporan Grafik Perbandingan Status Transaksi
- **Tujuan**: Mengisi Bar Chart perbandingan status transaksi.
- **SQL Query**:
    ```sql
    SELECT status, COUNT(*) as status_count 
    FROM orders 
    WHERE store_id = :store_id
    GROUP BY status;
    ```

### R6: Laporan Ekspor Detail Transaksi & Penjualan (Excel)
- **Tujuan**: Mengunduh spreadsheet detail rincian transaksi per item.
- **SQL Query**:
    ```sql
    SELECT o.invoice_number, u.name as buyer_name, o.created_at as order_date, 
           p.name as product_name, oi.quantity, oi.price as unit_price, 
           oi.subtotal as item_subtotal, o.shipping_cost, o.shipping_courier, o.status
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN users u ON o.buyer_id = u.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.store_id = :store_id AND o.created_at BETWEEN :start_date AND :end_date
    ORDER BY o.created_at DESC;
    ```

### R7: Laporan Ekspor Inventori & Valuasi Stok Toko (Excel)
- **Tujuan**: Analisis nilai aset inventori yang mengendap di gudang.
- **SQL Query**:
    ```sql
    SELECT sku, name, purchase_price, selling_price, stock, 
           (stock * purchase_price) as asset_valuation
    FROM products
    WHERE store_id = :store_id AND deleted_at IS NULL
    ORDER BY stock ASC;
    ```

### R8: Laporan Ekspor Pelanggan Teraktif (Excel)
- **Tujuan**: Menganalisis pelanggan setia (*loyal customer*).
- **SQL Query**:
    ```sql
    SELECT u.name, u.email, u.phone, COUNT(o.id) as transaction_frequency, 
           SUM(o.grand_total) as total_turnover, MAX(o.created_at) as last_active
    FROM orders o
    JOIN users u ON o.buyer_id = u.id
    WHERE o.store_id = :store_id AND o.status = 'completed'
    GROUP BY u.id, u.name, u.email, u.phone
    ORDER BY total_turnover DESC;
    ```

### R9: Laporan Resmi Laba Kotor Bulanan (PDF)
- **Tujuan**: Cetak laporan formal laba kotor kotor bulanan (Pendapatan - COGS).
- **SQL Query**:
    ```sql
    SELECT SUM(oi.price * oi.quantity) as gross_sales,
           SUM(oi.purchase_price * oi.quantity) as total_cogs,
           (SUM(oi.price * oi.quantity) - SUM(oi.purchase_price * oi.quantity)) as gross_profit
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.store_id = :store_id AND o.status = 'completed'
      AND MONTH(o.created_at) = :month AND YEAR(o.created_at) = :year;
    ```

### R10: Faktur Penjualan Resmi / Invoice Transaksi (PDF)
- **Tujuan**: Faktur belanja pembeli dan label pengiriman penjual.
- **SQL Query**:
    ```sql
    -- Header Invoice
    SELECT o.*, u.name as buyer_name, u.email as buyer_email, u.phone as buyer_phone
    FROM orders o
    JOIN users u ON o.buyer_id = u.id
    WHERE o.id = :order_id;

    -- Detail Items
    SELECT oi.*, p.name as product_name, pv.name as variant_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN product_variants pv ON oi.variant_id = pv.id
    WHERE oi.order_id = :order_id;
    ```

---

## 2. Rencana Optimasi & Tabel Summary

Untuk menghindari kalkulasi berat (`SUM`, `COUNT`, `JOIN` kompleks) berulang kali di database operasional saat merender halaman dasbor utama penjual (R1) dan grafik tren penjualan (R3) serta statement bulanan (R9), platform akan menerapkan **Tabel Summary** harian.

### Skema Tabel: `sales_summaries`
Setiap akhir hari (atau dipicu saat status order berubah menjadi `completed`), sistem akan melakukan agregasi data dan menyimpannya di tabel summary.

| Nama Kolom | Tipe Data | Deskripsi |
| :--- | :--- | :--- |
| `id` | bigint (PK) | Auto increment primary key |
| `store_id` | bigint (FK) | Relasi ke tabel `stores.id` |
| `date` | date | Tanggal pencatatan agregasi |
| `total_sales` | decimal(15,2) | Total nilai penjualan bersih (lunas/selesai) |
| `total_orders` | integer | Jumlah pesanan selesai |
| `total_cogs` | decimal(15,2) | Total harga pokok penjualan (Modal/HPP) |
| `gross_profit` | decimal(15,2) | Selisih `total_sales - total_cogs` |
| `created_at` | timestamp | Waktu pencatatan |
| `updated_at` | timestamp | Waktu pembaruan data |

### Rekomendasi Indeks Tambahan untuk Query Laporan
Untuk mempercepat performa query JOIN dan query agregasi laporan di database operasional:
1. **`orders`**:
   - Indeks komposit `(store_id, status)` -> Mempercepat query ringkasan dasbor (R1) dan grafik tren (R3/R5).
   - Indeks `created_at` -> Mempercepat filter rentang tanggal laporan ekspor (R6) dan laba kotor bulanan (R9).
2. **`products`**:
   - Indeks komposit `(store_id, stock, min_stock)` -> Mempercepat pencarian alarm produk kritis (R2) secara real-time.
3. **`sales_summaries`**:
   - Indeks komposit unik `(store_id, date)` -> Mencegah duplikasi data ringkasan harian dan mempercepat query grafik tren penjualan.

---

## 3. Analisis Performa Query & Identifikasi Bottleneck (Latihan 2)

Ketika data transaksi pada platform TokoKita sudah tumbuh sangat besar (skala jutaan records), beberapa kueri pelaporan berpotensi mengalami penurunan performa yang signifikan (*bottleneck*). Berikut adalah analisis 3 kueri dengan potensi bottleneck tertinggi:

### Bottleneck 1: Tren Penjualan Bulanan (R3)
- **Kueri Masalah**: `SELECT DATE(created_at) as date, SUM(grand_total) as daily_revenue FROM orders WHERE store_id = :store_id AND status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(created_at) ORDER BY date ASC;`
- **Penyebab Bottleneck**: Pemrosesan kueri ini memfilter data berdasarkan tiga kriteria: `store_id`, `status`, dan `created_at`, serta melakukan pengelompokan (*grouping*) dan pengurutan (*sorting*). Tanpa indeks komposit yang tepat, database harus memindai seluruh data pesanan (*Full Table Scan*) atau melakukan pemilahan file di memori (*filesort*) yang memakan resource CPU yang tinggi.
- **Solusi Optimasi**: Menerapkan Indeks Komposit pada tabel `orders` untuk kolom `(store_id, status, created_at)`. Dengan indeks ini, database langsung melompat ke data pesanan milik toko terkait dengan status lunas/selesai dalam rentang waktu yang ditentukan, dan menghemat operasi sorting.

### Bottleneck 2: Laporan Laba Kotor Bulanan (R9)
- **Kueri Masalah**: `SELECT SUM(oi.price * oi.quantity) as gross_sales, SUM(oi.purchase_price * oi.quantity) as total_cogs, (SUM(oi.price * oi.quantity) - SUM(oi.purchase_price * oi.quantity)) as gross_profit FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.store_id = :store_id AND o.status = 'completed' AND MONTH(o.created_at) = :month AND YEAR(o.created_at) = :year;`
- **Penyebab Bottleneck**: Kueri menggunakan fungsi `MONTH(o.created_at)` dan `YEAR(o.created_at)` untuk memfilter waktu. Penggunaan fungsi database pada kolom filter (*non-sargable query*) membatalkan fungsi indeks normal pada kolom tersebut, sehingga database terpaksa memindai baris per baris (*Full Table Scan*) untuk mengevaluasi fungsi waktu tersebut. Selain itu, JOIN ke tabel `order_items` yang sangat besar menambah beban IO.
- **Solusi Optimasi**: 
  1. Menambahkan indeks pada `orders(created_at)` dan indeks komposit `orders(store_id, status)`.
  2. *Best Practice*: Refaktor cara penulisan filter kueri di Laravel menggunakan perbandingan range waktu absolut (misalnya `created_at BETWEEN '2026-07-01' AND '2026-07-31'`) sehingga indeks kolom `created_at` dapat dimanfaatkan sepenuhnya oleh optimizer database.

### Bottleneck 3: Monitoring Stok Kritis & Populer (R2)
- **Kueri Masalah**: `SELECT id, name, sku, stock, min_stock FROM products WHERE store_id = :store_id AND stock <= min_stock AND deleted_at IS NULL;`
- **Penyebab Bottleneck**: Pengecekan alarm stok kritis membandingkan nilai antara dua kolom dalam baris yang sama (`stock <= min_stock`). Di database relasional, perbandingan kolom-ke-kolom (*column-to-column comparison*) tidak dapat dioptimasi oleh indeks kolom tunggal standar secara efisien, memaksa pemindaian menyeluruh terhadap seluruh produk milik penjual tersebut.
- **Solusi Optimasi**: Menerapkan Indeks Komposit pada tabel `products` untuk kolom `(store_id, stock, min_stock, deleted_at)`. Meskipun tetap mengevaluasi perbandingan kolom, indeks komposit ini meminimalkan cakupan pencarian hanya pada produk aktif milik toko yang bersangkutan, sehingga pencarian berjalan jauh lebih cepat.

