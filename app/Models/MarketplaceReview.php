<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ulasan asli yang disalin dari marketplace (Shopee) dan ditampilkan dengan
 * label sumbernya. Tidak ikut dalam rating website maupun data terstruktur
 * Google, karena bukan ulasan yang dikumpulkan website ini.
 */
class MarketplaceReview extends Model
{
    protected $fillable = ['product_id', 'source', 'reviewer', 'rating', 'comment', 'variation', 'reviewed_at'];

    protected $casts = [
        'rating' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Samarkan nama akun: "annisamusfira22" -> "a*****2"; nama yang sudah disamarkan dibiarkan */
    public static function maskName(string $name): string
    {
        $name = trim($name);
        if ($name === '' || str_contains($name, '*')) {
            return mb_substr($name, 0, 60) ?: 'Pembeli';
        }

        return mb_strlen($name) <= 2
            ? mb_substr($name, 0, 1) . '*'
            : mb_substr($name, 0, 1) . '*****' . mb_substr($name, -1);
    }
}
