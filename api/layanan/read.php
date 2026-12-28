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

try {

    // Mengambil seluruh data layanan perawatan
    $stmt = $pdo->query(
        "SELECT
            id_layanan,
            nama_layanan,
            deskripsi,
            harga,
            durasi_menit
         FROM layanan_treatment
         ORDER BY id_layanan DESC"
    );

    // Mengambil seluruh hasil query
    $layanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mengirim respons daftar layanan
    sendResponse(
        200,
        true,
        'Data layanan berhasil diambil',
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