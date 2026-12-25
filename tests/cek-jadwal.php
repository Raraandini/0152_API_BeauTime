<?php

// Hanya dapat dijalankan melalui terminal
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../helpers/jadwal.php';

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo "     PENGUJIAN BACKEND BEAUTIME     " . PHP_EOL;
echo "====================================" . PHP_EOL;

// Pemeriksaan koneksi database
if (!isset($pdo) || !$pdo instanceof PDO) {
    throw new RuntimeException(
        'Koneksi database tidak tersedia'
    );
}

$pdo->exec("SET time_zone = '+07:00'");

echo "[OK] Koneksi database" . PHP_EOL;

// Pemeriksaan database lock
$nama = 'bt.cek.' . bin2hex(random_bytes(8));

$stmt = kueri(
    "SELECT GET_LOCK(?, 2)",
    [$nama]
);

if ((int) $stmt->fetchColumn() !== 1) {
    throw new RuntimeException(
        'Pemeriksaan database lock gagal'
    );
}

kueri(
    "SELECT RELEASE_LOCK(?)",
    [$nama]
);

echo "[OK] Database locking" . PHP_EOL;

// Pemeriksaan engine database
$tabelDatabase = [
    'user',
    'jadwal_tersedia',
    'layanan_treatment',
    'booking_reservasi'
];

foreach ($tabelDatabase as $tabel) {

    $stmt = kueri(
        "SELECT ENGINE
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE()
         AND TABLE_NAME = ?",
        [$tabel]
    );

    $engine = $stmt->fetchColumn();

    if ($engine !== 'InnoDB') {

        throw new RuntimeException(
            "Periksa tabel $tabel dan engine InnoDB"
        );
    }

    echo "[OK] Tabel $tabel" . PHP_EOL;
}

// Pemeriksaan tanggal tidak valid
$tanggalSalah = [
    '2026-02-29',
    '2026-13-01',
    '01-02-2026'
];

foreach ($tanggalSalah as $tanggal) {

    try {

        tanggalValid($tanggal);

        throw new RuntimeException(
            'Tanggal salah masih diterima'
        );

    } catch (KesalahanReservasi $e) {

        if ($e->getCode() !== 400) {
            throw $e;
        }
    }
}

echo "[OK] Validasi tanggal" . PHP_EOL;

// Pemeriksaan status ketersediaan
foreach ([0, 1, true, false, '0', '1'] as $nilai) {

    if (statusSlot($nilai) !== (int) $nilai) {

        throw new RuntimeException(
            'Format status tidak sesuai'
        );
    }
}

echo "[OK] Validasi status jadwal" . PHP_EOL;

// Pemeriksaan daftar jadwal
foreach (['admin', 'pelanggan'] as $role) {

    $awal = hrtime(true);

    $hasil = daftarSlot(
        'read',
        [],
        ['role' => $role]
    );

    $semua = $hasil[2];

    $hasilPencarian = daftarSlot(
        'search',
        [
            'tanggal' => date('Y-m-d')
        ],
        [
            'role' => $role
        ]
    );

    $pilihan = $hasilPencarian[2];

    foreach ($pilihan as $slot) {

        if (
            $role === 'pelanggan' &&
            !$slot['bisa_dipesan']
        ) {
            throw new RuntimeException(
                'Slot tidak tersedia ikut ditawarkan'
            );
        }
    }

    $waktu = (hrtime(true) - $awal) / 1e6;

    echo PHP_EOL;
    echo "Role: " . $role . PHP_EOL;
    echo "Jumlah jadwal: " . count($semua) . PHP_EOL;
    echo "Jadwal hari ini: " . count($pilihan) . PHP_EOL;
    echo "Waktu query: " . round($waktu, 2) . " ms" . PHP_EOL;

    echo "[OK] Pembacaan jadwal $role" . PHP_EOL;
}

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo "Pemeriksaan dasar berhasil." . PHP_EOL;
echo "====================================" . PHP_EOL;