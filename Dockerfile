FROM php:8.3-cli

# pdo_sqlite ships already built into the official php:8.3-cli image (PHP
# bundles SQLite, no external library needed). Including an already-built
# extension in the same docker-php-ext-install call as ones that still need
# compiling triggers a known bug where the build wipes its own source tree
# partway through, so only zip/mbstring/simplexml are built here.
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev \
        libxml2-dev \
        libonig-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" zip mbstring simplexml \
    && apt-get purge -y --auto-remove libzip-dev libxml2-dev libonig-dev unzip \
    && rm -rf /var/lib/apt/lists/*

# Fails the build immediately, with a clear message, if anything the app
# needs is still missing — instead of a confusing error at runtime.
RUN php -r '$m=["pdo_sqlite","zip","mbstring","simplexml"];$x=array_filter($m,fn($e)=>!extension_loaded($e));if($x){fwrite(STDERR,"Missing PHP extensions: ".implode(", ",$x)."\n");exit(1);}echo "PHP extensions OK: ".implode(", ",$m)."\n";'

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
