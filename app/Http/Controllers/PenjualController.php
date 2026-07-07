<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PenjualController extends Controller
{
    private function getStore()
    {
        return Auth::user()->store;
    }

    public function dashboard()
    {
        $store = $this->getStore();
        if (!$store) {
            return redirect()->route('login')->with('error', 'Toko tidak ditemukan.');
        }

        // 1. KPI Metrics
        $totalRevenue = Order::where('store_id', $store->id)->where('status', 'completed')->sum('grand_total');
        $totalOrders = Order::where('store_id', $store->id)->count();
        $totalProducts = Product::where('store_id', $store->id)->count();
        $activeVouchers = Voucher::where('store_id', $store->id)->where('end_date', '>=', now())->count();

        // 2. Chart Data: Sales Trend
        $salesTrend = Order::where('store_id', $store->id)
            ->where('status', 'completed')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // 3. Chart Data: Best Sellers
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.store_id', $store->id)
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // 4. Chart Data: Status Funnel
        $orderStatuses = Order::where('store_id', $store->id)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        $latestOrders = Order::where('store_id', $store->id)->orderBy('created_at', 'desc')->limit(5)->get();

        return view('penjual.dashboard', compact(
            'store',
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'activeVouchers',
            'salesTrend',
            'topProducts',
            'orderStatuses',
            'latestOrders'
        ));
    }

    // Store Profile Settings
    public function settingsForm()
    {
        $store = $this->getStore();
        return view('penjual.settings', compact('store'));
    }

    public function updateSettings(Request $request)
    {
        $store = $this->getStore();
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'shipping_area' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:2048',
            'hours' => 'required|array'
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'shipping_area' => $request->shipping_area,
            'operational_hours' => $request->hours
        ];

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('stores/logos', 'public');
            $data['logo'] = $logoPath;
        }

        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('stores/banners', 'public');
            $data['banner'] = $bannerPath;
        }

        $store->update($data);

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    // Product & Variant Management
    public function products()
    {
        $store = $this->getStore();
        $products = Product::where('store_id', $store->id)->with('category', 'variants')->paginate(10);
        return view('penjual.products.index', compact('products'));
    }

    public function createProductForm()
    {
        $categories = Category::all();
        return view('penjual.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $store = $this->getStore();
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|max:2048',
            'variant_names' => 'nullable|array',
            'variant_prices' => 'nullable|array',
            'variant_stocks' => 'nullable|array',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'discount' => $request->discount ?? 0,
            'image' => $imagePath
        ]);

        // Process variants if added
        if ($request->filled('variant_names')) {
            foreach ($request->variant_names as $index => $varName) {
                if ($varName) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $varName,
                        'additional_price' => $request->variant_prices[$index] ?? 0,
                        'stock' => $request->variant_stocks[$index] ?? 0
                    ]);
                }
            }
        }

        return redirect()->route('penjual.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProductForm($id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->with('variants')->findOrFail($id);
        $categories = Category::all();
        return view('penjual.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|max:2048',
            'variant_ids' => 'nullable|array',
            'variant_names' => 'nullable|array',
            'variant_prices' => 'nullable|array',
            'variant_stocks' => 'nullable|array',
            'new_variant_names' => 'nullable|array',
            'new_variant_prices' => 'nullable|array',
            'new_variant_stocks' => 'nullable|array',
        ]);

        $data = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'discount' => $request->discount ?? 0
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Update existing variants
        if ($request->filled('variant_ids')) {
            foreach ($request->variant_ids as $index => $varId) {
                $variant = ProductVariant::where('product_id', $product->id)->find($varId);
                if ($variant) {
                    $variant->update([
                        'name' => $request->variant_names[$index],
                        'additional_price' => $request->variant_prices[$index] ?? 0,
                        'stock' => $request->variant_stocks[$index] ?? 0
                    ]);
                }
            }
        }

        // Add new variants
        if ($request->filled('new_variant_names')) {
            foreach ($request->new_variant_names as $index => $varName) {
                if ($varName) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $varName,
                        'additional_price' => $request->new_variant_prices[$index] ?? 0,
                        'stock' => $request->new_variant_stocks[$index] ?? 0
                    ]);
                }
            }
        }

        return redirect()->route('penjual.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct($id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function deleteVariant($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $product = Product::findOrFail($variant->product_id);
        if ($product->store_id !== $this->getStore()->id) {
            return back()->with('error', 'Akses ditolak.');
        }
        $variant->delete();
        return back()->with('success', 'Varian produk berhasil dihapus.');
    }

    // Order Processing
    public function orders()
    {
        $store = $this->getStore();
        $orders = Order::where('store_id', $store->id)->with('buyer')->orderBy('created_at', 'desc')->paginate(10);
        return view('penjual.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->with(['buyer', 'items', 'items.product', 'items.variant', 'payment', 'orderReturn', 'trackings'])->findOrFail($id);
        return view('penjual.orders.show', compact('order'));
    }

    public function processOrder($id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->findOrFail($id);

        if ($order->status === 'paid') {
            $order->status = 'processed';
            $order->save();

            $order->trackings()->create([
                'status' => 'processed',
                'notes' => 'Pesanan sedang disiapkan dan dipacking oleh Penjual.'
            ]);

            return back()->with('success', 'Status pesanan diperbarui menjadi diproses.');
        }

        return back()->with('error', 'Status pesanan tidak dapat diubah.');
    }

    public function shipOrder(Request $request, $id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->findOrFail($id);
        $request->validate(['receipt_number' => 'required|string']);

        if ($order->status === 'processed') {
            $order->status = 'shipping';
            $order->shipping_receipt_number = $request->receipt_number;
            $order->save();

            $order->trackings()->create([
                'status' => 'shipping',
                'notes' => 'Pesanan telah dikirim via ' . $order->shipping_courier . ' dengan Nomor Resi: ' . $request->receipt_number
            ]);

            return back()->with('success', 'Nomor resi pengiriman berhasil ditambahkan.');
        }

        return back()->with('error', 'Status pesanan tidak dapat diubah.');
    }

    public function handleReturn(Request $request, $id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->findOrFail($id);
        $return = $order->orderReturn;

        $request->validate([
            'action' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string'
        ]);

        if ($return && $return->status === 'pending') {
            $return->update([
                'status' => $request->action,
                'admin_notes' => $request->admin_notes
            ]);

            if ($request->action === 'approved') {
                $order->status = 'returned';
                $order->save();

                $order->trackings()->create([
                    'status' => 'returned',
                    'notes' => 'Permintaan pengembalian barang disetujui oleh Penjual. Catatan: ' . $request->admin_notes
                ]);
            } else {
                $order->status = 'completed'; // status back to completed if return rejected
                $order->save();

                $order->trackings()->create([
                    'status' => 'completed',
                    'notes' => 'Permintaan retur ditolak oleh Penjual. Status pesanan dikembalikan menjadi selesai.'
                ]);
            }

            return back()->with('success', 'Status pengembalian barang berhasil diperbarui.');
        }

        return back()->with('error', 'Permintaan retur tidak valid.');
    }

    // Voucher Management
    public function vouchers()
    {
        $store = $this->getStore();
        $vouchers = Voucher::where('store_id', $store->id)->orderBy('created_at', 'desc')->paginate(10);
        return view('penjual.vouchers.index', compact('vouchers'));
    }

    public function createVoucher(Request $request)
    {
        $store = $this->getStore();
        $request->validate([
            'code' => 'required|string|max:50|unique:vouchers,code',
            'discount_type' => 'required|in:fixed,percentage',
            'discount_value' => 'required|numeric|min:0',
            'min_spend' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'quota' => 'required|integer|min:1',
        ]);

        Voucher::create([
            'store_id' => $store->id,
            'code' => strtoupper($request->code),
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_spend' => $request->min_spend,
            'max_discount' => $request->max_discount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quota' => $request->quota
        ]);

        return back()->with('success', 'Voucher belanja berhasil dibuat.');
    }

    public function deleteVoucher($id)
    {
        $store = $this->getStore();
        $voucher = Voucher::where('store_id', $store->id)->findOrFail($id);
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }
}
