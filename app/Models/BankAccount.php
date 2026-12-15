<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'account_number',
        'account_name',
        'logo',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    /**
     * Scope untuk bank yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Hanya rekening asli: nomor contoh dari seeder (lihat
     * config store.placeholder_bank_accounts) tidak ditawarkan ke pembeli,
     * supaya tidak ada yang mentransfer ke rekening yang bukan milik toko.
     */
    public function scopeReal($query)
    {
        $placeholders = (array) config('store.placeholder_bank_accounts', []);

        return $placeholders ? $query->whereNotIn('account_number', $placeholders) : $query;
    }

    public function isPlaceholder(): bool
    {
        return in_array($this->account_number, (array) config('store.placeholder_bank_accounts', []), true);
    }

    /**
     * Scope untuk mengurutkan berdasarkan sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
}
