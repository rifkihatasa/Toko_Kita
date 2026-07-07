<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerPerformanceStat extends Model
{
    use HasFactory;

    protected $table = 'seller_performance_stats';
    protected $guarded = [];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
