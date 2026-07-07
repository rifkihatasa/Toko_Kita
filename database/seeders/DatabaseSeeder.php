<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Models\Courier;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\OrderReturn;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@tokokita.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Kantor Pusat Toko Kita, Jakarta'
        ]);

        $seller1 = User::create([
            'name' => 'Budi Elektronik',
            'email' => 'budi@tokokita.test',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'phone' => '081234567891',
            'address' => 'Surabaya, Jawa Timur'
        ]);

        $seller2 = User::create([
            'name' => 'Siti Sayur Organik',
            'email' => 'siti@tokokita.test',
            'password' => Hash::make('password'),
            'role' => 'penjual',
            'phone' => '081234567892',
            'address' => 'Malang, Jawa Timur'
        ]);

        $buyer1 = User::create([
            'name' => 'Adi Pembeli',
            'email' => 'adi@tokokita.test',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'phone' => '081234567893',
            'address' => 'Jl. Mawar No. 12, Bandung, Jawa Barat'
        ]);

        $buyer2 = User::create([
            'name' => 'Rudi Pembeli',
            'email' => 'rudi@tokokita.test',
            'password' => Hash::make('password'),
            'role' => 'pembeli',
            'phone' => '081234567894',
            'address' => 'Jl. Melati No. 45, Semarang, Jawa Tengah'
        ]);

        // 2. Seed Stores
        $store1 = Store::create([
            'user_id' => $seller1->id,
            'name' => 'Toko Budi Elektronik',
            'slug' => 'toko-budi-elektronik',
            'description' => 'Menjual barang-barang elektronik rumah tangga berkualitas tinggi.',
            'logo' => null,
            'banner' => null,
            'operational_hours' => [
                'senin' => '08:00 - 17:00',
                'selasa' => '08:00 - 17:00',
                'rabu' => '08:00 - 17:00',
                'kamis' => '08:00 - 17:00',
                'jumat' => '08:00 - 17:00',
                'sabtu' => '08:00 - 13:00',
                'minggu' => 'Tutup'
            ],
            'shipping_area' => 'Seluruh Pulau Jawa, Bali, dan Madura.'
        ]);

        $store2 = Store::create([
            'user_id' => $seller2->id,
            'name' => 'Warung Hijau Siti',
            'slug' => 'warung-hijau-siti',
            'description' => 'Menyediakan makanan, sayuran, dan buah organik segar langsung dari kebun.',
            'logo' => null,
            'banner' => null,
            'operational_hours' => [
                'senin' => '06:00 - 20:00',
                'selasa' => '06:00 - 20:00',
                'rabu' => '06:00 - 20:00',
                'kamis' => '06:00 - 20:00',
                'jumat' => '06:00 - 20:00',
                'sabtu' => '06:00 - 17:00',
                'minggu' => '06:00 - 12:00'
            ],
            'shipping_area' => 'Area Malang Raya, Surabaya, Sidoarjo, dan Pasuruan.'
        ]);

        // 3. Seed Couriers
        $courier1 = Courier::create([
            'code' => 'JNE',
            'name' => 'Jalur Nugraha Ekakurir (JNE)',
            'base_rate' => 15000.00,
            'estimated_days' => '2-3 Hari'
        ]);

        $courier2 = Courier::create([
            'code' => 'POS',
            'name' => 'Pos Indonesia (POS)',
            'base_rate' => 10000.00,
            'estimated_days' => '3-5 Hari'
        ]);

        $courier3 = Courier::create([
            'code' => 'TIKI',
            'name' => 'Titipan Kilat (TIKI)',
            'base_rate' => 14000.00,
            'estimated_days' => '2-4 Hari'
        ]);

        // 4. Seed Categories
        $catElek = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $catFood = Category::create(['name' => 'Makanan & Minuman', 'slug' => 'makanan-minuman']);
        $catFashion = Category::create(['name' => 'Pakaian & Mode', 'slug' => 'pakaian-mode']);
        $catCraft = Category::create(['name' => 'Kerajinan Tangan', 'slug' => 'kerajinan-tangan']);

        // 5. Seed Products & Variants
        // Store 1 Products
        $p1 = Product::create([
            'store_id' => $store1->id,
            'category_id' => $catElek->id,
            'name' => 'Kipas Angin Mini USB',
            'slug' => 'kipas-angin-mini-usb',
            'description' => 'Kipas angin mini portabel yang menggunakan daya USB, sangat cocok ditaruh di meja kerja.',
            'price' => 50000.00,
            'stock' => 10,
            'discount' => 0.00
        ]);

        ProductVariant::create([
            'product_id' => $p1->id,
            'name' => 'Biru',
            'additional_price' => 0.00,
            'stock' => 5
        ]);

        $v1_red = ProductVariant::create([
            'product_id' => $p1->id,
            'name' => 'Merah',
            'additional_price' => 5000.00,
            'stock' => 5
        ]);

        $p2 = Product::create([
            'store_id' => $store1->id,
            'category_id' => $catElek->id,
            'name' => 'Powerbank 10000mAh',
            'slug' => 'powerbank-10000mah',
            'description' => 'Powerbank kapasitas tinggi dengan dual output USB fast charging.',
            'price' => 120000.00,
            'stock' => 15,
            'discount' => 10.00 // 10% discount
        ]);

        // Store 2 Products
        $p3 = Product::create([
            'store_id' => $store2->id,
            'category_id' => $catFood->id,
            'name' => 'Sambal Bawang Botol',
            'slug' => 'sambal-bawang-botol',
            'description' => 'Sambal bawang khas pedas mantap dibuat dari cabe segar pilihan tanpa pengawet.',
            'price' => 25000.00,
            'stock' => 30,
            'discount' => 0.00
        ]);

        ProductVariant::create([
            'product_id' => $p3->id,
            'name' => 'Pedas Sedang',
            'additional_price' => 0.00,
            'stock' => 15
        ]);

        ProductVariant::create([
            'product_id' => $p3->id,
            'name' => 'Sangat Pedas',
            'additional_price' => 3000.00,
            'stock' => 15
        ]);

        $p4 = Product::create([
            'store_id' => $store2->id,
            'category_id' => $catFood->id,
            'name' => 'Kripik Tempe Premium',
            'slug' => 'kripik-tempe-premium',
            'description' => 'Kripik tempe renyah bumbu kuning gurih, camilan tradisional yang lezat.',
            'price' => 15000.00,
            'stock' => 50,
            'discount' => 5.00 // 5% discount
        ]);

        // 6. Seed Vouchers
        Voucher::create([
            'store_id' => $store1->id,
            'code' => 'BUDIELEK10',
            'discount_type' => 'fixed',
            'discount_value' => 10000.00,
            'min_spend' => 50000.00,
            'max_discount' => null,
            'start_date' => '2026-06-01',
            'end_date' => '2026-07-31',
            'quota' => 20
        ]);

        Voucher::create([
            'store_id' => $store2->id,
            'code' => 'SITIFRESH5',
            'discount_type' => 'percentage',
            'discount_value' => 5.00,
            'min_spend' => 20000.00,
            'max_discount' => 5000.00,
            'start_date' => '2026-06-01',
            'end_date' => '2026-07-31',
            'quota' => 30
        ]);

        Voucher::create([
            'store_id' => null, // Platform-wide
            'code' => 'TOKOKITAPROMO',
            'discount_type' => 'fixed',
            'discount_value' => 15000.00,
            'min_spend' => 100000.00,
            'max_discount' => null,
            'start_date' => '2026-06-01',
            'end_date' => '2026-07-31',
            'quota' => 50
        ]);

        // 7. Seed Orders, Order Items, Payments, Trackings, Reviews, Returns
        
        // --- Order 1: Completed Order (Store 1) ---
        $o1 = Order::create([
            'buyer_id' => $buyer1->id,
            'store_id' => $store1->id,
            'invoice_number' => 'INV-20260630-001',
            'total_amount' => 55000.00, // Product 1 with Red variant (50,000 + 5,000)
            'discount_amount' => 10000.00, // voucher BUDIELEK10 used
            'shipping_cost' => 15000.00, // JNE rate
            'grand_total' => 60000.00, // 55k - 10k + 15k
            'status' => 'completed',
            'shipping_address' => 'Adi Pembeli, Jl. Mawar No. 12, Bandung, Jawa Barat (081234567893)',
            'shipping_courier' => 'JNE',
            'shipping_receipt_number' => 'JNE987654321',
            'notes' => 'Kirim warna merah ya kak.',
            'created_at' => '2026-06-25 10:00:00',
            'updated_at' => '2026-06-27 15:30:00'
        ]);

        $item1 = OrderItem::create([
            'order_id' => $o1->id,
            'product_id' => $p1->id,
            'variant_id' => $v1_red->id,
            'quantity' => 1,
            'price' => 55000.00,
            'subtotal' => 55000.00,
            'created_at' => '2026-06-25 10:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o1->id,
            'status' => 'pending',
            'notes' => 'Pesanan berhasil dibuat oleh pembeli.',
            'created_at' => '2026-06-25 10:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o1->id,
            'status' => 'paid',
            'notes' => 'Pembayaran telah diverifikasi oleh penjual.',
            'created_at' => '2026-06-25 11:20:00'
        ]);

        OrderTracking::create([
            'order_id' => $o1->id,
            'status' => 'processed',
            'notes' => 'Pesanan sedang dipersiapkan oleh penjual.',
            'created_at' => '2026-06-25 14:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o1->id,
            'status' => 'shipping',
            'notes' => 'Pesanan telah diserahkan ke kurir JNE dengan Resi: JNE987654321.',
            'created_at' => '2026-06-26 09:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o1->id,
            'status' => 'completed',
            'notes' => 'Pesanan telah diterima oleh pembeli dan status pesanan selesai.',
            'created_at' => '2026-06-27 15:30:00'
        ]);

        Payment::create([
            'order_id' => $o1->id,
            'payment_method' => 'Transfer Bank BCA',
            'amount' => 60000.00,
            'payment_proof' => 'proofs/sample_proof_1.jpg',
            'status' => 'verified',
            'verified_by' => $seller1->id,
            'reconciled_at' => '2026-06-25 11:20:00',
            'created_at' => '2026-06-25 10:15:00',
            'updated_at' => '2026-06-25 11:20:00'
        ]);

        Review::create([
            'order_item_id' => $item1->id,
            'product_id' => $p1->id,
            'user_id' => $buyer1->id,
            'rating' => 5,
            'comment' => 'Kipas anginnya sangat dingin dan berfungsi dengan baik! Sangat worth it dengan harga segini.',
            'is_moderated' => true,
            'moderated_by' => $admin->id,
            'moderated_at' => '2026-06-28 09:00:00',
            'created_at' => '2026-06-27 16:00:00'
        ]);


        // --- Order 2: Shipping Order (Store 2) ---
        $o2 = Order::create([
            'buyer_id' => $buyer2->id,
            'store_id' => $store2->id,
            'invoice_number' => 'INV-20260630-002',
            'total_amount' => 28500.00, // 2 items of Product 4 (15,000 each - 5% disc = 14,250 * 2 = 28,500)
            'discount_amount' => 1425.00, // voucher SITIFRESH5 (5% = 1425)
            'shipping_cost' => 10000.00, // POS rate
            'grand_total' => 37075.00, // 28.5k - 1425 + 10k
            'status' => 'shipping',
            'shipping_address' => 'Rudi Pembeli, Jl. Melati No. 45, Semarang, Jawa Tengah (081234567894)',
            'shipping_courier' => 'POS',
            'shipping_receipt_number' => 'POS1234567890',
            'notes' => 'Tolong bungkus rapi ya bu.',
            'created_at' => '2026-06-28 08:00:00',
            'updated_at' => '2026-06-29 10:00:00'
        ]);

        OrderItem::create([
            'order_id' => $o2->id,
            'product_id' => $p4->id,
            'variant_id' => null,
            'quantity' => 2,
            'price' => 14250.00,
            'subtotal' => 28500.00,
            'created_at' => '2026-06-28 08:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o2->id,
            'status' => 'pending',
            'notes' => 'Pesanan berhasil dibuat oleh pembeli.',
            'created_at' => '2026-06-28 08:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o2->id,
            'status' => 'paid',
            'notes' => 'Pembayaran terkonfirmasi.',
            'created_at' => '2026-06-28 09:30:00'
        ]);

        OrderTracking::create([
            'order_id' => $o2->id,
            'status' => 'processed',
            'notes' => 'Pesanan sedang dipacking oleh penjual.',
            'created_at' => '2026-06-28 14:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o2->id,
            'status' => 'shipping',
            'notes' => 'Paket telah dikirim dengan nomor resi POS1234567890.',
            'created_at' => '2026-06-29 10:00:00'
        ]);

        Payment::create([
            'order_id' => $o2->id,
            'payment_method' => 'Transfer Bank Mandiri',
            'amount' => 37075.00,
            'payment_proof' => 'proofs/sample_proof_2.jpg',
            'status' => 'verified',
            'verified_by' => $seller2->id,
            'reconciled_at' => '2026-06-28 09:30:00',
            'created_at' => '2026-06-28 08:45:00',
            'updated_at' => '2026-06-28 09:30:00'
        ]);


        // --- Order 3: Pending Order (Store 2) ---
        $o3 = Order::create([
            'buyer_id' => $buyer1->id,
            'store_id' => $store2->id,
            'invoice_number' => 'INV-20260630-003',
            'total_amount' => 25000.00, // Product 3 with Pedas Sedang (25,000)
            'discount_amount' => 0.00,
            'shipping_cost' => 14000.00, // TIKI rate
            'grand_total' => 39000.00, // 25k + 14k
            'status' => 'pending',
            'shipping_address' => 'Adi Pembeli, Jl. Mawar No. 12, Bandung, Jawa Barat (081234567893)',
            'shipping_courier' => 'TIKI',
            'shipping_receipt_number' => null,
            'notes' => '',
            'created_at' => '2026-06-30 08:00:00',
            'updated_at' => '2026-06-30 08:00:00'
        ]);

        OrderItem::create([
            'order_id' => $o3->id,
            'product_id' => $p3->id,
            'variant_id' => null, // Default Pedas Sedang
            'quantity' => 1,
            'price' => 25000.00,
            'subtotal' => 25000.00,
            'created_at' => '2026-06-30 08:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o3->id,
            'status' => 'pending',
            'notes' => 'Menunggu unggahan bukti pembayaran dari pembeli.',
            'created_at' => '2026-06-30 08:00:00'
        ]);


        // --- Order 4: Returned / Return Requested Order (Store 1) ---
        $o4 = Order::create([
            'buyer_id' => $buyer2->id,
            'store_id' => $store1->id,
            'invoice_number' => 'INV-20260630-004',
            'total_amount' => 108000.00, // Product 2 with 10% discount (108,000)
            'discount_amount' => 0.00,
            'shipping_cost' => 15000.00, // JNE rate
            'grand_total' => 123000.00,
            'status' => 'returned',
            'shipping_address' => 'Rudi Pembeli, Jl. Melati No. 45, Semarang, Jawa Tengah (081234567894)',
            'shipping_courier' => 'JNE',
            'shipping_receipt_number' => 'JNE11223344',
            'notes' => '',
            'created_at' => '2026-06-20 09:00:00',
            'updated_at' => '2026-06-23 11:00:00'
        ]);

        OrderItem::create([
            'order_id' => $o4->id,
            'product_id' => $p2->id,
            'variant_id' => null,
            'quantity' => 1,
            'price' => 108000.00,
            'subtotal' => 108000.00,
            'created_at' => '2026-06-20 09:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'pending',
            'notes' => 'Pesanan dibuat.',
            'created_at' => '2026-06-20 09:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'paid',
            'notes' => 'Pembayaran diverifikasi.',
            'created_at' => '2026-06-20 10:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'processed',
            'notes' => 'Pesanan diproses.',
            'created_at' => '2026-06-20 15:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'shipping',
            'notes' => 'Pesanan dikirim.',
            'created_at' => '2026-06-21 09:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'completed',
            'notes' => 'Pesanan selesai.',
            'created_at' => '2026-06-22 14:00:00'
        ]);

        OrderTracking::create([
            'order_id' => $o4->id,
            'status' => 'returned',
            'notes' => 'Pembeli mengajukan pengembalian (retur) barang.',
            'created_at' => '2026-06-23 11:00:00'
        ]);

        Payment::create([
            'order_id' => $o4->id,
            'payment_method' => 'Transfer Bank BRI',
            'amount' => 123000.00,
            'payment_proof' => 'proofs/sample_proof_4.jpg',
            'status' => 'verified',
            'verified_by' => $seller1->id,
            'reconciled_at' => '2026-06-20 10:00:00',
            'created_at' => '2026-06-20 09:15:00',
            'updated_at' => '2026-06-20 10:00:00'
        ]);

        OrderReturn::create([
            'order_id' => $o4->id,
            'reason' => 'Powerbank mati total, tidak bisa di-charge sama sekali setelah unboxing.',
            'status' => 'pending',
            'photo' => 'returns/sample_return_proof.jpg',
            'admin_notes' => null,
            'created_at' => '2026-06-23 11:00:00'
        ]);
    }
}
