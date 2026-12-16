<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$data = getJsonInput();

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!is_string($email) || !is_string($password)) {
    sendResponse(400, false, 'Input tidak valid');
}

$email = strtolower(trim($email));

if ($email === '' || $password === '') {
    sendResponse(
        400,
        false,
        'Email dan password wajib diisi'
    );
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(400, false, 'Format email tidak valid');
}

try {
    $stmt = $pdo->prepare(
        "SELECT * FROM `user` WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user || !password_verify(
        $password,
        $user['password_hash']
    )) {
        sendResponse(
            401,
            false,
            'Email atau password salah'
        );
    }

    // Membuat access token
    $accessToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'email' => $user['email'],
        'role' => $user['role'],
        'type' => 'access'
    ]);

    // Membuat refresh token
    $refreshToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'type' => 'refresh'
    ]);

    // Menyimpan hash refresh token
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET refresh_token = ?
         WHERE id_user = ?"
    );

    $stmt->execute([
        hash('sha256', $refreshToken),
        $user['id_user']
    ]);

    sendResponse(
        200,
        true,
        'Login berhasil',
        [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'user' => [
                'id_user' => (int) $user['id_user'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'no_hp' => $user['no_hp'],
                'role' => $user['role']
            ]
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