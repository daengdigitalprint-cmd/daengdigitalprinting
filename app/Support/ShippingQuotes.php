<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Penawaran ongkir yang dihitung SERVER, disimpan di sesi pembeli.
 *
 * Setiap tarif yang dikirim ke halaman checkout diberi quote_id. Saat pesanan
 * dibuat, OrderController hanya menerima ongkir lewat quote_id ini dan memakai
 * harga dari sesi, bukan harga yang dikirim browser. Dengan begitu pembeli
 * tidak bisa mengubah ongkir (mis. menjadi Rp 0) lewat request yang dimodifikasi.
 */
class ShippingQuotes
{
    private const SESSION_KEY = 'shipping_quotes';
    private const TTL_SECONDS = 6 * 60 * 60;
    private const MAX_QUOTES = 200;

    /**
     * Simpan satu tarif dan kembalikan quote_id-nya.
     *
     * @param  int    $price       Ongkir dalam rupiah
     * @param  string $name        Nama kurir/layanan untuk ditampilkan
     * @param  float  $weightGrams Berat yang dipakai saat menghitung tarif
     * @param  string|null $destination Kode tujuan yang dipakai (desa/kecamatan/kota)
     */
    /**
     * @param  array{min_subtotal?: int, city?: string|null, service_area?: string|null}  $conditions  Syarat gratis ongkir yang dicek ulang saat pesanan dibuat
     */
    public static function remember(int $price, string $name, float $weightGrams, ?string $destination = null, array $conditions = []): string
    {
        $quotes = static::all();
        $id = Str::random(24);

        $quotes[$id] = [
            'price' => max(0, $price),
            'name' => Str::limit($name, 120, ''),
            'weight' => $weightGrams,
            'destination' => $destination,
            'min_subtotal' => (int) ($conditions['min_subtotal'] ?? 0),
            'city' => $conditions['city'] ?? null,
            'service_area' => $conditions['service_area'] ?? null,
            'at' => time(),
        ];

        // Batasi jumlah agar sesi tidak membengkak
        if (count($quotes) > self::MAX_QUOTES) {
            $quotes = array_slice($quotes, -self::MAX_QUOTES, null, true);
        }

        session()->put(self::SESSION_KEY, $quotes);

        return $id;
    }

    /**
     * Ambil tarif yang masih berlaku, atau null bila tidak ada/kedaluwarsa.
     */
    public static function find(?string $id): ?array
    {
        if (!$id) {
            return null;
        }

        return static::all()[$id] ?? null;
    }

    /**
     * Semua tarif yang belum kedaluwarsa.
     */
    private static function all(): array
    {
        $now = time();

        return array_filter(
            (array) session()->get(self::SESSION_KEY, []),
            fn ($quote) => is_array($quote) && ($now - ($quote['at'] ?? 0)) < self::TTL_SECONDS
        );
    }
}
