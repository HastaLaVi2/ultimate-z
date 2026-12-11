# local development image for ultimate Z: PHP 8.2 + Apache (see README "Requirements")
FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libwebp-dev libfreetype6-dev libzip-dev libcurl4-openssl-dev libonig-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install mysqli gd exif zip curl mbstring \
    && a2enmod rewrite deflate \
    && rm -rf /var/lib/apt/lists/*
# Apache listens on 8080 so .htaccess (which sends port 80 to https) leaves local requests alone
RUN sed -i 's/Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n' > /etc/apache2/conf-enabled/zz-ultimate-z.conf
COPY local-host.php /usr/local/etc/php/local-host.php
RUN echo 'auto_prepend_file=/usr/local/etc/php/local-host.php' > /usr/local/etc/php/conf.d/zz-local-host.ini
