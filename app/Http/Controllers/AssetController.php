<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetController extends Controller
{
    private const MIME_TYPES = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'svg' => 'image/svg+xml',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'ico' => 'image/x-icon',
    ];

    public function serveAsset($file): BinaryFileResponse
    {
        $path = self::resolveAssetPath((string) $file);

        if ($path === null) {
            abort(404);
        }

        $mimeType = self::MIME_TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))];

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000',
            'Access-Control-Allow-Origin' => '*',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Kembalikan path asli file di public/build/assets, atau null jika file
     * tidak ada, berada di luar folder itu (path traversal), atau ekstensinya
     * tidak diizinkan.
     */
    public static function resolveAssetPath(string $file): ?string
    {
        $baseDir = realpath(public_path('build/assets'));
        $path = realpath(public_path('build/assets/' . $file));

        if ($baseDir === false || $path === false || !is_file($path) || !is_readable($path)) {
            return null;
        }

        if (!str_starts_with($path, $baseDir . DIRECTORY_SEPARATOR)) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return isset(self::MIME_TYPES[$extension]) ? $path : null;
    }

    public static function mimeTypeFor(string $path): string
    {
        return self::MIME_TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? 'application/octet-stream';
    }
}
