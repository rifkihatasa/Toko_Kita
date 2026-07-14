<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Voucher
 * @package App\Models
 *
 * @property int $id
 * @property int|null $store_id
 * @property string $code
 * @property string $discount_type
 * @property float $discount_value
 * @property float $min_spend
 * @property float|null $max_discount
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property int $quota
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Voucher extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'code',
        'discount_type',
        'discount_value',
        'min_spend',
        'max_discount',
        'start_date',
        'end_date',
        'quota',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'store_id' => 'integer',
        'discount_value' => 'decimal:2',
        'min_spend' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'quota' => 'integer',
    ];

    /**
     * Get the store that owns this voucher (null if global platform voucher).
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    /**
     * Get the usage statistics for this voucher.
     */
    public function voucherUsageStat(): HasOne
    {
        return $this->hasOne(VoucherUsageStat::class, 'voucher_id');
    }

    /**
     * Scope a query to only include active vouchers.
     */
    public function scopeActive(Builder $query): Builder
    {
        $today = now()->toDateString();
        return $query->where('quota', '>', 0)
                     ->where('start_date', '<=', $today)
                     ->where('end_date', '>=', $today);
    }

    /**
     * Scope a query to only include global platform-wide vouchers.
     */
    public function scopeGlobal(Builder $query): Builder
    {
        return $query->whereNull('store_id');
    }
}
