<?php
/**
 * Asset Server - Serves Vite build assets with correct MIME types
 * This file bypasses Laravel routing for direct asset serving
 */

// Get the requested file path
$requestUri = $_SERVER['REQUEST_URI'];
$file = basename($requestUri);

// Security check - only allow files from build/assets directory
if (!str_contains($requestUri, '/build/assets/')) {
    http_response_code(404);
    exit('Not Found');
}

// Extract file name from URI
$file = str_replace('/build/assets/', '', $requestUri);
$file = basename($file); // Additional security

// Build full path to asset file
$assetPath = __DIR__ . '/build/assets/' . $file;

// Check if file exists and is readable
if (!file_exists($assetPath) || !is_readable($assetPath)) {
    http_response_code(404);
    exit('Asset Not Found');
}

// Get file extension
$extension = pathinfo($file, PATHINFO_EXTENSION);

// Define MIME types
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

// Set headers
header('Content-Type: ' . $mimeType);
header('Cache-Control: public, max-age=31536000');
header('Access-Control-Allow-Origin: *');
header('X-Content-Type-Options: nosniff');
header('X-Asset-Served-By: PHP-Direct');

// Output file
readfile($assetPath);
exit;
