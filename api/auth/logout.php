<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

// Memeriksa metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Mengambil data JSON
$data = getJsonInput();

$refreshToken = $data['refresh_token'] ?? '';

// Validasi input Refresh Token
if (
    !is_string($refreshToken) ||
    trim($refreshToken) === ''
) {
    sendResponse(
        400,
        false,
        'Refresh token wajib diisi'
    );
}

try {

    // Memvalidasi Refresh Token JWT
    $payload = verifyJwt($refreshToken, 'refresh');

    if (
        $payload === false ||
        empty($payload['id_user'])
    ) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid atau kedaluwarsa'
        );
    }

    // Mencabut Refresh Token sesi pengguna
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

    // Memastikan Refresh Token berhasil dihapus
    if ($stmt->rowCount() !== 1) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid atau sudah logout'
        );
    }

    // Mengirimkan respons logout berhasil
    sendResponse(
        200,
        true,
        'Logout berhasil'
    );

} catch (Throwable $e) {

    // Mencatat kesalahan server
    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}