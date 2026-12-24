<?php

require_once __DIR__ . '/reservasi.php';

// Mengambil daftar, detail, dan pencarian jadwal
function daftarSlot(
    string $mode,
    array $data,
    array $user
): array {

    $syarat = [];
    $params = [];

    $waktu = "TIMESTAMP(
        j.tanggal,
        j.jam_mulai
    ) > NOW()";

    $tersedia = "j.status_tersedia = 1
                 AND $waktu
                 AND NOT EXISTS (
                    SELECT 1
                    FROM booking_reservasi b
                    WHERE b.id_jadwal = j.id_jadwal
                    AND b.status_booking <> 'Dibatalkan'
                 )";

    // Detail jadwal berdasarkan ID
    if ($mode === 'detail') {

        $syarat[] = "j.id_jadwal = ?";

        $params[] = idPositif(
            $data['id_jadwal'] ?? null
        );
    }

    // Pencarian berdasarkan tanggal
    if ($mode === 'search') {

        $syarat[] = "j.tanggal = ?";

        $params[] = tanggalValid(
            $data['tanggal'] ?? null
        );
    }

    // Pelanggan melihat jadwal mendatang
    if ($user['role'] === 'pelanggan') {
        $syarat[] = $waktu;
    }

    // Pencarian pelanggan hanya menampilkan slot tersedia
    $filter = $mode === 'search'
        && $user['role'] === 'pelanggan';

    if (array_key_exists('tersedia_saja', $data)) {
        $filter = statusSlot(
            $data['tersedia_saja']
        );
    }

    if ($filter) {
        $syarat[] = $tersedia;
    }

    $sql = "SELECT
                j.id_jadwal,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                j.status_tersedia,
                ($tersedia) AS bisa_dipesan
            FROM jadwal_tersedia j";

    if ($syarat) {
        $sql .= " WHERE " . implode(
            " AND ",
            $syarat
        );
    }

    $sql .= " ORDER BY
                j.tanggal ASC,
                j.jam_mulai ASC,
                j.id_jadwal ASC";

    $stmt = kueri($sql, $params);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as &$row) {

        $row['id_jadwal'] = (int) $row['id_jadwal'];

        $row['status_tersedia'] =
            (int) $row['status_tersedia'];

        $row['bisa_dipesan'] =
            (int) $row['bisa_dipesan'];
    }

    unset($row);

    if ($mode === 'detail' && !$rows) {
        tolak(404, 'Jadwal tidak ditemukan');
    }

    return [
        200,
        'Data jadwal berhasil diambil',
        $mode === 'detail' ? $rows[0] : $rows
    ];
}

// Menambah dan memperbarui jadwal
function simpanSlot(
    array $data,
    bool $edit
): array {

    global $pdo;

    $id = $edit
        ? idPositif($data['id_jadwal'] ?? null)
        : 0;

    $lama = $edit
        ? ambilSlot($id)
        : [];

    $isi = $data + $lama + [
        'status_tersedia' => 1
    ];

    $tanggal = tanggalValid(
        $isi['tanggal'] ?? null
    );

    $jamMulai = $isi['jam_mulai'] ?? '';
    $jamSelesai = $isi['jam_selesai'] ?? '';

    $status = statusSlot(
        $isi['status_tersedia']
    );

    // Validasi format jam
    foreach ([$jamMulai, $jamSelesai] as $jam) {

        if (
            !is_string($jam) ||
            !preg_match(
                '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/D',
                $jam
            )
        ) {
            tolak(
                400,
                'Gunakan format jam HH:MM:SS'
            );
        }
    }

    // Validasi jam selesai
    if ($jamSelesai <= $jamMulai) {
        tolak(
            400,
            'Jam selesai harus setelah jam mulai'
        );
    }

    if ($edit) {

        $kolom = [
            'tanggal',
            'jam_mulai',
            'jam_selesai',
            'status_tersedia'
        ];

        if (!array_intersect(
            $kolom,
            array_keys($data)
        )) {
            tolak(
                400,
                'Isi data jadwal yang akan diubah'
            );
        }

        $pindah = [
            $tanggal,
            $jamMulai,
            $jamSelesai
        ] !== [
            $lama['tanggal'],
            $lama['jam_mulai'],
            $lama['jam_selesai']
        ];

        // Menjaga data riwayat reservasi
        if (adaBooking($id, $pindah)) {
            tolak(
                409,
                'Perubahan bertentangan dengan reservasi atau riwayat jadwal'
            );
        }
    }

    // Validasi jadwal mendatang
    $stmt = kueri(
        "SELECT TIMESTAMP(?, ?) > NOW()",
        [$tanggal, $jamMulai]
    );

    if (!$stmt->fetchColumn()) {
        tolak(
            400,
            'Jadwal harus berada di waktu mendatang'
        );
    }

    // Mencegah jadwal bertabrakan
    $stmt = kueri(
        "SELECT id_jadwal
         FROM jadwal_tersedia
         WHERE tanggal = ?
         AND id_jadwal <> ?
         AND jam_mulai < ?
         AND jam_selesai > ?
         LIMIT 1
         FOR UPDATE",
        [
            $tanggal,
            $id,
            $jamSelesai,
            $jamMulai
        ]
    );

    if ($stmt->fetchColumn()) {
        tolak(
            409,
            'Jadwal bertabrakan dengan slot lain'
        );
    }

    if ($edit) {

        kueri(
            "UPDATE jadwal_tersedia
             SET tanggal = ?,
                 jam_mulai = ?,
                 jam_selesai = ?,
                 status_tersedia = ?
             WHERE id_jadwal = ?",
            [
                $tanggal,
                $jamMulai,
                $jamSelesai,
                $status,
                $id
            ]
        );

    } else {

        kueri(
            "INSERT INTO jadwal_tersedia
             (
                tanggal,
                jam_mulai,
                jam_selesai,
                status_tersedia
             )
             VALUES (?, ?, ?, ?)",
            [
                $tanggal,
                $jamMulai,
                $jamSelesai,
                $status
            ]
        );

        $id = (int) $pdo->lastInsertId();
    }

    return [
        $edit ? 200 : 201,
        $edit
            ? 'Jadwal berhasil diperbarui'
            : 'Jadwal berhasil ditambahkan',
        ambilSlot($id)
    ];
}