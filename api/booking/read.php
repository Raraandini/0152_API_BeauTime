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

try {

    // Mengambil data reservasi beserta informasi terkait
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
                ON b.id_jadwal = j.id_jadwal";

    $params = [];

    // Pelanggan hanya dapat melihat reservasi miliknya
    if ($user['role'] !== 'admin') {

        $sql .= " WHERE b.id_user = ?";

        $params[] = $user['id_user'];
    }

    // Mengurutkan riwayat reservasi dari yang terbaru
    $sql .= " ORDER BY b.created_at DESC,
                       b.id_booking DESC";

    // Menjalankan query menggunakan prepared statement
    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    // Mengambil seluruh hasil reservasi
    $booking = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mengirim respons daftar reservasi
    sendResponse(
        200,
        true,
        'Data reservasi berhasil diambil',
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