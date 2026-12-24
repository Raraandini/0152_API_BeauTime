
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireAuth();

$keyword = $_GET['keyword'] ?? '';

if (!is_string($keyword) || trim($keyword) === '') {
    sendResponse(400, false, 'Kata kunci wajib diisi');
}

$keyword = trim($keyword);

try {

    $stmt = $pdo->prepare(
        "SELECT * FROM layanan_treatment
         WHERE nama_layanan LIKE ?
         OR deskripsi LIKE ?
         ORDER BY nama_layanan ASC"
    );

    $stmt->execute([
        '%' . $keyword . '%',
        '%' . $keyword . '%'
    ]);

    $layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse(
        200,
        true,
        'Pencarian layanan berhasil',
        $layanan
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
