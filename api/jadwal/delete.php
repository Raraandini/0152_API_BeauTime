<?php

require_once __DIR__ . '/../../helpers/jadwal.php';

endpointSalon(
    'DELETE',
    ['admin'],
    function (array $data, array $user): array {

        $id = idPositif(
            $data['id_jadwal'] ?? null
        );

        // Memastikan jadwal tersedia di database
        ambilSlot($id);

        // Melindungi riwayat reservasi
        if (adaBooking($id, true)) {

            tolak(
                409,
                'Jadwal tidak dapat dihapus karena memiliki riwayat reservasi'
            );
        }

        kueri(
            "DELETE FROM jadwal_tersedia
             WHERE id_jadwal = ?",
            [$id]
        );

        return [
            200,
            'Jadwal berhasil dihapus',
            null
        ];
    }
);