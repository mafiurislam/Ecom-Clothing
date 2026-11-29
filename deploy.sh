#!/usr/bin/env bash
set -e

echo "=== Deploying LimeRoad Laravel + SQLite App on Hostinger ==="

# 1. Install Composer Dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Ensure .env exists
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate --force
fi

# 3. Ensure SQLite database file exists and is writable
mkdir -p database
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi
chmod -R 775 storage bootstrap/cache database

# 4. Run SQLite Migrations & Seed Initial Catalog if Empty
php artisan migrate --force
php artisan db:seed --class=VideoProductsSeeder --force || true
php artisan optimize:clear

echo "=== Deployment Complete! ==="
