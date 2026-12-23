
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

// Memastikan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

// Mengambil data JSON
$data = getJsonInput();

$refreshToken = $data['refresh_token'] ?? '';

// Validasi input
if (!is_string($refreshToken) || trim($refreshToken) === '') {
    sendResponse(
        400,
        false,
        'Refresh token wajib diisi'
    );
}

try {

    // Validasi refresh token
    $payload = verifyJwt($refreshToken, 'refresh');

    if ($payload === false || empty($payload['id_user'])) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid atau kedaluwarsa'
        );
    }

    // Menghapus refresh token yang sesuai dari database
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET refresh_token = NULL
         WHERE id_user = ?
         AND refresh_token = ?"
    );

    $stmt->execute([
        $payload['id_user'],
        hash('sha256', $refreshToken)
    ]);

    // Memastikan token berhasil dihapus
    if ($stmt->rowCount() !== 1) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid atau sudah logout'
        );
    }

    // Response logout berhasil
    sendResponse(
        200,
        true,
        'Logout berhasil'
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
