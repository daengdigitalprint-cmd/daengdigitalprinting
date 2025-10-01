<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetController extends Controller
{
    /**
     * Serve build assets with correct MIME types
     */
    public function serveAsset($file)
    {
        Log::info('AssetController::serveAsset called', [
            'file' => $file,
            'request_path' => request()->path(),
            'request_url' => request()->url(),
            'user_agent' => request()->userAgent()
        ]);
        
        $path = public_path("build/assets/{$file}");
        
        Log::info('Asset file check', [
            'file' => $file,
            'path' => $path,
            'exists' => file_exists($path),
            'size' => file_exists($path) ? filesize($path) : 0,
            'readable' => file_exists($path) ? is_readable($path) : false
        ]);
        
        if (!file_exists($path)) {
            Log::warning('Asset file not found', ['file' => $file, 'path' => $path]);
            abort(404, "Asset file not found: {$file}");
        }
        
        if (!is_readable($path)) {
            Log::error('Asset file not readable', ['file' => $file, 'path' => $path]);
            abort(500, "Asset file not readable: {$file}");
        }
        
        $extension = pathinfo($file, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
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
        
        Log::info('Serving asset', [
            'file' => $file,
            'extension' => $extension,
            'mimeType' => $mimeType,
            'size' => filesize($path),
            'path' => $path
        ]);
        
        // Set proper headers
        $headers = [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000',
            'Access-Control-Allow-Origin' => '*',
            'X-Content-Type-Options' => 'nosniff',
            'X-Asset-Served-By' => 'Laravel-AssetController'
        ];
        
        // For CSS and JS files, ensure charset is set
        if (in_array($extension, ['css', 'js'])) {
            $headers['Content-Type'] .= '; charset=utf-8';
        }
        
        Log::info('Response headers set', ['headers' => $headers]);
        
        return response()->file($path, $headers);
    }
}
