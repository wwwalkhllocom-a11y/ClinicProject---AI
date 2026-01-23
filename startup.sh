#!/bin/bash
set -e

echo "==> Running Laravel startup commands..."

# Fix APP_URL if it's HTTP on production
if [ "$APP_ENV" = "production" ] && [[ "$APP_URL" == http://* ]]; then
    APP_URL=${APP_URL//http:/https:}
    export APP_URL
    echo "==> Fixed APP_URL to HTTPS: $APP_URL"
fi

# Run migrations
if [ ! -f /var/www/html/database/database.sqlite ] || [ ! -s /var/www/html/database/database.sqlite ]; then
    echo "==> Creating SQLite database and running migrations..."
    touch /var/www/html/database/database.sqlite
    php /var/www/html/artisan migrate --force --no-interaction || true
    
    # Run seeder if database is fresh
    echo "==> Seeding database with test data..."
    php /var/www/html/artisan db:seed --force --no-interaction || true
fi

# Clear caches
php /var/www/html/artisan cache:clear --no-interaction || true
php /var/www/html/artisan config:clear --no-interaction || true

# Cache config and routes for performance
php /var/www/html/artisan config:cache --no-interaction || true
php /var/www/html/artisan route:cache --no-interaction || true

# Create storage link if it doesn't exist
if [ ! -L /var/www/html/public/storage ]; then
    php /var/www/html/artisan storage:link --no-interaction || true
fi

# Fix permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "==> Startup complete! Starting Apache..."
exec apache2-foreground
