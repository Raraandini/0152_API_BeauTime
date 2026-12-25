<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../helpers/validation.php';

// Memastikan method PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Memeriksa autentikasi
$user = requireAuth();

$data = getJsonInput();

$passwordLama = $data['password_lama'] ?? '';
$passwordBaru = $data['password_baru'] ?? '';
$konfirmasi = $data['konfirmasi_password'] ?? '';

// Validasi tipe data
if (
    !is_string($passwordLama) ||
    !is_string($passwordBaru) ||
    !is_string($konfirmasi)
) {
    sendResponse(
        400,
        false,
        'Input tidak valid'
    );
}

// Validasi kelengkapan data
if (
    $passwordLama === '' ||
    $passwordBaru === '' ||
    $konfirmasi === ''
) {
    sendResponse(
        400,
        false,
        'Semua data wajib diisi'
    );
}

// Validasi password baru menggunakan helper
$passwordBaru = validatePassword($passwordBaru);

// Validasi konfirmasi password
if ($passwordBaru !== $konfirmasi) {
    sendResponse(
        400,
        false,
        'Konfirmasi password tidak sesuai'
    );
}

try {

    // Mengambil password pengguna
    $stmt = $pdo->prepare(
        "SELECT password_hash
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([
        $user['id_user']
    ]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    // Memeriksa password lama
    if (!password_verify(
        $passwordLama,
        $account['password_hash']
    )) {
        sendResponse(
            401,
            false,
            'Password lama salah'
        );
    }

    // Password baru harus berbeda
    if (password_verify(
        $passwordBaru,
        $account['password_hash']
    )) {
        sendResponse(
            400,
            false,
            'Password baru harus berbeda dari password lama'
        );
    }

    // Hash password baru
    $passwordHash = password_hash(
        $passwordBaru,
        PASSWORD_DEFAULT
    );

    // Memperbarui password dan mencabut refresh token
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET password_hash = ?,
             refresh_token = NULL
         WHERE id_user = ?
         AND password_hash = ?"
    );

    $stmt->execute([
        $passwordHash,
        $user['id_user'],
        $account['password_hash']
    ]);

    if ($stmt->rowCount() !== 1) {
        sendResponse(
            409,
            false,
            'Password telah berubah, silakan login ulang'
        );
    }

    sendResponse(
        200,
        true,
        'Password berhasil diubah, silakan login ulang'
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}