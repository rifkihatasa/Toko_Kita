# Ruang Lingkup (Scope) Aplikasi: TokoKita

Dokumen ini mendefinisikan batasan, ruang lingkup pengembangan (*scope*), modul kompleks, dan daftar laporan yang akan diimplementasikan pada aplikasi **TokoKita** untuk proyek skripsi selama satu semester. Penentuan scope ini bertujuan agar aplikasi memiliki tingkat kompleksitas akademis yang memadai (memenuhi syarat kelulusan skripsi) namun tetap realistis untuk diselesaikan tepat waktu.

---

## 1. Batasan Sistem & Ruang Lingkup Utama

Aplikasi TokoKita akan dikembangkan dengan batasan sebagai berikut:
- **Platform**: Berbasis Web, dengan desain antarmuka responsif (Mobile-Friendly).
- **Mata Uang & Wilayah**: Hanya mendukung mata uang Rupiah (IDR) dan pengiriman domestik di Indonesia.
- **Model Transaksi**: Pembeli melakukan checkout per toko (*single-merchant checkout* per transaksi) untuk menyederhanakan perhitungan ongkos kirim dan pencairan dana.
- **Sistem Pembayaran**: Integrasi Payment Gateway Midtrans (mode Sandbox/Testing) untuk verifikasi otomatis, serta opsi transfer manual dengan unggah bukti bayar sebagai alternatif fallback.
- **Sistem Pengiriman**: Perhitungan ongkos kirim otomatis menggunakan API RajaOngkir (Starter/Basic) untuk kurir JNE, POS Indonesia, dan TIKI.

---

## 2. Modul Pengelolaan Kompleks (Complex Management Modules)

Untuk memenuhi standar bobot skripsi teknik/sistem informasi, aplikasi ini menyertakan beberapa modul dengan logika bisnis yang kompleks:

### A. Modul Manajemen Stok & Mutasi Inventori (E-Inventory)
Bukan sekadar operasi CRUD biasa, modul ini mencatat riwayat pergerakan barang secara presisi:
- **Tabel Mutasi Stok**: Setiap perubahan stok dicatat dalam tabel `stock_mutations` dengan tipe mutasi: `stok_masuk` (input manual/restock), `stok_keluar` (transaksi pembelian), dan `stok_penyesuaian` (karena barang rusak/retur).
- **Pencegahan Race Condition (Stok Minus)**: Menggunakan database transaction (`DB::transaction`) dan mekanisme locking (`sharedLock` atau `lockForUpdate` di Laravel) saat proses checkout untuk memastikan stok tidak bernilai negatif ketika dibeli oleh beberapa pengguna secara bersamaan.
- **Alert Stok Kritis (Low Stock Alert)**: Penjual dapat menentukan ambang batas minimum stok (*reorder point*) untuk masing-masing produk. Sistem akan memberikan notifikasi otomatis pada dasbor ketika stok berada di bawah batas tersebut.

### B. Integrasi Pihak Ketiga & Asynchronous Webhook (Midtrans & RajaOngkir)
- **API RajaOngkir**: Menghitung berat total produk di keranjang, lalu mengirimkan request ke API RajaOngkir berdasarkan kota asal toko dan kota tujuan pembeli untuk mendapatkan tarif kurir secara real-time.
- **Payment Gateway Midtrans Snap**: Menghasilkan token pembayaran unik untuk setiap checkout.
- **Webhook Status Handler**: Endpoint khusus yang menangani callback HTTP dari Midtrans secara asinkron. Mengubah status transaksi secara otomatis di database (misalnya: dari `menunggu_pembayaran` langsung menjadi `lunas/diproses` ketika pembayaran sukses, atau `kedaluwarsa` jika batas waktu bayar habis) tanpa intervensi manual dari admin maupun pembeli.

---

## 3. Daftar 10 Jenis Laporan Kinerja Bisnis

Sistem TokoKita akan menyediakan minimal **10 jenis laporan** yang dibagi ke dalam 4 format berbeda untuk membantu pemilik toko memantau dan menganalisis kinerja bisnisnya.

### Format A: Dashboard UI (Ringkasan Real-Time)

#### 1. Laporan Ringkasan Status Operasional Toko (Dasbor KPI Penjual)
- **Tujuan**: Memberikan ringkasan cepat kondisi operasional toko hari ini.
- **Komponen**: Widget kartu counter berisi: Total Pendapatan (IDR) hari ini, Jumlah Pesanan Aktif (perlu diproses), Jumlah Produk dengan Stok Kritis, dan Total Pelanggan Unik.
- **Format**: Dasbor UI interaktif pada halaman utama penjual.

#### 2. Laporan Daftar Produk Terpopuler & Kritis
- **Tujuan**: Membantu penjual mengetahui produk mana yang paling diminati dan produk mana yang harus segera di-restock.
- **Komponen**: Tabel visual dengan penanda warna (*badge status*) merah untuk produk dengan stok di bawah batas minimum dan badge hijau untuk produk dengan penjualan tertinggi.
- **Format**: Tabel interaktif pada Dasbor Penjual.

### Format B: Grafik Visual (Analitik Interaktif menggunakan Chart.js)

#### 3. Laporan Grafik Tren Penjualan Bulanan
- **Tujuan**: Menganalisis pertumbuhan omzet toko dari waktu ke waktu.
- **Komponen**: Grafik garis (*Line Chart*) yang menunjukkan total pendapatan harian atau mingguan dalam bulan berjalan.
- **Format**: Grafik interaktif pada menu Analitik Penjual.

