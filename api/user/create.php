<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/role.php';
require_once __DIR__ . '/../../helpers/validation.php';

// Validasi metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Hanya admin yang dapat menambahkan pelanggan
requireRole('admin');

$data = getJsonInput();

// Validasi menggunakan helper
$profile = validateProfileInput($data);

$nama = $profile['nama'];
$email = $profile['email'];
$noHp = $profile['no_hp'];

$password = validatePassword(
    $data['password'] ?? ''
);

try {

    // Memeriksa email yang sudah terdaftar
    $stmt = $pdo->prepare(
        "SELECT id_user FROM `user`
         WHERE email = ?"
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        sendResponse(
            409,
            false,
            'Email sudah terdaftar'
        );
    }

    // Melakukan hashing password
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Menambahkan akun pelanggan
    $stmt = $pdo->prepare(
        "INSERT INTO `user`
         (nama, email, password_hash, no_hp, role)
         VALUES (?, ?, ?, ?, 'pelanggan')"
    );

    $stmt->execute([
        $nama,
        $email,
        $passwordHash,
        $noHp
    ]);

    sendResponse(
        201,
        true,
        'Pelanggan berhasil ditambahkan',
        [
            'id_user' => (int) $pdo->lastInsertId(),
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $noHp,
            'role' => 'pelanggan'
        ]
    );

} catch (Throwable $e) {

    // Menangani duplikasi email
    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? 0) == 1062
    ) {
        sendResponse(
            409,
            false,
            'Email sudah terdaftar'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}