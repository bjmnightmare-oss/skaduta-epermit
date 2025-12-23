#!/bin/bash

# Build script untuk deployment
set -e

echo "🚀 Starting build process..."

# Install PHP dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Install Node dependencies
echo "📦 Installing NPM dependencies..."
npm ci

# Build assets
echo "🔨 Building frontend assets..."
npm run build

# Generate application key if not exists
if [ -z "$APP_KEY" ]; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Cache configuration
echo "⚙️ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link
echo "🔗 Creating storage link..."
php artisan storage:link || true

# Run migrations (optional, bisa dijalankan manual setelah deploy)
# echo "🗄️ Running migrations..."
# php artisan migrate --force

echo "✅ Build completed successfully!"

