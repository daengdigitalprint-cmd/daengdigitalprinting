# Test Storage Script untuk Windows
# Jalankan dengan: .\test_storage.ps1

Write-Host "🔍 Testing Storage Configuration..." -ForegroundColor Green
Write-Host ""

# Test basic storage configuration
Write-Host "📁 Basic Storage Configuration:" -ForegroundColor Yellow

# Check if storage directories exist
$storagePath = "storage\app\public"
$publicStoragePath = "public\storage"

if (Test-Path $storagePath) {
    Write-Host "  Storage path exists: ✅" -ForegroundColor Green
} else {
    Write-Host "  Storage path missing: ❌" -ForegroundColor Red
}

if (Test-Path $publicStoragePath) {
    Write-Host "  Public storage path exists: ✅" -ForegroundColor Green
} else {
    Write-Host "  Public storage path missing: ❌" -ForegroundColor Red
}

# Check if it's a symlink
try {
    $symlink = Get-Item $publicStoragePath -Force
    if ($symlink.LinkType -eq "SymbolicLink") {
        Write-Host "  Public storage is symlink: ✅" -ForegroundColor Green
        Write-Host "  Symlink target: $($symlink.Target)" -ForegroundColor Cyan
    } else {
        Write-Host "  Public storage is NOT symlink: ❌" -ForegroundColor Red
    }
} catch {
    Write-Host "  Error checking symlink: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# Test path handling
Write-Host "🛤️ Path Handling Test:" -ForegroundColor Yellow

$testPaths = @(
    "products\test-image.jpg",
    "public\products\test-image.jpg",
    "avatars\user-avatar.png",
    "public\avatars\user-avatar.png"
)

foreach ($path in $testPaths) {
    Write-Host "  Original: $path" -ForegroundColor White
    
    # Clean path (remove public/ prefix)
    $cleanPath = $path -replace "^public\\", ""
    Write-Host "  Clean Path: $cleanPath" -ForegroundColor Cyan
    
    # Generate URL
    $url = "https://daengdigitalprinting.com/storage/$cleanPath"
    Write-Host "  Generated URL: $url" -ForegroundColor Cyan
    Write-Host "  ---" -ForegroundColor Gray
}

Write-Host ""

# Check specific directories
Write-Host "📂 Directory Check:" -ForegroundColor Yellow

$directories = @{
    "storage\app\public" = $storagePath
    "storage\app\public\products" = "storage\app\public\products"
    "public\storage" = $publicStoragePath
    "public\storage\products" = "public\storage\products"
}

foreach ($name in $directories.Keys) {
    $path = $directories[$name]
    $exists = Test-Path $path
    $writable = $false
    
    if ($exists) {
        try {
            $testFile = Join-Path $path "test-write.tmp"
            [System.IO.File]::WriteAllText($testFile, "test")
            $writable = $true
            Remove-Item $testFile -Force
        } catch {
            $writable = $false
        }
    }
    
    $status = if ($exists) { "✅" } else { "❌" }
    $writeStatus = if ($writable) { "(writable)" } else { "(not writable)" }
    
    Write-Host "  $name`: $status $writeStatus" -ForegroundColor $(if ($exists) { "Green" } else { "Red" })
}

Write-Host ""

# Check file permissions
Write-Host "🔐 Permission Check:" -ForegroundColor Yellow

$testFile = "storage\app\public\test-permission.txt"
try {
    [System.IO.File]::WriteAllText($testFile, "test")
    Write-Host "  Write test: ✅" -ForegroundColor Green
    Remove-Item $testFile -Force
    Write-Host "  Delete test: ✅" -ForegroundColor Green
} catch {
    Write-Host "  Permission test failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# Check existing files
Write-Host "📄 Existing Files Check:" -ForegroundColor Yellow

$productsDir = "public\storage\products"
if (Test-Path $productsDir) {
    $files = Get-ChildItem $productsDir -File | Select-Object -First 5
    Write-Host "  Found $($files.Count) files in products directory:" -ForegroundColor Green
    
    foreach ($file in $files) {
        $size = [math]::Round($file.Length / 1KB, 2)
        Write-Host "    $($file.Name) - $size KB" -ForegroundColor Cyan
    }
} else {
    Write-Host "  Products directory not found" -ForegroundColor Red
}

Write-Host ""
Write-Host "✅ Storage test completed!" -ForegroundColor Green
Write-Host ""
Write-Host "📋 Next Steps:" -ForegroundColor Yellow
Write-Host "1. Run: php artisan storage:test --debug" -ForegroundColor White
Write-Host "2. Check Laravel logs: tail -f storage/logs/laravel.log" -ForegroundColor White
Write-Host "3. Verify .env configuration" -ForegroundColor White
Write-Host "4. Test file upload in admin panel" -ForegroundColor White
