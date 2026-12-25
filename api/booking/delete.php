<?php

require_once __DIR__ . '/../../helpers/reservasi.php';

endpointSalon(
    'DELETE',
    ['pelanggan'],
    function (array $data, array $user): array {

        $idBooking = idPositif(
            $data['id_booking'] ?? null
        );

        $idUser = (int) $user['id_user'];

        // Mengambil reservasi milik pelanggan
        $stmt = kueri(
            "SELECT id_jadwal
             FROM booking_reservasi
             WHERE id_booking = ?
             AND id_user = ?",
            [
                $idBooking,
                $idUser
            ]
        );

        $idJadwal = $stmt->fetchColumn();

        if (!$idJadwal) {
            tolak(
                404,
                'Reservasi tidak ditemukan'
            );
        }

        $idJadwal = (int) $idJadwal;

        // Mengunci jadwal
        ambilSlot($idJadwal);

        // Membatalkan reservasi sebelum layanan dimulai
        $stmt = kueri(
            "UPDATE booking_reservasi b
             JOIN jadwal_tersedia j
                ON j.id_jadwal = b.id_jadwal
             SET b.status_booking = 'Dibatalkan'
             WHERE b.id_booking = ?
             AND b.id_user = ?
             AND b.id_jadwal = ?
             AND b.status_booking = 'Menunggu'
             AND TIMESTAMP(
                j.tanggal,
                j.jam_mulai
             ) > NOW()",
            [
                $idBooking,
                $idUser,
                $idJadwal
            ]
        );

        if ($stmt->rowCount() !== 1) {

            tolak(
                409,
                'Reservasi hanya dapat dibatalkan sebelum jadwal dimulai dan saat berstatus Menunggu'
            );
        }

        // Mengembalikan ketersediaan jadwal
        if (!adaBooking($idJadwal)) {

            kueri(
                "UPDATE jadwal_tersedia
                 SET status_tersedia = 1
                 WHERE id_jadwal = ?
                 AND TIMESTAMP(
                    tanggal,
                    jam_mulai
                 ) > NOW()",
                [$idJadwal]
            );
        }

        return [
            200,
            'Reservasi berhasil dibatalkan',
            [
                'id_booking' => $idBooking,
                'status_booking' => 'Dibatalkan'
            ]
        ];
    }
);