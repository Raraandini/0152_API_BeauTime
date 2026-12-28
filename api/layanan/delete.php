<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
require_once __DIR__ . '/../../middleware/role.php';

// Memastikan method DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    header('Allow: DELETE');

    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Memastikan hak akses admin
requireRole('admin');

// Mengambil data JSON
$data = getJsonInput();

// Validasi ID layanan
$idLayanan = positiveInt(
    $data['id_layanan'] ?? null
);

if ($idLayanan === null) {
    sendResponse(
        400,
        false,
        'ID layanan tidak valid'
    );
}

try {

    // Memeriksa keterkaitan layanan dengan reservasi
    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM booking_reservasi
         WHERE id_layanan = ?"
    );

    $stmt->execute([$idLayanan]);

    // Melindungi riwayat reservasi pelanggan
    if ((int) $stmt->fetchColumn() > 0) {
        sendResponse(
            409,
            false,
            'Layanan tidak dapat dihapus karena memiliki riwayat reservasi'
        );
    }

    // Menghapus data layanan perawatan
    $stmt = $pdo->prepare(
        "DELETE FROM layanan_treatment
         WHERE id_layanan = ?"
    );

    $stmt->execute([$idLayanan]);

    // Memeriksa keberadaan layanan
    if ($stmt->rowCount() === 0) {
        sendResponse(
            404,
            false,
            'Layanan tidak ditemukan'
        );
    }

    // Mengirim respons berhasil
    sendResponse(
        200,
        true,
        'Layanan berhasil dihapus'
    );

} catch (PDOException $e) {

    // Menangani konflik relasi foreign key
    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        sendResponse(
            409,
            false,
            'Layanan masih terhubung dengan data reservasi'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );

} catch (Throwable $e) {

    // Mencatat kesalahan pada log server
    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}