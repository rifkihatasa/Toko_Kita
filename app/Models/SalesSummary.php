<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SalesSummary
 * @package App\Models
 *
 * @property int $id
 * @property int $store_id
 * @property \Illuminate\Support\Carbon $date
 * @property float $total_sales
 * @property int $total_orders
 * @property float $total_cogs
 * @property float $gross_profit
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class SalesSummary extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'date',
        'total_sales',
        'total_orders',
        'total_cogs',
        'gross_profit',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'store_id' => 'integer',
        'date' => 'date',
        'total_sales' => 'decimal:2',
        'total_orders' => 'integer',
        'total_cogs' => 'decimal:2',
        'gross_profit' => 'decimal:2',
    ];

    /**
     * Get the store associated with this summary.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }
}
