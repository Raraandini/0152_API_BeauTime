<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/validation.php';
require_once __DIR__ . '/../../middleware/role.php';

// Validasi metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Hanya admin yang dapat menghapus pelanggan
requireRole('admin');

// Mengambil input JSON
$data = getJsonInput();

// Validasi ID pengguna
$id = positiveInt($data['id_user'] ?? null);

if ($id === null) {
    sendResponse(
        400,
        false,
        'ID pengguna tidak valid'
    );
}

try {

    // Memulai transaksi database
    $pdo->beginTransaction();

    // Memeriksa dan mengunci data pengguna
    $stmt = $pdo->prepare(
        "SELECT id_user, role
         FROM `user`
         WHERE id_user = ?
         FOR UPDATE"
    );

    $stmt->execute([$id]);

    $target = $stmt->fetch(PDO::FETCH_ASSOC);

    // Memeriksa keberadaan pengguna
    if (!$target) {
        $pdo->rollBack();

        sendResponse(
            404,
            false,
            'Pengguna tidak ditemukan'
        );
    }

    // Mencegah penghapusan akun admin
    if ($target['role'] !== 'pelanggan') {
        $pdo->rollBack();

        sendResponse(
            403,
            false,
            'Akun admin tidak dapat dihapus'
        );
    }

    // Memeriksa seluruh riwayat reservasi pelanggan
    $stmt = $pdo->prepare(
        "SELECT id_booking
         FROM booking_reservasi
         WHERE id_user = ?
         LIMIT 1
         FOR UPDATE"
    );

    $stmt->execute([$id]);

    if ($stmt->fetchColumn() !== false) {
        $pdo->rollBack();

        sendResponse(
            409,
            false,
            'Pelanggan tidak dapat dihapus karena memiliki riwayat reservasi'
        );
    }

    // Menghapus akun pelanggan
    $stmt = $pdo->prepare(
        "DELETE FROM `user`
         WHERE id_user = ?
         AND role = 'pelanggan'"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();

        sendResponse(
            404,
            false,
            'Pelanggan tidak ditemukan'
        );
    }

    // Menyimpan perubahan
    $pdo->commit();

    sendResponse(
        200,
        true,
        'Pelanggan berhasil dihapus'
    );

} catch (Throwable $e) {

    // Membatalkan transaksi apabila terjadi kesalahan
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Menangani konflik relasi database
    if (
        $e instanceof PDOException &&
        ($e->errorInfo[1] ?? 0) == 1451
    ) {
        sendResponse(
            409,
            false,
            'Pelanggan masih terhubung dengan data lain'
        );
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}