#### 4. Laporan Grafik Distribusi Kategori Produk Terlaris
- **Tujuan**: Mengetahui kategori produk apa yang paling berkontribusi terhadap penjualan toko.
- **Komponen**: Grafik lingkaran (*Pie/Doughnut Chart*) yang membagi persentase penjualan berdasarkan kategori produk.
- **Format**: Grafik interaktif pada menu Analitik Penjual.

#### 5. Laporan Grafik Perbandingan Status Transaksi
- **Tujuan**: Memantau rasio keberhasilan transaksi dan mendeteksi adanya kendala pembayaran/pembatalan.
- **Komponen**: Grafik batang (*Bar Chart*) yang membandingkan jumlah transaksi dengan status: `Menunggu Pembayaran`, `Diproses/Lunas`, `Dikirim`, `Selesai`, dan `Dibatalkan/Expired`.
- **Format**: Grafik interaktif pada menu Analitik Penjual.

### Format C: Export Excel (Pengolahan Data / Spreadsheet)

#### 6. Laporan Ekspor Detail Transaksi & Penjualan (Sales Detail Report)
- **Tujuan**: Menyediakan data mentah penjualan untuk pembukuan eksternal atau arsip spreadsheet.
- **Komponen**: Filter rentang tanggal. Kolom: ID Transaksi, Nama Pembeli, Tanggal Checkout, Nama Produk, Kuantitas, Harga Jual Satuan, Total Belanja, Ongkos Kirim, Diskon (jika ada), Kurir, dan Status Akhir.
- **Format**: Spreadsheet (.xlsx) menggunakan library Laravel Excel.

#### 7. Laporan Ekspor Inventori & Valuasi Stok Toko (Inventory Valuation Report)
- **Tujuan**: Mengetahui nilai aset barang yang saat ini tersimpan di gudang toko.
- **Komponen**: Kolom: Kode Produk (SKU), Nama Produk, Kategori, Stok Saat Ini, Harga Beli/Modal Satuan, Harga Jual Satuan, Persentase Margin, dan Total Valuasi Aset (Stok × Harga Beli).
- **Format**: Spreadsheet (.xlsx) menggunakan library Laravel Excel.

#### 8. Laporan Ekspor Pelanggan Teraktif (Customer Loyalty & Activity Report)
- **Tujuan**: Mengidentifikasi pelanggan setia toko untuk keperluan promosi atau diskon khusus.
- **Komponen**: Kolom: Nama Pelanggan, Email, Nomor Telepon, Total Frekuensi Belanja, Total Akumulasi Uang yang Dibelanjakan (IDR), dan Tanggal Transaksi Terakhir.
- **Format**: Spreadsheet (.xlsx) menggunakan library Laravel Excel.

### Format D: Cetak PDF (Dokumen Formal Siap Cetak)

#### 9. Laporan Resmi Laba Kotor Bulanan (Monthly Gross Profit Statement PDF)
- **Tujuan**: Memberikan dokumen formal bulanan yang menghitung keuntungan bersih kotor toko setelah dikurangi modal (*Cost of Goods Sold* - COGS).
- **Komponen**: Kop surat toko, Periode Laporan, Total Penjualan Kotor, Total Harga Beli/Modal Barang Terjual, Margin Laba Kotor (IDR & Persentase), dan tanda tangan digital pemilik toko.
- **Format**: PDF siap cetak dengan tata letak rapi (*portrait*) menggunakan library DomPDF.

#### 10. Faktur Penjualan Resmi / Invoice Transaksi (Sales Invoice PDF)
- **Tujuan**: Sebagai bukti pembayaran sah bagi pembeli dan label pengiriman fisik bagi penjual.
- **Komponen**: Detail Toko, Detail Pembeli, Nomor Invoice Unik, Tanggal Transaksi, Rincian Barang yang Dibeli, Biaya Pengiriman & Detail Kurir, Total Pembayaran, QR Code untuk verifikasi keaslian transaksi secara internal.
- **Format**: PDF siap cetak dengan tata letak struk/invoice (*portrait/landscape*) menggunakan library DomPDF.

---

## 4. Teknologi Pendukung Laporan

Untuk mengimplementasikan kesepuluh laporan di atas, library Laravel berikut akan diintegrasikan:
1. **Dasbor & Tabel**: AdminLTE 3 / Tailwind Dashboard Template (Blade-based) dengan AJAX/DataTables untuk rendering data secara asinkron.
2. **Grafik**: [Chart.js](https://www.chartjs.org/) via CDN atau modul npm, terintegrasi dengan REST API Laravel yang menyajikan data berformat JSON.
3. **Ekspor Excel**: [Laravel Excel (Maatwebsite)](https://laravel-excel.com/) untuk menghasilkan file `.xlsx` dengan format kolom yang rapi.
4. **Cetak PDF**: [Barryvdh Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf) untuk mengubah view Blade HTML menjadi dokumen PDF berstandar cetak.

---

## 5. Fitur Di Luar Scope (Out of Scope)

Untuk menjaga keberhasilan proyek dalam jangka waktu satu semester, fitur-fitur berikut dinyatakan **di luar cakupan**:
- **Multi-Warehouse**: Satu toko hanya memiliki satu alamat pengiriman utama (tidak mendukung banyak cabang gudang).
- **Sistem Kurir Mandiri**: Hanya mengandalkan kurir eksternal (JNE, TIKI, POS). Tidak menyediakan pelacakan real-time armada kurir internal toko di peta.
- **Rekomendasi Berbasis AI/Machine Learning**: Rekomendasi produk didasarkan pada kesamaan kategori produk sederhana (relasi database) bukan algoritma machine learning seperti Collaborative Filtering.
- **Manajemen Retur Dana Otomatis (Refund Gateway)**: Jika terjadi retur barang, pengembalian uang dilakukan secara manual di luar sistem (transfer bank langsung oleh penjual) dan status diubah manual oleh penjual.
