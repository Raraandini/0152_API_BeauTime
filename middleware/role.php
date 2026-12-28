<?php

require_once __DIR__ . '/auth.php';

// Memeriksa hak akses berdasarkan peran pengguna
function requireRole($allowedRoles)
{
    // Memastikan pengguna telah melakukan autentikasi
    $user = requireAuth();

    // Mengubah role tunggal menjadi array
    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    // Memeriksa kesesuaian hak akses
    if (!in_array(
        $user['role'],
        $allowedRoles,
        true
    )) {
        sendResponse(
            403,
            false,
            'Anda tidak memiliki hak akses'
        );
    }

    return $user;
}