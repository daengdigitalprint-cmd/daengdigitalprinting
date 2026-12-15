<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class DigitalDownload extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'download_token',
        'download_count',
        'last_downloaded_at',
        'is_expired',
    ];

    protected $casts = [
        'download_count' => 'integer',
        'last_downloaded_at' => 'datetime',
        'is_expired' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($download) {
            if (empty($download->download_token)) {
                $download->download_token = Str::random(32);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Cek apakah download masih valid
     */
    public function isValid()
    {
        return $this->invalidReason() === null;
    }

    /**
     * Alasan unduhan tidak bisa dipakai: 'expired', 'limit', 'unavailable',
     * atau null bila masih bisa diunduh.
     */
    public function invalidReason(): ?string
    {
        $product = $this->product;

        if (!$product || !$product->is_digital) {
            return 'unavailable';
        }

        if ($this->is_expired || !$product->isDigitalValid()) {
            return 'expired';
        }

        if ($this->downloadsLeft() === 0) {
            return 'limit';
        }

        return null;
    }

    /** Sisa kuota unduh, atau null bila tidak dibatasi. */
    public function downloadsLeft(): ?int
    {
        $limit = (int) ($this->product?->digital_download_limit ?? 0);

        return $limit > 0 ? max(0, $limit - (int) $this->download_count) : null;
    }

    /**
     * Increment download count
     */
    public function incrementDownload()
    {
        $this->increment('download_count');
        $this->update(['last_downloaded_at' => now()]);
    }
}
