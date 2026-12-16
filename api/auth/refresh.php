<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$data = getJsonInput();

$refreshToken = $data['refresh_token'] ?? '';

if (!is_string($refreshToken) || trim($refreshToken) === '') {
    sendResponse(400, false, 'Refresh token wajib diisi');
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

    // Mencari data pengguna
    $stmt = $pdo->prepare(
        "SELECT * FROM `user` WHERE id_user = ?"
    );

    $stmt->execute([$payload['id_user']]);

    $user = $stmt->fetch();

    $oldTokenHash = hash('sha256', $refreshToken);

    // Memeriksa refresh token di database
    if (
        !$user ||
        empty($user['refresh_token']) ||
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

    // Membuat access token baru
    $newAccessToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'email' => $user['email'],
        'role' => $user['role'],
        'type' => 'access'
    ]);

    // Membuat refresh token baru
    $newRefreshToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'type' => 'refresh'
    ]);

    // Mengganti hash refresh token lama
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET refresh_token = ?
         WHERE id_user = ?
         AND refresh_token = ?"
    );

    $stmt->execute([
        hash('sha256', $newRefreshToken),
        $user['id_user'],
        $oldTokenHash
    ]);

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
        [
            'access_token' => $newAccessToken,
            'refresh_token' => $newRefreshToken
        ]
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}