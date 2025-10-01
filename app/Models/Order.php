<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total',
        'status',
        'payment_method',
        'shipping_address',
        'shipping_method',
        'bank_account',
        'voucher_data',
        'notes',
        'delivered_at',
    ];

    protected $casts = [
        'total' => 'integer',
        'shipping_address' => 'array',
        'shipping_method' => 'array',
        'bank_account' => 'array',
        'voucher_data' => 'array',
        'delivered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }
} 