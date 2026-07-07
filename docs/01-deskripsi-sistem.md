# Deskripsi Sistem: TokoKita

TokoKita adalah platform e-commerce berbasis web yang dirancang khusus untuk memberdayakan Usaha Mikro, Kecil, dan Menengah (UMKM). Platform ini memungkinkan pemilik usaha kecil (merchant/penjual) untuk membuka toko online secara mandiri, mengelola produk dan inventori mereka, memproses pesanan pembeli, serta menerima pembayaran digital. Sistem ini dirancang untuk mendukung operasional bisnis secara menyeluruh dan menghasilkan laporan analitik guna memantau kinerja usaha.

Sistem dikembangkan menggunakan framework **Laravel 10** dengan database **MySQL**.

---

## 1. Tujuan Sistem

- **Digitalisasi UMKM**: Membantu pemilik usaha kecil memiliki kehadiran online resmi (toko online) tanpa perlu memahami infrastruktur teknis yang rumit.
- **Efisiensi Operasional**: Menyediakan modul manajemen stok, produk, dan pesanan terintegrasi guna mengurangi kesalahan pencatatan manual.
- **Transparansi Keuangan**: Menyediakan laporan penjualan dan laba kotor yang akurat guna mendukung pengambilan keputusan bisnis yang lebih baik bagi pemilik toko.
- **Kemudahan Transaksi**: Mengintegrasikan sistem pembayaran otomatis dan perhitungan biaya pengiriman secara real-time guna memberikan kenyamanan bagi pembeli.

---

## 2. Aktor / Pengguna Sistem (User Roles)

Sistem TokoKita mendukung tiga aktor utama dengan hak akses yang berbeda:

### A. Administrator Platform (Admin)
Bertanggung jawab atas pengelolaan keseluruhan platform TokoKita.
- Mengelola data master (kategori produk utama, wilayah pengiriman).
- Memverifikasi dan menyetujui pendaftaran toko baru (UMKM).
- Memantau aktivitas seluruh transaksi pada platform.
- Mengakses dashboard laporan global platform.
- Mengelola pengguna (Sellers & Buyers).

### B. Pemilik Toko / Merchant (Seller)
Pelaku UMKM yang memiliki dan mengoperasikan toko online di platform TokoKita.
- Mengonfigurasi profil toko (nama toko, deskripsi, alamat asal pengiriman untuk integrasi kurir, logo).
- Mengelola katalog produk (tambah, edit, hapus, kelola kategori produk tingkat toko).
- Mengelola stok barang (inventori, alert stok minimum).
- Memproses pesanan dari pembeli (konfirmasi pesanan, input nomor resi pengiriman, membatalkan pesanan).
- Mengakses dasbor analitik penjualan dan mengunduh berbagai laporan kinerja toko (PDF, Excel, Grafik).

### C. Pembeli Umum (Buyer)
Pelanggan yang berbelanja produk di platform TokoKita.
- Melakukan registrasi akun dan mengelola alamat pengiriman.
- Menjelajahi produk (pencarian, penyaringan kategori, detail produk).
- Mengelola keranjang belanja (cart) dan melakukan proses checkout.
- Menghitung biaya pengiriman secara otomatis berdasarkan alamat tujuan (menggunakan API kurir RajaOngkir).
- Melakukan pembayaran menggunakan Payment Gateway (Midtrans) atau metode transfer manual.
- Memantau status pesanan (menunggu pembayaran, diproses, dikirim, selesai, dibatalkan).

---

## 3. Kebutuhan Fungsional (Functional Requirements)

### A. Modul Autentikasi dan Manajemen Pengguna
- Registrasi multi-role (Registrasi Akun Pembeli & Registrasi Toko Baru).
- Login, logout, dan reset password dengan enkripsi aman.
- Role-Based Access Control (RBAC) untuk mengamankan route berdasarkan peran masing-masing pengguna.

### B. Modul Manajemen Toko (Merchant Profile)
- Pengaturan identitas toko (nama toko, deskripsi, logo, banner).
- Pengaturan alamat pengiriman toko (Provinsi, Kota/Kabupaten, Kecamatan) untuk integrasi tarif kurir.
- Pengaturan rekening bank untuk penarikan dana (jika diperlukan).

### C. Modul Manajemen Produk & Inventori (Kompleks)
- Manajemen produk (nama produk, SKU, deskripsi, harga beli/modal, harga jual, berat produk dalam gram, foto produk).
- Manajemen stok barang dengan sistem mutasi stok (tambah stok masuk, stok keluar karena penjualan/retur).
- Sistem peringatan otomatis (*low stock alert*) jika stok produk berada di bawah batas minimum yang ditentukan oleh penjual.

### D. Modul Transaksi & Pembayaran (Kompleks)
- Sistem keranjang belanja (tambah, perbarui kuantitas, hapus item).
- Sistem checkout terintegrasi:
  - Perhitungan berat total belanjaan.
  - Integrasi API RajaOngkir untuk estimasi ongkos kirim (JNE, POS, Tiki).
- Integrasi Payment Gateway (Midtrans Sandbox) untuk menerima berbagai metode pembayaran (Virtual Account bank, E-Wallet seperti GoPay/OVO, Kartu Kredit).
- Sistem webhook untuk pembaruan status pembayaran otomatis dari Midtrans (Pending -> Settlement/Paid -> Expired/Failed).

### E. Modul Manajemen Pesanan
- Bagi Penjual: Menerima notifikasi pesanan masuk, memproses pesanan, menginput nomor resi pengiriman, serta menyelesaikan/membatalkan transaksi.
- Bagi Pembeli: Memantau riwayat pesanan, melacak status pengiriman, serta mengonfirmasi bahwa barang telah diterima (*order completed*).

### F. Modul Pelaporan dan Analisis (Reporting Engine)
- Mesin pembuat laporan yang mampu memproses data transaksi dan menyajikannya dalam 4 format:
  1. **Dashboard UI**: Tampilan ringkasan statistik interaktif.
  2. **Grafik Visual**: Menggunakan Chart.js untuk visualisasi tren.
  3. **Export Excel**: File spreadsheet (.xlsx) untuk pengolahan data lebih lanjut menggunakan Laravel Excel.
  4. **Cetak PDF**: Dokumen cetak siap pakai berformat (.pdf) menggunakan dompdf atau Snappy.

---

## 4. Kebutuhan Non-Fungsional (Non-Functional Requirements)

- **Usability**: Tampilan antarmuka yang responsif (Responsive Web Design) agar dapat diakses dengan baik melalui perangkat desktop maupun mobile.
- **Security**:
  - Pencegahan SQL Injection & Cross-Site Scripting (XSS) bawaan Laravel.
  - Proteksi Cross-Site Request Forgery (CSRF) pada setiap form transaksi.
  - Enkripsi password menggunakan algoritma bcrypt.
- **Reliability**: Penanganan transaksi bersamaan (*race condition*) pada saat pengurangan stok barang ketika beberapa pembeli melakukan checkout secara simultan (misalnya menggunakan database transaction / locking).
- **Performance**: Optimasi query menggunakan indexing pada kolom-kolom pencarian (seperti nama produk, id_toko, status transaksi) dan relasi database yang efisien (*eager loading*).
