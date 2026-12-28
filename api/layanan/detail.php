<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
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

// Mengambil dan memvalidasi ID layanan
$idLayanan = positiveInt(
    $_GET['id_layanan'] ?? null
);

if ($idLayanan === null) {
    sendResponse(
        400,
        false,
        'ID layanan tidak valid'
    );
}

try {

    // Mengambil detail layanan berdasarkan ID
    $stmt = $pdo->prepare(
        "SELECT
            id_layanan,
            nama_layanan,
            deskripsi,
            harga,
            durasi_menit
         FROM layanan_treatment
         WHERE id_layanan = ?"
    );

    $stmt->execute([$idLayanan]);

    // Mengambil satu data layanan
    $layanan = $stmt->fetch(PDO::FETCH_ASSOC);

    // Memeriksa keberadaan layanan
    if (!$layanan) {
        sendResponse(
            404,
            false,
            'Layanan tidak ditemukan'
        );
    }

    // Mengirim respons detail layanan
    sendResponse(
        200,
        true,
        'Detail layanan berhasil diambil',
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