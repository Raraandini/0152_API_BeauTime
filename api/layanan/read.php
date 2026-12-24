
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireAuth();

try {

    $stmt = $pdo->query(
        "SELECT * FROM layanan_treatment
         ORDER BY id_layanan DESC"
    );

    $layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse(
        200,
        true,
        'Data layanan berhasil diambil',
        $layanan
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
