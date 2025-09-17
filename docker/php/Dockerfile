# Dockerfile optimizado para Laravel y desarrollo rápido en Windows/macOS

# Imagen base PHP 8.3 con extensiones recomendadas para Laravel
FROM php:8.3-fpm

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Instalar Composer (última versión estable)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Crear directorio de trabajo
WORKDIR /var/www

# Copiar solo composer.json y composer.lock para instalar dependencias primero
COPY composer.json composer.lock /var/www/

# Instalar dependencias sin ejecutar scripts (artisan todavía no existe)
RUN composer install --no-scripts --no-autoloader

# Copiar el resto del proyecto
COPY . /var/www

# Ejecutar autoload optimizado y package discovery
RUN composer dump-autoload --optimize \
    && php artisan package:discover --ansi

# Permisos para storage y bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Comando por defecto
CMD ["php-fpm"]
