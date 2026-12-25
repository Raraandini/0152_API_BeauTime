
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$user = requireAuth();

$keyword = $_GET['keyword'] ?? '';

if (!is_string($keyword) || trim($keyword) === '') {
    sendResponse(400, false, 'Kata kunci wajib diisi');
}

$keyword = '%' . trim($keyword) . '%';

try {

    $sql = "SELECT
                b.*,
                u.nama AS nama_pelanggan,
                l.nama_layanan,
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
            WHERE (
                b.nomor_antrean LIKE ?
                OR u.nama LIKE ?
                OR l.nama_layanan LIKE ?
                OR b.status_booking LIKE ?
            )";

    $params = [
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ];

    if ($user['role'] !== 'admin') {
        $sql .= " AND b.id_user = ?";
        $params[] = $user['id_user'];
    }

    $sql .= " ORDER BY b.created_at DESC,
                       b.id_booking DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $booking = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse(
        200,
        true,
        'Pencarian reservasi berhasil',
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
