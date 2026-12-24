
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireAuth();

$id = filter_var(
    $_GET['id_layanan'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID layanan tidak valid');
}

try {

    $stmt = $pdo->prepare(
        "SELECT * FROM layanan_treatment
         WHERE id_layanan = ?"
    );

    $stmt->execute([$id]);

    $layanan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$layanan) {
        sendResponse(404, false, 'Layanan tidak ditemukan');
    }

    sendResponse(
        200,
        true,
        'Detail layanan berhasil diambil',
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
