<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';

// Memeriksa metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Mengambil data JSON
$data = getJsonInput();

// Validasi data registrasi sesuai FR-AUTH-001
$profile = validateProfileInput($data);
$password = validatePassword($data['password'] ?? '');

try {

    // Memeriksa ketersediaan email
    $stmt = $pdo->prepare(
        "SELECT id_user
         FROM `user`
         WHERE email = ?"
    );

    $stmt->execute([
        $profile['email']
    ]);

    if ($stmt->fetch()) {
        sendResponse(
            409,
            false,
            'Email sudah terdaftar'
        );
    }

    // Hashing password sesuai NFR-SEC-001
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Menyimpan akun baru sebagai pelanggan
    $stmt = $pdo->prepare(
        "INSERT INTO `user`
         (nama, email, password_hash, no_hp, role)
         VALUES (?, ?, ?, ?, 'pelanggan')"
    );

    $stmt->execute([
        $profile['nama'],
        $profile['email'],
        $passwordHash,
        $profile['no_hp']
    ]);

    // Mengirimkan hasil registrasi
    sendResponse(
        201,
        true,
        'Registrasi berhasil',
        [
            'id_user' => (int) $pdo->lastInsertId(),
            'nama' => $profile['nama'],
            'email' => $profile['email'],
            'no_hp' => $profile['no_hp'],
            'role' => 'pelanggan'
        ]
    );

} catch (Throwable $e) {

    // Menangani duplikasi email
    if (
        $e instanceof PDOException &&
        (int) ($e->errorInfo[1] ?? 0) === 1062
    ) {
        sendResponse(
            409,
            false,
            'Email sudah terdaftar'
        );
    }

    // Mencatat kesalahan server
    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}