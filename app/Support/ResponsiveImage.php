<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Membuat versi gambar yang lebih kecil (WebP) dari file di disk "public",
 * supaya HP tidak perlu mengunduh banner 3000 px. Hasilnya disimpan dan
 * dipakai ulang; nama file unggahan berganti setiap kali diganti di admin,
 * jadi tidak perlu dihapus manual.
 */
class ResponsiveImage
{
    /**
     * @param  int[]  $widths
     * @return string|null  nilai untuk atribut srcset, atau null bila tidak ada varian
     */
    public static function srcset(?string $path, array $widths): ?string
    {
        if (! $path) {
            return null;
        }

        $parts = [];
        foreach ($widths as $width) {
            $variant = self::variant($path, $width);
            if ($variant) {
                $parts[] = asset('storage/' . $variant) . " {$width}w";
            }
        }

        return $parts ? implode(', ', $parts) : null;
    }

    /**
     * srcset untuk thumbnail (kartu produk): gambar yang lebih kecil dari lebar
     * target tetap diubah ke WebP pada ukuran aslinya, karena file asli
     * unggahan (PNG/JPG) sering berukuran ratusan KB sampai 1 MB.
     *
     * @param  int[]  $widths
     */
    public static function thumbnailSrcset(?string $path, array $widths = [400, 800]): ?string
    {
        if (! $path) {
            return null;
        }

        $parts = [];
        foreach ($widths as $width) {
            $variant = self::variant($path, $width, true);
            if (! $variant) {
                continue;
            }
            $actual = (int) (@getimagesize(Storage::disk('public')->path($variant))[0] ?? 0) ?: $width;
            $parts[$actual] = asset('storage/' . $variant) . " {$actual}w";
        }

        return $parts ? implode(', ', $parts) : null;
    }

    public static function variant(string $path, int $width, bool $allowOriginalSize = false): ?string
    {
        $disk = Storage::disk('public');
        $target = 'variants/' . $width . '/' . preg_replace('/\.[^.\/]+$/', '', $path) . '.webp';

        if ($disk->exists($target)) {
            return $target;
        }

        if (! $disk->exists($path) || ! function_exists('imagewebp')) {
            return null;
        }

        try {
            $source = $disk->path($path);
            [$origWidth, $origHeight, $type] = getimagesize($source) ?: [0, 0, 0];

            // Gambar yang sudah kecil tidak perlu dibuat ulang, kecuali untuk
            // thumbnail: tetap dijadikan WebP pada ukuran aslinya.
            if ($origWidth <= $width) {
                if (! $allowOriginalSize || $type === IMAGETYPE_WEBP) {
                    return null;
                }
                $width = $origWidth;
            }

            $image = match ($type) {
                IMAGETYPE_JPEG => imagecreatefromjpeg($source),
                IMAGETYPE_PNG => imagecreatefrompng($source),
                IMAGETYPE_WEBP => imagecreatefromwebp($source),
                default => null,
            };
            if (! $image) {
                return null;
            }

            $height = (int) round($origHeight * $width / $origWidth);
            $resized = imagecreatetruecolor($width, $height);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);

            $disk->makeDirectory(dirname($target));
            imagewebp($resized, $disk->path($target), 80);
            imagedestroy($image);
            imagedestroy($resized);

            return $disk->exists($target) ? $target : null;
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat varian gambar', ['path' => $path, 'width' => $width, 'error' => $e->getMessage()]);

            return null;
        }
    }
}
