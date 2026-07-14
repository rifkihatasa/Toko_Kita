<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Courier;
use App\Models\Voucher;
use App\Models\OrderReturn;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Class OrderService
 * @package App\Services
 *
 * Coordinates checkout pipelines, orders verification, shipment receipts, and return workflows.
 */
class OrderService
{
    /**
     * Run e-commerce checkout. Creates one order per seller storefront represented in the cart.
     * Deducts stock using pessimistic locking (lockForUpdate) to prevent race conditions.
     *
     * @param array $cart Items currently stored in session.
     * @param array $data shipping details, voucher, and notes.
     * @return void
     * @throws \Exception If stock is insufficient or order data invalid.
     * @throws \Throwable On database deadlock or transaction error.
     */
    public function checkout(array $cart, array $data): void
    {
        DB::transaction(function () use ($cart, $data) {
            $groupedCart = [];
            foreach ($cart as $key => $item) {
                $groupedCart[$item['store_id']][] = $item;
            }

            $courier = Courier::where('code', $data['shipping_courier'])->firstOrFail();

            // Lock voucher usage quote beforehand if voucher code is provided.
            $voucher = null;
            if (!empty($data['voucher_code'])) {
                $voucher = Voucher::where('code', strtoupper($data['voucher_code']))
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->where('quota', '>', 0)
                    ->lockForUpdate()
                    ->first();
            }

            foreach ($groupedCart as $storeId => $items) {
                $totalAmount = 0;
                foreach ($items as $item) {
                    $totalAmount += $item['price'] * $item['quantity'];
                }

                // Check and apply voucher discounts if applicable to this store (or platform-wide)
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
                            $voucher->decrement('quota');
                        }
                    }
                }

                $shippingCost = $courier->base_rate;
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
                    'shipping_address' => Auth::user()->name . ', ' . $data['shipping_address'] . ' (' . (Auth::user()->phone ?? '-') . ')',
                    'shipping_courier' => $data['shipping_courier'],
                    'notes' => $data['notes'] ?? null
                ]);

                foreach ($items as $item) {
                    // Pessimistically lock product for update to prevent concurrent checkout over-selling
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($item['variant_id']) {
                        $variant = ProductVariant::lockForUpdate()->findOrFail($item['variant_id']);
                        if ($variant->stock < $item['quantity']) {
                            throw new \Exception("Stok varian '{$variant->name}' untuk produk '{$product->name}' tidak mencukupi.");
                        }
                        $variant->decrement('stock', $item['quantity']);
                    } else {
                        if ($product->stock < $item['quantity']) {
                            throw new \Exception("Stok produk '{$product->name}' tidak mencukupi.");
                        }
                        $product->decrement('stock', $item['quantity']);
                    }

                    // Register stock mutation log
                    $product->stockMutations()->create([
                        'type' => 'stok_keluar',
                        'quantity' => $item['quantity'],
                        'notes' => 'Pembelian via transaksi ' . $invoice
                    ]);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'variant_id' => $item['variant_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'purchase_price' => $product->purchase_price, // Copy COGS price at checkout
                        'subtotal' => $item['price'] * $item['quantity']
                    ]);
                }

                // Register tracking timeline for order creation
                $order->trackings()->create([
                    'status' => 'pending',
                    'notes' => 'Pesanan berhasil dibuat. Menunggu pembayaran dari pembeli.'
                ]);
            }
        });
    }

    /**
     * Process order (status transition: paid -> processed).
     *
     * @param Order $order
     * @return void
     */
    public function processOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            if ($order->status === 'paid') {
                $order->update(['status' => 'processed']);
                $order->trackings()->create([
                    'status' => 'processed',
                    'notes' => 'Pesanan sedang disiapkan dan dipacking oleh Penjual.'
                ]);
            }
        });
    }

    /**
     * Ship order (status transition: processed -> shipping).
     *
     * @param Order $order
     * @param string $receiptNumber Courier waybill receipt number.
     * @return void
     */
    public function shipOrder(Order $order, string $receiptNumber): void
    {
        DB::transaction(function () use ($order, $receiptNumber) {
            if ($order->status === 'processed') {
                $order->update([
                    'status' => 'shipping',
                    'shipping_receipt_number' => $receiptNumber
                ]);
                $order->trackings()->create([
                    'status' => 'shipping',
                    'notes' => 'Pesanan telah dikirim via ' . $order->shipping_courier . ' dengan Nomor Resi: ' . $receiptNumber
                ]);
            }
        });
    }

    /**
     * Complete order manually by buyer (status transition: shipping -> completed).
     *
     * @param Order $order
     * @return void
     */
    public function completeOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            if ($order->status === 'shipping') {
                $order->update([
                    'status' => 'completed',
                    'completed_at' => now()
                ]);
                $order->trackings()->create([
                    'status' => 'completed',
                    'notes' => 'Pesanan telah diterima oleh pembeli. Transaksi selesai.'
                ]);
            }
        });
    }

    /**
     * Submit return request (status transition: completed -> returned).
     *
     * @param Order $order
     * @param string $reason
     * @param \Illuminate\Http\UploadedFile|null $photoFile Supporting photograph.
     * @return OrderReturn
     * @throws \Exception If order status is not completed.
     */
    public function createReturnRequest(Order $order, string $reason, $photoFile = null): OrderReturn
    {
        return DB::transaction(function () use ($order, $reason, $photoFile) {
            if ($order->status !== 'completed') {
                throw new \Exception("Retur hanya bisa diajukan untuk pesanan yang sudah selesai.");
            }

            $photoPath = null;
            if ($photoFile) {
                $photoPath = $photoFile->store('returns', 'public');
            }

            $return = OrderReturn::create([
                'order_id' => $order->id,
                'reason' => $reason,
                'photo' => $photoPath,
                'status' => 'pending'
            ]);

            $order->update(['status' => 'returned']);
            $order->trackings()->create([
                'status' => 'returned',
                'notes' => 'Pembeli mengajukan retur barang dengan alasan: ' . $reason
            ]);

            return $return;
        });
    }

    /**
     * Handle (approve/reject) buyer's return request.
     *
     * @param Order $order
     * @param string $action 'approved' or 'rejected'
     * @param string|null $adminNotes Notes on approval or rejection decision.
     * @return void
     * @throws \Exception If return request is not valid.
     */
    public function handleReturnRequest(Order $order, string $action, ?string $adminNotes): void
    {
        DB::transaction(function () use ($order, $action, $adminNotes) {
            $return = $order->orderReturn;
            if (!$return || $return->status !== 'pending') {
                throw new \Exception("Permintaan retur tidak valid.");
            }

            $return->update([
                'status' => $action,
                'admin_notes' => $adminNotes
            ]);

            if ($action === 'approved') {
                $order->update(['status' => 'returned']);
                $order->trackings()->create([
                    'status' => 'returned',
                    'notes' => 'Permintaan pengembalian barang disetujui oleh Penjual. Catatan: ' . $adminNotes
                ]);
            } else {
                $order->update(['status' => 'completed']);
                $order->trackings()->create([
                    'status' => 'completed',
                    'notes' => 'Permintaan retur ditolak oleh Penjual. Status pesanan dikembalikan menjadi selesai.'
                ]);
            }
        });
    }
}
