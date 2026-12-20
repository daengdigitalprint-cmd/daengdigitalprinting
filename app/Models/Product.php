<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $appends = ['image_url', 'images_urls', 'image_srcset'];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'product_details',
        'specifications',
        'price',
        'original_price',
        'stock',
        'made_to_order',
        'weight',
        'category_id',
        'image',
        'images',
        'is_featured',
        'is_active',
        'is_digital',
        'digital_file_path',
        'digital_file_name',
        'digital_file_size',
        'digital_instructions',
        'digital_download_limit',
        'digital_expires_at',
        'shopee_link',
        'marketplace_rating',
        'marketplace_rating_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'stock' => 'integer',
        'made_to_order' => 'boolean',
        'weight' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_digital' => 'boolean',
        'images' => 'array',
        'product_details' => 'array',
        'specifications' => 'array',
        'digital_expires_at' => 'datetime',
        'marketplace_rating' => 'float',
        'marketplace_rating_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    /**
     * Rapikan nama: buang spasi di awal/akhir dan spasi ganda (mis.
     * "Banner  Wisuda"), yang ikut ke title, H1 dan meta sosial. Diterapkan
     * saat disimpan dan saat dibaca, jadi data lama pun tampil rapi.
     */
    public static function normalizeName($value)
    {
        return is_string($value) ? trim(preg_replace('/\s+/u', ' ', $value)) : $value;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = static::normalizeName($value);
    }

    public function getNameAttribute($value)
    {
        return static::normalizeName($value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Ringkasan teks polos dari deskripsi (HTML editor) untuk kartu/daftar
     * produk. Daftar tidak perlu HTML deskripsi lengkap: itu membesarkan data
     * halaman tanpa ditampilkan.
     */
    public function excerpt(int $limit = 120): string
    {
        $text = html_entity_decode(strip_tags((string) $this->description), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), $limit);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Flash sale yang sedang berlaku untuk produk ini, atau null.
     * Hanya dihitung jika harga flash lebih murah dari harga normal.
     */
    public function currentFlashSale(): ?FlashSale
    {
        return FlashSale::runningByProduct()->get($this->id);
    }

    /** Harga yang benar-benar dibayar pembeli saat ini (flash sale atau normal). */
    /** Batas pesanan produk cetak sesuai pesanan (sama dengan batas validasi keranjang) */
    public const MADE_TO_ORDER_LIMIT = 9999;

    /**
     * Stok yang boleh dibeli. Produk cetak sesuai pesanan tidak dibatasi stok;
     * produk digital tidak punya stok fisik (null).
     */
    public function availableStock(): ?int
    {
        if ($this->is_digital) {
            return null;
        }

        return $this->made_to_order ? self::MADE_TO_ORDER_LIMIT : max(0, (int) $this->stock);
    }

    /** Stok fisik yang dikurangi/dikembalikan saat pesanan dibuat/dibatalkan */
    public function tracksStock(): bool
    {
        return !$this->is_digital && !$this->made_to_order;
    }

    public function sellingPrice(): int
    {
        $flash = $this->currentFlashSale();

        return $flash ? (int) $flash->discount_price : (int) $this->price;
    }

    /**
     * Harga coret: harga normal saat flash sale, atau harga asli jika lebih
     * tinggi dari harga jual. Null jika tidak ada potongan.
     */
    public function strikePrice(): ?int
    {
        $selling = $this->sellingPrice();
        $reference = $this->currentFlashSale()
            ? max((int) $this->price, (int) $this->original_price)
            : (int) $this->original_price;

        return $reference > $selling ? $reference : null;
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeDigital($query)
    {
        return $query->where('is_digital', true);
    }

    public function scopePhysical($query)
    {
        return $query->where('is_digital', false);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'product_likes')->withTimestamps();
    }

    public function productLikes()
    {
        return $this->hasMany(ProductLike::class);
    }

    public function marketplaceReviews()
    {
        return $this->hasMany(MarketplaceReview::class);
    }

    public function ratings()
    {
        return $this->hasManyThrough(Rating::class, OrderItem::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->ratings()->count();
    }

    /**
     * Cek apakah produk digital masih valid untuk didownload
     */
    public function isDigitalValid()
    {
        if (!$this->is_digital) {
            return false;
        }

        // Cek apakah ada batas waktu dan sudah expired
        if ($this->digital_expires_at && $this->digital_expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Cek apakah file digital tersedia
     */
    public function hasDigitalFile()
    {
        return $this->digitalFileFullPath() !== null;
    }

    /**
     * Lokasi file digital di server, atau null bila tidak ada. File diunggah
     * admin ke disk "private" (storage/app/private); lokasi lama
     * storage/app/... tetap dicek agar file lama tidak hilang.
     */
    public function digitalFileFullPath(): ?string
    {
        if (!$this->is_digital || !$this->digital_file_path) {
            return null;
        }

        $path = ltrim($this->digital_file_path, '/');
        if (str_contains($path, '..')) {
            return null;
        }

        foreach ([Storage::disk('private')->path($path), storage_path('app/' . $path)] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Dapatkan URL download untuk produk digital
     */
    public function getDigitalDownloadUrl()
    {
        if (!$this->hasDigitalFile()) {
            return null;
        }

        return route('digital.download', ['product' => $this->id]);
    }

    /**
     * Get image URL attribute
     */
    /** srcset WebP 400/800 px untuk kartu produk (null bila tidak bisa dibuat) */
    public function getImageSrcsetAttribute(): ?string
    {
        return \App\Support\ResponsiveImage::thumbnailSrcset($this->image);
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        // Gunakan path yang konsisten: /storage/ untuk semua halaman
        return asset('storage/' . $this->image);
    }

    /**
     * Get images URLs attribute
     */
    public function getImagesUrlsAttribute()
    {
        if (!$this->images || !is_array($this->images)) {
            return [];
        }
        
        // Gunakan path yang konsisten: /storage/ untuk semua halaman
        return array_map(function($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }
} 