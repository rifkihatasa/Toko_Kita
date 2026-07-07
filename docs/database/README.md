# Dokumentasi Skema Database TokoKita

Dokumen ini berisi penjelasan relasi antar tabel (Entity Relationship) dan pembuktian normalisasi database hingga tingkat **3NF (Third Normal Form)** untuk platform e-commerce UMKM **TokoKita**.

---

## 1. Daftar Tabel & Relasi

Berdasarkan rancangan kelas pada Class Diagram, entitas database dipetakan ke dalam tabel-tabel berikut:

### A. Entitas Pengguna & Toko
1. **`users`**: Menyimpan informasi akun pengguna (Admin, Penjual, Pembeli).
2. **`stores`**: Menyimpan profil toko UMKM yang dikelola oleh pengguna dengan peran `seller`.
   - Relasi: `stores.user_id` -> `users.id` (1:1 / One-to-One). Setiap toko dimiliki oleh tepat satu pengguna penjual, dan satu penjual hanya memiliki maksimal satu toko.

### B. Entitas Katalog & Produk
3. **`categories`**: Kategori produk tingkat platform (global).
4. **`store_categories`**: Kategori kustom yang dibuat oleh penjual untuk mengelompokkan produk di tokonya sendiri.
   - Relasi: `store_categories.store_id` -> `stores.id` (1:M / One-to-Many).
5. **`products`**: Data katalog barang dagangan toko.
   - Relasi:
     - `products.store_id` -> `stores.id` (1:M).
     - `products.category_id` -> `categories.id` (1:M, nullable).
     - `products.store_category_id` -> `store_categories.id` (1:M, nullable).
6. **`product_variants`**: Varian opsional produk (misalnya ukuran XL, warna Merah).
   - Relasi: `product_variants.product_id` -> `products.id` (1:M).
7. **`vouchers`**: Voucher promosi diskon belanja yang diterbitkan oleh toko atau platform global.
   - Relasi: `vouchers.store_id` -> `stores.id` (1:M, nullable).

### C. Entitas Inventori & Keranjang
8. **`stock_mutations`**: Pencatatan kartu riwayat stok barang (stok masuk, keluar, penyesuaian).
   - Relasi: `stock_mutations.product_id` -> `products.id` (1:M).
9. **`carts`**: Item keranjang belanja aktif pembeli.
   - Relasi:
     - `carts.user_id` -> `users.id` (1:M).
     - `carts.product_id` -> `products.id` (1:M).
10. **`wishlists`**: Menyimpan daftar produk favorit (wishlist) yang disimpan oleh pembeli.
    - Relasi:
      - `wishlists.user_id` -> `users.id` (1:M).
      - `wishlists.product_id` -> `products.id` (1:M).

### D. Entitas Transaksi & Pembayaran
11. **`orders`**: Header pesanan pembelian barang.
    - Relasi:
      - `orders.buyer_id` -> `users.id` (1:M).
      - `orders.store_id` -> `stores.id` (1:M).
12. **`order_items`**: Detail produk yang dibeli dalam satu pesanan.
    - Relasi:
      - `order_items.order_id` -> `orders.id` (1:M).
      - `order_items.product_id` -> `products.id` (1:M).
13. **`order_trackings`**: Catatan status pengiriman dan perubahan logistik paket pesanan.
    - Relasi: `order_trackings.order_id` -> `orders.id` (1:M).
14. **`order_returns`**: Pengajuan retur barang oleh pembeli jika barang rusak/tidak sesuai.
    - Relasi: `order_returns.order_id` -> `orders.id` (1:1).
15. **`payments`**: Data bukti transfer pembayaran manual atau log transaksi dari Midtrans.
    - Relasi:
      - `payments.order_id` -> `orders.id` (1:M / 1:1 depending on retries).
      - `payments.verified_by` -> `users.id` (1:M, nullable, for manual admin/seller approval).
