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
// Validasi karakter nama lengkap
if (!preg_match('/^\p{L}+(?: +\p{L}+)*$/uD', $nama)) {
    sendResponse(
        400,
        false,
        'Nama lengkap hanya boleh berisi huruf dan spasi'
    );
}
    // Validasi panjang email sesuai SRS
    if (mb_strlen($email, 'UTF-8') > 100) {
        sendResponse(
            400,
            false,
            'Email maksimal 100 karakter'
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

    // Validasi kelengkapan password
    if (trim($password) === '') {
        sendResponse(
            400,
            false,
            'Password wajib diisi'
        );
    }

    // Validasi panjang minimal sesuai FR-AUTH-001
    if (mb_strlen($password, 'UTF-8') < 6) {
        sendResponse(
            400,
            false,
            'Password minimal 6 karakter'
        );
    }

    // Validasi batas panjang password bcrypt
    if (strlen($password) > 72) {
        sendResponse(
            400,
            false,
            'Password maksimal 72 byte'
        );
    }

    // Validasi karakter tidak valid
    if (strpos($password, "\0") !== false) {
        sendResponse(
            400,
            false,
            'Password mengandung karakter tidak valid'
        );
    }

    return $password;
}

// Validasi bilangan bulat positif
function positiveInt(mixed $nilai): ?int
{
    if (
        (!is_int($nilai) && !is_string($nilai)) ||
        !preg_match(
            '/^[1-9][0-9]{0,9}$/D',
            (string) $nilai
        ) ||
        $nilai > 2147483647
    ) {
        return null;
    }

    return (int) $nilai;
}

// Validasi data layanan perawatan sesuai FR-LAY-006
function validateLayananInput(array $data): array
{
    $nama = $data['nama_layanan'] ?? null;
    $deskripsi = $data['deskripsi'] ?? null;
    $harga = $data['harga'] ?? null;

    $durasi = positiveInt(
        $data['durasi_menit'] ?? null
    );

    // Validasi kelengkapan nama dan deskripsi
    if (
        !is_string($nama) ||
        !is_string($deskripsi) ||
        trim($nama) === '' ||
        trim($deskripsi) === ''
    ) {
        throw new InvalidArgumentException(
            'Nama dan deskripsi layanan wajib diisi'
        );
    }

    $nama = trim($nama);
    $deskripsi = trim($deskripsi);

    // Validasi panjang nama layanan
    if (mb_strlen($nama, 'UTF-8') > 100) {
        throw new InvalidArgumentException(
            'Nama layanan maksimal 100 karakter'
        );
    }

    // Validasi kapasitas kolom TEXT
    if (strlen($deskripsi) > 65535) {
        throw new InvalidArgumentException(
            'Deskripsi layanan terlalu panjang'
        );
    }

    // Menyesuaikan nilai harga desimal
    if (is_float($harga) && is_finite($harga)) {
        $harga = json_encode($harga);
    }

    // Validasi harga sesuai DECIMAL(10,2)
    if (
        (!is_int($harga) && !is_string($harga)) ||
        !preg_match(
            '/^[0-9]{1,8}(?:\.[0-9]{1,2})?$/D',
            trim((string) $harga)
        ) ||
        (float) $harga <= 0
    ) {
        throw new InvalidArgumentException(
            'Harga harus positif, maksimal 99999999.99 '
            . 'dengan paling banyak dua angka desimal'
        );
    }

    // Validasi durasi layanan
    if ($durasi === null) {
        throw new InvalidArgumentException(
            'Durasi harus berupa bilangan bulat positif'
        );
    }

    // Mengembalikan data layanan yang sudah divalidasi
    return [
        'nama_layanan' => $nama,
        'deskripsi' => $deskripsi,
        'harga' => (float) $harga,
        'durasi_menit' => $durasi
    ];
}