<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Store;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. KPI Metrics
        $totalOmzet = Order::where('status', 'completed')->sum('grand_total');
        $totalOrders = Order::count();
        $newBuyers = User::where('role', 'pembeli')->where('created_at', '>=', Carbon::now()->subDays(30))->count();
        $totalSellers = User::where('role', 'penjual')->count();

        // 2. Chart Data: Tren Penjualan (last 30 days completed orders)
        $salesTrend = Order::where('status', 'completed')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // 3. Chart Data: Produk Terlaris (top 5 products by quantity)
        $topProducts = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // 4. Chart Data: Performa Penjual
        $sellerPerformance = Store::join('orders', 'stores.id', '=', 'orders.store_id')
            ->leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
            ->join('products', 'products.store_id', '=', 'stores.id')
            ->select(
                'stores.name as store_name',
                DB::raw('SUM(orders.grand_total) as total_revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('AVG(reviews.rating) as average_rating')
            )
            ->groupBy('stores.id', 'stores.name')
            ->get();

        // 5. Chart Data: Bagan Status Pesanan
        $orderStatuses = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // 6. Chart Data: Analisis Rating
        $ratingAnalysis = Review::select('rating', DB::raw('COUNT(*) as count'))
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get();

        // Get latest orders for dashboard display
        $latestOrders = Order::with(['buyer', 'store'])->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalOmzet',
            'totalOrders',
            'newBuyers',
            'totalSellers',
            'salesTrend',
            'topProducts',
            'sellerPerformance',
            'orderStatuses',
            'ratingAnalysis',
            'latestOrders'
        ));
    }

    public function reviews()
    {
        $reviews = Review::with(['user', 'product', 'product.store'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.reviews', compact('reviews'));
    }

    public function moderateReview(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $review->is_moderated = !$review->is_moderated;
        $review->moderated_by = auth()->id();
        $review->moderated_at = now();
        $review->save();

        return back()->with('success', 'Status moderasi ulasan berhasil diperbarui.');
    }

    public function deleteReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    public function payments()
    {
        $payments = Payment::with(['order', 'order.buyer', 'order.store'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.payments', compact('payments'));
    }

    public function verifyPayment($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->status = 'verified';
        $payment->verified_by = auth()->id();
        $payment->reconciled_at = now();
        $payment->save();

        // Update the corresponding order status to paid
        $order = $payment->order;
        if ($order->status === 'pending') {
            $order->status = 'paid';
            $order->save();

            // Add order tracking timeline
            $order->trackings()->create([
                'status' => 'paid',
                'notes' => 'Pembayaran Anda telah diverifikasi oleh Admin. Pesanan siap diteruskan ke Penjual.'
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil diverifikasi dan direkonsiliasi.');
    }

    public function rejectPayment($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->status = 'rejected';
        $payment->verified_by = auth()->id();
        $payment->save();

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
