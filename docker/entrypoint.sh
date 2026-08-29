#!/bin/sh

set -e

echo "Fixing permissions..."

chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache

chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

echo "Installing Composer dependencies..."

composer install --no-interaction

echo "Generating application key..."

php artisan key:generate --force

echo "Running migrations and seeders..."

php artisan migrate --seed --force

echo "Starting PHP-FPM..."

exec php-fpm
