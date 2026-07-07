<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderTracking extends Model
{
    use HasFactory;

    protected $guarded = [];

    const UPDATED_AT = null;

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
