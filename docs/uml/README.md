# Dokumentasi Diagram UML - TokoKita

Folder ini berisi seluruh dokumen diagram UML (Unified Modeling Language) yang dirancang untuk platform e-commerce UMKM **TokoKita**. Seluruh file didefinisikan menggunakan format **PlantUML** (.puml).

---

## 1. Use Case Diagram
*   **[use-case.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/use-case.puml)**: Diagram use case utama yang mendefinisikan batas sistem, aktor (Pembeli, Penjual, Admin, Midtrans API, RajaOngkir API), serta relasi include, extend, dan generalisasi antar use case.

---

## 2. Daftar Activity Diagram

Seluruh use case telah diturunkan menjadi Activity Diagram dengan representasi *swimlane* (aktor vs sistem), alur keputusan (*decision node*), pemisahan/penggabungan alur (*fork/merge*), serta penanganan transaksi database yang aman.

Berikut adalah daftar file Activity Diagram beserta penjelasannya:

### Kategori A: Autentikasi & Akun
1.  **[activity-register-buyer.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-register-buyer.puml)**: Mengatur alur pendaftaran akun pembeli baru dengan validasi data dan pengamanan password (hashing).
2.  **[activity-register-seller.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-register-seller.puml)**: Mengatur alur registrasi toko oleh penjual (UMKM) dengan status awal menunggu verifikasi admin (*pending*).
3.  **[activity-login.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-login.puml)**: Proses autentikasi pengguna dan pengalihan dinamis ke dashboard masing-masing berdasarkan peran (Admin, Penjual, Pembeli).
4.  **[activity-profile.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-profile.puml)**: Proses pembaruan profil pengguna (nama, foto profil, alamat penagihan/kirim).
5.  **[activity-shop-profile.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-shop-profile.puml)**: Alur pengaturan identitas toko dan penentuan koordinat kota asal pengiriman untuk integrasi kurir.

### Kategori B: Katalog & Penjelajahan
6.  **[activity-browse-products.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-browse-products.puml)**: Proses pencarian dan penyaringan katalog produk berdasarkan kategori, nama, atau harga.
7.  **[activity-view-product-detail.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-view-product-detail.puml)**: Proses penampilan detail produk, ulasan, serta status kesediaan stok terkini.

### Kategori C: Transaksi & Pengiriman
8.  **[activity-manage-cart.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-cart.puml)**: Alur penambahan/pembaruan item di keranjang belanja dengan validasi batas stok maksimum produk.
9.  **[activity-checkout.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-checkout.puml)**: Proses checkout terintegrasi API RajaOngkir untuk hitung ongkir otomatis, serta implementasi *database locking* (`FOR UPDATE`) untuk mencegah penjualan stok negatif (*race condition*).
10. **[activity-payment.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-payment.puml)**: Proses penyelesaian pembayaran menggunakan popup token Midtrans Snap (Virtual Account/E-wallet) atau transfer bank manual dengan mengunggah bukti transfer.
11. **[activity-webhook.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-webhook.puml)**: Penanganan notifikasi asinkron dari Midtrans ke sistem untuk memperbarui status pesanan secara otomatis atau mengembalikan stok jika pembayaran kedaluwarsa/batal.

### Kategori D: Operasional Toko (Seller)
12. **[activity-manage-products.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-products.puml)**: Manajemen katalog produk (tambah, edit, hapus) lengkap dengan validasi relasi transaksi aktif sebelum produk dihapus.
13. **[activity-manage-store-categories.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-store-categories.puml)**: Pembuatan kategori khusus oleh masing-masing penjual guna mengelompokkan produk di toko mereka.
14. **[activity-manage-stock-mutations.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-stock-mutations.puml)**: Alur pencatatan kartu stok (E-Inventory) untuk restock/penyesuaian stok, serta mekanisme pemicu alarm stok kritis (*low stock alert*).
15. **[activity-process-order.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-process-order.puml)**: Alur kerja memproses pesanan pembeli (pemberian konfirmasi, pengemasan, input nomor resi pengiriman, hingga pembatalan).
16. **[activity-track-shipping.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-track-shipping.puml)**: Proses pemantauan status pergerakan paket kurir secara real-time via API RajaOngkir.
17. **[activity-confirm-completed.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-confirm-completed.puml)**: Alur ketika pembeli mengonfirmasi barang diterima, memicu penyelesaian order dan pencairan saldo transaksi ke penjual.

### Kategori E: Administrasi Platform (Admin)
18. **[activity-manage-users.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-users.puml)**: Pengelolaan status keaktifan pengguna (penjual/pembeli) oleh administrator (termasuk tindakan pemblokiran).
19. **[activity-verify-shop.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-verify-shop.puml)**: Alur verifikasi kelayakan pendaftaran toko UMKM baru sebelum diizinkan berjualan di platform.
20. **[activity-manage-master-data.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-manage-master-data.puml)**: Manajemen kategori produk tingkat global dan pembaruan database wilayah kurir.
21. **[activity-monitor-transactions.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-monitor-transactions.puml)**: Pemantauan log transaksi di seluruh platform oleh administrator sebagai fungsi audit.
22. **[activity-view-global-dashboard.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-view-global-dashboard.puml)**: Akses ringkasan eksekutif kinerja platform (jumlah UMKM aktif, total transaksi platform, dan pertumbuhan pengguna).

### Kategori F: Pelaporan & Analitik (10 Jenis Laporan)
23. **[activity-view-seller-reports.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/activity-view-seller-reports.puml)**: Alur pengolahan dan penayangan data untuk 10 jenis laporan bisnis (Dashboard widget KPI/Stok, Line Chart tren bulanan, Pie Chart distribusi kategori, Bar Chart status pesanan, ekspor Excel detail penjualan/inventori/loyalitas, serta cetak PDF laba kotor bulanan oleh Penjual dan PDF Invoice oleh Penjual/Pembeli).

