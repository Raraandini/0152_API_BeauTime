<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/role.php';

// Validasi metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Hanya admin yang dapat melihat daftar pelanggan
requireRole('admin');

try {

    // Mengambil data pelanggan tanpa informasi sensitif
    $stmt = $pdo->query(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE role = 'pelanggan'
         ORDER BY id_user DESC"
    );

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse(
        200,
        true,
        'Data pelanggan berhasil diambil',
        $users
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}