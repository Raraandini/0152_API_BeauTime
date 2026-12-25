<?php

require_once __DIR__ . '/../../helpers/jadwal.php';

endpointSalon(
    'GET',
    ['admin', 'pelanggan'],
    function (array $data, array $user): array {

        return daftarSlot(
            'detail',
            $data,
            $user
        );
    }
);