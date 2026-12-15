<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    public const COMMENT_MAX_LENGTH = 1000;

    protected $fillable = [
        'user_id',
        'order_id',
        'rating',
        'comment',
        'is_anonymous',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_anonymous' => 'boolean',
    ];

    /**
     * Nama yang tampil di ulasan publik: "Anonim", atau nama disingkat
     * ("Aisyah Rahmawati" → "Aisyah R.", "Aisyah" → "A****h").
     */
    public function displayName(): string
    {
        if ($this->is_anonymous) {
            return 'Anonim';
        }

        $parts = preg_split('/\s+/u', trim((string) $this->user?->name)) ?: [];
        $parts = array_values(array_filter($parts, fn ($p) => $p !== ''));

        if (!$parts) {
            return 'Pembeli';
        }
        if (count($parts) > 1) {
            return $parts[0] . ' ' . mb_strtoupper(mb_substr(end($parts), 0, 1)) . '.';
        }

        $name = $parts[0];
        $length = mb_strlen($name);

        return $length <= 2
            ? mb_substr($name, 0, 1) . '*'
            : mb_substr($name, 0, 1) . str_repeat('*', min($length - 2, 4)) . mb_substr($name, -1);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
