<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/auth.php';

// Validasi metode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(
        405,
        false,
        'Method tidak diizinkan'
    );
}

// Memeriksa autentikasi pengguna
$user = requireAuth();

// Menampilkan profil pengguna yang sedang login
sendResponse(
    200,
    true,
    'Data profil berhasil diambil',
    [
        'id_user' => (int) $user['id_user'],
        'nama' => $user['nama'],
        'email' => $user['email'],
        'no_hp' => $user['no_hp'],
        'role' => $user['role']
    ]
);