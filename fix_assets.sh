#!/bin/bash

# Script untuk memperbaiki masalah MIME type dan asset loading

echo "Memperbaiki masalah MIME type dan asset loading..."

# Clear cache aplikasi
echo "Membersihkan cache aplikasi..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Build ulang assets
echo "Membangun ulang assets..."
npm run build

# Set permission yang benar untuk direktori public
echo "Mengatur permission untuk direktori public..."
if [ -d "public/build" ]; then
    chmod -R 755 public/build
    find public/build -type f -name "*.css" -exec chmod 644 {} \;
    find public/build -type f -name "*.js" -exec chmod 644 {} \;
fi

# Optimize autoloader
echo "Mengoptimalkan autoloader..."
composer dump-autoload --optimize

echo "Selesai! Silakan test aplikasi Anda."
echo ""
echo "LANGKAH MANUAL TAMBAHAN:"
echo "1. Pastikan APP_URL di .env sesuai dengan domain production"
echo "2. Untuk production, jalankan: php artisan config:cache"
echo "3. Jika masih ada masalah, contact hosting provider untuk:"
echo "   - Memastikan mod_rewrite aktif"
echo "   - Mengecek konfigurasi MIME type server"
echo "   - Mengecek apakah ada server-level CSP yang override aplikasi"