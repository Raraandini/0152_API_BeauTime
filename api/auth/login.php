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

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

// Validasi tipe data
if (
    !is_string($email) ||
    !is_string($password)
) {
    sendResponse(
        400,
        false,
        'Input tidak valid'
    );
}

$email = strtolower(trim($email));

// Validasi kelengkapan data
if ($email === '' || trim($password) === '') {
    sendResponse(
        400,
        false,
        'Email dan password wajib diisi'
    );
}

// Validasi panjang email
if (strlen($email) > 100) {
    sendResponse(
        400,
        false,
        'Email maksimal 100 karakter'
    );
}

// Validasi format email
if (!filter_var(
    $email,
    FILTER_VALIDATE_EMAIL
)) {
    sendResponse(
        400,
        false,
        'Format email tidak valid'
    );
}

// Validasi input password
if (
    strlen($password) > 72 ||
    strpos($password, "\0") !== false
) {
    sendResponse(
        401,
        false,
        'Email atau password salah'
    );
}

try {

    // Mencari akun berdasarkan email
    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp,
                role, password_hash
         FROM `user`
         WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Memeriksa kredensial pengguna
    if (
        !$user ||
        !password_verify(
            $password,
            $user['password_hash']
        )
    ) {
        sendResponse(
            401,
            false,
            'Email atau password salah'
        );
    }

    // Membuat pasangan token dengan identitas sesi
    $tokens = createTokenPair($user);

    // Menyimpan hash refresh token
    // Pastikan password belum berubah sejak diverifikasi
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET refresh_token = ?
         WHERE id_user = ?
         AND password_hash = ?"
    );

    $stmt->execute([
        hash('sha256', $tokens['refresh_token']),
        $user['id_user'],
        $user['password_hash']
    ]);

    if ($stmt->rowCount() !== 1) {
        sendResponse(
            401,
            false,
            'Data akun berubah, silakan login ulang'
        );
    }

    // Mengembalikan token dan profil pengguna
    sendResponse(
        200,
        true,
        'Login berhasil',
        [
            'access_token' => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'],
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