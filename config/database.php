
<?php

date_default_timezone_set('Asia/Jakarta');

$configPath = __DIR__ . '/database.local.php';

try {

    if (!is_file($configPath)) {
        throw new RuntimeException(
            'Konfigurasi database belum tersedia'
        );
    }

    $config = require $configPath;

    $dsn = "mysql:host={$config['host']};"
         . "port={$config['port']};"
         . "dbname={$config['dbname']};"
         . "charset=utf8mb4";

    $pdo = new PDO(
        $dsn,
        $config['username'],
        $config['password']
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

    // Mengatur zona waktu database ke WIB
    $pdo->exec("SET time_zone = '+07:00'");

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal',
        'data' => null
    ]);

    exit;
}
