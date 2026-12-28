<?php

require_once __DIR__ . '/../helpers/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

require_once __DIR__ . '/../config/database.php';

try {

    $pdo->query("SELECT 1");

    sendResponse(
        200,
        true,
        'BeauTime API berjalan dengan baik',
        [
            'application' => 'BeauTime API',
            'version' => '1.0.0',
            'database' => 'connected',
            'status' => 'online'
        ]
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        503,
        false,
        'Layanan belum tersedia'
    );
}