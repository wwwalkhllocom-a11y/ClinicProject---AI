FROM php:8.2-apache

# تثبيت المتطلبات الأساسية
RUN apt-get update && apt-get install -y \
    git unzip curl libpng-dev libonig-dev libxml2-dev zip \
    nodejs npm sqlite3

# تثبيت Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# تعيين مجلد العمل
WORKDIR /var/www/html

# نسخ ملفات المشروع
COPY . .

# تثبيت Laravel dependencies
RUN composer install --no-dev --optimize-autoloader

# تثبيت React dependencies وبناء الواجهة
RUN npm install
RUN npm run build

# إنشاء ملف قاعدة بيانات SQLite فارغ
RUN mkdir -p /var/www/html/database \
    && touch /var/www/html/database/database.sqlite

# إعطاء الصلاحيات
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

# تفعيل rewrite في Apache
RUN a2enmod rewrite

# إعداد Apache ليوجه على public
COPY apache.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80

CMD ["apache2-foreground"]
