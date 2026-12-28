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

// Memeriksa autentikasi pengguna
$user = requireAuth();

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

    // Mengambil data reservasi berdasarkan kata kunci
    $sql = "SELECT
                b.id_booking,
                b.id_user,
                b.id_layanan,
                b.id_jadwal,
                b.nomor_antrean,
                b.status_booking,
                b.created_at,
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
                LOCATE(?, b.nomor_antrean) > 0
                OR LOCATE(?, u.nama) > 0
                OR LOCATE(?, l.nama_layanan) > 0
                OR LOCATE(?, b.status_booking) > 0
            )";

    // Menyiapkan parameter pencarian
    $params = [
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ];

    // Pelanggan hanya dapat mencari riwayat miliknya
    if ($user['role'] !== 'admin') {

        $sql .= " AND b.id_user = ?";

        $params[] = $user['id_user'];
    }

    // Mengurutkan hasil pencarian dari reservasi terbaru
    $sql .= " ORDER BY b.created_at DESC,
                       b.id_booking DESC";

    // Menjalankan query menggunakan prepared statement
    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    // Mengambil seluruh hasil pencarian
    $booking = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mengirim respons hasil pencarian
    sendResponse(
        200,
        true,
        'Pencarian reservasi berhasil',
        $booking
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