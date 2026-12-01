<?php
declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'taskmate_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('TaskMate database connection failed: ' . $e->getMessage());
    http_response_code(500);
    if (PHP_SAPI === 'cli') {
        exit("Koneksi database gagal. Periksa konfigurasi DB_HOST, DB_NAME, DB_USER, dan DB_PASSWORD.\n");
    }
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode(['message' => 'Koneksi database gagal. Periksa konfigurasi server.']));
}
