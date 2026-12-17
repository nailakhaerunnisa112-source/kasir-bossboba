FROM php:8.2-cli

# Install dependencies sistem dan ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Salin semua file proyek
COPY . .

# Install package PHP untuk production
RUN composer install --no-dev --optimize-autoloader

# Atur izin folder storage & cache
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

# Jalankan server Laravel di port 10000 (default Render)
EXPOSE 10000
CMD php artisan config:clear && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}