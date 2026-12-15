<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'status',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'value' => 'integer',
        'min_purchase' => 'integer',
        'max_discount' => 'integer',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Voucher aktif hari ini (zona waktu toko). Tanggal disimpan tanpa jam,
     * jadi dibandingkan per tanggal: voucher masih berlaku sepanjang hari
     * terakhirnya (sebelumnya mati sejak pukul 00:00 di hari itu).
     */
    public function scopeActive($query)
    {
        $today = now(config('store.timezone', 'Asia/Makassar'))->toDateString();

        return $query->where('status', 'active')
                    ->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today);
    }
} 