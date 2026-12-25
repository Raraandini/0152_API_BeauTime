
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$user = requireAuth();

$id = filter_var(
    $_GET['id_user'] ?? $user['id_user'],
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID pengguna tidak valid');
}

if (
    $user['role'] !== 'admin' &&
    $id !== (int) $user['id_user']
) {
    sendResponse(403, false, 'Anda tidak memiliki hak akses');
}

try {

    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {
        sendResponse(404, false, 'Pengguna tidak ditemukan');
    }

    sendResponse(
        200,
        true,
        'Detail pengguna berhasil diambil',
        $profile
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
