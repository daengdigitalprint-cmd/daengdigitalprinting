<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AssetServingMiddleware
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

    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();

        if (!str_starts_with($path, 'build/assets/')) {
            return $next($request);
        }

        $file = substr($path, strlen('build/assets/'));
        $assetPath = \App\Http\Controllers\AssetController::resolveAssetPath($file);

        if ($assetPath !== null) {
            $mimeType = \App\Http\Controllers\AssetController::mimeTypeFor($assetPath);

            return response()->file($assetPath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=31536000',
                'Access-Control-Allow-Origin' => '*',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return $next($request);
    }
}
