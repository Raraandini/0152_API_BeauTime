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

$id = (int) $user['id_user'];

// Mengambil input JSON
$data = getJsonInput();

// Validasi menggunakan helper
$profile = validateProfileInput($data);

$nama = $profile['nama'];
$email = $profile['email'];
$noHp = $profile['no_hp'];

try {

    // Memeriksa akun pengguna
    $stmt = $pdo->prepare(
        "SELECT id_user
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    if (!$stmt->fetch()) {
        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    // Memeriksa email pengguna lain
    $stmt = $pdo->prepare(
        "SELECT id_user
         FROM `user`
         WHERE email = ?
         AND id_user != ?"
    );

    $stmt->execute([
        $email,
        $id
    ]);

    if ($stmt->fetch()) {
        sendResponse(
            409,
            false,
            'Email sudah digunakan pengguna lain'
        );
    }

    // Memperbarui profil pengguna
    $stmt = $pdo->prepare(
        "UPDATE `user`
         SET nama = ?,
             email = ?,
             no_hp = ?
         WHERE id_user = ?"
    );

    $stmt->execute([
        $nama,
        $email,
        $noHp,
        $id
    ]);

    // Mengambil profil terbaru
    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    $updatedUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$updatedUser) {
        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    $updatedUser['id_user'] =
        (int) $updatedUser['id_user'];

    sendResponse(
        200,
        true,
        'Profil berhasil diperbarui',
        $updatedUser
    );

} catch (Throwable $e) {

    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? 0) == 1062
    ) {
        sendResponse(
            409,
            false,
            'Email sudah digunakan'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}