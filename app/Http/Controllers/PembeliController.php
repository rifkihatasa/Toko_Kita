<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Store;
use App\Models\Courier;
use App\Models\Voucher;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Models\OrderReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PembeliController extends Controller
{
    protected $orderService;
    protected $paymentService;

    /**
     * PembeliController constructor.
     *
     * @param \App\Services\OrderService $orderService
     * @param \App\Services\PaymentService $paymentService
     */
    public function __construct(\App\Services\OrderService $orderService, \App\Services\PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }
    // Product Catalog
    public function index(Request $request)
    {
        $query = Product::with('store', 'category')->where('stock', '>', 0);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $products = $query->paginate(12);
        return view('pembeli.catalog', compact('products'));
    }

    public function showProduct($slug)
    {
        $product = Product::with(['store', 'category', 'variants', 'reviews' => function($q) {
            $q->where('is_moderated', true)->with('user');
        }])->where('slug', $slug)->firstOrFail();

        return view('pembeli.product-detail', compact('product'));
    }

    // Session Cart Management
    public function cart()
    {
        $cart = Session::get('cart', []);
        $couriers = Courier::all();
        return view('pembeli.cart', compact('cart', 'couriers'));
    }

    public function addToCart(\App\Http\Requests\CartStoreRequest $request)
    {

        $product = Product::findOrFail($request->product_id);
        $variant = null;
        $price = $product->price;

        // Apply discount if any
        if ($product->discount > 0) {
            $price = $price - ($price * ($product->discount / 100));
        }

        if ($request->variant_id) {
            $variant = ProductVariant::findOrFail($request->variant_id);
            $price += $variant->additional_price;
        }

        $cart = Session::get('cart', []);
        $cartKey = $product->id . '_' . ($request->variant_id ?? '0');

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'variant_id' => $request->variant_id,
                'variant_name' => $variant ? $variant->name : null,
                'quantity' => $request->quantity,
                'price' => $price,
                'image' => $product->image,
                'store_id' => $product->store_id,
                'store_name' => $product->store->name
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('pembeli.cart')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request)
    {
        $cart = Session::get('cart', []);
        if ($request->filled('quantities')) {
            foreach ($request->quantities as $key => $qty) {
                if (isset($cart[$key])) {
                    if ($qty <= 0) {
                        unset($cart[$key]);
                    } else {
                        $cart[$key]['quantity'] = $qty;
                    }
                }
            }
            Session::put('cart', $cart);
        }
        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function removeFromCart($key)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put('cart', $cart);
        }
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // Checkout Order
    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('pembeli.cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_courier' => 'required|exists:couriers,code',
            'voucher_code' => 'nullable|string'
        ]);

        try {
            $this->orderService->checkout($cart, $request->all());
            Session::forget('cart');
            return redirect()->route('pembeli.dashboard')->with('success', 'Checkout berhasil! Silakan lakukan pembayaran untuk pesanan Anda.');
        } catch (\Exception $e) {
            return redirect()->route('pembeli.cart')->with('error', $e->getMessage());
        }
    }

    // Buyer Dashboard & Orders history
    public function dashboard()
    {
        $orders = Order::where('buyer_id', Auth::id())->with('store')->orderBy('created_at', 'desc')->paginate(10);
        return view('pembeli.dashboard', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::where('buyer_id', Auth::id())
            ->with(['store', 'items', 'items.product', 'items.variant', 'payment', 'payments', 'orderReturn', 'trackings'])
            ->findOrFail($id);
        return view('pembeli.order-detail', compact('order'));
    }

    // Payment proof upload
    public function uploadPayment(\App\Http\Requests\PaymentStoreRequest $request, $id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);

        $this->paymentService->uploadPaymentProof($order, $request->all(), $request->file('payment_proof'));

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan segera memverifikasinya.');
    }

    // Complete order manually
    public function completeOrder($id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
        try {
            $this->orderService->completeOrder($order);
            return back()->with('success', 'Pesanan selesai. Terima kasih telah berbelanja!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Review Submit
    public function submitReview(\App\Http\Requests\ReviewStoreRequest $request)
    {
        $item = OrderItem::with('order')->findOrFail($request->order_item_id);

        if ($item->order->buyer_id !== Auth::id() || $item->order->status !== 'completed') {
            return back()->with('error', 'Anda tidak dapat mengulas produk ini.');
        }

        // Check if review already exists
        $exists = Review::where('order_item_id', $item->id)->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'order_item_id' => $item->id,
            'product_id' => $item->product_id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_moderated' => false // needs admin moderation first
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim dan menunggu moderasi admin sebelum ditampilkan.');
    }

    // Return Request
    public function submitReturn(\App\Http\Requests\OrderReturnStoreRequest $request, $id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
        try {
            $this->orderService->createReturnRequest($order, $request->reason, $request->file('photo'));
            return back()->with('success', 'Pengajuan retur berhasil dikirim. Menunggu tanggapan dari penjual.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
