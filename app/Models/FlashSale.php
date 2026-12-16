<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'discount_price',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected $casts = [
        'discount_price' => 'decimal:2',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Flash sale yang sedang berjalan: aktif, dalam periode, produknya aktif,
     * dan harga flash lebih murah dari harga normal.
     */
    public function scopeRunning($query)
    {
        return $query->where('is_active', true)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->whereHas('product', fn ($q) => $q->where('is_active', true)
                ->whereColumn('products.price', '>', 'flash_sales.discount_price'));
    }

    /**
     * Flash sale berjalan per product_id, dimuat sekali per request.
     * Jika satu produk punya beberapa, dipakai harga yang paling murah.
     *
     * @return \Illuminate\Support\Collection<int, FlashSale>
     */
    public static function runningByProduct()
    {
        return once(fn () => static::running()
            ->orderBy('discount_price')
            ->get()
            ->unique('product_id')
            ->keyBy('product_id'));
    }
}
