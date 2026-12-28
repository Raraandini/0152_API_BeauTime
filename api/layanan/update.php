<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
require_once __DIR__ . '/../../middleware/role.php';

// Memastikan method PUT
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    header('Allow: PUT');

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

    // Validasi data layanan perawatan
    $layanan = validateLayananInput($data);

    // Memperbarui data layanan perawatan
    $stmt = $pdo->prepare(
        "UPDATE layanan_treatment
         SET nama_layanan = ?,
             deskripsi = ?,
             harga = ?,
             durasi_menit = ?
         WHERE id_layanan = ?"
    );

    $stmt->execute([
        $layanan['nama_layanan'],
        $layanan['deskripsi'],
        $layanan['harga'],
        $layanan['durasi_menit'],
        $idLayanan
    ]);

    // Memeriksa keberadaan layanan jika tidak ada perubahan
    if ($stmt->rowCount() === 0) {

        $stmt = $pdo->prepare(
            "SELECT id_layanan
             FROM layanan_treatment
             WHERE id_layanan = ?"
        );

        $stmt->execute([$idLayanan]);

        if ($stmt->fetchColumn() === false) {
            sendResponse(
                404,
                false,
                'Layanan tidak ditemukan'
            );
        }
    }

    // Mengirim respons berhasil
    sendResponse(
        200,
        true,
        'Layanan berhasil diperbarui',
        [
            'id_layanan' => $idLayanan,
            'nama_layanan' => $layanan['nama_layanan'],
            'deskripsi' => $layanan['deskripsi'],
            'harga' => $layanan['harga'],
            'durasi_menit' => $layanan['durasi_menit']
        ]
    );

} catch (InvalidArgumentException $e) {

    // Menangani kesalahan validasi input
    sendResponse(
        400,
        false,
        $e->getMessage()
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