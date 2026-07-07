<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesSummary extends Model
{
    use HasFactory;

    protected $table = 'sales_summaries';

    protected $guarded = [];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
