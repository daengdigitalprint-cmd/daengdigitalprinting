<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'session_id',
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
        'snap_token',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_response',
        'paid_at',
    ];

    protected $casts = [
        'total' => 'integer',
        'shipping_address' => 'array',
        'shipping_method' => 'array',
        'bank_account' => 'array',
        'voucher_data' => 'array',
        'midtrans_response' => 'array',
        'delivered_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isGuest(): bool
    {
        return is_null($this->user_id);
    }

    public function getCustomerNameAttribute(): string
    {
        return $this->user?->name ?? $this->guest_name ?? 'Tamu';
    }

    public function getCustomerEmailAttribute(): string
    {
        return $this->user?->email ?? $this->guest_email ?? '';
    }

    public function getCustomerPhoneAttribute(): string
    {
        return $this->user?->phone ?? $this->guest_phone ?? '';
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