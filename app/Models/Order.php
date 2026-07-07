<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function trackings()
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'desc');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function orderReturn()
    {
        return $this->hasOne(OrderReturn::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }
}
