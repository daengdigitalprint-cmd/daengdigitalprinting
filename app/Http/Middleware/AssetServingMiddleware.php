<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AssetServingMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();
        
        // Only handle build assets
        if (!str_starts_with($path, 'build/assets/')) {
            return $next($request);
        }
        
        $file = str_replace('build/assets/', '', $path);
        $assetPath = public_path("build/assets/{$file}");
        
        Log::info('AssetServingMiddleware handling request', [
            'path' => $path,
            'file' => $file,
            'assetPath' => $assetPath,
            'exists' => file_exists($assetPath)
        ]);
        
        // If asset file exists, serve it directly
        if (file_exists($assetPath) && is_readable($assetPath)) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            
            $mimeTypes = [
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
                'ico' => 'image/x-icon'
            ];
            
            $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
            
            Log::info('AssetServingMiddleware serving file', [
                'file' => $file,
                'mimeType' => $mimeType,
                'size' => filesize($assetPath)
            ]);
            
            $headers = [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=31536000',
                'Access-Control-Allow-Origin' => '*',
                'X-Content-Type-Options' => 'nosniff',
                'X-Asset-Served-By' => 'Laravel-Middleware'
            ];
            
            return response()->file($assetPath, $headers);
        }
        
        // If file not found, continue to next middleware/controller
        return $next($request);
    }
}
