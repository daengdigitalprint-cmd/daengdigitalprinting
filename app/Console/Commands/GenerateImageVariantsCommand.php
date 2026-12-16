<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Slider;
use App\Support\ResponsiveImage;
use Illuminate\Console\Command;

/**
 * Membuat varian WebP (thumbnail produk, slider) lebih dulu, supaya
 * pengunjung pertama tidak menunggu gambar diperkecil saat halaman dibuka.
 * Aman dijalankan berulang: varian yang sudah ada dilewati.
 */
class GenerateImageVariantsCommand extends Command
{
    protected $signature = 'images:variants';

    protected $description = 'Buat varian WebP untuk gambar produk dan slider';

    public function handle(): int
    {
        $count = 0;

        Product::query()->whereNotNull('image')->select(['id', 'image'])->chunkById(100, function ($products) use (&$count) {
            foreach ($products as $product) {
                if (ResponsiveImage::thumbnailSrcset($product->image)) {
                    $count++;
                }
            }
        });
        $this->info("Thumbnail produk: {$count}");

        $sliders = 0;
        foreach (Slider::query()->whereNotNull('image')->pluck('image') as $image) {
            if (ResponsiveImage::srcset($image, [800, 1600])) {
                $sliders++;
            }
        }
        $this->info("Slider: {$sliders}");

        return self::SUCCESS;
    }
}
