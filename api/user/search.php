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

// Hanya admin yang dapat mencari data pelanggan
requireRole('admin');

// Mengambil kata kunci pencarian
$keyword = $_GET['keyword'] ?? '';

// Validasi kata kunci
if (
    !is_string($keyword) ||
    trim($keyword) === ''
) {
    sendResponse(
        400,
        false,
        'Kata kunci wajib diisi'
    );
}

$keyword = trim($keyword);

try {

    // Mencari pelanggan berdasarkan nama, email, atau nomor HP
    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE role = 'pelanggan'
         AND (
             LOCATE(?, nama) > 0
             OR LOCATE(?, email) > 0
             OR LOCATE(?, no_hp) > 0
         )
         ORDER BY nama ASC"
    );

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword
    ]);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Menyesuaikan tipe data untuk frontend Android
    foreach ($users as $index => $user) {
        $users[$index]['id_user'] = (int) $user['id_user'];
    }

    sendResponse(
        200,
        true,
        'Pencarian pelanggan berhasil',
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