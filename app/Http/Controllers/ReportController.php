<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\ReportService;
use Illuminate\Support\Facades\Auth;

/**
 * Class ReportController
 * @package App\Http\Controllers
 *
 * Interfaces between HTTP requests and the ReportService layer.
 */
class ReportController extends Controller
{
    protected $reportService;

    /**
     * ReportController constructor.
     *
     * @param ReportService $reportService
     */
    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Download Invoice PDF.
     */
    public function invoicePdf($id)
    {
        $order = Order::findOrFail($id);
        $user = Auth::user();
        
        // Authorization check: only buyer, seller of the store, or admin can print this
        if ($user->role === 'pembeli' && $order->buyer_id !== $user->id) {
            abort(403);
        }
        if ($user->role === 'penjual' && $order->store_id !== $user->store->id) {
            abort(403);
        }

        return $this->reportService->downloadInvoicePdf($id);
    }

    /**
     * Download Surat Jalan PDF.
     */
    public function suratJalanPdf($id)
    {
        $order = Order::findOrFail($id);
        $user = Auth::user();

        // Authorization check: only seller of the store or admin can print this
        if ($user->role === 'penjual' && $order->store_id !== $user->store->id) {
            abort(403);
        }

        return $this->reportService->downloadSuratJalanPdf($id);
    }

    /**
     * Download Products PDF.
     */
    public function productsPdf()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadProductsPdf($storeId);
    }

    /**
     * Legacy Stock PDF alias mapping.
     */
    public function stockPdf()
    {
        return $this->productsPdf();
    }

    /**
     * Download Products Excel.
     */
    public function productsExcel()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadProductsExcel($storeId);
    }

    /**
     * Legacy Stock Excel alias mapping.
     */
    public function stockExcel()
    {
        return $this->productsExcel();
    }

    /**
     * Download Sales PDF.
     */
    public function salesPdf(Request $request)
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadSalesPdf($storeId, $request->start_date, $request->end_date);
    }

    /**
     * Download Sales Excel.
     */
    public function salesExcel(Request $request)
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadSalesExcel($storeId, $request->start_date, $request->end_date);
    }

    /**
     * Download Customers PDF.
     */
    public function customersPdf()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadCustomersPdf($storeId);
    }

    /**
     * Download Customers Excel.
     */
    public function customersExcel()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadCustomersExcel($storeId);
    }

    /**
     * Download Payments PDF.
     */
    public function paymentsPdf()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadPaymentsPdf($storeId);
    }

    /**
     * Download Payments Excel.
     */
    public function paymentsExcel()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadPaymentsExcel($storeId);
    }

    /**
     * Download Orders Excel.
     */
    public function ordersExcel()
    {
        $user = Auth::user();
        $storeId = $user->role === 'penjual' ? $user->store->id : null;
        return $this->reportService->downloadOrdersExcel($storeId);
    }
}
