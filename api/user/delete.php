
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
    $data['id_user'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID pengguna tidak valid');
}

try {

    $stmt = $pdo->prepare(
        "SELECT id_user, role FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    $target = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$target) {
        sendResponse(404, false, 'Pengguna tidak ditemukan');
    }

    if ($target['role'] !== 'pelanggan') {
        sendResponse(403, false, 'Akun admin tidak dapat dihapus');
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM booking_reservasi
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    if ((int) $stmt->fetchColumn() > 0) {
        sendResponse(
            409,
            false,
            'Pelanggan tidak dapat dihapus karena memiliki reservasi'
        );
    }

    $stmt = $pdo->prepare(
        "DELETE FROM `user`
         WHERE id_user = ?
         AND role = 'pelanggan'"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() !== 1) {
        sendResponse(404, false, 'Pelanggan tidak ditemukan');
    }

    sendResponse(
        200,
        true,
        'Pelanggan berhasil dihapus'
    );

} catch (Throwable $e) {

    if (
        $e instanceof PDOException &&
        $e->getCode() === '23000'
    ) {
        sendResponse(
            409,
            false,
            'Pelanggan masih terhubung dengan data reservasi'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
