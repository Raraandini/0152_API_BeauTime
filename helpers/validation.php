<?php

require_once __DIR__ . '/response.php';

// Validasi data profil pengguna
function validateProfileInput($data)
{
    $nama = $data['nama'] ?? '';
    $email = $data['email'] ?? '';
    $noHp = $data['no_hp'] ?? '';

    // Validasi tipe data
    if (
        !is_string($nama) ||
        !is_string($email) ||
        !is_string($noHp)
    ) {
        sendResponse(
            400,
            false,
            'Input tidak valid'
        );
    }

    $nama = trim($nama);
    $email = strtolower(trim($email));
    $noHp = trim($noHp);

    // Validasi kelengkapan data
    if (
        $nama === '' ||
        $email === '' ||
        $noHp === ''
    ) {
        sendResponse(
            400,
            false,
            'Semua data wajib diisi'
        );
    }

    // Validasi panjang nama
    if (mb_strlen($nama, 'UTF-8') > 100) {
        sendResponse(
            400,
            false,
            'Nama maksimal 100 karakter'
        );
    }

    // Validasi panjang email
    if (strlen($email) > 150) {
        sendResponse(
            400,
            false,
            'Email maksimal 150 karakter'
        );
    }

    // Validasi format email
    if (!filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )) {
        sendResponse(
            400,
            false,
            'Format email tidak valid'
        );
    }

    // Validasi nomor HP
    if (!preg_match(
        '/^\+?[0-9]{10,15}$/D',
        $noHp
    )) {
        sendResponse(
            400,
            false,
            'Nomor HP harus terdiri dari 10-15 digit'
        );
    }

    return [
        'nama' => $nama,
        'email' => $email,
        'no_hp' => $noHp
    ];
}

// Validasi password
function validatePassword($password)
{
    if (!is_string($password)) {
        sendResponse(
            400,
            false,
            'Password tidak valid'
        );
    }

    if (trim($password) === '') {
        sendResponse(
            400,
            false,
            'Password wajib diisi'
        );
    }

    // Sesuai SRS FR-AUTH-001
    if (mb_strlen($password, 'UTF-8') < 6) {
        sendResponse(
            400,
            false,
            'Password minimal 6 karakter'
        );
    }

    if (strlen($password) > 72) {
        sendResponse(
            400,
            false,
            'Password maksimal 72 byte'
        );
    }

    if (strpos($password, "\0") !== false) {
        sendResponse(
            400,
            false,
            'Password mengandung karakter tidak valid'
        );
    }

    return $password;
}