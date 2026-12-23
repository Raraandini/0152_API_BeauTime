
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

$user = requireAuth();

try {

    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$user['id_user']]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {
        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    $profile['id_user'] = (int) $profile['id_user'];

    sendResponse(
        200,
        true,
        'Data profil berhasil diambil',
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
