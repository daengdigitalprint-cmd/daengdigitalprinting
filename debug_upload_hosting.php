<?php
/**
 * Debug Upload Issues di Hosting
 * Upload file ini ke root hosting dan akses via browser
 */

echo "<h1>🔍 Debug Upload Issues di Hosting</h1>";
echo "<hr>";

// Check environment
echo "<h2>🌐 Environment Check</h2>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>Server Software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Script Path:</strong> " . __FILE__ . "</p>";

echo "<hr>";

// Check upload settings
echo "<h2>📤 Upload Settings</h2>";
echo "<p><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</p>";
echo "<p><strong>post_max_size:</strong> " . ini_get('post_max_size') . "</p>";
echo "<p><strong>max_file_uploads:</strong> " . ini_get('max_file_uploads') . "</p>";
echo "<p><strong>memory_limit:</strong> " . ini_get('memory_limit') . "</p>";
echo "<p><strong>max_execution_time:</strong> " . ini_get('max_execution_time') . "</p>";

echo "<hr>";

// Check storage directories
echo "<h2>📁 Storage Directories</h2>";

$storagePaths = [
    'storage/app/public' => 'storage/app/public',
    'public/storage' => 'public/storage',
    'storage/app/public/products' => 'storage/app/public/products',
    'public/storage/products' => 'public/storage/products'
];

foreach ($storagePaths as $name => $path) {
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

// Test file creation
echo "<h2>🧪 Test File Creation</h2>";

$testFile = $_SERVER['DOCUMENT_ROOT'] . '/storage/app/public/products/test_upload.txt';
$testContent = 'Test upload at ' . date('Y-m-d H:i:s');

try {
    // Test if we can create file in storage
    if (file_put_contents($testFile, $testContent)) {
        echo "<p>✅ <strong>Storage Write Test:</strong> Success - File created at {$testFile}</p>";
        
        // Check if file exists
        if (file_exists($testFile)) {
            echo "<p>✅ <strong>File Exists Check:</strong> Success</p>";
            echo "<p><strong>File Size:</strong> " . filesize($testFile) . " bytes</p>";
            echo "<p><strong>File Content:</strong> " . file_get_contents($testFile) . "</p>";
            
            // Clean up
            unlink($testFile);
            echo "<p>✅ <strong>Cleanup:</strong> Test file removed</p>";
        } else {
            echo "<p>❌ <strong>File Exists Check:</strong> Failed</p>";
        }
    } else {
        echo "<p>❌ <strong>Storage Write Test:</strong> Failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ <strong>Storage Write Test:</strong> Exception: " . $e->getMessage() . "</p>";
}

echo "<hr>";

// Check permissions
echo "<h2>🔐 Permission Check</h2>";

$permissionPaths = [
    'storage' => 'storage',
    'storage/app' => 'storage/app',
    'storage/app/public' => 'storage/app/public',
    'storage/app/public/products' => 'storage/app/public/products'
];

foreach ($permissionPaths as $name => $path) {
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $path;
    $exists = file_exists($fullPath);
    
    if ($exists) {
        $perms = fileperms($fullPath);
        $perms = substr(sprintf('%o', $perms), -4);
        $owner = posix_getpwuid(fileowner($fullPath));
        $group = posix_getgrgid(filegroup($fullPath));
        
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
        echo "<h3>{$name}</h3>";
        echo "<p><strong>Permissions:</strong> {$perms}</p>";
        echo "<p><strong>Owner:</strong> " . ($owner['name'] ?? 'Unknown') . "</p>";
        echo "<p><strong>Group:</strong> " . ($group['name'] ?? 'Unknown') . "</p>";
        echo "<p><strong>Readable:</strong> " . (is_readable($fullPath) ? '✅ Yes' : '❌ No') . "</p>";
        echo "<p><strong>Writable:</strong> " . (is_writable($fullPath) ? '✅ Yes' : '❌ No') . "</p>";
        echo "<p><strong>Executable:</strong> " . (is_executable($fullPath) ? '✅ Yes' : '❌ No') . "</p>";
        echo "</div>";
    } else {
        echo "<p>❌ <strong>{$name}:</strong> Directory does not exist</p>";
    }
}

echo "<hr>";

// Check .env and config
echo "<h2>⚙️ Configuration Check</h2>";

// Check if .env exists
$envPath = $_SERVER['DOCUMENT_ROOT'] . '/.env';
if (file_exists($envPath)) {
    echo "<p>✅ <strong>.env file:</strong> Exists</p>";
    echo "<p><strong>Size:</strong> " . filesize($envPath) . " bytes</p>";
} else {
    echo "<p>❌ <strong>.env file:</strong> Not found</p>";
}

// Check if config exists
$configPath = $_SERVER['DOCUMENT_ROOT'] . '/config';
if (is_dir($configPath)) {
    echo "<p>✅ <strong>Config directory:</strong> Exists</p>";
    
    $configFiles = ['app.php', 'filesystems.php'];
    foreach ($configFiles as $configFile) {
        $fullConfigPath = $configPath . '/' . $configFile;
        if (file_exists($fullConfigPath)) {
            echo "<p>✅ <strong>{$configFile}:</strong> Exists</p>";
        } else {
            echo "<p>❌ <strong>{$configFile}:</strong> Not found</p>";
        }
    }
} else {
    echo "<p>❌ <strong>Config directory:</strong> Not found</p>";
}

echo "<hr>";

// Test upload form
echo "<h2>📝 Test Upload Form</h2>";
echo "<form action='' method='post' enctype='multipart/form-data'>";
echo "<input type='file' name='test_file' accept='.jpg,.jpeg,.png,.gif,.txt'>";
echo "<input type='submit' value='Test Upload'>";
echo "</form>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_file'])) {
    echo "<h3>Upload Test Results:</h3>";
    
    $file = $_FILES['test_file'];
    echo "<p><strong>File Name:</strong> " . $file['name'] . "</p>";
    echo "<p><strong>File Size:</strong> " . $file['size'] . " bytes</p>";
    echo "<p><strong>File Type:</strong> " . $file['type'] . "</p>";
    echo "<p><strong>Upload Error:</strong> " . $file['error'] . "</p>";
    echo "<p><strong>Temporary Path:</strong> " . $file['tmp_name'] . "</p>";
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        echo "<p>✅ <strong>Upload Status:</strong> Success</p>";
        
        // Try to move to storage
        $targetPath = $_SERVER['DOCUMENT_ROOT'] . '/storage/app/public/products/test_' . time() . '.txt';
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            echo "<p>✅ <strong>Move to Storage:</strong> Success</p>";
            echo "<p><strong>Target Path:</strong> {$targetPath}</p>";
            
            // Clean up
            unlink($targetPath);
            echo "<p>✅ <strong>Cleanup:</strong> Test file removed</p>";
        } else {
            echo "<p>❌ <strong>Move to Storage:</strong> Failed</p>";
            echo "<p><strong>Error:</strong> " . error_get_last()['message'] ?? 'Unknown error' . "</p>";
        }
    } else {
        echo "<p>❌ <strong>Upload Status:</strong> Failed</p>";
        echo "<p><strong>Error Code:</strong> " . $file['error'] . "</p>";
    }
}

echo "<hr>";
echo "<p><em>Debug script completed. Check the results above to diagnose upload issues.</em></p>";
?>
