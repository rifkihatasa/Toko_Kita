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
    protected $productService;
    protected $orderService;
    protected $userService;

    /**
     * PenjualController constructor.
     *
     * @param \App\Services\ProductService $productService
     * @param \App\Services\OrderService $orderService
     * @param \App\Services\UserService $userService
     */
    public function __construct(
        \App\Services\ProductService $productService,
        \App\Services\OrderService $orderService,
        \App\Services\UserService $userService
    ) {
        $this->productService = $productService;
        $this->orderService = $orderService;
        $this->userService = $userService;
    }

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

        // 2. Chart Data: Monthly Sales Trend
        $salesTrend = Order::where('store_id', $store->id)
            ->where('status', 'completed')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as date"), DB::raw('SUM(grand_total) as total'))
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
        if ($store) {
            $this->authorize('view', $store);
        }
        return view('penjual.settings', compact('store'));
    }

    public function updateSettings(\App\Http\Requests\StoreUpdateRequest $request)
    {
        $store = $this->getStore();
        if (!$store) {
            return back()->with('error', 'Toko tidak ditemukan.');
        }
        $this->authorize('update', $store);

        $this->userService->updateStoreSettings(
            $store,
            [
                'name' => $request->name,
                'description' => $request->description,
                'shipping_area' => $request->shipping_area,
                'hours' => $request->hours
            ],
            $request->file('logo'),
            $request->file('banner')
        );

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    // Product & Variant Management
    public function products(Request $request)
    {
        $store = $this->getStore();
        if ($store) {
            $this->authorize('viewAny', Product::class);
        }
        
        $query = Product::where('store_id', $store->id)->with('category', 'variants');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filtering by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filtering by Stock Status
        if ($request->filled('stock_status')) {
            $status = $request->input('stock_status');
            if ($status === 'low') {
                $query->whereColumn('stock', '<=', 'min_stock');
            } elseif ($status === 'out') {
                $query->where('stock', 0);
            }
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        
        $allowedSorts = ['name', 'price', 'stock', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('penjual.products.index', compact('products', 'categories'));
    }

    public function createProductForm()
    {
        $this->authorize('create', Product::class);
        $categories = Category::all();
        return view('penjual.products.create', compact('categories'));
    }

    public function storeProduct(\App\Http\Requests\ProductStoreRequest $request)
    {
        $this->authorize('create', Product::class);
        $store = $this->getStore();

        $data = $request->all();
        $data['store_id'] = $store->id;

        $this->productService->createProduct($data, $request->file('image'));

        return redirect()->route('penjual.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function showProduct($id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)
            ->with(['category', 'variants', 'stockMutations' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }])
            ->findOrFail($id);

        $this->authorize('view', $product);

        return view('penjual.products.show', compact('product'));
    }

    public function editProductForm($id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->with('variants')->findOrFail($id);
        $this->authorize('update', $product);
        $categories = Category::all();
        return view('penjual.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(\App\Http\Requests\ProductUpdateRequest $request, $id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);
        $this->authorize('update', $product);

        $this->productService->updateProduct($product, $request->all(), $request->file('image'));

        return redirect()->route('penjual.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct($id)
    {
        $store = $this->getStore();
        $product = Product::where('store_id', $store->id)->findOrFail($id);
        $this->authorize('delete', $product);

        $this->productService->deleteProduct($product);

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function deleteVariant($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $product = Product::findOrFail($variant->product_id);
        $this->authorize('update', $product);

        $this->productService->deleteVariant($variant);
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

        try {
            $this->orderService->processOrder($order);
            return back()->with('success', 'Status pesanan diperbarui menjadi diproses.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function shipOrder(Request $request, $id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->findOrFail($id);
        $request->validate(['receipt_number' => 'required|string']);

        try {
            $this->orderService->shipOrder($order, $request->receipt_number);
            return back()->with('success', 'Nomor resi pengiriman berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function handleReturn(Request $request, $id)
    {
        $store = $this->getStore();
        $order = Order::where('store_id', $store->id)->findOrFail($id);

        $request->validate([
            'action' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string'
        ]);

        try {
            $this->orderService->handleReturnRequest($order, $request->action, $request->admin_notes);
            return back()->with('success', 'Status pengembalian barang berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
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

    /**
     * Get JSON data for realtime KPI card updates.
     */
    public function kpiData()
    {
        $store = $this->getStore();
        return response()->json([
            'totalRevenue' => 'Rp ' . number_format(Order::where('store_id', $store->id)->where('status', 'completed')->sum('grand_total'), 0, ',', '.'),
            'totalOrders' => number_format(Order::where('store_id', $store->id)->count(), 0, ',', '.'),
            'totalProducts' => number_format(Product::where('store_id', $store->id)->count(), 0, ',', '.'),
            'activeVouchers' => number_format(Voucher::where('store_id', $store->id)->where('end_date', '>=', now())->count(), 0, ',', '.'),
        ]);
    }
}
