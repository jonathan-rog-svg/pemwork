FROM php:8.3-cli

# Install ekstensi PHP yang dibutuhkan Laravel & SQLite
RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo pdo_sqlite zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install dependensi PHP
RUN composer install --no-dev --optimize-autoloader

# Siapkan SQLite & izin tulis storage
RUN mkdir -p database && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

# Jalankan migrasi, seeder, lalu nyalakan server pada port 10000
CMD php artisan config:clear && \
    php artisan migrate --seed --force && \
    php -S 0.0.0.0:10000 -t public