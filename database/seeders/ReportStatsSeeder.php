<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MonthlySalesSummary;
use App\Models\ProductSalesStat;
use App\Models\SellerPerformanceStat;
use App\Models\VoucherUsageStat;
use Illuminate\Support\Facades\DB;

class ReportStatsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed monthly_sales_summaries
        $monthlyData = Order::where('status', 'completed')
            ->select(
                'store_id',
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(grand_total - shipping_cost) as total_sales'),
                DB::raw('COUNT(id) as total_orders')
            )
            ->groupBy('store_id', 'month', 'year')
            ->get();

        $monthlyCount = 0;
        foreach ($monthlyData as $row) {
            $cogs = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.store_id', $row->store_id)
                ->where('orders.status', 'completed')
                ->whereMonth('orders.created_at', $row->month)
                ->whereYear('orders.created_at', $row->year)
                ->sum(DB::raw('order_items.purchase_price * order_items.quantity'));

            MonthlySalesSummary::updateOrCreate(
                [
                    'store_id' => $row->store_id,
                    'month' => $row->month,
                    'year' => $row->year,
                ],
                [
                    'total_sales' => $row->total_sales,
                    'total_orders' => $row->total_orders,
                    'total_cogs' => $cogs,
                    'gross_profit' => $row->total_sales - $cogs,
                ]
            );
            $monthlyCount++;
        }

        // 2. Seed product_sales_stats
        $productData = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.product_id')
            ->get();

        $productCount = 0;
        foreach ($productData as $row) {
            ProductSalesStat::updateOrCreate(
                ['product_id' => $row->product_id],
                [
                    'total_qty_sold' => $row->total_qty_sold,
                    'total_revenue' => $row->total_revenue,
                ]
            );
            $productCount++;
        }

        // 3. Seed seller_performance_stats
        $sellerData = Order::select('store_id')
            ->groupBy('store_id')
            ->get();

        $sellerCount = 0;
        foreach ($sellerData as $row) {
            $revenue = Order::where('store_id', $row->store_id)
                ->where('status', 'completed')
                ->sum(DB::raw('grand_total - shipping_cost'));

            $completed = Order::where('store_id', $row->store_id)
                ->where('status', 'completed')
                ->count();

            $cancelled = Order::where('store_id', $row->store_id)
                ->whereIn('status', ['cancelled', 'dibatalkan', 'returned'])
                ->count();

            SellerPerformanceStat::updateOrCreate(
                ['store_id' => $row->store_id],
                [
                    'total_revenue' => $revenue,
                    'completed_orders_count' => $completed,
                    'cancelled_orders_count' => $cancelled,
                ]
            );
            $sellerCount++;
        }

        // 4. Seed voucher_usage_stats
        $voucherData = Order::whereNotNull('voucher_id')
            ->select(
                'voucher_id',
                DB::raw('COUNT(id) as times_used'),
                DB::raw('SUM(discount_amount) as total_discount_given')
            )
            ->groupBy('voucher_id')
            ->get();

        $voucherCount = 0;
        foreach ($voucherData as $row) {
            VoucherUsageStat::updateOrCreate(
                ['voucher_id' => $row->voucher_id],
                [
                    'times_used' => $row->times_used,
                    'total_discount_given' => $row->total_discount_given,
                ]
            );
            $voucherCount++;
        }

        // Print stats for terminal verification
        echo "=== [ReportStatsSeeder] Seeding Complete ===\n";
        echo "monthly_sales_summaries : {$monthlyCount} records seeded/updated.\n";
        echo "product_sales_stats     : {$productCount} records seeded/updated.\n";
        echo "seller_performance_stats: {$sellerCount} records seeded/updated.\n";
        echo "voucher_usage_stats     : {$voucherCount} records seeded/updated.\n";
    }
}
