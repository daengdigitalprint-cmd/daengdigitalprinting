<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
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
        'notes',
        'free_shipping',
        'free_shipping_min_order',
        'free_shipping_city',
        'service_area',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'min_weight' => 'decimal:2',
        'max_weight' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'free_shipping' => 'boolean',
        'free_shipping_min_order' => 'integer',
    ];

    private const FREE_SHIPPING_CACHE = 'store_courier_free_shipping_v1';

    protected static function booted(): void
    {
        // Label "Gratis Ongkir" di kartu produk dibaca dari cache
        static::saved(fn () => Cache::forget(self::FREE_SHIPPING_CACHE));
        static::deleted(fn () => Cache::forget(self::FREE_SHIPPING_CACHE));
    }

    /**
     * Kurir ini mengantar ke kota tujuan ini? Area kosong = semua kota.
     */
    public function servesCity(?string $city): bool
    {
        $area = trim((string) $this->service_area);

        return $area === '' || stripos((string) $city, $area) !== false;
    }

    /**
     * Gratis ongkir berlaku untuk belanja dan kota tujuan ini?
     */
    public function freeShippingApplies(int $subtotal, ?string $city): bool
    {
        return $this->free_shipping
            && $subtotal >= (int) $this->free_shipping_min_order
            && $this->freeShippingCovers($city);
    }

    public function freeShippingCovers(?string $city): bool
    {
        $area = trim((string) $this->free_shipping_city);

        return $area === '' || stripos((string) $city, $area) !== false;
    }

    /**
     * Penawaran gratis ongkir termudah dari kurir toko yang aktif, untuk label
     * di kartu produk: minimal belanja terendah dan area (null = semua kota).
     *
     * @return array{min_order: int, city: string|null}|null
     */
    public static function freeShippingOffer(): ?array
    {
        return Cache::rememberForever(self::FREE_SHIPPING_CACHE, function () {
            $couriers = static::active()->where('free_shipping', true)->get();
            if ($couriers->isEmpty()) {
                return null;
            }

            // Kurir tanpa batas kota diutamakan
            $best = $couriers->sortBy(fn ($c) => [trim((string) $c->free_shipping_city) === '' ? 0 : 1, (int) $c->free_shipping_min_order])->first();

            return [
                'min_order' => (int) $best->free_shipping_min_order,
                'city' => trim((string) $best->free_shipping_city) ?: null,
            ];
        });
    }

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
