# Use official PHP image with Apache
FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    gnupg \
    build-essential

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Node.js (for npm) using NodeSource
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs

# Enable Apache mod_rewrite and mod_headers
RUN a2enmod rewrite headers

# Create Apache VirtualHost config for Laravel
RUN echo '<VirtualHost *:80>\n    DocumentRoot /var/www/html/public\n    <Directory /var/www/html/public>\n        Options Indexes FollowSymLinks\n        AllowOverride All\n        Require all granted\n    </Directory>\n    <Directory /var/www/html>\n        Options Indexes FollowSymLinks\n        AllowOverride All\n        Require all granted\n    </Directory>\n    ErrorLog ${APACHE_LOG_DIR}/laravel-error.log\n    CustomLog ${APACHE_LOG_DIR}/laravel-access.log combined\n</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Set working directory
WORKDIR /var/www/html

# Copy composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install --optimize-autoloader --no-dev

# Build frontend assets
RUN npm install && npm run build

# Create SQLite database file and set permissions early
RUN touch /var/www/html/database/database.sqlite

# Set permissions for storage, cache, and database
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

# Ensure public directory has proper permissions
RUN chmod -R 755 /var/www/html/public && chown -R www-data:www-data /var/www/html/public

# Generate Apache config with ServerName to suppress warnings
RUN sed -i 's/#ServerName www.example.com/ServerName clinicproject.onrender.com/' /etc/apache2/sites-available/000-default.conf || true

# Copy startup script
COPY startup.sh /var/www/html/startup.sh
RUN chmod +x /var/www/html/startup.sh

# Expose port 80
EXPOSE 80

# Start with startup script
CMD ["/var/www/html/startup.sh"]
