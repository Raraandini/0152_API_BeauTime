
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$user = requireAuth();

$id = filter_var(
    $_GET['id_booking'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID reservasi tidak valid');
}

try {

    $sql = "SELECT
                b.*,
                u.nama AS nama_pelanggan,
                u.no_hp,
                l.nama_layanan,
                l.deskripsi,
                l.harga,
                l.durasi_menit,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai
            FROM booking_reservasi b
            JOIN `user` u
                ON b.id_user = u.id_user
            JOIN layanan_treatment l
                ON b.id_layanan = l.id_layanan
            JOIN jadwal_tersedia j
                ON b.id_jadwal = j.id_jadwal
            WHERE b.id_booking = ?";

    $params = [$id];

    if ($user['role'] !== 'admin') {
        $sql .= " AND b.id_user = ?";
        $params[] = $user['id_user'];
    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        sendResponse(
            404,
            false,
            'Reservasi tidak ditemukan'
        );
    }

    sendResponse(
        200,
        true,
        'Detail reservasi berhasil diambil',
        $booking
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
