# Workflow: Database Reset & Seed

Workflow ini digunakan untuk membersihkan database, menjalankan ulang seluruh migration berdasarkan skema terbaru, dan mengisi database dengan data pengujian realistis Indonesia.

## Langkah Eksekusi

Jalankan perintah berikut di root folder proyek TokoKita:

```bash
php artisan migrate:fresh --seed
```

## Langkah Verifikasi Hasil

Setelah eksekusi selesai, jalankan perintah-perintah verifikasi berikut untuk memeriksa status database:

### 1. Verifikasi Status Migration
Periksa apakah seluruh file migration telah berhasil dieksekusi:
```bash
php artisan migrate:status
```

### 2. Tampilkan Ringkasan Tabel & Record
Jalankan perintah Tinker berikut untuk menghitung jumlah tabel dan jumlah record pada masing-masing tabel utama:

```bash
php artisan tinker --execute="
\$tables = DB::select('SHOW TABLES');
\$dbName = DB::getDatabaseName();
\$col = 'Tables_in_' . \$dbName;
echo '=== Ringkasan Database: ' . \$dbName . \" ===\n\";
echo 'Jumlah Tabel: ' . count(\$tables) . \"\n\n\";

\$mainTables = [
    'users', 'stores', 'categories', 'store_categories', 'products', 
    'product_variants', 'vouchers', 'stock_mutations', 'carts', 
    'orders', 'order_items', 'order_trackings', 'order_returns', 
    'payments', 'reviews', 'couriers', 'sales_summaries'
];

foreach (\$mainTables as \$table) {
    if (Schema::hasTable(\$table)) {
        \$count = DB::table(\$table)->count();
        echo str_pad(\$table, 20) . ': ' . \$count . \" record\n\";
    } else {
        echo str_pad(\$table, 20) . ': [BELUM DIBUAT]\n';
    }
}
"
```
