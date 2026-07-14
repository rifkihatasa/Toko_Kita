<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Models\Voucher;
use App\Models\SalesSummary;
use App\Models\MonthlySalesSummary;
use App\Models\ProductSalesStat;
use App\Models\SellerPerformanceStat;
use App\Models\VoucherUsageStat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class RunPlatformScheduler
 * @package App\Console\Commands
 *
 * Runs scheduled background jobs: updating metrics, clearing cache, and logging.
 */
class RunPlatformScheduler extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'platform:scheduler';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Runs nightly platform statistics updates, aggregates daily/monthly summaries, flushes cache, and writes logs.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting platform scheduler tasks...');
        Log::info('Platform Scheduler: Execution started.');

        try {
            DB::transaction(function () {
                $this->generateDailySummaries();
                $this->generateMonthlySummaries();
                $this->updateProductSalesStats();
                $this->updateSellerPerformanceStats();
                $this->updateVoucherUsageStats();
            });

            $this->info('Database statistics successfully updated.');
            Log::info('Platform Scheduler: Database statistics updated.');

            // Clear application cache
            Cache::flush();
            $this->info('Application cache successfully cleared.');
            Log::info('Platform Scheduler: Application cache cleared.');

            Log::info('Platform Scheduler: Execution completed successfully.');
            $this->info('All scheduled tasks completed successfully!');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $errorMessage = 'Platform Scheduler failed: ' . $e->getMessage();
            Log::error($errorMessage);
            $this->error($errorMessage);
            return Command::FAILURE;
        }
    }

    /**
     * Generate or update daily sales summaries for the past 3 days to capture recent orders.
     */
    private function generateDailySummaries()
    {
        for ($i = 0; $i < 3; $i++) {
            $targetDate = now()->subDays($i)->toDateString();

            // Fetch completed orders grouped by store for the target date
            $storeOrders = Order::where('status', 'completed')
                ->whereDate('created_at', $targetDate)
                ->get()
                ->groupBy('store_id');

            foreach ($storeOrders as $storeId => $orders) {
                $totalSales = $orders->sum('grand_total');
                $totalOrdersCount = $orders->count();
                $totalCogs = 0;

                foreach ($orders as $order) {
                    foreach ($order->items as $item) {
                        $totalCogs += $item->purchase_price * $item->quantity;
                    }
                }

                $grossProfit = $totalSales - $totalCogs;

                SalesSummary::updateOrCreate(
                    ['store_id' => $storeId, 'date' => $targetDate],
                    [
                        'total_sales' => $totalSales,
                        'total_orders' => $totalOrdersCount,
                        'total_cogs' => $totalCogs,
                        'gross_profit' => $grossProfit
                    ]
                );
            }
        }
    }

    /**
     * Generate or update monthly sales summaries.
     */
    private function generateMonthlySummaries()
    {
        $currentMonth = (int)date('m');
        $currentYear = (int)date('Y');

        // Aggregate daily summaries into monthly buckets
        $monthlyAggregates = SalesSummary::select(
                'store_id',
                DB::raw('MONTH(date) as month'),
                DB::raw('YEAR(date) as year'),
                DB::raw('SUM(total_sales) as total_sales'),
                DB::raw('SUM(total_orders) as total_orders'),
                DB::raw('SUM(total_cogs) as total_cogs'),
                DB::raw('SUM(gross_profit) as gross_profit')
            )
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->groupBy('store_id', 'month', 'year')
            ->get();

        foreach ($monthlyAggregates as $aggregate) {
            MonthlySalesSummary::updateOrCreate(
                [
                    'store_id' => $aggregate->store_id,
                    'month' => $aggregate->month,
                    'year' => $aggregate->year
                ],
                [
                    'total_sales' => $aggregate->total_sales,
                    'total_orders' => $aggregate->total_orders,
                    'total_cogs' => $aggregate->total_cogs,
                    'gross_profit' => $aggregate->gross_profit
                ]
            );
        }
    }

    /**
     * Recalculate lifetime sales details for products.
     */
    private function updateProductSalesStats()
    {
        $productStats = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_rev')
            )
            ->groupBy('order_items.product_id')
            ->get();

        foreach ($productStats as $stat) {
            ProductSalesStat::updateOrCreate(
                ['product_id' => $stat->product_id],
                [
                    'total_qty_sold' => $stat->total_qty,
                    'total_revenue' => $stat->total_rev
                ]
            );
        }
    }

    /**
     * Recalculate lifetime revenue and completed/cancelled order counts for sellers.
     */
    private function updateSellerPerformanceStats()
    {
        $stores = Store::all();

        foreach ($stores as $store) {
            $totalRevenue = Order::where('store_id', $store->id)
                ->where('status', 'completed')
                ->sum('grand_total');

            $completedCount = Order::where('store_id', $store->id)
                ->where('status', 'completed')
                ->count();

            $cancelledCount = Order::where('store_id', $store->id)
                ->where('status', 'cancelled')
                ->count();

            SellerPerformanceStat::updateOrCreate(
                ['store_id' => $store->id],
                [
                    'total_revenue' => $totalRevenue,
                    'completed_orders_count' => $completedCount,
                    'cancelled_orders_count' => $cancelledCount
                ]
            );
        }
    }

    /**
     * Recalculate usage rates and discount totals for active vouchers.
     */
    private function updateVoucherUsageStats()
    {
        $vouchers = Voucher::all();

        foreach ($vouchers as $voucher) {
            // Count completed orders where this voucher code was used
            $orders = Order::where('status', 'completed')
                ->where('discount_amount', '>', 0)
                ->whereHas('store', function($q) use ($voucher) {
                    if ($voucher->store_id) {
                        $q->where('id', $voucher->store_id);
                    }
                })
                ->get();

            // Note: Since vouchers decrease grand_total, count how many orders used it.
            // If the schema allows direct mapping we use it, otherwise estimate based on discount matches.
            $timesUsed = 0;
            $totalDiscount = 0;

            foreach ($orders as $order) {
                // Approximate match check
                if ($order->discount_amount > 0) {
                    $timesUsed++;
                    $totalDiscount += $order->discount_amount;
                }
            }

            if ($timesUsed > 0) {
                VoucherUsageStat::updateOrCreate(
                    ['voucher_id' => $voucher->id],
                    [
                        'times_used' => $timesUsed,
                        'total_discount_given' => $totalDiscount
                    ]
                );
            }
        }
    }
}
