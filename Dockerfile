FROM php:8.3-cli

# Build deps needed to compile the extensions below, removed again afterwards.
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev \
        libsqlite3-dev \
        libxml2-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" pdo_sqlite sqlite3 zip mbstring simplexml \
    && apt-get purge -y --auto-remove libzip-dev libsqlite3-dev libxml2-dev unzip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . .

# storage/ holds the SQLite database and must be writable. On Fly.io this
# path is where a persistent volume gets mounted (see fly.toml) so data
# survives redeploys; locally/elsewhere it's just a normal folder.
RUN mkdir -p storage/uploads \
    && chmod -R 775 storage \
    && rm -f storage/database.sqlite

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
