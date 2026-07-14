<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class VoucherUsageStat
 * @package App\Models
 *
 * @property int $id
 * @property int $voucher_id
 * @property int $times_used
 * @property float $total_discount_given
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class VoucherUsageStat extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'voucher_id',
        'times_used',
        'total_discount_given',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'voucher_id' => 'integer',
        'times_used' => 'integer',
        'total_discount_given' => 'decimal:2',
    ];

    /**
     * Get the voucher associated with these usage stats.
     */
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }
}
