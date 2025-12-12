FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

RUN echo '#!/bin/sh\n\
set -e\n\
\n\
if [ ! -d "vendor" ] || [ ! -f "vendor/autoload.php" ]; then\n\
    composer install --no-interaction --prefer-dist --no-scripts\n\
    composer dump-autoload --optimize --no-scripts\n\
fi\n\
\n\
if [ -f "composer.json" ] && [ ! -f ".composer-scripts-run" ]; then\n\
    composer run-script post-autoload-dump || true\n\
    touch .composer-scripts-run\n\
fi\n\
\n\
exec "$@"' > /usr/local/bin/docker-entrypoint.sh && \
    chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

