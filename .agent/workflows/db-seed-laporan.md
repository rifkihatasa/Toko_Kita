# Workflow: DB Seed Laporan

Workflow ini digunakan untuk menghitung data statistik laporan penjualan dari transaksi aktif (`orders` dan `order_items`) kemudian menyimpannya ke dalam tabel-tabel agregasi laporan khusus untuk visualisasi yang cepat dan efisien.

## Langkah Eksekusi

Jalankan perintah berikut di root folder proyek TokoKita:

```bash
php artisan db:seed --class=ReportStatsSeeder
```

## Langkah Verifikasi Hasil

Jalankan perintah Tinker berikut untuk menghitung jumlah record yang berhasil dimasukkan atau diperbarui pada masing-masing tabel statistik laporan:

```bash
php artisan tinker --execute="
\$statsTables = [
    'monthly_sales_summaries', 
    'product_sales_stats', 
    'seller_performance_stats', 
    'voucher_usage_stats'
];

echo \"=== Ringkasan Tabel Statistik Laporan ===\n\";
foreach (\$statsTables as \$table) {
    if (Schema::hasTable(\$table)) {
        \$count = DB::table(\$table)->count();
        echo str_pad(\$table, 25) . ': ' . \$count . \" record\n\";
    } else {
        echo str_pad(\$table, 25) . ': [BELUM DIBUAT]\n';
    }
}
"
```
