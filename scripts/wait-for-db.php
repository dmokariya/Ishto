<?php
/**
 * Block until the MySQL server accepts connections, then exit 0.
 *
 * Deliberately dependency-free: it runs before `composer install` has
 * necessarily happened, so it only uses PDO, which ships with PHP.
 *
 * Usage: DB_HOST=db DB_PORT=3306 DB_DATABASE=ishto \
 *        DB_USERNAME=ishto DB_PASSWORD=ishto php scripts/wait-for-db.php
 */

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'ishto';
$username = getenv('DB_USERNAME') ?: 'ishto';
$password = getenv('DB_PASSWORD');
if ($password === false) {
    $password = '';
}

$attempts = (int) (getenv('DB_WAIT_ATTEMPTS') ?: 60);
$delay = 2;

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8', $host, $port, $database);

for ($attempt = 1; $attempt <= $attempts; $attempt++) {
    try {
        $pdo = new PDO($dsn, $username, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
        $pdo->query('SELECT 1');
        echo "Database is up ({$host}:{$port}/{$database}).\n";
        exit(0);
    } catch (PDOException $error) {
        echo sprintf("Waiting for database (%d/%d): %s\n", $attempt, $attempts, $error->getMessage());
        sleep($delay);
    }
}

fwrite(STDERR, "Database did not become available in time.\n");
exit(1);
