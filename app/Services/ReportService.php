<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Models\User;
use App\Exports\SalesExport;
use App\Exports\ProductExport;
use App\Exports\CustomerExport;
use App\Exports\PaymentExport;
use App\Exports\OrderExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

/**
 * Class ReportService
 * @package App\Services
 *
 * Provides functions to generate professional reports (PDF and Excel formats).
 */
class ReportService
{
    /**
     * Generate Invoice PDF.
     *
     * @param int $orderId
     * @return \Illuminate\Http\Response
     */
    public function downloadInvoicePdf(int $orderId)
    {
        $order = Order::with(['buyer', 'store', 'items', 'items.product', 'items.variant', 'payment'])->findOrFail($orderId);
        
        $pdf = Pdf::loadView('reports.invoice', compact('order'));
        return $pdf->download('invoice-' . $order->invoice_number . '.pdf');
    }

    /**
     * Generate Surat Jalan PDF.
     *
     * @param int $orderId
     * @return \Illuminate\Http\Response
     */
    public function downloadSuratJalanPdf(int $orderId)
    {
        $order = Order::with(['buyer', 'store', 'items', 'items.product', 'items.variant'])->findOrFail($orderId);
        
        $pdf = Pdf::loadView('reports.surat-jalan', compact('order'));
        return $pdf->download('surat-jalan-' . $order->invoice_number . '.pdf');
    }

    /**
     * Generate Products (Stock) PDF.
     *
     * @param int|null $storeId
     * @return \Illuminate\Http\Response
     */
    public function downloadProductsPdf(?int $storeId = null)
    {
        $query = Product::with(['variants', 'category', 'store']);
        if ($storeId) {
            $query->where('store_id', $storeId);
            $title = 'Laporan Stok Produk';
        } else {
            $title = 'Laporan Stok Produk - Semua Toko';
        }

        $products = $query->get();
        $pdf = Pdf::loadView('reports.products', compact('products', 'title'));
        return $pdf->download('laporan-stok-' . date('Ymd') . '.pdf');
    }

    /**
     * Generate Sales Report PDF.
     *
     * @param int|null $storeId
     * @param string|null $startDate
     * @param string|null $endDate
     * @return \Illuminate\Http\Response
     */
    public function downloadSalesPdf(?int $storeId = null, ?string $startDate = null, ?string $endDate = null)
    {
        $query = Order::with(['buyer', 'store'])->where('status', 'completed');
        if ($storeId) {
            $query->where('store_id', $storeId);
            $title = 'Laporan Penjualan Toko';
        } else {
            $title = 'Laporan Penjualan Platform';
        }
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('reports.sales', compact('orders', 'title'));
        return $pdf->download('laporan-penjualan-' . date('Ymd') . '.pdf');
    }

    /**
     * Generate Payments Reconciliation PDF.
     *
     * @param int|null $storeId
     * @return \Illuminate\Http\Response
     */
    public function downloadPaymentsPdf(?int $storeId = null)
    {
        $query = Payment::with(['order', 'order.buyer', 'order.store']);
        if ($storeId) {
            $query->whereHas('order', function($q) use ($storeId) {
                $q->where('store_id', $storeId);
            });
            $title = 'Laporan Pembayaran Toko';
        } else {
            $title = 'Laporan Pembayaran Platform';
        }

        $payments = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('reports.payments', compact('payments', 'title'));
        return $pdf->download('laporan-pembayaran-' . date('Ymd') . '.pdf');
    }

    /**
     * Generate Customer Registry PDF.
     *
     * @param int|null $storeId
     * @return \Illuminate\Http\Response
     */
    public function downloadCustomersPdf(?int $storeId = null)
    {
        $query = User::where('role', 'pembeli');
        if ($storeId) {
            $query->whereHas('orders', function($q) use ($storeId) {
                $q->where('store_id', $storeId);
            });
            $title = 'Laporan Customer Toko';
        } else {
            $title = 'Laporan Customer Platform';
        }

        $customers = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('reports.customers', compact('customers', 'title'));
        return $pdf->download('laporan-customer-' . date('Ymd') . '.pdf');
    }

    /**
     * Excel Exports download triggers
     */

    public function downloadSalesExcel(?int $storeId = null, ?string $startDate = null, ?string $endDate = null)
    {
        $filename = 'rekap-penjualan-' . ($storeId ? 'toko' : 'global') . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new SalesExport($storeId, $startDate, $endDate), $filename);
    }

    public function downloadProductsExcel(?int $storeId = null)
    {
        $filename = 'rekap-produk-' . ($storeId ? 'toko' : 'global') . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new ProductExport($storeId), $filename);
    }

    public function downloadCustomersExcel(?int $storeId = null)
    {
        $filename = 'rekap-customer-' . ($storeId ? 'toko' : 'global') . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new CustomerExport($storeId), $filename);
    }

    public function downloadPaymentsExcel(?int $storeId = null)
    {
        $filename = 'rekap-pembayaran-' . ($storeId ? 'toko' : 'global') . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new PaymentExport($storeId), $filename);
    }

    public function downloadOrdersExcel(?int $storeId = null)
    {
        $filename = 'rekap-order-' . ($storeId ? 'toko' : 'global') . '-' . date('Ymd') . '.xlsx';
        return Excel::download(new OrderExport($storeId), $filename);
    }
}
