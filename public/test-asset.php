<?php
/**
 * Asset Test - Test if build assets are accessible
 */

echo "<h1>Asset Test</h1>";

$cssFile = __DIR__ . '/build/assets/app-Cijgvrkk.css';
$jsFile = __DIR__ . '/build/assets/app-bgMWC41-.js';

echo "<h2>CSS File Test</h2>";
echo "Path: " . $cssFile . "<br>";
echo "Exists: " . (file_exists($cssFile) ? 'YES' : 'NO') . "<br>";
echo "Readable: " . (is_readable($cssFile) ? 'YES' : 'NO') . "<br>";
echo "Size: " . (file_exists($cssFile) ? filesize($cssFile) : 0) . " bytes<br>";

echo "<h2>JS File Test</h2>";
echo "Path: " . $jsFile . "<br>";
echo "Exists: " . (file_exists($jsFile) ? 'YES' : 'NO') . "<br>";
echo "Readable: " . (is_readable($jsFile) ? 'YES' : 'NO') . "<br>";
echo "Size: " . (file_exists($jsFile) ? filesize($jsFile) : 0) . " bytes<br>";

echo "<h2>Directory Listing</h2>";
$buildDir = __DIR__ . '/build/assets/';
if (is_dir($buildDir)) {
    $files = scandir($buildDir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo $file . " (" . filesize($buildDir . $file) . " bytes)<br>";
        }
    }
} else {
    echo "Build assets directory not found!";
}

echo "<h2>Test Links</h2>";
echo '<a href="/build/assets/app-Cijgvrkk.css" target="_blank">Test CSS File</a><br>';
echo '<a href="/build/assets/app-bgMWC41-.js" target="_blank">Test JS File</a><br>';
echo '<a href="/serve-asset.php?file=app-Cijgvrkk.css" target="_blank">Test via serve-asset.php</a><br>';
?>
