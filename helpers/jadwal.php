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

    // Memeriksa jadwal yang belum dimulai
    $waktu = "TIMESTAMP(
        j.tanggal,
        j.jam_mulai
    ) > NOW()";

    // Memeriksa ketersediaan slot jadwal
    $tersedia = "j.status_tersedia = 1
                 AND $waktu
                 AND NOT EXISTS (
                    SELECT 1
                    FROM booking_reservasi b
                    WHERE b.id_jadwal = j.id_jadwal
                    AND b.status_booking <> 'Dibatalkan'
                 )";

    // Mengambil detail jadwal berdasarkan ID
    if ($mode === 'detail') {

        $syarat[] = "j.id_jadwal = ?";

        $params[] = idPositif(
            $data['id_jadwal'] ?? null
        );
    }

    // Pencarian jadwal berdasarkan tanggal
    if ($mode === 'search') {

        $syarat[] = "j.tanggal = ?";

        $params[] = tanggalValid(
            $data['tanggal'] ?? null
        );
    }

    // Pemilihan jam reservasi oleh pelanggan
    $pilihJam = $mode === 'search'
        && $user['role'] === 'pelanggan';

    // Validasi parameter filter ketersediaan
    $filter = array_key_exists('tersedia_saja', $data)
        ? statusSlot($data['tersedia_saja'])
        : 0;

    $bisaDipesan = $tersedia;

    // Menampilkan slot yang masih dapat dipesan
    if ($pilihJam || $filter) {

        $syarat[] = $tersedia;

        // Seluruh jadwal sudah lolos filter ketersediaan
        $bisaDipesan = '1';

    } elseif ($user['role'] === 'pelanggan') {

        // Pelanggan hanya melihat jadwal mendatang
        $syarat[] = $waktu;
    }

    // Mengambil data jadwal operasional
    $sql = "SELECT
                j.id_jadwal,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                j.status_tersedia,
                ($bisaDipesan) AS bisa_dipesan
            FROM jadwal_tersedia j";

    // Menambahkan kondisi pencarian
    if ($syarat) {

        $sql .= " WHERE " . implode(
            " AND ",
            $syarat
        );
    }

    // Mengurutkan jadwal berdasarkan tanggal dan jam
    $sql .= " ORDER BY
                j.tanggal ASC,
                j.jam_mulai ASC,
                j.id_jadwal ASC";

    $stmt = kueri($sql, $params);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Menyesuaikan tipe data respons
    foreach ($rows as &$row) {

        $row['id_jadwal'] =
            (int) $row['id_jadwal'];

        $row['status_tersedia'] =
            (int) $row['status_tersedia'];

        $row['bisa_dipesan'] =
            (int) $row['bisa_dipesan'];
    }

    unset($row);

    // Memeriksa keberadaan detail jadwal
    if ($mode === 'detail' && !$rows) {
        tolak(
            404,
            'Jadwal tidak ditemukan'
        );
    }

    return [
        200,
        'Data jadwal berhasil diambil',
        $mode === 'detail' ? $rows[0] : $rows
    ];
}

// Menambah dan memperbarui jadwal operasional
function simpanSlot(
    array $data,
    bool $edit
): array {

    global $pdo;

    // Validasi ID untuk pembaruan jadwal
    $id = $edit
        ? idPositif($data['id_jadwal'] ?? null)
        : 0;

    // Mengambil data jadwal sebelumnya
    $lama = $edit
        ? ambilSlot($id)
        : [];

    // Menggabungkan data baru dan data sebelumnya
    $isi = $data + $lama + [
        'status_tersedia' => 1
    ];

    // Validasi tanggal jadwal
    $tanggal = tanggalValid(
        $isi['tanggal'] ?? null
    );

    $jamMulai = $isi['jam_mulai'] ?? '';
    $jamSelesai = $isi['jam_selesai'] ?? '';

    // Validasi status ketersediaan jadwal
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

    // Validasi jam selesai sesuai FR-JDW-006
    if ($jamSelesai <= $jamMulai) {

        tolak(
            400,
            'Jam selesai harus setelah jam mulai'
        );
    }

    // Validasi pembaruan jadwal
    if ($edit) {

        $kolom = [
            'tanggal',
            'jam_mulai',
            'jam_selesai',
            'status_tersedia'
        ];

        // Memastikan terdapat data yang diperbarui
        if (!array_intersect(
            $kolom,
            array_keys($data)
        )) {
            tolak(
                400,
                'Isi data jadwal yang akan diubah'
            );
        }

        // Memeriksa perubahan tanggal dan waktu
        $pindah = [
            $tanggal,
            $jamMulai,
            $jamSelesai
        ] !== [
            $lama['tanggal'],
            $lama['jam_mulai'],
            $lama['jam_selesai']
        ];

        // Melindungi riwayat reservasi pelanggan
        if (adaBooking($id, $pindah)) {

            tolak(
                409,
                'Perubahan bertentangan dengan reservasi atau riwayat jadwal'
            );
        }
    }

    // Memastikan jadwal berada di waktu mendatang
    $stmt = kueri(
        "SELECT TIMESTAMP(?, ?) > NOW()",
        [
            $tanggal,
            $jamMulai
        ]
    );

    if (!$stmt->fetchColumn()) {

        tolak(
            400,
            'Jadwal harus berada di waktu mendatang'
        );
    }

    // Mencegah benturan jadwal operasional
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

        // Memperbarui jadwal operasional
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

        // Menambahkan jadwal operasional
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

        // Mengambil ID jadwal yang baru ditambahkan
        $id = (int) $pdo->lastInsertId();
    }

    // Mengembalikan data jadwal
    return [
        $edit ? 200 : 201,
        $edit
            ? 'Jadwal berhasil diperbarui'
            : 'Jadwal berhasil ditambahkan',
        ambilSlot($id)
    ];
}