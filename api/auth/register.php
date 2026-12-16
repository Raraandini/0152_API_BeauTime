<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';

// Hanya menerima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

$data = getJsonInput();

$nama = trim($data['nama'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';
$no_hp = trim($data['no_hp'] ?? '');

// Validasi data wajib
if (
    $nama === '' ||
    $email === '' ||
    $password === '' ||
    $no_hp === ''
) {
    sendResponse(
        400,
        false,
        'Semua field wajib diisi'
    );
}

// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(400, false, 'Format email tidak valid');
}

// Validasi password
if (strlen($password) < 8 || strlen($password) > 72) {
    sendResponse(
        400,
        false,
        'Password harus terdiri dari 8-72 byte'
    );
}

// Validasi nomor HP
if (!preg_match('/^[0-9]{10,15}$/', $no_hp)) {
    sendResponse(400, false, 'Nomor HP tidak valid');
}

try {
    // Periksa email yang sudah terdaftar
    $stmt = $pdo->prepare(
        "SELECT id_user FROM `user` WHERE email = ?"
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        sendResponse(409, false, 'Email sudah terdaftar');
    }

    // Hash password
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Registrasi publik hanya untuk pelanggan
    $role = 'pelanggan';

    // Simpan pengguna
    $stmt = $pdo->prepare(
        "INSERT INTO `user`
        (nama, email, password_hash, no_hp, role)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $nama,
        $email,
        $passwordHash,
        $no_hp,
        $role
    ]);

    sendResponse(
        201,
        true,
        'Registrasi berhasil',
        [
            'id_user' => (int) $pdo->lastInsertId(),
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $no_hp,
            'role' => $role
        ]
    );

} catch (PDOException $e) {

    if (($e->errorInfo[1] ?? 0) == 1062) {
        sendResponse(409, false, 'Email sudah terdaftar');
    }

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}