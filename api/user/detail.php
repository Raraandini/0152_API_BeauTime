<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
require_once __DIR__ . '/../../middleware/auth.php';

// Validasi metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Memeriksa autentikasi pengguna
$user = requireAuth();

// Validasi ID pengguna
$id = positiveInt(
    $_GET['id_user'] ?? $user['id_user']
);

if ($id === null) {
    sendResponse(
        400,
        false,
        'ID pengguna tidak valid'
    );
}

// Pelanggan hanya dapat melihat profil sendiri
if (
    $user['role'] !== 'admin' &&
    $id !== (int) $user['id_user']
) {
    sendResponse(
        403,
        false,
        'Anda tidak memiliki hak akses'
    );
}

try {

    // Mengambil detail pengguna
    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE id_user = ?"
    );

    $stmt->execute([$id]);

    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    // Memeriksa keberadaan pengguna
    if (!$profile) {
        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    // Menyesuaikan tipe data untuk frontend Android
    $profile['id_user'] = (int) $profile['id_user'];

    sendResponse(
        200,
        true,
        'Detail pengguna berhasil diambil',
        $profile
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}