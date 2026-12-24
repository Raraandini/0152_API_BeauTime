
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../middleware/role.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    sendResponse(405, false, 'Method tidak diizinkan');
}

requireRole('admin');

$data = getJsonInput();

$id = filter_var(
    $data['id_layanan'] ?? null,
    FILTER_VALIDATE_INT
);

$nama = $data['nama_layanan'] ?? '';
$deskripsi = $data['deskripsi'] ?? '';
$harga = $data['harga'] ?? null;

$durasi = filter_var(
    $data['durasi_menit'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    sendResponse(400, false, 'ID layanan tidak valid');
}

if (
    !is_string($nama) ||
    !is_string($deskripsi) ||
    trim($nama) === '' ||
    trim($deskripsi) === ''
) {
    sendResponse(
        400,
        false,
        'Nama dan deskripsi layanan wajib diisi'
    );
}

$nama = trim($nama);
$deskripsi = trim($deskripsi);

if (
    !is_numeric($harga) ||
    !is_finite((float) $harga) ||
    $harga <= 0
) {
    sendResponse(400, false, 'Harga tidak valid');
}

if (!$durasi || $durasi < 1) {
    sendResponse(400, false, 'Durasi tidak valid');
}

try {

    $stmt = $pdo->prepare(
        "SELECT id_layanan FROM layanan_treatment
         WHERE id_layanan = ?"
    );

    $stmt->execute([$id]);

    if (!$stmt->fetch()) {
        sendResponse(404, false, 'Layanan tidak ditemukan');
    }

    $stmt = $pdo->prepare(
        "UPDATE layanan_treatment
         SET nama_layanan = ?,
             deskripsi = ?,
             harga = ?,
             durasi_menit = ?
         WHERE id_layanan = ?"
    );

    $stmt->execute([
        $nama,
        $deskripsi,
        $harga,
        $durasi,
        $id
    ]);

    sendResponse(
        200,
        true,
        'Layanan berhasil diperbarui',
        [
            'id_layanan' => $id,
            'nama_layanan' => $nama,
            'deskripsi' => $deskripsi,
            'harga' => (float) $harga,
            'durasi_menit' => $durasi
        ]
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    sendResponse(
        500,
        false,
        'Terjadi kesalahan pada server'
    );
}
