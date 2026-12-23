
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$data = getJsonInput();

$profile = validateProfileInput($data);
$password = validatePassword($data['password'] ?? '');

try {

    $stmt = $pdo->prepare(
        "SELECT id_user FROM `user`
         WHERE email = ?"
    );

    $stmt->execute([$profile['email']]);

    if ($stmt->fetch()) {
        sendResponse(409, false, 'Email sudah terdaftar');
    }

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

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

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? 0) == 1062
    ) {
        sendResponse(409, false, 'Email sudah terdaftar');
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
