#!/bin/bash

echo "🚀 Setting up Laravel Production Environment for daengdigitalprinting.com"
echo "================================================================"

# 1. Set environment to production
echo "📝 Setting environment to production..."
export APP_ENV=production

# 2. Clear all caches
echo "🧹 Clearing all caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 3. Cache configurations for production
echo "⚡ Caching configurations for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Optimize autoloader
echo "📦 Optimizing Composer autoloader..."
composer install --optimize-autoloader --no-dev

# 5. Set proper permissions
echo "🔐 Setting proper permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage
chown -R www-data:www-data storage bootstrap/cache

# 6. Generate application key if not exists
echo "🔑 Checking application key..."
if [ -z "$(grep 'APP_KEY=base64:' .env)" ]; then
    echo "Generating new application key..."
    php artisan key:generate
else
    echo "Application key already exists"
fi

# 7. Run database migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# 8. Seed production data if needed
echo "🌱 Seeding production data..."
php artisan db:seed --force

# 9. Build frontend assets
echo "🎨 Building frontend assets..."
npm run build

echo "✅ Production setup completed!"
echo "================================================================"
echo "📋 Next steps:"
echo "1. Update your .env file with production values"
echo "2. Set APP_URL=https://daengdigitalprinting.com"
echo "3. Configure your web server (Apache/Nginx)"
echo "4. Set up SSL certificate"
echo "5. Configure database credentials"
echo "6. Set up backup and monitoring"
