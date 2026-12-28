<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

// Validasi metode HTTP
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

// Validasi input refresh token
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

    // Memverifikasi refresh token
    $payload = verifyJwt(
        $refreshToken,
        'refresh'
    );

    if ($payload === false) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid atau kedaluwarsa'
        );
    }

    // Mengambil data pengguna
    $stmt = $pdo->prepare(
        "SELECT id_user, email, role, refresh_token
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([
        $payload['id_user']
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $oldTokenHash = hash(
        'sha256',
        $refreshToken
    );

    // Memeriksa refresh token di database
    if (
        !$user ||
        !is_string($user['refresh_token']) ||
        !hash_equals(
            $user['refresh_token'],
            $oldTokenHash
        )
    ) {
        sendResponse(
            401,
            false,
            'Refresh token tidak valid'
        );
    }

    // Membuat pasangan token baru
    $tokens = createTokenPair($user);

    // Mengganti hash refresh token lama
    // Hanya satu permintaan dapat menukar token lama
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET refresh_token = ?
         WHERE id_user = ?
         AND refresh_token = ?"
    );

    $stmt->execute([
        hash('sha256', $tokens['refresh_token']),
        $user['id_user'],
        $oldTokenHash
    ]);

    // Memastikan token berhasil diperbarui
    if ($stmt->rowCount() !== 1) {
        sendResponse(
            401,
            false,
            'Refresh token sudah tidak berlaku'
        );
    }

    sendResponse(
        200,
        true,
        'Token berhasil diperbarui',
        $tokens
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}