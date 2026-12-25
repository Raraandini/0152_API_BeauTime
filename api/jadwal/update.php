<?php

require_once __DIR__ . '/../../helpers/jadwal.php';

endpointSalon(
    'PUT',
    ['admin'],
    function (array $data, array $user): array {

        return simpanSlot($data, true);
    }
);