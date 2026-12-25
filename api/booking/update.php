<?php

require_once __DIR__ . '/../../helpers/reservasi.php';

endpointSalon(
    'PUT',
    ['admin'],
    function (array $data, array $user): array {

        $id = idPositif(
            $data['id_booking'] ?? null
        );

        $status = $data['status_booking'] ?? '';

        // Urutan status reservasi
        $statusSebelumnya = [
            'Diproses' => 'Menunggu',
            'Selesai' => 'Diproses'
        ];

        if (
            !is_string($status) ||
            !isset($statusSebelumnya[$status])
        ) {
            tolak(
                400,
                'Status reservasi tidak valid'
            );
        }

        // Mengunci reservasi
        $stmt = kueri(
            "SELECT status_booking
             FROM booking_reservasi
             WHERE id_booking = ?
             FOR UPDATE",
            [$id]
        );

        $statusLama = $stmt->fetchColumn();

        if ($statusLama === false) {
            tolak(
                404,
                'Reservasi tidak ditemukan'
            );
        }

        // Memeriksa urutan perubahan status
        if ($statusLama !== $statusSebelumnya[$status]) {
            tolak(
                409,
                'Perubahan status reservasi tidak diperbolehkan'
            );
        }

        // Memperbarui status
        kueri(
            "UPDATE booking_reservasi
             SET status_booking = ?
             WHERE id_booking = ?",
            [
                $status,
                $id
            ]
        );

        return [
            200,
            'Status reservasi berhasil diperbarui',
            [
                'id_booking' => $id,
                'status_booking' => $status
            ]
        ];
    }
);