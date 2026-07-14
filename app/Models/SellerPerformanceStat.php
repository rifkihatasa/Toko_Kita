<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SellerPerformanceStat
 * @package App\Models
 *
 * @property int $id
 * @property int $store_id
 * @property float $total_revenue
 * @property int $completed_orders_count
 * @property int $cancelled_orders_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class SellerPerformanceStat extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'total_revenue',
        'completed_orders_count',
        'cancelled_orders_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'store_id' => 'integer',
        'total_revenue' => 'decimal:2',
        'completed_orders_count' => 'integer',
        'cancelled_orders_count' => 'integer',
    ];

    /**
     * Get the store associated with these performance stats.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}