16. **`reviews`**: Penilaian & ulasan bintang pembeli terhadap produk yang dibeli.
    - Relasi:
      - `reviews.order_item_id` -> `order_items.id` (1:1).
      - `reviews.product_id` -> `products.id` (1:M).
      - `reviews.user_id` -> `users.id` (1:M).
      - `reviews.moderated_by` -> `users.id` (1:M, nullable).

### E. Entitas Pendukung & Analisis
17. **`couriers`**: Master data kode kurir logistik (JNE, POS, TIKI).
18. **`sales_summaries`**: Tabel ringkasan/agregasi harian transaksi per toko untuk optimasi pelaporan KPI, grafik, dan laba kotor.
    - Relasi: `sales_summaries.store_id` -> `stores.id` (1:M).

---

## 2. Validasi Normalisasi Database

Rancangan database TokoKita dipastikan memenuhi standar normalisasi sebagai berikut:

### A. Memenuhi 1NF (First Normal Form)
- **Aturan**: Setiap kolom harus bernilai atomik (tidak boleh ada grup berulang atau multi-nilai dalam satu kolom). Setiap baris harus unik (diidentifikasi dengan Primary Key).
- **Pembuktian**:
  - Kolom seperti `phone`, `address`, `email`, dan harga berupa data tunggal.
  - Untuk alamat pengiriman pesanan (`shipping_address`) disimpan sebagai baris teks tunggal terformat saat checkout.
  - Untuk data keranjang belanja yang sebelumnya bisa berupa array session, diturunkan secara atomik ke tabel `carts` dengan struktur baris: `id`, `user_id`, `product_id`, `quantity`.
  - Tidak ada kolom bertipe koma-terpisah (*comma-separated values*) untuk menyimpan banyak ID.

### B. Memenuhi 2NF (Second Normal Form)
- **Aturan**: Memenuhi 1NF, dan semua atribut non-kunci (*non-prime attributes*) harus memiliki ketergantungan fungsional sepenuhnya (*fully functionally dependent*) pada kunci utama (Primary Key). Tidak boleh ada ketergantungan parsial pada kunci komposit.
- **Pembuktian**:
  - Seluruh tabel dalam rancangan ini menggunakan kunci utama kolom tunggal berupa `id` auto-increment (`bigint`).
  - Karena tidak ada tabel dengan Kunci Utama Komposit (*composite primary key*), maka secara matematis pelanggaran terhadap ketergantungan parsial tidak mungkin terjadi. Seluruh kolom non-kunci otomatis bergantung sepenuhnya pada `id`.
  - Sebagai contoh, pada tabel `order_items`, kolom `quantity`, `price`, dan `purchase_price` bergantung penuh pada `id` item, bukan secara terpisah pada `order_id` saja atau `product_id` saja.

### C. Memenuhi 3NF (Third Normal Form)
- **Aturan**: Memenuhi 2NF, dan tidak boleh ada ketergantungan transitif (*transitive dependency*), yaitu atribut non-kunci tidak boleh bergantung pada atribut non-kunci lainnya. Setiap atribut non-kunci hanya boleh bergantung langsung pada Primary Key.
- **Pembuktian**:
  - Pada tabel `products`: Kolom `store_id`, `category_id`, `name`, `selling_price` secara langsung merepresentasikan karakteristik produk itu sendiri dan bergantung langsung pada `id` produk.
  - Pada tabel `orders`: Kolom `buyer_id`, `store_id`, `total_amount`, `shipping_cost`, `courier`, `status`, dan `completed_at` bergantung langsung pada `id` pesanan. Informasi rinci nama pembeli dan nama toko tidak ditulis ulang di tabel `orders`, melainkan dihubungkan via relasi kunci tamu (`buyer_id` ke `users.id` dan `store_id` ke `stores.id`). Ini mencegah transitif dependensi.
  - Nilai harga jual (`price`) dan harga beli modal (`purchase_price`) dicatat kembali di tabel `order_items` sebagai histori snapshot harga saat transaksi terjadi. Ini bukan dependensi transitif melainkan kebutuhan audit data historis agar laporan keuangan lama tetap akurat meskipun harga produk berubah di masa depan.
