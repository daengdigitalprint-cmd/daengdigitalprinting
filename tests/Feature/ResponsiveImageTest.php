<?php

use App\Support\ResponsiveImage;
use Illuminate\Support\Facades\Storage;

function fakeBanner(string $path, int $width, int $height): void
{
    $image = imagecreatetruecolor($width, $height);
    ob_start();
    imagejpeg($image);
    Storage::disk('public')->put($path, ob_get_clean());
    imagedestroy($image);
}

test('large banners get smaller WebP versions for phones', function () {
    Storage::fake('public');
    fakeBanner('sliders/banner.jpg', 3000, 1442);

    $srcset = ResponsiveImage::srcset('sliders/banner.jpg', [800, 1600]);

    expect($srcset)->toContain('variants/800/sliders/banner.webp 800w')
        ->toContain('variants/1600/sliders/banner.webp 1600w');
    Storage::disk('public')->assertExists('variants/800/sliders/banner.webp');
    expect(getimagesize(Storage::disk('public')->path('variants/800/sliders/banner.webp'))[0])->toBe(800);
});

test('small or missing images are left alone', function () {
    Storage::fake('public');
    fakeBanner('sliders/small.jpg', 600, 300);

    expect(ResponsiveImage::srcset('sliders/small.jpg', [800]))->toBeNull()
        ->and(ResponsiveImage::srcset('sliders/missing.jpg', [800]))->toBeNull()
        ->and(ResponsiveImage::srcset(null, [800]))->toBeNull();
});
