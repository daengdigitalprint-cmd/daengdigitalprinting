<?php
/**
 * Check Hosting Storage Status
 * Upload file ini ke root hosting dan akses via browser
 */

echo "<h1>🔍 Hosting Storage Status Check</h1>";
echo "<hr>";

// Check if we're in hosting environment
echo "<h2>🌐 Environment Info</h2>";
echo "<p><strong>Current URL:</strong> " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Script Path:</strong> " . __FILE__ . "</p>";

echo "<hr>";

// Check storage directories
echo "<h2>📁 Storage Directories Check</h2>";

$paths = [
    'storage/app/public' => 'storage/app/public',
    'public/storage' => 'public/storage',
    'storage' => 'storage',
    'public' => 'public'
];

foreach ($paths as $name => $path) {
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $path;
    $exists = file_exists($fullPath);
    $isDir = is_dir($fullPath);
    $isLink = is_link($fullPath);
    $readable = is_readable($fullPath);
    $writable = is_writable($fullPath);
    
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
    echo "<h3>{$name}</h3>";
    echo "<p><strong>Full Path:</strong> {$fullPath}</p>";
    echo "<p><strong>Exists:</strong> " . ($exists ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Is Directory:</strong> " . ($isDir ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Is Symlink:</strong> " . ($isLink ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Readable:</strong> " . ($readable ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Writable:</strong> " . ($writable ? '✅ Yes' : '❌ No') . "</p>";
    
    if ($isLink) {
        $linkTarget = readlink($fullPath);
        echo "<p><strong>Symlink Target:</strong> {$linkTarget}</p>";
    }
    
    if ($exists && $isDir) {
        $contents = scandir($fullPath);
        $contents = array_filter($contents, function($item) {
            return $item !== '.' && $item !== '..';
        });
        echo "<p><strong>Contents:</strong> " . implode(', ', array_slice($contents, 0, 10));
        if (count($contents) > 10) {
            echo " (and " . (count($contents) - 10) . " more)";
        }
        echo "</p>";
    }
    
    echo "</div>";
}

echo "<hr>";

// Check specific image paths
echo "<h2>🖼️ Image Path Check</h2>";

$testImages = [
    'storage/products/jyXXQ88Z0i6VRGSHxgtUZCXSAy1brnn0DlXjh03G.jpg',
    'public/storage/products/jyXXQ88Z0i6VRGSHxgtUZCXSAy1brnn0DlXjh03G.jpg',
    'storage/app/public/products/jyXXQ88Z0i6VRGSHxgtUZCXSAy1brnn0DlXjh03G.jpg'
];

foreach ($testImages as $imagePath) {
    $fullImagePath = $_SERVER['DOCUMENT_ROOT'] . '/' . $imagePath;
    $exists = file_exists($fullImagePath);
    $readable = is_readable($fullImagePath);
    $size = $exists ? filesize($fullImagePath) : 0;
    
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
    echo "<h3>{$imagePath}</h3>";
    echo "<p><strong>Full Path:</strong> {$fullImagePath}</p>";
    echo "<p><strong>Exists:</strong> " . ($exists ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Readable:</strong> " . ($readable ? '✅ Yes' : '❌ No') . "</p>";
    if ($exists) {
        echo "<p><strong>Size:</strong> " . number_format($size) . " bytes</p>";
        echo "<p><strong>URL:</strong> <a href='/{$imagePath}' target='_blank'>/{$imagePath}</a></p>";
    }
    echo "</div>";
}

echo "<hr>";

// Check .htaccess files
echo "<h2>📄 .htaccess Files Check</h2>";

$htaccessPaths = [
    'public/.htaccess',
    'public/storage/.htaccess',
    '.htaccess'
];

foreach ($htaccessPaths as $htaccessPath) {
    $fullHtaccessPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $htaccessPath;
    $exists = file_exists($fullHtaccessPath);
    $readable = is_readable($fullHtaccessPath);
    $size = $exists ? filesize($fullHtaccessPath) : 0;
    
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
    echo "<h3>{$htaccessPath}</h3>";
    echo "<p><strong>Full Path:</strong> {$fullHtaccessPath}</p>";
    echo "<p><strong>Exists:</strong> " . ($exists ? '✅ Yes' : '❌ No') . "</p>";
    echo "<p><strong>Readable:</strong> " . ($readable ? '✅ Yes' : '❌ No') . "</p>";
    if ($exists) {
        echo "<p><strong>Size:</strong> " . number_format($size) . " bytes</p>";
        if ($readable) {
            $content = file_get_contents($fullHtaccessPath);
            echo "<p><strong>Content Preview:</strong></p>";
            echo "<pre style='background: #f5f5f5; padding: 10px; max-height: 200px; overflow-y: auto;'>";
            echo htmlspecialchars(substr($content, 0, 500));
            if (strlen($content) > 500) {
                echo "\n... (truncated)";
            }
            echo "</pre>";
        }
    }
    echo "</div>";
}

echo "<hr>";

// Check PHP info for storage
echo "<h2>🐘 PHP Storage Info</h2>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>Upload Max Filesize:</strong> " . ini_get('upload_max_filesize') . "</p>";
echo "<p><strong>Post Max Size:</strong> " . ini_get('post_max_size') . "</p>";
echo "<p><strong>Memory Limit:</strong> " . ini_get('memory_limit') . "</p>";

echo "<hr>";
echo "<p><em>Script completed. Check the results above to diagnose storage issues.</em></p>";
?>
