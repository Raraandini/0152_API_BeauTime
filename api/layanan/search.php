<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

// Memastikan method GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');

    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Memeriksa autentikasi admin dan pelanggan
requireAuth();

// Mengambil kata kunci pencarian
$keyword = $_GET['keyword'] ?? '';

// Validasi kata kunci pencarian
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

    // Mencari layanan berdasarkan nama layanan
    $stmt = $pdo->prepare(
        "SELECT
            id_layanan,
            nama_layanan,
            deskripsi,
            harga,
            durasi_menit
         FROM layanan_treatment
         WHERE LOCATE(?, nama_layanan) > 0
         ORDER BY nama_layanan ASC"
    );

    $stmt->execute([$keyword]);

    // Mengambil seluruh hasil pencarian
    $layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mengirim respons berhasil
    sendResponse(
        200,
        true,
        'Pencarian layanan berhasil',
        $layanan
    );

} catch (Throwable $e) {

    // Mencatat kesalahan pada log server
    error_log($e->getMessage());

    // Mengirim respons kesalahan server
    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}