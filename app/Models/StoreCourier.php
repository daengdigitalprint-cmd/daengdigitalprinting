<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreCourier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'base_price',
        'price_per_kg',
        'min_weight',
        'max_weight',
        'estimated_days',
        'is_active',
        'sort_order',
        'logo',
        'notes'
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'min_weight' => 'decimal:2',
        'max_weight' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getFormattedPriceAttribute()
    {
        if ($this->price_per_kg > 0) {
            return 'Rp ' . number_format($this->base_price, 0, ',', '.') . ' + Rp ' . number_format($this->price_per_kg, 0, ',', '.') . '/kg';
        }
        return 'Rp ' . number_format($this->base_price, 0, ',', '.');
    }

    public function calculateShippingCost($weight)
    {
        if ($weight < $this->min_weight || $weight > $this->max_weight) {
            return null;
        }

        return $this->base_price + ($this->price_per_kg * $weight);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
