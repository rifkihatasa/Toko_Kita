<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSalesStat extends Model
{
    use HasFactory;

    protected $table = 'product_sales_stats';
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
