
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/role.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireRole('admin');

$keyword = $_GET['keyword'] ?? '';

if (!is_string($keyword) || trim($keyword) === '') {
    sendResponse(400, false, 'Kata kunci wajib diisi');
}

$keyword = '%' . trim($keyword) . '%';

try {

    $stmt = $pdo->prepare(
        "SELECT id_user, nama, email, no_hp, role
         FROM `user`
         WHERE role = 'pelanggan'
         AND (
             nama LIKE ?
             OR email LIKE ?
             OR no_hp LIKE ?
         )
         ORDER BY nama ASC"
    );

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword
    ]);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
