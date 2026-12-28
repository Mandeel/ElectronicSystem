FROM php:8.2-apache

# PhpSpreadsheet needs zip + mbstring; xml/dom/gd come with the base image.
RUN apt-get update && apt-get install -y \
        libzip-dev \
        libonig-dev \
        unzip \
        git \
    && docker-php-ext-install zip mbstring \
    && rm -rf /var/lib/apt/lists/*

# Bring in Composer itself from its official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first so this layer is cached across code changes
COPY composer.json ./
RUN composer require phpoffice/phpspreadsheet --no-interaction --no-progress --prefer-dist

# Now copy the rest of the app
COPY . .

EXPOSE 80
