# Toko Kita - Platform E-Commerce UMKM

Toko Kita adalah aplikasi web e-commerce berbasis **Laravel 10** yang dirancang khusus untuk mendukung pertumbuhan UMKM (Usaha Mikro, Kecil, dan Menengah). Sistem ini mendukung integrasi multi-toko (multi-seller) dan dilengkapi dengan arsitektur modern (Service Layer), dashboard analitik (Chart.js), ekspor laporan (PDF & Excel), serta sistem otomasi (Laravel Scheduler).

---

## 🚀 Fitur Utama

### 1. Sistem Multi-Role & Profil Toko
- **Admin**: Mengelola seluruh platform, memoderasi ulasan produk, memverifikasi bukti pembayaran (rekonsiliasi finansial), serta memantau data analitik platform.
- **Penjual (Seller)**: Mengelola katalog produk, harga diskon, variasi produk (warna, ukuran, dll.), melacak stok (mutasi stok masuk/keluar), memproses orderan, mengonfigurasi voucher belanja, dan memantau performa toko.
- **Pembeli (Buyer)**: Menjelajahi katalog produk, menambahkan barang ke keranjang belanja, checkout produk (otomatis terbagi per toko), melakukan pembayaran, melacak pengiriman via timeline real-time, serta mengajukan ulasan produk dan retur barang.

### 2. Service Layer (Logika Bisnis Terpisah)
Seluruh logika bisnis pada controller dipisahkan ke dalam layer **Service** (`app/Services/`) untuk menjaga clean code, modularitas, serta kemudahan unit testing:
- `UserService`: Mengelola registrasi user serta profil toko.
- `ProductService`: Mengelola siklus hidup produk, variasi, dan pencatatan mutasi stok.
- `OrderService`: Menangani transaksi pembelian (checkout dengan row locks `lockForUpdate()`), status pesanan, dan siklus retur.
- `PaymentService`: Mengelola unggahan bukti pembayaran, verifikasi status pembayaran, serta rekonsiliasi finansial.
- `ReportService`: Menangani kompilasi data dan ekspor file PDF/Excel.

### 3. Ekspor Laporan Profesional
- **PDF (barryvdh/laravel-dompdf)**: 
  - Invoice Pembelian
  - Surat Jalan Pengiriman
  - Laporan Stok Produk
  - Laporan Detail Penjualan
  - Laporan Pembayaran (Reconciliation)
  - Laporan Registrasi Customer
- **Excel (maatwebsite/excel)**:
  - Rekap Produk Aktif
  - Rekap Detail Penjualan
  - Rekap Customer & Pembeli
  - Rekap Pembayaran
  - Rekap Orders (Transaksi)
  - *Semua ekspor Excel dikonfigurasi dengan auto width, heading custom style, serta formatting nominal harga.*

### 4. Dashboard & KPI Realtime
- **Analitik Chart.js**: Menampilkan Grafik Penjualan Bulanan, Bagan Alur Status Pesanan, Produk Terlaris (Top 5 Qty), Performa Penjual, dan Analisis Rating.
- **KPI Real-Time**: Kartu metrics utama (Pendapatan, Order, Produk, Customer, Seller) yang diperbarui secara otomatis setiap **5 menit** menggunakan AJAX polling.

### 5. Laravel Scheduler (Otomasi)
Artisan command `platform:scheduler` berjalan di background untuk:
- Mengompilasi dan meng-update rekap penjualan harian (`sales_summaries`).
- Mengompilasi data penjualan bulanan (`monthly_sales_summaries`).
- Memperbarui tabel analitik produk terlaris (`product_sales_stats`).
- Memperbarui metrics performa penjual (`seller_performance_stats`).
- Meng-update data voucher belanja (`voucher_usage_stats`).
- Membersihkan cache aplikasi (`Cache::flush()`).
- Mencatat log aktivitas scheduler ke file log.

---

## 🛠️ Tech Stack & Dependencies
- **Core**: Laravel v10.x, PHP v8.1+
- **Styling**: Vanilla CSS (HSL Themes & Glassmorphism UI)
- **Database**: MySQL / MariaDB
- **Libraries**:
  - `barryvdh/laravel-dompdf` (PDF Generation)
  - `maatwebsite/excel` (Excel Generation & Styling)
  - `Chart.js` via CDN (Data Visualization)
- **Testing**: Playwright (E2E Integration Testing)

---

## ⚙️ Cara Instalasi & Menjalankan Aplikasi

### 1. Clone Project & Install Dependensi
```bash
# Clone repository
git clone https://github.com/username/Toko_Kita.git
cd Toko_Kita

# Install dependensi PHP
composer install

# Install dependensi JS (jika diperlukan untuk Playwright)
npm install
```

### 2. Konfigurasi Environment & Key
Salin file `.env.example` ke `.env` dan konfigurasikan koneksi database Anda (MySQL):
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Migrasi & Seeding Database
```bash
# Jalankan migrasi dan seeder awal
php artisan migrate:fresh --seed
```

### 4. Link Storage & Jalankan Aplikasi
```bash
# Hubungkan storage symlink untuk aset gambar produk/bukti transfer
php artisan storage:link

# Jalankan server lokal
php artisan serve
```
Aplikasi sekarang dapat diakses melalui `http://127.0.0.1:8000`.

---

## 📅 Uji Coba Scheduler
Anda dapat memicu scheduler secara manual via Artisan command:
```bash
php artisan platform:scheduler
```

---

## 🧪 Pengujian E2E (Playwright)
Untuk menjalankan seluruh pengujian integrasi otomatis:
```bash
# Jalankan semua test (Chromium Headless)
npx playwright test
```
Pengujian mencakup skenario otentikasi role, CRUD produk penjual, alur transaksi pembeli, visualisasi dashboard, unduhan PDF/Excel, dan tombol scheduler admin.
