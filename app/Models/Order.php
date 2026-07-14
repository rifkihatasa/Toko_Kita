<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Order
 * @package App\Models
 *
 * @property int $id
 * @property int $buyer_id
 * @property int $store_id
 * @property int|null $voucher_id
 * @property string $invoice_number
 * @property float $total_amount
 * @property float $discount_amount
 * @property float $shipping_cost
 * @property float $grand_total
 * @property string $status
 * @property string $payment_status
 * @property string $shipping_address
 * @property string $shipping_courier
 * @property string|null $shipping_receipt_number
 * @property string|null $courier
 * @property string|null $waybill
 * @property string|null $snap_token
 * @property string|null $payment_proof
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'buyer_id',
        'store_id',
        'voucher_id',
        'invoice_number',
        'total_amount',
        'discount_amount',
        'shipping_cost',
        'grand_total',
        'status',
        'payment_status',
        'shipping_address',
        'shipping_courier',
        'shipping_receipt_number',
        'courier',
        'waybill',
        'snap_token',
        'payment_proof',
        'notes',
        'completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'buyer_id' => 'integer',
        'store_id' => 'integer',
        'voucher_id' => 'integer',
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the buyer (user) who placed the order.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * Get the store associated with the order.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    /**
     * Get the voucher used in this order.
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    /**
     * Get the items (products) in this order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Get the tracking logs for this order.
     */
    public function trackings(): HasMany
    {
        return $this->hasMany(OrderTracking::class, 'order_id');
    }

    /**
     * Get the return request for this order (if any).
     */
    public function returns(): HasOne
    {
        return $this->hasOne(OrderReturn::class, 'order_id');
    }

    /**
     * Get the return request for this order (alias for returns).
     */
    public function orderReturn(): HasOne
    {
        return $this->hasOne(OrderReturn::class, 'order_id');
    }

    /**
     * Get the payments associated with this order.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    /**
     * Get the latest/primary payment for this order (singular).
     * Used in views to check if a payment has been uploaded.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id')->latestOfMany();
    }

    /**
     * Scope a query to only include orders of a specific status.
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include orders of a specific payment status.
     */
    public function scopeByPaymentStatus(Builder $query, string $status): Builder
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope a query to only include completed orders.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }
}
