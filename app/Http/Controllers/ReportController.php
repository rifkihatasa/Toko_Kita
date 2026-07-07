<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // Helper to check store ownership
    private function getSellerStore()
    {
        return Auth::user()->store;
    }

    // 1. Cetak: Invoice Pesanan (PDF)
    public function invoicePdf($id)
    {
        $order = Order::with(['buyer', 'store', 'items', 'items.product', 'items.variant', 'payment'])->findOrFail($id);

        // Security check: only buyer, seller of the store, or admin can print this
        $user = Auth::user();
        if ($user->role === 'pembeli' && $order->buyer_id !== $user->id) {
            abort(403);
        }
        if ($user->role === 'penjual' && $order->store_id !== $user->store->id) {
            abort(403);
        }

        $pdf = Pdf::loadView('reports.invoice', compact('order'));
        return $pdf->download('invoice-' . $order->invoice_number . '.pdf');
    }

    // 2. Cetak: Surat Jalan Pengiriman (PDF)
    public function suratJalanPdf($id)
    {
        $order = Order::with(['buyer', 'store', 'items', 'items.product', 'items.variant'])->findOrFail($id);

        // Security check: only seller of the store can print this
        $store = $this->getSellerStore();
        if (Auth::user()->role === 'penjual' && $order->store_id !== $store->id) {
            abort(403);
        }

        $pdf = Pdf::loadView('reports.surat-jalan', compact('order'));
        return $pdf->download('surat-jalan-' . $order->invoice_number . '.pdf');
    }

    // 3. Cetak: Laporan Stok Produk (PDF)
    public function stockPdf()
    {
        $user = Auth::user();
        if ($user->role === 'penjual') {
            $store = $this->getSellerStore();
            $products = Product::where('store_id', $store->id)->with('variants', 'category')->get();
            $title = 'Laporan Stok Produk - ' . $store->name;
        } else { // admin
            $products = Product::with(['variants', 'category', 'store'])->get();
            $title = 'Laporan Stok Produk - Semua Toko';
        }

        $pdf = Pdf::loadView('reports.stock', compact('products', 'title'));
        return $pdf->download('laporan-stok-' . date('Ymd') . '.pdf');
    }

    // 3b. Excel: Laporan Stok Produk (CSV)
    public function stockExcel()
    {
        $user = Auth::user();
        if ($user->role === 'penjual') {
            $store = $this->getSellerStore();
            $products = Product::where('store_id', $store->id)->with('variants', 'category')->get();
            $filename = 'stok-' . $store->slug . '-' . date('Ymd') . '.csv';
        } else { // admin
            $products = Product::with(['variants', 'category', 'store'])->get();
            $filename = 'stok-semua-toko-' . date('Ymd') . '.csv';
        }

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $filename,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use($products, $user) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper excel opening
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($user->role === 'admin') {
                fputcsv($file, ['ID', 'Nama Toko', 'Kategori', 'Nama Produk', 'Harga Base', 'Diskon (%)', 'Varian', 'Harga Varian', 'Stok Total / Varian']);
                foreach ($products as $p) {
                    if ($p->variants->count() > 0) {
                        foreach ($p->variants as $v) {
                            fputcsv($file, [
                                $p->id,
                                $p->store->name,
                                $p->category ? $p->category->name : '-',
                                $p->name,
                                $p->price,
                                $p->discount,
                                $v->name,
                                $p->price + $v->additional_price,
                                $v->stock
                            ]);
                        }
                    } else {
                        fputcsv($file, [
                            $p->id,
                            $p->store->name,
                            $p->category ? $p->category->name : '-',
                            $p->name,
                            $p->price,
                            $p->discount,
                            '-',
                            $p->price,
                            $p->stock
                        ]);
                    }
                }
            } else {
                fputcsv($file, ['ID', 'Kategori', 'Nama Produk', 'Harga Base', 'Diskon (%)', 'Varian', 'Harga Varian', 'Stok Total / Varian']);
                foreach ($products as $p) {
                    if ($p->variants->count() > 0) {
                        foreach ($p->variants as $v) {
                            fputcsv($file, [
                                $p->id,
                                $p->category ? $p->category->name : '-',
                                $p->name,
                                $p->price,
                                $p->discount,
                                $v->name,
                                $p->price + $v->additional_price,
                                $v->stock
                            ]);
                        }
                    } else {
                        fputcsv($file, [
                            $p->id,
                            $p->category ? $p->category->name : '-',
                            $p->name,
                            $p->price,
                            $p->discount,
                            '-',
                            $p->price,
                            $p->stock
                        ]);
                    }
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 4. Excel: Rekap Penjualan Harian/Mingguan/Bulanan (CSV)
    public function salesExcel(Request $request)
    {
        $user = Auth::user();
        $query = Order::with(['buyer', 'store', 'items'])->where('status', 'completed');

        if ($user->role === 'penjual') {
            $store = $this->getSellerStore();
            $query->where('store_id', $store->id);
            $filename = 'rekap-penjualan-' . $store->slug . '-' . date('Ymd') . '.csv';
        } else {
            $filename = 'rekap-penjualan-global-' . date('Ymd') . '.csv';
        }

        // Optional date filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->orderBy('created_at', 'asc')->get();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $filename,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use($orders, $user) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['Tanggal', 'Nomor Invoice', 'Nama Toko', 'Pembeli', 'Total Item (Subtotal)', 'Voucher Diskon', 'Ongkos Kirim', 'Grand Total']);

            foreach ($orders as $o) {
                fputcsv($file, [
                    $o->created_at->format('Y-m-d H:i'),
                    $o->invoice_number,
                    $o->store->name,
                    $o->buyer->name,
                    $o->total_amount,
                    $o->discount_amount,
                    $o->shipping_cost,
                    $o->grand_total
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 5. Excel: Ekspor Data Pesanan & Pembeli (CSV)
    public function customersExcel()
    {
        $user = Auth::user();
        if ($user->role === 'penjual') {
            $store = $this->getSellerStore();
            // Get orders from their store, containing unique customers details
            $orders = Order::where('store_id', $store->id)
                ->with(['buyer'])
                ->orderBy('created_at', 'desc')
                ->get();
            $filename = 'data-pesanan-pembeli-' . $store->slug . '-' . date('Ymd') . '.csv';
        } else { // admin
            $orders = Order::with(['buyer', 'store'])
                ->orderBy('created_at', 'desc')
                ->get();
            $filename = 'data-pesanan-pembeli-global-' . date('Ymd') . '.csv';
        }

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $filename,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use($orders, $user) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($user->role === 'admin') {
                fputcsv($file, ['Tanggal Pesan', 'No Invoice', 'Toko Penjual', 'Nama Pembeli', 'Email Pembeli', 'No Telepon', 'Alamat Pengiriman', 'Total Transaksi', 'Status']);
                foreach ($orders as $o) {
                    fputcsv($file, [
                        $o->created_at->format('Y-m-d H:i'),
                        $o->invoice_number,
                        $o->store->name,
                        $o->buyer->name,
                        $o->buyer->email,
                        $o->buyer->phone ?? '-',
                        $o->shipping_address,
                        $o->grand_total,
                        $o->status
                    ]);
                }
            } else {
                fputcsv($file, ['Tanggal Pesan', 'No Invoice', 'Nama Pembeli', 'Email Pembeli', 'No Telepon', 'Alamat Pengiriman', 'Total Transaksi', 'Status']);
                foreach ($orders as $o) {
                    fputcsv($file, [
                        $o->created_at->format('Y-m-d H:i'),
                        $o->invoice_number,
                        $o->buyer->name,
                        $o->buyer->email,
                        $o->buyer->phone ?? '-',
                        $o->shipping_address,
                        $o->grand_total,
                        $o->status
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
