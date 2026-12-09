#!/usr/bin/env bash
#
# Container entrypoint. Makes a checkout runnable without any manual steps:
# installs Composer dependencies if vendor/ is empty, creates .env and APP_KEY,
# writes the legacy config.local.php files, waits for MySQL, then migrates and
# seeds. The seeder is idempotent, so restarts are harmless.
#
set -euo pipefail

cd /var/www/html

log() { printf '[ishto] %s\n' "$*"; }

mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ ! -f vendor/autoload.php ]; then
    if command -v composer >/dev/null 2>&1; then
        log "vendor/ is empty - running composer install"
        composer install --no-interaction --prefer-dist --no-scripts
    else
        log "vendor/ is empty and composer is not installed; cannot continue"
        exit 1
    fi
fi

if [ ! -f .env ]; then
    cp .env.example .env
    log "Created .env from .env.example"
fi

if ! grep -Eq '^APP_KEY=.+$' .env; then
    php artisan key:generate
    log "Generated APP_KEY"
fi

# public/config.local.php and public/lib/config.local.php for the legacy panel.
php scripts/write-legacy-config.php

log "Waiting for MySQL at ${DB_HOST:-127.0.0.1}:${DB_PORT:-3306}"
php scripts/wait-for-db.php

log "Applying migrations and seeding demo data if the database is empty"
php artisan migrate --force --seed

# Apache runs as www-data and must be able to write sessions, views and logs.
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
if [ -d public/upload ]; then
    chown -R www-data:www-data public/upload || true
fi

exec "$@"
