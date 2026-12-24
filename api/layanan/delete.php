
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/role.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireRole('admin');

$data = getJsonInput();

$id = filter_var(
    $data['id_layanan'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID layanan tidak valid');
}

try {

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM booking_reservasi
         WHERE id_layanan = ?"
    );

    $stmt->execute([$id]);

    if ((int) $stmt->fetchColumn() > 0) {
        sendResponse(
            409,
            false,
            'Layanan tidak dapat dihapus karena memiliki reservasi'
        );
    }

    $stmt = $pdo->prepare(
        "DELETE FROM layanan_treatment
         WHERE id_layanan = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        sendResponse(404, false, 'Layanan tidak ditemukan');
    }

    sendResponse(
        200,
        true,
        'Layanan berhasil dihapus'
    );

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        sendResponse(
            409,
            false,
            'Layanan masih terhubung dengan data lain'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
