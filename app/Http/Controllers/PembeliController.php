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

class PembeliController extends Controller
{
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

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1'
        ]);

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

        // Group cart items by store. To keep this simple and standard for transactional integrity,
        // we'll checkout the cart. If there are items from different stores, we will create one order per store.
        // This is the standard correct design for e-commerce multi-store checkout!
        $groupedCart = [];
        foreach ($cart as $key => $item) {
            $groupedCart[$item['store_id']][] = $item;
        }

        $courier = Courier::where('code', $request->shipping_courier)->first();
        $voucher = null;
        if ($request->voucher_code) {
            $voucher = Voucher::where('code', strtoupper($request->voucher_code))
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->where('quota', '>', 0)
                ->first();
        }

        $createdOrders = [];

        foreach ($groupedCart as $storeId => $items) {
            $totalAmount = 0;
            foreach ($items as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            // Calculate voucher discount if valid for this store or platform-wide
            $discount = 0;
            if ($voucher) {
                if ($voucher->store_id === null || $voucher->store_id == $storeId) {
                    if ($totalAmount >= $voucher->min_spend) {
                        if ($voucher->discount_type === 'fixed') {
                            $discount = $voucher->discount_value;
                        } else {
                            $discount = $totalAmount * ($voucher->discount_value / 100);
                            if ($voucher->max_discount && $discount > $voucher->max_discount) {
                                $discount = $voucher->max_discount;
                            }
                        }
                        // Decrement voucher quota
                        $voucher->decrement('quota');
                    }
                }
            }

            $shippingCost = $courier->base_rate; // Simple flat rate per store order
            $grandTotal = ($totalAmount - $discount) + $shippingCost;

            $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'buyer_id' => Auth::id(),
                'store_id' => $storeId,
                'invoice_number' => $invoice,
                'total_amount' => $totalAmount,
                'discount_amount' => $discount,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'status' => 'pending',
                'shipping_address' => Auth::user()->name . ', ' . $request->shipping_address . ' (' . (Auth::user()->phone ?? '-') . ')',
                'shipping_courier' => $request->shipping_courier,
                'notes' => $request->notes
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Deduct stock
                if ($item['variant_id']) {
                    $variant = ProductVariant::find($item['variant_id']);
                    $variant->decrement('stock', $item['quantity']);
                } else {
                    $product = Product::find($item['product_id']);
                    $product->decrement('stock', $item['quantity']);
                }
            }

            $order->trackings()->create([
                'status' => 'pending',
                'notes' => 'Pesanan berhasil dibuat. Menunggu pembayaran dari pembeli.'
            ]);

            $createdOrders[] = $order;
        }

        // Clear cart
        Session::forget('cart');

        return redirect()->route('pembeli.dashboard')->with('success', 'Checkout berhasil! Silakan lakukan pembayaran untuk pesanan Anda.');
    }

    // Buyer Dashboard & Orders history
    public function dashboard()
    {
        $orders = Order::where('buyer_id', Auth::id())->with('store')->orderBy('created_at', 'desc')->paginate(10);
        return view('pembeli.dashboard', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::where('buyer_id', Auth::id())->with(['store', 'items', 'items.product', 'items.variant', 'payment', 'orderReturn', 'trackings'])->findOrFail($id);
        return view('pembeli.order-detail', compact('order'));
    }

    // Payment proof upload
    public function uploadPayment(Request $request, $id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
        $request->validate([
            'payment_method' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_proof' => 'required|image|max:2048'
        ]);

        $proofPath = $request->file('payment_proof')->store('payments', 'public');

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'payment_proof' => $proofPath,
            'status' => 'pending'
        ]);

        $order->trackings()->create([
            'status' => 'pending',
            'notes' => 'Bukti pembayaran telah diunggah oleh pembeli. Menunggu konfirmasi penjual/admin.'
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan segera memverifikasinya.');
    }

    // Complete order manually
    public function completeOrder($id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
        if ($order->status === 'shipping') {
            $order->status = 'completed';
            $order->save();

            $order->trackings()->create([
                'status' => 'completed',
                'notes' => 'Pesanan telah diterima oleh pembeli. Transaksi selesai.'
            ]);

            return back()->with('success', 'Pesanan selesai. Terima kasih telah berbelanja!');
        }
        return back()->with('error', 'Status pesanan tidak valid.');
    }

    // Review Submit
    public function submitReview(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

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
    public function submitReturn(Request $request, $id)
    {
        $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
        if ($order->status !== 'completed') {
            return back()->with('error', 'Retur hanya bisa diajukan untuk pesanan yang sudah selesai.');
        }

        $request->validate([
            'reason' => 'required|string',
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('returns', 'public');
        }

        OrderReturn::create([
            'order_id' => $order->id,
            'reason' => $request->reason,
            'photo' => $photoPath,
            'status' => 'pending'
        ]);

        $order->status = 'returned';
        $order->save();

        $order->trackings()->create([
            'status' => 'returned',
            'notes' => 'Pembeli mengajukan retur barang dengan alasan: ' . $request->reason
        ]);

        return back()->with('success', 'Pengajuan retur berhasil dikirim. Menunggu tanggapan dari penjual.');
    }
}
