<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
require_once __DIR__ . '/../../middleware/role.php';

// Memastikan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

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

try {

    // Validasi data layanan perawatan
    $layanan = validateLayananInput($data);

    // Menambahkan layanan perawatan ke database
    $stmt = $pdo->prepare(
        "INSERT INTO layanan_treatment
        (
            nama_layanan,
            deskripsi,
            harga,
            durasi_menit
        )
        VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $layanan['nama_layanan'],
        $layanan['deskripsi'],
        $layanan['harga'],
        $layanan['durasi_menit']
    ]);

    // Mengambil ID layanan yang baru ditambahkan
    $idLayanan = (int) $pdo->lastInsertId();

    // Mengirim respons berhasil
    sendResponse(
        201,
        true,
        'Layanan berhasil ditambahkan',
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