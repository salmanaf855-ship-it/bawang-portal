<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    protected $fillable = [
        'price_id', 'product_name', 'price', 'unit', 'description', 'recorded_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'recorded_at' => 'date',
    ];

    public function price()
    {
        return $this->belongsTo(Price::class);
    }
}
