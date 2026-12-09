# Ishto demo image: the 2016 Laravel 5.2 application on the PHP version it was
# written for. Nothing is upgraded; the point is to make the recovered code run.
#
#   docker compose up      -> http://localhost:8080
#
# The application root is the repository root and Apache serves public/.
FROM php:5.6-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp/composer

# ---------------------------------------------------------------------------
# Extensions used by the app:
#   pdo_mysql  database access (Laravel + the legacy admin panel)
#   mbstring   Laravel string helpers and the validator
#   gd         Intervention Image thumbnails for uploaded product photos
#   mcrypt     Laravel 5.2's AES-256-CBC encrypter
#   zip        ZipArchive, expected by several 2016 libraries
#   xml        libxml/dom/simplexml, already compiled into the base image
# ---------------------------------------------------------------------------
# PHP 5.6's ext/zip predates libzip 1.0, while Debian ships libzip 1.x, so the
# stock "docker-php-ext-install zip" recipe does not compile here. Build the
# 0.11 line into /usr/local first. If that download fails the image still
# works; ZipArchive is not used by any page in the demo.
# Debian stretch/jessie are on archive.debian.org now; point apt there so this
# EOL base image can still install its build dependencies.
RUN set -eux; \
    suite=$(grep -oE '(jessie|stretch|buster)' /etc/apt/sources.list | head -n1 || true); \
    if [ -z "$suite" ]; then suite=stretch; fi; \
    printf 'deb http://archive.debian.org/debian %s main\n' "$suite" > /etc/apt/sources.list; \
    printf 'deb http://archive.debian.org/debian-security %s/updates main\n' "$suite" >> /etc/apt/sources.list; \
    echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99ishto-archive; \
    apt-get update; \
    apt-get install -y --no-install-recommends --allow-unauthenticated \
        libmcrypt-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libxml2-dev \
        zlib1g-dev \
        ca-certificates \
        curl \
        git \
        unzip \
        cmake \
        build-essential; \
    docker-php-ext-configure gd \
        --with-freetype-dir=/usr/include/ \
        --with-jpeg-dir=/usr/include/; \
    docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring gd mcrypt; \
    if curl -fsSL -o /tmp/libzip.tar.gz https://libzip.org/download/libzip-0.11.2.tar.gz; then \
        mkdir -p /tmp/libzip; \
        tar -xzf /tmp/libzip.tar.gz -C /tmp/libzip --strip-components=1; \
        mkdir -p /tmp/libzip/build; \
        cd /tmp/libzip/build; \
        if cmake -DCMAKE_INSTALL_PREFIX=/usr/local .. \
           && make -j"$(nproc)" \
           && make install \
           && ldconfig \
           && docker-php-ext-install -j"$(nproc)" zip; then \
            echo "zip extension installed against libzip 0.11.2"; \
        else \
            echo "WARNING: zip extension could not be built; continuing without it"; \
        fi; \
        cd /; \
        rm -rf /tmp/libzip /tmp/libzip.tar.gz; \
    else \
        echo "WARNING: libzip 0.11.2 download failed; continuing without the zip extension"; \
    fi; \
    apt-get purge -y --auto-remove cmake build-essential; \
    rm -rf /var/lib/apt/lists/*

# mod_rewrite for public/.htaccess; mod_headers is handy when debugging CORS.
RUN a2enmod rewrite headers

# Serve public/ as the document root and let .htaccess do the front-controller
# rewrite. The base image ships /var/www/html as the root.
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
 && sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf
RUN { \
        echo '<Directory /var/www/html/public>'; \
        echo '    Options -Indexes +FollowSymLinks'; \
        echo '    AllowOverride All'; \
        echo '    Require all granted'; \
        echo '</Directory>'; \
        echo 'ServerName localhost'; \
    } > /etc/apache2/conf-available/ishto.conf \
 && a2enconf ishto

# PHP settings for the demo. Errors go to storage/logs, never to the browser.
RUN { \
        echo 'memory_limit = 256M'; \
        echo 'upload_max_filesize = 100M'; \
        echo 'post_max_size = 100M'; \
        echo 'max_execution_time = 120'; \
        echo 'expose_php = Off'; \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'short_open_tag = On'; \
        echo 'error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT'; \
        echo 'date.timezone = UTC'; \
    } > /usr/local/etc/php/conf.d/zz-ishto.ini

# Composer 2.2 is the last line that still runs on PHP 5.6.
RUN curl -fsSL https://getcomposer.org/download/2.2.25/composer.phar -o /usr/local/bin/composer \
 && chmod +x /usr/local/bin/composer \
 && composer --version

WORKDIR /var/www/html

# Copy the checkout and install dependencies into the image. docker-compose
# bind-mounts the source over this directory but keeps vendor/ in a named
# volume that is seeded from this layer, so a first boot needs no network.
COPY . /var/www/html

RUN set -eux; \
    mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache; \
    composer install \
        --no-interaction \
        --no-scripts \
        --prefer-dist \
        --optimize-autoloader; \
    for extension in pdo_mysql mbstring gd mcrypt xml; do \
        php -m | grep -qix "$extension" || { echo "missing PHP extension: $extension"; exit 1; }; \
    done; \
    php -m | grep -qix zip || echo "note: zip extension not present (ZipArchive unavailable)";

COPY scripts/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
