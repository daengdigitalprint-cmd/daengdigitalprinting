<?php

namespace App\Mcp;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Tool MCP untuk mengelola produk fisik toko. Tidak ada tool hapus:
 * produk yang tidak dijual dinonaktifkan, supaya riwayat pesanan tetap utuh.
 * Gambar tetap diunggah lewat panel admin.
 */
class ProductTools
{
    public const INSTRUCTIONS = 'Alat admin produk Daeng Digital Printing (daengdigitalprinting.web.id). '
        . 'Harga dalam Rupiah, berat dalam gram. Panggil daftar_kategori sebelum buat_produk. '
        . 'Produk baru dibuat nonaktif (draft) kecuali pengguna jelas meminta langsung tayang. '
        . 'Untuk mengubah produk: baca_produk dulu, lalu ubah_produk hanya pada kolom yang berubah. '
        . 'Tidak ada tool hapus: untuk berhenti menjual, pakai ubah_status_produk dengan aktif=false. '
        . 'Gambar produk diunggah lewat panel admin /admin/products.';

    public function definitions(): array
    {
        $id = ['type' => 'integer', 'description' => 'ID produk'];

        return [
            [
                'name' => 'daftar_kategori',
                'title' => 'Daftar kategori',
                'description' => 'Daftar kategori produk beserta ID dan jumlah produknya. Pakai ID ini untuk buat_produk/ubah_produk.',
                'inputSchema' => ['type' => 'object', 'properties' => (object) []],
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'daftar_produk',
                'title' => 'Daftar produk',
                'description' => 'Cari dan tampilkan produk (20 per halaman), terbaru dulu.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'cari' => ['type' => 'string', 'description' => 'Kata dalam nama produk'],
                        'kategori_id' => ['type' => 'integer'],
                        'status' => ['type' => 'string', 'enum' => ['semua', 'aktif', 'nonaktif'], 'default' => 'semua'],
                        'stok_menipis' => ['type' => 'boolean', 'description' => 'Hanya produk stok terbatas dengan stok 5 atau kurang'],
                        'halaman' => ['type' => 'integer', 'minimum' => 1, 'default' => 1],
                    ],
                ],
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'baca_produk',
                'title' => 'Baca produk',
                'description' => 'Detail lengkap satu produk berdasarkan ID atau slug.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => ['id' => $id, 'slug' => ['type' => 'string']],
                ],
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'buat_produk',
                'title' => 'Buat produk',
                'description' => 'Buat produk fisik baru. Default nonaktif (draft) sampai pengguna minta ditayangkan.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['nama', 'kategori_id', 'harga', 'deskripsi'],
                    'properties' => $this->productFields() + [
                        'aktif' => ['type' => 'boolean', 'default' => false, 'description' => 'true = langsung tayang di toko'],
                    ],
                ],
                'annotations' => ['destructiveHint' => false],
            ],
            [
                'name' => 'ubah_produk',
                'title' => 'Ubah produk',
                'description' => 'Ubah kolom produk. Kirim hanya kolom yang berubah.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['id'],
                    'properties' => ['id' => $id] + $this->productFields(),
                ],
                'annotations' => ['destructiveHint' => false, 'idempotentHint' => true],
            ],
            [
                'name' => 'ubah_stok',
                'title' => 'Ubah stok',
                'description' => 'Atur stok ke angka tertentu (stok) atau tambah/kurangi (selisih, boleh negatif).',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['id'],
                    'properties' => [
                        'id' => $id,
                        'stok' => ['type' => 'integer', 'minimum' => 0],
                        'selisih' => ['type' => 'integer', 'description' => 'mis. 10 untuk menambah, -3 untuk mengurangi'],
                    ],
                ],
                'annotations' => ['destructiveHint' => false],
            ],
            [
                'name' => 'ubah_status_produk',
                'title' => 'Aktifkan / nonaktifkan produk',
                'description' => 'Tayangkan (aktif=true) atau sembunyikan (aktif=false) produk dari toko.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['id', 'aktif'],
                    'properties' => ['id' => $id, 'aktif' => ['type' => 'boolean']],
                ],
                'annotations' => ['destructiveHint' => false, 'idempotentHint' => true],
            ],
        ];
    }

    private function productFields(): array
    {
        return [
            'nama' => ['type' => 'string', 'maxLength' => 255],
            'kategori_id' => ['type' => 'integer'],
            'harga' => ['type' => 'integer', 'minimum' => 0, 'description' => 'Harga jual (Rp)'],
            'harga_coret' => ['type' => ['integer', 'null'], 'minimum' => 0, 'description' => 'Harga sebelum diskon (Rp), null untuk menghapus'],
            'deskripsi' => ['type' => 'string', 'description' => 'Deskripsi produk, boleh HTML sederhana (<p>, <ul>, <strong>)'],
            'stok' => ['type' => 'integer', 'minimum' => 0],
            'dibuat_sesuai_pesanan' => ['type' => 'boolean', 'description' => 'true = dicetak saat dipesan, stok tidak dibatasi'],
            'berat_gram' => ['type' => ['integer', 'null'], 'minimum' => 0],
            'unggulan' => ['type' => 'boolean', 'description' => 'Tampil di bagian produk unggulan beranda'],
            'link_shopee' => ['type' => ['string', 'null'], 'format' => 'uri'],
        ];
    }

    public function has(string $name): bool
    {
        return in_array($name, array_column($this->definitions(), 'name'), true);
    }

    public function call(string $name, array $args): array
    {
        return match ($name) {
            'daftar_kategori' => $this->listCategories(),
            'daftar_produk' => $this->listProducts($args),
            'baca_produk' => $this->show($this->find($args)),
            'buat_produk' => $this->create($args),
            'ubah_produk' => $this->update($args),
            'ubah_stok' => $this->updateStock($args),
            'ubah_status_produk' => $this->setStatus($args),
        };
    }

    private function listCategories(): array
    {
        return [
            'kategori' => Category::withCount('products')->orderBy('name')->get()->map(fn (Category $c) => [
                'id' => $c->id,
                'nama' => $c->name,
                'slug' => $c->slug,
                'aktif' => (bool) $c->is_active,
                'jumlah_produk' => $c->products_count,
            ])->all(),
        ];
    }

    private function listProducts(array $args): array
    {
        $data = Validator::make($args, [
            'cari' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|integer',
            'status' => 'nullable|in:semua,aktif,nonaktif',
            'stok_menipis' => 'nullable|boolean',
            'halaman' => 'nullable|integer|min:1',
        ])->validate();

        $query = Product::with('category')->where('is_digital', false)->latest('id');
        if (! empty($data['cari'])) {
            $query->where('name', 'like', '%' . $data['cari'] . '%');
        }
        if (! empty($data['kategori_id'])) {
            $query->where('category_id', $data['kategori_id']);
        }
        match ($data['status'] ?? 'semua') {
            'aktif' => $query->where('is_active', true),
            'nonaktif' => $query->where('is_active', false),
            default => null,
        };
        if (! empty($data['stok_menipis'])) {
            $query->where('made_to_order', false)->where('stock', '<=', 5);
        }

        $page = $query->paginate(20, ['*'], 'page', $data['halaman'] ?? 1);

        return [
            'halaman' => $page->currentPage(),
            'total_halaman' => $page->lastPage(),
            'total_produk' => $page->total(),
            'produk' => collect($page->items())->map(fn (Product $p) => [
                'id' => $p->id,
                'nama' => $p->name,
                'kategori' => $p->category?->name,
                'harga' => (int) $p->price,
                'harga_coret' => $p->original_price ? (int) $p->original_price : null,
                'stok' => $p->made_to_order ? 'sesuai pesanan' : (int) $p->stock,
                'aktif' => (bool) $p->is_active,
                'url' => url('/products/' . $p->slug),
            ])->all(),
        ];
    }

    private function find(array $args): Product
    {
        $query = Product::with('category')->where('is_digital', false);
        $product = ! empty($args['id'])
            ? $query->find((int) $args['id'])
            : (! empty($args['slug']) ? $query->where('slug', (string) $args['slug'])->first() : null);

        if (! $product) {
            throw new \DomainException('Produk tidak ditemukan. Cek ID/slug dengan daftar_produk.');
        }

        return $product;
    }

    private function show(Product $p): array
    {
        return [
            'id' => $p->id,
            'nama' => $p->name,
            'slug' => $p->slug,
            'kategori_id' => $p->category_id,
            'kategori' => $p->category?->name,
            'harga' => (int) $p->price,
            'harga_coret' => $p->original_price ? (int) $p->original_price : null,
            'deskripsi' => $p->description,
            'stok' => (int) $p->stock,
            'dibuat_sesuai_pesanan' => (bool) $p->made_to_order,
            'berat_gram' => $p->weight !== null ? (int) $p->weight : null,
            'unggulan' => (bool) $p->is_featured,
            'aktif' => (bool) $p->is_active,
            'link_shopee' => $p->shopee_link,
            'gambar' => $p->image_url,
            'jumlah_gambar' => is_array($p->images) ? count($p->images) : 0,
            'url' => url('/products/' . $p->slug),
            'ubah_gambar_di' => url('/admin/products/' . $p->id . '/edit'),
            'diperbarui' => $p->updated_at?->toIso8601String(),
        ];
    }

    private function rules(bool $creating): array
    {
        $req = $creating ? 'required' : 'sometimes';

        return [
            'nama' => "{$req}|string|max:255",
            'kategori_id' => "{$req}|integer|exists:categories,id",
            'harga' => "{$req}|integer|min:0|max:1000000000",
            'harga_coret' => 'sometimes|nullable|integer|min:0|max:1000000000',
            'deskripsi' => "{$req}|string|max:20000",
            'stok' => 'sometimes|integer|min:0|max:1000000',
            'dibuat_sesuai_pesanan' => 'sometimes|boolean',
            'berat_gram' => 'sometimes|nullable|integer|min:0|max:1000000',
            'unggulan' => 'sometimes|boolean',
            'link_shopee' => 'sometimes|nullable|url|max:255',
            'aktif' => 'sometimes|boolean',
        ];
    }

    /** Petakan nama kolom berbahasa Indonesia ke kolom database */
    private function attributes(array $data): array
    {
        $map = [
            'nama' => 'name', 'kategori_id' => 'category_id', 'harga' => 'price', 'harga_coret' => 'original_price',
            'deskripsi' => 'description', 'stok' => 'stock', 'dibuat_sesuai_pesanan' => 'made_to_order',
            'berat_gram' => 'weight', 'unggulan' => 'is_featured', 'link_shopee' => 'shopee_link', 'aktif' => 'is_active',
        ];
        $attributes = [];
        foreach ($map as $from => $to) {
            if (array_key_exists($from, $data)) {
                $attributes[$to] = $data[$from];
            }
        }

        return $attributes;
    }

    private function create(array $args): array
    {
        $data = Validator::make($args, $this->rules(true))->validate();
        $this->checkStrikePrice($data['harga'], $data['harga_coret'] ?? null);

        $product = new Product($this->attributes($data) + [
            'stock' => 0,
            'is_active' => false,
            'is_featured' => false,
            'is_digital' => false,
        ]);
        $product->slug = $this->uniqueSlug($data['nama']);
        $product->save();

        return ['pesan' => 'Produk dibuat' . ($product->is_active ? ' dan tayang.' : ' sebagai draft (nonaktif).'), 'produk' => $this->show($product->fresh('category'))];
    }

    private function update(array $args): array
    {
        $product = $this->find($args);
        unset($args['id'], $args['aktif']);
        $data = Validator::make($args, $this->rules(false))->validate();
        if (! $data) {
            throw new \DomainException('Tidak ada kolom yang diubah.');
        }
        $this->checkStrikePrice($data['harga'] ?? (int) $product->price, array_key_exists('harga_coret', $data) ? $data['harga_coret'] : $product->original_price);

        $product->fill($this->attributes($data))->save();

        return ['pesan' => 'Produk diperbarui.', 'diubah' => array_keys($data), 'produk' => $this->show($product->fresh('category'))];
    }

    private function updateStock(array $args): array
    {
        $product = $this->find($args);
        $data = Validator::make($args, [
            'stok' => 'nullable|integer|min:0|max:1000000',
            'selisih' => 'nullable|integer|min:-1000000|max:1000000',
        ])->validate();

        if (! isset($data['stok']) && ! isset($data['selisih'])) {
            throw new \DomainException('Isi stok atau selisih.');
        }
        $before = (int) $product->stock;
        $after = isset($data['stok']) ? (int) $data['stok'] : $before + (int) $data['selisih'];
        if ($after < 0) {
            throw new \DomainException("Stok tidak boleh minus (stok sekarang {$before}).");
        }

        $product->forceFill(['stock' => $after])->save();

        return [
            'pesan' => "Stok {$product->name}: {$before} -> {$after}.",
            'catatan' => $product->made_to_order ? 'Produk ini dibuat sesuai pesanan, jadi stok tidak membatasi pembelian.' : null,
        ];
    }

    private function setStatus(array $args): array
    {
        $product = $this->find($args);
        $data = Validator::make($args, ['aktif' => 'required|boolean'])->validate();
        $product->forceFill(['is_active' => (bool) $data['aktif']])->save();

        return ['pesan' => $product->name . ($product->is_active ? ' sekarang tayang di toko.' : ' disembunyikan dari toko.'), 'url' => url('/products/' . $product->slug)];
    }

    private function checkStrikePrice(int|float $price, int|float|null $strike): void
    {
        if ($strike !== null && $strike > 0 && $strike <= $price) {
            throw new \DomainException('Harga coret harus lebih besar dari harga jual, atau kosongkan (null).');
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 2;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
