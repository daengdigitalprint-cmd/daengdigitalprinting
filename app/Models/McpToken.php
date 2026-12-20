<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Token akses server MCP (mis. Claude) untuk admin. Token asli hanya
 * ditampilkan sekali saat dibuat; database menyimpan hash-nya.
 */
class McpToken extends Model
{
    protected $fillable = ['user_id', 'name', 'token_hash', 'last_used_at'];

    protected $casts = ['last_used_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return array{0: McpToken, 1: string} model dan token asli */
    public static function issue(User $user, string $name): array
    {
        $plain = 'ddp_' . Str::random(48);
        $token = static::create([
            'user_id' => $user->id,
            'name' => $name,
            'token_hash' => hash('sha256', $plain),
        ]);

        return [$token, $plain];
    }

    public static function findValid(?string $plain): ?self
    {
        if (! $plain) {
            return null;
        }

        $token = static::with('user')->where('token_hash', hash('sha256', $plain))->first();

        return $token && $token->user && $token->user->is_admin ? $token : null;
    }
}
