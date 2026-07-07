<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlySalesSummary extends Model
{
    use HasFactory;

    protected $table = 'monthly_sales_summaries';
    protected $guarded = [];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
