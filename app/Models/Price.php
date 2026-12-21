<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = [
        'name', 'category', 'description',
        'unit', 'price', 'is_active', 'order', 'updated_at_custom',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'updated_at_custom' => 'datetime',
    ];

    public function histories()
    {
        return $this->hasMany(PriceHistory::class)->orderByDesc('recorded_at');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }
}
