<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class OrderTracking
 * @package App\Models
 *
 * @property int $id
 * @property int $order_id
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon $created_at
 */
class OrderTracking extends Model
{
    use HasFactory;

    /**
     * Disable standard updated_at as it is not present in migrations.
     */
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'status',
        'notes',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Get the order associated with this tracking log.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
