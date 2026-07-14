<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Store
 * @package App\Models
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $address
 * @property int|null $city_id
 * @property float $balance
 * @property string $status
 * @property string|null $logo
 * @property string|null $banner
 * @property string|null $notes
 * @property array|null $operational_hours
 * @property string|null $shipping_area
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Store extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'address',
        'city_id',
        'balance',
        'status',
        'logo',
        'banner',
        'notes',
        'operational_hours',
        'shipping_area',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'city_id' => 'integer',
        'balance' => 'decimal:2',
        'operational_hours' => 'array',
    ];

    /**
     * Get the user that owns the store.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the products for the store.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'store_id');
    }

    /**
     * Get the store categories for the store (mapped as categories in class diagram).
     */
    public function categories(): HasMany
    {
        return $this->hasMany(StoreCategory::class, 'store_id');
    }

    /**
     * Get the orders for the store.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'store_id');
    }

    /**
     * Get the daily sales summaries for the store.
     */
    public function salesSummaries(): HasMany
    {
        return $this->hasMany(SalesSummary::class, 'store_id');
    }

    /**
     * Get the monthly sales summaries for the store.
     */
    public function monthlySalesSummaries(): HasMany
    {
        return $this->hasMany(MonthlySalesSummary::class, 'store_id');
    }

    /**
     * Get the performance stats for the store.
     */
    public function sellerPerformanceStat(): HasOne
    {
        return $this->hasOne(SellerPerformanceStat::class, 'store_id');
    }

    /**
     * Get the vouchers offered by the store.
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'store_id');
    }

    /**
     * Scope a query to only include active stores.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include pending stores.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include rejected stores.
     */
    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }
}
