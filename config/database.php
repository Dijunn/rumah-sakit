<?php
/**
 * Database Connection Configuration
 * Adaptive PDO connection supporting both Docker environment variables and XAMPP/local defaults.
 * Uses isolated variables to prevent overwriting script variables (e.g. $username).
 */

$db_host     = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$db_name     = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'simrs_db');
$db_user     = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$db_pass     = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($_ENV['DB_PASS'] ?? '');

$db_dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

$db_options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($db_dsn, $db_user, $db_pass, $db_options);
    return $pdo;
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
