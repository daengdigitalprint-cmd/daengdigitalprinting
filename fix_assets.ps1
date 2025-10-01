# Script PowerShell untuk memperbaiki masalah MIME type dan asset loading

Write-Host "Memperbaiki masalah MIME type dan asset loading..." -ForegroundColor Green

# Clear cache aplikasi
Write-Host "Membersihkan cache aplikasi..." -ForegroundColor Yellow
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Build ulang assets
Write-Host "Membangun ulang assets..." -ForegroundColor Yellow
npm run build

# Optimize autoloader
Write-Host "Mengoptimalkan autoloader..." -ForegroundColor Yellow
composer dump-autoload --optimize

Write-Host "Selesai! Silakan test aplikasi Anda." -ForegroundColor Green
Write-Host ""
Write-Host "LANGKAH MANUAL TAMBAHAN:" -ForegroundColor Cyan
Write-Host "1. Pastikan APP_URL di .env sesuai dengan domain production"
Write-Host "2. Untuk production, jalankan: php artisan config:cache"
Write-Host "3. Jika masih ada masalah, contact hosting provider untuk:"
Write-Host "   - Memastikan mod_rewrite aktif"
Write-Host "   - Mengecek konfigurasi MIME type server"
Write-Host "   - Mengecek apakah ada server-level CSP yang override aplikasi"