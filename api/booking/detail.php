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

// Memeriksa autentikasi pengguna
$user = requireAuth();

// Mengambil dan memvalidasi ID reservasi
$idBooking = positiveInt(
    $_GET['id_booking'] ?? null
);

if ($idBooking === null) {
    sendResponse(
        400,
        false,
        'ID reservasi tidak valid'
    );
}

try {

    // Mengambil detail reservasi beserta informasi terkait
    $sql = "SELECT
                b.id_booking,
                b.id_user,
                b.id_layanan,
                b.id_jadwal,
                b.nomor_antrean,
                b.status_booking,
                b.created_at,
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

    $params = [$idBooking];

    // Pelanggan hanya dapat melihat reservasi miliknya
    if ($user['role'] !== 'admin') {

        $sql .= " AND b.id_user = ?";

        $params[] = $user['id_user'];
    }

    // Menjalankan query menggunakan prepared statement
    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    // Mengambil satu data reservasi
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    // Memeriksa keberadaan reservasi
    if (!$booking) {
        sendResponse(
            404,
            false,
            'Reservasi tidak ditemukan'
        );
    }

    // Mengirim respons detail reservasi
    sendResponse(
        200,
        true,
        'Detail reservasi berhasil diambil',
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