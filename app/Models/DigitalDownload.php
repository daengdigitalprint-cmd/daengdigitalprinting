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
        if ($this->is_expired) {
            return false;
        }

        // Cek apakah produk digital masih valid
        if (!$this->product->isDigitalValid()) {
            return false;
        }

        // Cek batas download jika ada
        if ($this->product->digital_download_limit && $this->download_count >= $this->product->digital_download_limit) {
            return false;
        }

        return true;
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
