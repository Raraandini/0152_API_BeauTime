<?php

require_once __DIR__ . '/../../helpers/reservasi.php';

endpointSalon(
    'POST',
    ['pelanggan'],
    function (array $data, array $user): array {

        global $pdo;

        $idLayanan = idPositif(
            $data['id_layanan'] ?? null
        );

        $idJadwal = idPositif(
            $data['id_jadwal'] ?? null
        );

        // Mengambil dan mengunci jadwal
        $jadwal = ambilSlot($idJadwal);

        // Memeriksa ketersediaan jadwal
        if (
            (int) $jadwal['status_tersedia'] !== 1 ||
            adaBooking($idJadwal)
        ) {
            tolak(
                409,
                'Jadwal ditutup atau sudah dipesan'
            );
        }

        // Mengambil data layanan
        $stmt = kueri(
            "SELECT
                nama_layanan,
                harga,
                durasi_menit
             FROM layanan_treatment
             WHERE id_layanan = ?
             FOR UPDATE",
            [$idLayanan]
        );

        $layanan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$layanan) {
            tolak(
                404,
                'Layanan tidak ditemukan'
            );
        }

        // Menghitung durasi jadwal dalam detik
        $stmt = kueri(
            "SELECT
                TIME_TO_SEC(jam_selesai)
                - TIME_TO_SEC(jam_mulai)
             FROM jadwal_tersedia
             WHERE id_jadwal = ?",
            [$idJadwal]
        );

        $durasiJadwal = (int) $stmt->fetchColumn();

        $durasiLayanan =
            (int) $layanan['durasi_menit'] * 60;

        if (
            $durasiLayanan <= 0 ||
            $durasiJadwal < $durasiLayanan
        ) {
            tolak(
                400,
                'Durasi jadwal tidak mencukupi untuk layanan'
            );
        }

        // Menandai slot sebagai tidak tersedia
        $stmt = kueri(
            "UPDATE jadwal_tersedia
             SET status_tersedia = 0
             WHERE id_jadwal = ?
             AND status_tersedia = 1
             AND TIMESTAMP(tanggal, jam_mulai) > NOW()",
            [$idJadwal]
        );

        if ($stmt->rowCount() !== 1) {
            tolak(
                409,
                'Jadwal sudah dimulai atau tidak tersedia'
            );
        }

        // Membuat nomor antrean harian
        $tanggal = str_replace(
            '-',
            '',
            $jadwal['tanggal']
        );

        $prefix = 'BT-' . $tanggal . '-';

        $stmt = kueri(
            "SELECT COUNT(*)
             FROM booking_reservasi b
             JOIN jadwal_tersedia j
                ON j.id_jadwal = b.id_jadwal
             WHERE j.tanggal = ?",
            [$jadwal['tanggal']]
        );

        $nomorUrut = (int) $stmt->fetchColumn();

        // Memastikan nomor antrean unik
        do {

            $nomorUrut++;

            $nomorAntrean = $prefix . str_pad(
                (string) $nomorUrut,
                3,
                '0',
                STR_PAD_LEFT
            );

            $stmt = kueri(
                "SELECT 1
                 FROM booking_reservasi
                 WHERE nomor_antrean = ?",
                [$nomorAntrean]
            );

        } while ($stmt->fetchColumn());

        // Menyimpan data reservasi
        kueri(
            "INSERT INTO booking_reservasi
             (
                id_user,
                id_layanan,
                id_jadwal,
                nomor_antrean,
                status_booking
             )
             VALUES (?, ?, ?, ?, 'Menunggu')",
            [
                $user['id_user'],
                $idLayanan,
                $idJadwal,
                $nomorAntrean
            ]
        );

        $idBooking = (int) $pdo->lastInsertId();

        return [
            201,
            'Reservasi berhasil dibuat',
            [
                'id_booking' => $idBooking,
                'id_user' => (int) $user['id_user'],
                'id_layanan' => $idLayanan,
                'id_jadwal' => $idJadwal,
                'nomor_antrean' => $nomorAntrean,
                'status_booking' => 'Menunggu',
                'nama_layanan' => $layanan['nama_layanan'],
                'harga' => (float) $layanan['harga'],
                'durasi_menit' =>
                    (int) $layanan['durasi_menit'],
                'tanggal' => $jadwal['tanggal'],
                'jam_mulai' => $jadwal['jam_mulai'],
                'jam_selesai' => $jadwal['jam_selesai']
            ]
        ];
    }
);