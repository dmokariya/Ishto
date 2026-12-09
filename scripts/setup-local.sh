#!/usr/bin/env bash
#
# Prepare a checkout for local development on a machine that already has PHP
# 5.6 and MySQL. It does not need a running database: it only writes the files
# the app and the legacy scripts read.
#
#   ./scripts/setup-local.sh          # .env, APP_KEY, config.local.php, dirs
#   ./scripts/setup-local.sh --seed   # ... then php artisan migrate --seed
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

RUN_SEED=0
for arg in "$@"; do
    case "$arg" in
        --seed) RUN_SEED=1 ;;
        --help|-h)
            sed -n '2,10p' "$0" | sed 's/^# \{0,1\}//'
            exit 0
            ;;
        *)
            printf 'error: unknown option %s (try --help)\n' "$arg" >&2
            exit 1
            ;;
    esac
done

info() { printf '==> %s\n' "$*"; }
warn() { printf 'warning: %s\n' "$*" >&2; }
die() { printf 'error: %s\n' "$*" >&2; exit 1; }

# ---------------------------------------------------------------------------
# 1. Toolchain
# ---------------------------------------------------------------------------
command -v php >/dev/null 2>&1 || die "PHP not found. Install PHP 5.6 (the app does not run on PHP 8) or use: docker compose up"
php -r 'exit(version_compare(PHP_VERSION, "5.5.9", ">=") ? 0 : 1);' \
    || die "PHP $(php -r 'echo PHP_VERSION;') is too old; the app needs PHP >= 5.5.9 (5.6 recommended)."

for extension in pdo_mysql mbstring gd mcrypt; do
    if ! php -m | tr '[:upper:]' '[:lower:]' | grep -qx "$extension"; then
        warn "PHP extension '$extension' is not loaded; the app needs it."
    fi
done

# ---------------------------------------------------------------------------
# 2. .env and APP_KEY
# ---------------------------------------------------------------------------
if [ ! -f .env ]; then
    cp .env.example .env
    info "Created .env from .env.example"
else
    info "Keeping the existing .env"
fi

set_env_value() {
    local key="$1"
    local value="$2"
    local tmp
    tmp="$(mktemp "${TMPDIR:-/tmp}/ishto-env.XXXXXX")"
    awk -v key="$key" -v value="$value" '
        BEGIN { replaced = 0 }
        index($0, key "=") == 1 { print key "=" value; replaced = 1; next }
        { print }
        END { if (!replaced) print key "=" value }
    ' .env > "$tmp"
    mv "$tmp" .env
}

if ! grep -Eq '^APP_KEY=.+$' .env; then
    app_key=""
    if command -v php >/dev/null 2>&1; then
        app_key="$(php -r 'echo bin2hex(openssl_random_pseudo_bytes(16));' 2>/dev/null || true)"
    fi
    if [ -z "$app_key" ] && command -v openssl >/dev/null 2>&1; then
        app_key="$(openssl rand -hex 16)"
    fi
    [ -n "$app_key" ] || die "Could not generate APP_KEY (need PHP openssl or the openssl binary)."
    set_env_value APP_KEY "$app_key"
    info "Generated APP_KEY"
fi

# ---------------------------------------------------------------------------
# 3. Directories the framework and the uploader expect
# ---------------------------------------------------------------------------
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views
mkdir -p storage/logs bootstrap/cache
mkdir -p public/upload/itm_image public/upload/itm_thumb
mkdir -p public/upload/user_img public/upload/user_thumb public/upload/cover_img
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

# ---------------------------------------------------------------------------
# 4. Legacy config for public/admin and public/lib
# ---------------------------------------------------------------------------
php scripts/write-legacy-config.php

# ---------------------------------------------------------------------------
# 5. Composer dependencies
# ---------------------------------------------------------------------------
if [ -f vendor/autoload.php ]; then
    info "vendor/ already present"
elif command -v composer >/dev/null 2>&1; then
    info "Running composer install"
    composer install --no-interaction --prefer-dist --no-scripts
else
    warn "composer not found. Install Composer 2.2 (the last line that supports PHP 5.6) and run: composer install"
fi

# ---------------------------------------------------------------------------
# 6. Optional database bootstrap
# ---------------------------------------------------------------------------
if [ "$RUN_SEED" -eq 1 ]; then
    info "Running migrations and seeding the demo network"
    php artisan migrate --force --seed
fi

cat <<'NEXT'

Local setup complete.

Next steps:
  1. Point DB_* in .env at a MySQL 5.7 database you can write to.
  2. php artisan migrate --seed        (creates the schema and demo data)
  3. php artisan serve                 (http://localhost:8000)

Demo accounts (all use the password demo1234):
  seller01@example.com   seller profile with products
  buyer01@example.org    buyer profile used on the Q&A board
  demo-admin             legacy back office, password demo1234

Or skip all of this and run the same stack in Docker: docker compose up
NEXT
