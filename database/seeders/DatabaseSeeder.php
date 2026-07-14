<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;
use App\Models\Category;
use App\Models\StoreCategory;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Models\StockMutation;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\OrderReturn;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Courier;
use App\Models\SalesSummary;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key constraints during seeding to prevent delete order errors
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate all tables
        User::truncate();
        Store::truncate();
        Category::truncate();
        StoreCategory::truncate();
        Product::truncate();
        ProductVariant::truncate();
        Voucher::truncate();
        StockMutation::truncate();
        Cart::truncate();
        Order::truncate();
        OrderItem::truncate();
        OrderTracking::truncate();
        OrderReturn::truncate();
        Payment::truncate();
        Review::truncate();
        Courier::truncate();
        SalesSummary::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed Couriers
        $couriers = [
            ['code' => 'JNE', 'name' => 'Jalur Nugraha Ekakurir', 'base_rate' => 12000.00, 'estimated_days' => '2-3 Hari'],
            ['code' => 'POS', 'name' => 'Pos Indonesia', 'base_rate' => 9000.00, 'estimated_days' => '3-5 Hari'],
            ['code' => 'TIKI', 'name' => 'Titipan Kilat', 'base_rate' => 11000.00, 'estimated_days' => '2-4 Hari'],
        ];
        foreach ($couriers as $c) {
            Courier::create($c);
        }

        // 2. Seed Categories (Global)
        $cats = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Gadget, perlengkapan komputer, dan elektronik rumah tangga.'],
            ['name' => 'Makanan & Minuman', 'slug' => 'makanan-minuman', 'description' => 'Kuliner lokal, camilan tradisional, dan bahan organik.'],
            ['name' => 'Pakaian & Mode', 'slug' => 'pakaian-mode', 'description' => 'Pakaian adat, batik tulis, busana modern, dan kerajinan sandang.'],
            ['name' => 'Kerajinan Tangan', 'slug' => 'kerajinan-tangan', 'description' => 'Produk dekorasi rumah, anyaman rotan, perhiasan kayu khas nusantara.']
        ];
        $categoryModels = [];
        foreach ($cats as $cat) {
            $categoryModels[$cat['slug']] = Category::create($cat);
        }

        // 3. Seed Admin
        User::create([
            'name' => 'Admin TokoKita',
            'email' => 'admin@tokokita.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '08111222333',
            'address' => 'Kantor Pusat TokoKita, Kuningan, Jakarta Selatan',
            'avatar' => null,
        ]);

        // 4. Seed Sellers (3 Sellers)
        $sellersInfo = [
            [
                'name' => 'Budi Setiawan', 'email' => 'budi@seller.com', 'phone' => '08123456780', 'address' => 'Jl. Dharmahusada No. 100, Surabaya',
                'store' => 'Budi Jaya Elektronik', 'city_id' => 444, 'desc' => 'Menyediakan gadget dan komponen elektronik rumah tangga terlengkap.'
            ],
            [
                'name' => 'Siti Aminah', 'email' => 'siti@seller.com', 'phone' => '08123456781', 'address' => 'Jl. Ijen No. 12, Malang',
                'store' => 'Warung Organik Bu Siti', 'city_id' => 255, 'desc' => 'Hasil bumi organik segar dari petani lokal Malang Raya.'
            ],
            [
                'name' => 'Dewi Lestari', 'email' => 'dewi@seller.com', 'phone' => '08123456782', 'address' => 'Jl. Monkey Forest, Ubud, Gianyar, Bali',
                'store' => 'Galeri Busana Dewi', 'city_id' => 114, 'desc' => 'Kerajinan kebaya Bali, kain songket, tenun ikat, dan tas rotan.'
            ],
        ];

        $sellerModels = [];
        $storeModels = [];
        foreach ($sellersInfo as $index => $info) {
            $user = User::create([
                'name' => $info['name'],
                'email' => $info['email'],
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'is_active' => true,
                'phone' => $info['phone'],
                'address' => $info['address'],
            ]);
            $sellerModels[] = $user;

            $store = Store::create([
                'user_id' => $user->id,
                'name' => $info['store'],
                'slug' => Str::slug($info['store']),
                'description' => $info['desc'],
                'address' => $info['address'],
                'city_id' => $info['city_id'],
                'balance' => 0.00,
                'status' => 'active',
                'logo' => null,
                'banner' => null,
                'operational_hours' => [
                    'senin_jumat' => '08:00 - 17:00',
                    'sabtu' => '08:00 - 13:00',
                    'minggu' => 'Tutup'
                ],
                'shipping_area' => 'Seluruh Indonesia'
            ]);
            $storeModels[] = $store;

            // Seed Store Categories
            StoreCategory::create([
                'store_id' => $store->id,
                'name' => 'Unggulan',
                'slug' => 'unggulan',
                'description' => 'Produk unggulan terlaris di toko kami.'
            ]);
            StoreCategory::create([
                'store_id' => $store->id,
                'name' => 'Promo',
                'slug' => 'promo',
                'description' => 'Diskon khusus produk cuci gudang.'
            ]);
        }

        // 5. Seed Buyers (10 Buyers)
        $buyersInfo = [
            ['name' => 'Adi Nugroho', 'email' => 'adi@buyer.com', 'phone' => '08211111110', 'address' => 'Jl. Merdeka No. 45, Bandung'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi@buyer.com', 'phone' => '08211111111', 'address' => 'Jl. Diponegoro No. 8, Semarang'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko@buyer.com', 'phone' => '08211111112', 'address' => 'Jl. Malioboro No. 15, Yogyakarta'],
            ['name' => 'Joko Widodo', 'email' => 'joko@buyer.com', 'phone' => '08211111113', 'address' => 'Jl. Sudirman No. 200, Solo'],
            ['name' => 'Ani Wijaya', 'email' => 'ani@buyer.com', 'phone' => '08211111114', 'address' => 'Jl. Kartini No. 50, Jepara'],
            ['name' => 'Susi Susanti', 'email' => 'susi@buyer.com', 'phone' => '08211111115', 'address' => 'Jl. Gajah Mada No. 14, Tasikmalaya'],
            ['name' => 'Rina Melati', 'email' => 'rina@buyer.com', 'phone' => '08211111116', 'address' => 'Jl. Pemuda No. 76, Cirebon'],
            ['name' => 'Bambang Pamungkas', 'email' => 'bambang@buyer.com', 'phone' => '08211111117', 'address' => 'Jl. Veteran No. 34, Malang'],
            ['name' => 'Agus Budiman', 'email' => 'agus@buyer.com', 'phone' => '08211111118', 'address' => 'Jl. Slamet Riyadi No. 9, Solo'],
            ['name' => 'Herman Kartiko', 'email' => 'herman@buyer.com', 'phone' => '08211111119', 'address' => 'Jl. Gatot Subroto No. 88, Jakarta'],
        ];

        $buyerModels = [];
        foreach ($buyersInfo as $info) {
            $buyerModels[] = User::create([
                'name' => $info['name'],
                'email' => $info['email'],
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'is_active' => true,
                'phone' => $info['phone'],
                'address' => $info['address']
            ]);
        }

        // 6. Seed Vouchers
        $voucherBudi = Voucher::create([
            'store_id' => $storeModels[0]->id,
            'code' => 'BUDI10K',
            'discount_type' => 'fixed',
            'discount_value' => 10000.00,
            'min_spend' => 50000.00,
            'max_discount' => null,
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'quota' => 50
        ]);
        $voucherSiti = Voucher::create([
            'store_id' => $storeModels[1]->id,
            'code' => 'SITIFRESH5',
            'discount_type' => 'percentage',
            'discount_value' => 5.00,
            'min_spend' => 30000.00,
            'max_discount' => 15000.00,
            'start_date' => '2026-06-01',
            'end_date' => '2026-08-31',
            'quota' => 50
        ]);

        // 7. Seed Products (exactly 50 products)
        $productsData = [
            // Store 1: Budi Jaya Elektronik (Electronics, 17 products)
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Kipas Angin Mini USB Portable',
                'purchase' => 18000.00, 'selling' => 35000.00, 'weight' => 200, 'sku' => 'BJE-KIP-01', 'stock' => 50
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Powerbank 10000mAh Fast Charging',
                'purchase' => 60000.00, 'selling' => 110000.00, 'weight' => 250, 'sku' => 'BJE-POW-02', 'stock' => 40
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Kabel Charger Type C Braided 1.2m',
                'purchase' => 8000.00, 'selling' => 20000.00, 'weight' => 50, 'sku' => 'BJE-KAB-03', 'stock' => 150
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Blender Mini Juicer USB Portable',
                'purchase' => 45000.00, 'selling' => 89000.00, 'weight' => 450, 'sku' => 'BJE-BLE-04', 'stock' => 20
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Rice Cooker Magic Com 1.8 Liter',
                'purchase' => 160000.00, 'selling' => 275000.00, 'weight' => 3000, 'sku' => 'BJE-RIC-05', 'stock' => 15
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Speaker Bluetooth Portable Waterproof',
                'purchase' => 80000.00, 'selling' => 150000.00, 'weight' => 600, 'sku' => 'BJE-SPE-06', 'stock' => 35
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Keyboard Wireless Slim Bluetooth',
                'purchase' => 55000.00, 'selling' => 95000.00, 'weight' => 400, 'sku' => 'BJE-KEY-07', 'stock' => 25
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Mouse Wireless Silent Click 2.4GHz',
                'purchase' => 20000.00, 'selling' => 45000.00, 'weight' => 100, 'sku' => 'BJE-MOU-08', 'stock' => 60
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Lampu LED Smart Bulb RGB 9W WiFi',
                'purchase' => 40000.00, 'selling' => 79000.00, 'weight' => 120, 'sku' => 'BJE-LAM-09', 'stock' => 50
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Setrika Listrik Anti Lengket 350W',
                'purchase' => 65000.00, 'selling' => 125000.00, 'weight' => 1100, 'sku' => 'BJE-SET-10', 'stock' => 18
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Mixer Tangan Listrik 5 Speed',
                'purchase' => 50000.00, 'selling' => 99000.00, 'weight' => 900, 'sku' => 'BJE-MIX-11', 'stock' => 12
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Electric Toaster Pemanggang Roti',
                'purchase' => 90000.00, 'selling' => 165000.00, 'weight' => 1500, 'sku' => 'BJE-TOA-12', 'stock' => 8
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Slow Juicer Ekstraktor Buah Sayur',
                'purchase' => 280000.00, 'selling' => 499000.00, 'weight' => 4500, 'sku' => 'BJE-SJU-13', 'stock' => 6
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Headphone Bluetooth Stereo Foldable',
                'purchase' => 70000.00, 'selling' => 135000.00, 'weight' => 300, 'sku' => 'BJE-HEA-14', 'stock' => 20
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'TWS Earphone True Wireless V5.3',
                'purchase' => 42000.00, 'selling' => 85000.00, 'weight' => 80, 'sku' => 'BJE-TWS-15', 'stock' => 45
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Stop Kontak Colokan Listrik 5 Lubang 3m',
                'purchase' => 15000.00, 'selling' => 32000.00, 'weight' => 350, 'sku' => 'BJE-STO-16', 'stock' => 70
            ],
            [
                'store' => 0, 'cat' => 'elektronik', 'name' => 'Solder Listrik 60W Kit temperatur',
                'purchase' => 22000.00, 'selling' => 49000.00, 'weight' => 250, 'sku' => 'BJE-SOL-17', 'stock' => 30
            ],

            // Store 2: Warung Organik Bu Siti (Food & Drink, 17 products)
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Sambal Bawang Botol Khas Malang',
                'purchase' => 12000.00, 'selling' => 25000.00, 'weight' => 150, 'sku' => 'WOS-SAM-01', 'stock' => 80
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Keripik Tempe Premium Gurih 200g',
                'purchase' => 8000.00, 'selling' => 15000.00, 'weight' => 220, 'sku' => 'WOS-TEM-02', 'stock' => 120
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Beras Merah Organik Cianjur 1kg',
                'purchase' => 15000.00, 'selling' => 28000.00, 'weight' => 1050, 'sku' => 'WOS-BER-03', 'stock' => 60
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Minyak Kelapa Murni Virgin Vco 250ml',
                'purchase' => 25000.00, 'selling' => 49000.00, 'weight' => 300, 'sku' => 'WOS-VCO-04', 'stock' => 35
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Kopi Luwak Liar Arabika Bubuk 100g',
                'purchase' => 60000.00, 'selling' => 120000.00, 'weight' => 120, 'sku' => 'WOS-KOP-05', 'stock' => 20
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Teh Hijau Organik Kepala Djenggot',
                'purchase' => 10000.00, 'selling' => 22000.00, 'weight' => 100, 'sku' => 'WOS-TEH-06', 'stock' => 100
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Madu Hutan Sumbawa Asli 350g',
                'purchase' => 45000.00, 'selling' => 90000.00, 'weight' => 400, 'sku' => 'WOS-MAD-07', 'stock' => 40
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Keripik Pisang Cokelat Lumer 150g',
                'purchase' => 9000.00, 'selling' => 18000.00, 'weight' => 180, 'sku' => 'WOS-PIS-08', 'stock' => 85
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Manisan Mangga Kering Premium',
                'purchase' => 11000.00, 'selling' => 23000.00, 'weight' => 200, 'sku' => 'WOS-MAN-09', 'stock' => 50
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Rendang Daging Sapi Kemasan Steril',
                'purchase' => 40000.00, 'selling' => 75000.00, 'weight' => 250, 'sku' => 'WOS-REN-10', 'stock' => 30
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Abon Sapi Asli Gurih Manis 150g',
                'purchase' => 22000.00, 'selling' => 45000.00, 'weight' => 170, 'sku' => 'WOS-ABO-11', 'stock' => 40
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Jahe Merah Instan Bubuk Gula Aren',
                'purchase' => 14000.00, 'selling' => 29000.00, 'weight' => 220, 'sku' => 'WOS-JAH-12', 'stock' => 75
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Garam Himalaya Pink Murni 250g',
                'purchase' => 9000.00, 'selling' => 19000.00, 'weight' => 270, 'sku' => 'WOS-GAR-13', 'stock' => 60
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Bawang Goreng Brebes Renyah 100g',
                'purchase' => 12000.00, 'selling' => 25000.00, 'weight' => 120, 'sku' => 'WOS-BAW-14', 'stock' => 90
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Kerupuk Udang Sidoarjo Mentah',
                'purchase' => 10000.00, 'selling' => 20000.00, 'weight' => 500, 'sku' => 'WOS-UDA-15', 'stock' => 80
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Emping Melinjo Super Gurih Asli',
                'purchase' => 18000.00, 'selling' => 35000.00, 'weight' => 500, 'sku' => 'WOS-EMP-16', 'stock' => 50
            ],
            [
                'store' => 1, 'cat' => 'makanan-minuman', 'name' => 'Tempe Chips Organik Non MSG 80g',
                'purchase' => 6000.00, 'selling' => 12000.00, 'weight' => 100, 'sku' => 'WOS-TCH-17', 'stock' => 110
            ],

            // Store 3: Galeri Busana Dewi (Pakaian/Kerajinan, 16 products)
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Kebaya Encim Modern Brokat Putih',
                'purchase' => 90000.00, 'selling' => 175000.00, 'weight' => 350, 'sku' => 'GBD-KEB-01', 'stock' => 20
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Kebaya Bali Katun Stretch Bordir',
                'purchase' => 65000.00, 'selling' => 135000.00, 'weight' => 300, 'sku' => 'GBD-KEB-02', 'stock' => 25
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Kain Batik Tulis Katun Halus Solo',
                'purchase' => 120000.00, 'selling' => 250000.00, 'weight' => 400, 'sku' => 'GBD-BAT-03', 'stock' => 15
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Selendang Sutra Satin Motif Etnik',
                'purchase' => 40000.00, 'selling' => 85000.00, 'weight' => 150, 'sku' => 'GBD-SEL-04', 'stock' => 30
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Songket Bali Tenun Asli Motif Mas',
                'purchase' => 180000.00, 'selling' => 399000.00, 'weight' => 600, 'sku' => 'GBD-SON-05', 'stock' => 10
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Blus Batik Pekalongan Wanita modern',
                'purchase' => 35000.00, 'selling' => 75000.00, 'weight' => 250, 'sku' => 'GBD-BLU-06', 'stock' => 40
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Kain Tenun Ikat Troso Jepara',
                'purchase' => 75000.00, 'selling' => 160000.00, 'weight' => 500, 'sku' => 'GBD-TEN-07', 'stock' => 18
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Rok Batik Wiru Jadi Bawahan Kebaya',
                'purchase' => 30000.00, 'selling' => 65000.00, 'weight' => 300, 'sku' => 'GBD-ROK-08', 'stock' => 30
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Kebaya Brokat Wisuda Modern Setelan',
                'purchase' => 110000.00, 'selling' => 220000.00, 'weight' => 700, 'sku' => 'GBD-KEB-09', 'stock' => 12
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Tas Rotan Bulat Khas Bali Selempang',
                'purchase' => 35000.00, 'selling' => 85000.00, 'weight' => 350, 'sku' => 'GBD-TAS-10', 'stock' => 50
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Dompet Tenun Ikat Khas Lombok',
                'purchase' => 12000.00, 'selling' => 28000.00, 'weight' => 100, 'sku' => 'GBD-DOM-11', 'stock' => 60
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Kipas Bambu Tradisional Hiasan',
                'purchase' => 6000.00, 'selling' => 15000.00, 'weight' => 80, 'sku' => 'GBD-KIP-12', 'stock' => 100
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Kalung Kayu Etnik Unik Handmade',
                'purchase' => 8000.00, 'selling' => 20000.00, 'weight' => 50, 'sku' => 'GBD-KAL-13', 'stock' => 75
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Gelang Manik-Manik Etnik Boho Bali',
                'purchase' => 4000.00, 'selling' => 10000.00, 'weight' => 20, 'sku' => 'GBD-GEL-14', 'stock' => 150
            ],
            [
                'store' => 2, 'cat' => 'pakaian-mode', 'name' => 'Sandal Selop Batik Sendal Etnik',
                'purchase' => 20000.00, 'selling' => 48000.00, 'weight' => 400, 'sku' => 'GBD-SAN-15', 'stock' => 45
            ],
            [
                'store' => 2, 'cat' => 'kerajinan-tangan', 'name' => 'Bros Kebaya Etnik Mewah Bakar',
                'purchase' => 10000.00, 'selling' => 25000.00, 'weight' => 80, 'sku' => 'GBD-BRO-16', 'stock' => 90
            ],
        ];

        $productModels = [];
        foreach ($productsData as $pData) {
            $store = $storeModels[$pData['store']];
            $cat = $categoryModels[$pData['cat']];
            
            // Random discount for 20% of the products
            $discount = (rand(1, 10) <= 2) ? 10.00 : 0.00;
            // Standard price is the selling price
            $price = $pData['selling'];

            $product = Product::create([
                'store_id' => $store->id,
                'category_id' => $cat->id,
                'store_category_id' => rand(1, 2) == 1 ? StoreCategory::where('store_id', $store->id)->first()->id : null,
                'name' => $pData['name'],
                'slug' => Str::slug($pData['name']),
                'sku' => $pData['sku'],
                'description' => 'Ini adalah produk berkualitas: ' . $pData['name'],
                'price' => $price,
                'discount' => $discount,
                'purchase_price' => $pData['purchase'],
                'selling_price' => $pData['selling'],
                'weight' => $pData['weight'],
                'stock' => $pData['stock'],
                'min_stock' => rand(5, 10),
                'is_active' => true,
                'image' => null,
            ]);
            $productModels[] = $product;

            // Seed initial stock mutation
            StockMutation::create([
                'product_id' => $product->id,
                'type' => 'stok_masuk',
                'quantity' => $pData['stock'],
                'notes' => 'Stok awal gudang'
            ]);

            // Add variants to some products (e.g. products with size/color options)
            if (Str::contains($pData['name'], ['Kebaya', 'Kain', 'TWS', 'Speaker', 'Kipas'])) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => 'Ukuran M / Hitam',
                    'additional_price' => 0.00,
                    'stock' => (int)($pData['stock'] / 2)
                ]);
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => 'Ukuran L / Merah',
                    'additional_price' => 5000.00,
                    'stock' => (int)($pData['stock'] / 2)
                ]);
            }
        }

        // 8. Seed Carts (some cart items for active session demonstration)
        foreach ($buyerModels as $buyer) {
            // Give 2 random items to each buyer's cart
            for ($k = 0; $k < 2; $k++) {
                $p = $productModels[rand(0, 49)];
                Cart::create([
                    'user_id' => $buyer->id,
                    'product_id' => $p->id,
                    'quantity' => rand(1, 3)
                ]);
            }
        }

        // 9. Seed exactly 100 Orders
        $orderCount = 100;
        $statuses = ['completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'completed', 'shipping', 'processed', 'paid', 'pending'];
        $paymentMethods = ['Transfer Bank BCA', 'Transfer Bank Mandiri', 'Virtual Account BNI', 'GoPay', 'OVO', 'ShopeePay'];
        
        $orderModels = [];
        
        for ($i = 1; $i <= $orderCount; $i++) {
            $buyer = $buyerModels[rand(0, 9)];
            // Group orders by store (since TokoKita is single-merchant checkout)
            $store = $storeModels[rand(0, 2)];
            $storeProducts = array_filter($productModels, function ($prod) use ($store) {
                return $prod->store_id == $store->id;
            });
            $storeProducts = array_values($storeProducts);

            // Select 1 to 3 items
            $itemCount = rand(1, 3);
            $selectedProducts = [];
            for ($j = 0; $j < $itemCount; $j++) {
                $randProd = $storeProducts[rand(0, count($storeProducts) - 1)];
                $selectedProducts[$randProd->id] = $randProd;
            }
            $selectedProducts = array_values($selectedProducts);

            // Calculate amounts
            $totalAmount = 0.00;
            $totalCOGS = 0.00;
            $totalWeight = 0;

            foreach ($selectedProducts as $p) {
                $qty = rand(1, 2);
                $sellPrice = $p->selling_price;
                if ($p->discount > 0) {
                    $sellPrice = $sellPrice - ($sellPrice * ($p->discount / 100));
                }
                $totalAmount += ($sellPrice * $qty);
                $totalCOGS += ($p->purchase_price * $qty);
                $totalWeight += ($p->weight * $qty);
            }

            // Shipping
            $shippingCost = 15000.00 + (rand(0, 3) * 5000.00);
            $couriersAvailable = ['JNE', 'POS', 'TIKI'];
            $courierCode = $couriersAvailable[rand(0, 2)];

            // Discount
            $discountAmount = 0.00;
            $voucherId = null;
            // 10% chance of using BUDI10K if buying from Budi (store 0)
            if ($store->id == $storeModels[0]->id && $totalAmount >= 50000.00 && rand(1, 10) == 1) {
                $discountAmount = 10000.00;
                $voucherId = $voucherBudi->id;
            } elseif ($store->id == $storeModels[1]->id && $totalAmount >= 30000.00 && rand(1, 10) == 1) {
                $discountAmount = $totalAmount * 0.05;
                if ($discountAmount > 15000.00) {
                    $discountAmount = 15000.00;
                }
                $voucherId = $voucherSiti->id;
            }

            $grandTotal = $totalAmount - $discountAmount + $shippingCost;
            $status = $statuses[rand(0, count($statuses) - 1)];
            
            // Adjust invoice date spread over last 30 days
            $orderDate = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            $invoiceNumber = 'INV-' . $orderDate->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            
            // Payment Status
            $payStatus = 'pending';
            if ($status == 'completed' || $status == 'shipping' || $status == 'processed') {
                $payStatus = 'paid';
            } elseif ($status == 'paid') {
                $payStatus = 'paid';
            }

            $completedAt = null;
            if ($status == 'completed') {
                $completedAt = (clone $orderDate)->addDays(rand(1, 3));
            }

            // Create Order
            $order = Order::create([
                'buyer_id' => $buyer->id,
                'store_id' => $store->id,
                'voucher_id' => $voucherId,
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'status' => $status,
                'payment_status' => $payStatus,
                'shipping_address' => $buyer->name . ', ' . $buyer->address . ' (Telp: ' . $buyer->phone . ')',
                'shipping_courier' => $courierCode,
                'shipping_receipt_number' => ($status == 'shipping' || $status == 'completed') ? $courierCode . rand(1000000000, 9999999999) : null,
                'courier' => $courierCode,
                'waybill' => ($status == 'shipping' || $status == 'completed') ? $courierCode . rand(1000000000, 9999999999) : null,
                'snap_token' => null,
                'payment_proof' => ($payStatus == 'paid') ? 'proofs/proof_' . $i . '.jpg' : null,
                'notes' => 'Catatan order ke-' . $i,
                'completed_at' => $completedAt,
                'created_at' => $orderDate,
                'updated_at' => ($status == 'completed') ? $completedAt : $orderDate,
            ]);

            $orderModels[] = $order;

            // Create Order Items
            foreach ($selectedProducts as $p) {
                $qty = rand(1, 2);
                $sellPrice = $p->selling_price;
                if ($p->discount > 0) {
                    $sellPrice = $sellPrice - ($sellPrice * ($p->discount / 100));
                }
                
                $item = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'variant_id' => $p->variants()->exists() ? $p->variants()->first()->id : null,
                    'quantity' => $qty,
                    'price' => $sellPrice,
                    'purchase_price' => $p->purchase_price,
                    'subtotal' => $sellPrice * $qty,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);

                // Create stock mutations for order
                if ($status != 'pending') {
                    StockMutation::create([
                        'product_id' => $p->id,
                        'type' => 'stok_keluar',
                        'quantity' => $qty,
                        'notes' => 'Transaksi Penjualan ' . $invoiceNumber,
                        'created_at' => $orderDate,
                    ]);
                }

                // Seed Reviews for completed orders (80% review rate)
                if ($status == 'completed' && rand(1, 5) <= 4) {
                    Review::create([
                        'order_item_id' => $item->id,
                        'product_id' => $p->id,
                        'user_id' => $buyer->id,
                        'rating' => rand(4, 5),
                        'comment' => 'Sangat puas belanja di toko ini! Produk original ' . $p->name,
                        'is_moderated' => true,
                        'moderated_by' => 1,
                        'moderated_at' => $completedAt->copy()->addDay(),
                        'created_at' => $completedAt,
                    ]);
                }
            }

            // Seed Payments (for paid orders)
            if ($payStatus == 'paid') {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $paymentMethods[rand(0, count($paymentMethods) - 1)],
                    'amount' => $grandTotal,
                    'payment_proof' => 'proofs/proof_' . $i . '.jpg',
                    'status' => 'verified',
                    'verified_by' => $store->user_id, // verified by seller
                    'reconciled_at' => $orderDate->copy()->addMinutes(rand(10, 60)),
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            // Seed Order Trackings
            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'notes' => 'Pesanan berhasil dibuat.',
                'created_at' => $orderDate,
            ]);

            if ($payStatus == 'paid') {
                OrderTracking::create([
                    'order_id' => $order->id,
                    'status' => 'paid',
                    'notes' => 'Pembayaran lunas diverifikasi.',
                    'created_at' => $orderDate->copy()->addMinutes(30),
                ]);
            }

            if ($status == 'processed' || $status == 'shipping' || $status == 'completed') {
                OrderTracking::create([
                    'order_id' => $order->id,
                    'status' => 'processed',
                    'notes' => 'Pesanan sedang dipacking oleh penjual.',
                    'created_at' => $orderDate->copy()->addHours(6),
                ]);
            }

            if ($status == 'shipping' || $status == 'completed') {
                OrderTracking::create([
                    'order_id' => $order->id,
                    'status' => 'shipping',
                    'notes' => 'Pesanan dikirim via kurir ' . $courierCode,
                    'created_at' => $orderDate->copy()->addHours(18),
                ]);
            }

            if ($status == 'completed') {
                OrderTracking::create([
                    'order_id' => $order->id,
                    'status' => 'completed',
                    'notes' => 'Barang telah diterima oleh pembeli.',
                    'created_at' => $completedAt,
                ]);

                // Update seller balance: balance += grand_total - shipping_cost
                $netIncome = $grandTotal - $shippingCost;
                $store->balance += $netIncome;
                $store->save();
            }
        }

        // 10. Populate Daily Sales Summary (`sales_summaries`)
        // Get all completed orders and aggregate them by store and date
        $completedOrders = Order::where('status', 'completed')->get();
        $summaryData = [];

        foreach ($completedOrders as $order) {
            $dateString = Carbon::parse($order->completed_at)->toDateString();
            $storeId = $order->store_id;
            
            // Calculate COGS
            $cogsSum = 0.00;
            foreach ($order->items as $item) {
                $cogsSum += ($item->purchase_price * $item->quantity);
            }

            $key = $storeId . '_' . $dateString;
            
            if (isset($summaryData[$key])) {
                $summaryData[$key]['total_sales'] += ($order->grand_total - $order->shipping_cost);
                $summaryData[$key]['total_orders'] += 1;
                $summaryData[$key]['total_cogs'] += $cogsSum;
            } else {
                $summaryData[$key] = [
                    'store_id' => $storeId,
                    'date' => $dateString,
                    'total_sales' => ($order->grand_total - $order->shipping_cost),
                    'total_orders' => 1,
                    'total_cogs' => $cogsSum,
                ];
            }
        }

        foreach ($summaryData as $sum) {
            SalesSummary::create([
                'store_id' => $sum['store_id'],
                'date' => $sum['date'],
                'total_sales' => $sum['total_sales'],
                'total_orders' => $sum['total_orders'],
                'total_cogs' => $sum['total_cogs'],
                'gross_profit' => $sum['total_sales'] - $sum['total_cogs'],
            ]);
        }

        // 11. Seed Wishlists (Many-to-Many pivot)
        foreach ($buyerModels as $buyer) {
            // Each buyer gets 3 random products in wishlist
            $randomKeys = array_rand($productModels, 3);
            foreach ($randomKeys as $key) {
                Wishlist::create([
                    'user_id' => $buyer->id,
                    'product_id' => $productModels[$key]->id,
                ]);
            }
        }
    }
}
