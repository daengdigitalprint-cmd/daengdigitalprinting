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

    /**
     * Kartu flash sale untuk toko (beranda dan halaman Promo).
     */
    public static function storefrontCards(int $limit = 10): array
    {
        // Flash sale yang sedang berjalan, yang paling cepat berakhir di depan.
        // Hanya yang harga flash-nya benar-benar lebih murah (lihat FlashSale::running).
        return static::running()
            ->with('product')
            ->orderBy('end_at')
            ->get()
            ->unique('product_id')
            ->take($limit)
            ->values()
            ->map(function ($flashSale) {
                $product = $flashSale->product;
                $salePrice = (int) $flashSale->discount_price;
                $normalPrice = max((int) $product->price, (int) $product->original_price);
                // Sesuai pesanan: tidak ada "sisa stok" yang perlu ditampilkan
                $stock = ($product->is_digital || $product->made_to_order) ? null : (int) $product->stock;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'originalPrice' => $normalPrice,
                    'salePrice' => $salePrice,
                    'discount' => (int) round((($normalPrice - $salePrice) / $normalPrice) * 100),
                    'image' => $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-product.svg'),
                    'image_srcset' => \App\Support\ResponsiveImage::thumbnailSrcset($product->image),
                    // Stok asli; label "Sisa X" hanya bila memang tinggal sedikit
                    'stockLeft' => $stock,
                    'lowStock' => $stock !== null && $stock > 0 && $stock <= 20,
                    'soldOut' => $stock === 0,
                    'endAt' => $flashSale->end_at->toIso8601String(),
                ];
            })
            ->all();
    }
}