---

## 3. Daftar Sequence Diagram

Seluruh proses bisnis utama telah diturunkan menjadi Sequence Diagram teknis. Diagram ini memetakan komunikasi antar aktor dengan komponen internal framework Laravel (Controller, Service, Model, Database) serta layanan pihak ketiga.

Berikut adalah daftar file Sequence Diagram beserta penjelasannya:

### Kategori A: Autentikasi & Akun
1.  **[sequence-register-buyer.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-register-buyer.puml)**: Alur pemanggilan `RegisterController` untuk hashing password dan inisialisasi user baru di database.
2.  **[sequence-register-seller.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-register-seller.puml)**: Alur transaksi multi-tabel (`users` & `stores`) saat registrasi merchant dengan proteksi kegagalan.
3.  **[sequence-login.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-login.puml)**: Proses pengecekan kredensial di DB dan pembagian pengalihan URL berdasarkan role pengguna.
4.  **[sequence-profile.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-profile.puml)**: Alur penyimpanan data user dan penanganan file upload foto profil baru ke storage Laravel.
5.  **[sequence-shop-profile.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-shop-profile.puml)**: Proses pembaruan detail data toko serta penentuan `city_id` asal pengiriman.

### Kategori B: Katalog & Penjelajahan
6.  **[sequence-browse-products.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-browse-products.puml)**: Alur pengiriman parameter filter (keyword, kategori) dan querying pencarian ke database.
7.  **[sequence-view-product-detail.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-view-product-detail.puml)**: Proses eager loading detail produk, data toko, kategori, serta saran produk terkait.

### Kategori C: Transaksi & Pengiriman
8.  **[sequence-manage-cart.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-cart.puml)**: Pengecekan stok fisik produk sebelum item ditambahkan atau diupdate di keranjang belanja.
9.  **[sequence-checkout.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-checkout.puml)**: Alur kompleks yang menghubungkan `RajaOngkirService` ke API eksternal, penutupan keranjang, serta penerapan penguncian baris (`FOR UPDATE`) di dalam `DB::beginTransaction()` untuk mencegah *race condition* stok.
10. **[sequence-payment.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-payment.puml)**: Proses integrasi dengan `Midtrans Snap API` untuk mendapatkan token pembayaran digital, atau penanganan unggah bukti transfer manual.
11. **[sequence-webhook.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-webhook.puml)**: Alur asinkron penerimaan HTTP Notification dari Midtrans, validasi Signature Key, serta pemrosesan database untuk melunasi order atau pembatalan order (beserta restock otomatis).

### Kategori D: Operasional Toko (Seller)
12. **[sequence-manage-products.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-products.puml)**: Validasi sebelum manipulasi katalog produk, termasuk pengecekan transaksi aktif sebelum data dihapus.
13. **[sequence-manage-store-categories.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-store-categories.puml)**: Proses pengelolaan kategori khusus toko dan validasi keterikatan produk.
14. **[sequence-manage-stock-mutations.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-stock-mutations.puml)**: Pencatatan mutasi inventori produk, pengubahan kuantitas stok di DB, dan pengecekan ambang batas stok kritis.
15. **[sequence-process-order.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-process-order.puml)**: Perubahan status order oleh penjual (proses, kirim/input resi, atau batal/restock otomatis).
16. **[sequence-track-shipping.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-track-shipping.puml)**: Alur pemanggilan `RajaOngkirService` menggunakan waybill dan kode kurir untuk mendapatkan histori manifes logistik.
17. **[sequence-confirm-completed.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-confirm-completed.puml)**: Penyelesaian transaksi oleh pembeli, disusul pembagian komisi / penambahan saldo merchant di database (`DB::transaction()`).

### Kategori E: Administrasi Platform (Admin)
18. **[sequence-manage-users.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-users.puml)**: Perubahan status pengguna dan penghapusan session aktif bagi pengguna yang ditangguhkan.
19. **[sequence-verify-shop.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-verify-shop.puml)**: Alur peninjauan pendaftaran toko UMKM baru dan trigger pengiriman email notifikasi.
20. **[sequence-manage-master-data.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-manage-master-data.puml)**: Manajemen master kategori global dan data wilayah RajaOngkir.
21. **[sequence-monitor-transactions.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-monitor-transactions.puml)**: Pemantauan transaksi lintas toko beserta query detail rincian invoice.
22. **[sequence-view-global-dashboard.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-view-global-dashboard.puml)**: Query agregasi performa platform (toko aktif, total omzet, pengguna) untuk dasbor Admin.

### Kategori F: Pelaporan & Analitik (10 Jenis Laporan)
23. **[sequence-view-seller-reports.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/sequence-view-seller-reports.puml)**: Alur pemanggilan class `Laravel Excel` untuk spreadsheet export, `DomPDF Engine` untuk cetak dokumen PDF resmi (laba kotor & invoice), penayangan grafik Chart.js, serta rendering dasbor KPI penjual.

---

## 4. Class Diagram
*   **[class-diagram.puml](file:///c:/laragon/www/Toko_Kita/docs/uml/class-diagram.puml)**: Sintesis komprehensif seluruh sistem yang menggambarkan struktur kelas models (database schema), controllers (alur HTTP), services (helper integrasi API RajaOngkir & Midtrans), serta hubungan asosiasi, agregasi, komposisi, dependensi, pewarisan (*inheritance*), dan multiplisitasnya.
