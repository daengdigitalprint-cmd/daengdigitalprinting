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
        'tracking_number',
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

    /**
     * Stok produk fisik dikurangi saat order dibuat (OrderController::store).
     * Di sini stok dikembalikan bila order berpindah ke "cancelled", dan
     * dikurangi lagi bila order yang batal diaktifkan kembali.
     */
    protected static function booted(): void
    {
        static::updated(function (Order $order) {
            if (!$order->wasChanged('status')) {
                return;
            }

            $from = $order->getOriginal('status');
            $to = $order->status;

            if ($to === 'cancelled' && $from !== 'cancelled') {
                $order->adjustPhysicalStock(+1);
            } elseif ($from === 'cancelled' && $to !== 'cancelled') {
                $order->adjustPhysicalStock(-1);
            }
        });
    }

    private function adjustPhysicalStock(int $direction): void
    {
        foreach ($this->items()->with('product')->get() as $item) {
            if ($item->product && $item->product->tracksStock()) {
                $direction > 0
                    ? $item->product->increment('stock', $item->quantity)
                    : $item->product->decrement('stock', $item->quantity);
            }
        }
    }

    /**
     * Batas bayar: saat pesanan belum dibayar dibatalkan otomatis
     * (orders:expire-unpaid). Null bila sudah dibayar atau dibatalkan.
     */
    public function paymentDeadline(): ?\Illuminate\Support\Carbon
    {
        $isPaid = (bool) $this->paid_at
            || in_array($this->status, ['processing', 'shipped', 'delivered', 'completed'], true);
        if ($isPaid || $this->status === 'cancelled' || !$this->created_at) {
            return null;
        }

        $hours = (int) config('store.unpaid_order_hours.' . ($this->payment_method === 'midtrans' ? 'midtrans' : 'bank_transfer'), 24);

        return $this->created_at->copy()->addHours($hours);
    }

    /**
     * Pesanan yang pembayarannya sudah diterima dan tidak dibatalkan
     * (dipakai untuk hak unduh produk digital).
     */
    public function scopePaid($query)
    {
        return $query->where('status', '!=', 'cancelled')
            ->where(fn ($q) => $q->whereNotNull('paid_at')
                ->orWhereIn('status', ['processing', 'shipped', 'delivered', 'completed']));
    }

    /**
     * Batasi ke order yang boleh dilihat oleh request saat ini:
     * - user login: order miliknya, plus order tamu yang sudah diverifikasi
     *   lewat /orders/search di session ini (mis. dipesan sebelum login);
     * - tamu: order tamu dengan session_id yang sama (header X-Session-Id /
     *   cookie guest_session_id), atau yang sudah diverifikasi lewat
     *   /orders/search (disimpan di session "guest_order_access").
     * Tanpa session_id sama sekali, tidak ada order yang cocok (bukan IS NULL).
     */
    public function scopeAccessibleBy($query, \Illuminate\Http\Request $request)
    {
        $verifiedIds = $request->hasSession()
            ? array_map('intval', (array) $request->session()->get('guest_order_access', []))
            : [];

        if ($request->user()) {
            $userId = $request->user()->id;

            return $query->where(function ($q) use ($userId, $verifiedIds) {
                $q->where('user_id', $userId);
                if ($verifiedIds) {
                    $q->orWhere(fn ($guest) => $guest->whereNull('user_id')->whereIn('id', $verifiedIds));
                }
            });
        }

        $sessionId = $request->header('X-Session-Id') ?: $request->cookie('guest_session_id');

        return $query->whereNull('user_id')->where(function ($q) use ($sessionId, $verifiedIds) {
            $q->whereRaw('1 = 0');
            if (is_string($sessionId) && $sessionId !== '') {
                $q->orWhere('session_id', $sessionId);
            }
            if ($verifiedIds) {
                $q->orWhereIn('id', $verifiedIds);
            }
        });
    }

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