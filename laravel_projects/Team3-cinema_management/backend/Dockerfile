FROM php:8.2-cli

# Install system dependencies & Postgres drivers
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    unzip \
    && docker-php-ext-install pdo pdo_pgsql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

EXPOSE 10000

# A failing migration/seed must not stop the web server from booting, otherwise one bad
# migration takes the whole API offline. Log the failure and still serve traffic.
CMD ["sh", "-c", "php artisan migrate --force --seed || echo 'migrate/seed failed; starting server anyway'; php artisan serve --host 0.0.0.0 --port 10000"]