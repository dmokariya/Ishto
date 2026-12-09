<?php
/**
 * Database settings for the legacy admin panel (public/admin) and the small
 * standalone scripts under public/lib. The Laravel app uses .env + config/database.php.
 *
 * No credentials live in this file. Values come from, in order:
 *   1. config.local.php in this folder (created by scripts/setup-local.sh, gitignored)
 *   2. environment variables (docker-compose passes them)
 *   3. defaults for a fresh local install
 */

if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
    return;
}

$db_strHost = getenv('DB_HOST') ?: '127.0.0.1';
$db_strDB   = getenv('DB_DATABASE') ?: 'ishto';
$db_strUser = getenv('DB_USERNAME') ?: 'ishto';
$db_strPass = getenv('DB_PASSWORD') ?: '';
