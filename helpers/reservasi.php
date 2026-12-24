<?php

require_once __DIR__ . '/response.php';
require_once __DIR__ . '/../middleware/role.php';

class KesalahanReservasi extends RuntimeException
{
}

// Mengirim kesalahan validasi
function tolak(int $kode, string $pesan): never
{
    throw new KesalahanReservasi($pesan, $kode);
}

// Menjalankan prepared statement
function kueri(string $sql, array $nilai = []): PDOStatement
{
    global $pdo;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($nilai);

    return $stmt;
}

// Validasi ID
function idPositif(mixed $nilai): int
{
    if (
        (!is_int($nilai) && !is_string($nilai)) ||
        !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $nilai) ||
        (int) $nilai > 2147483647
    ) {
        tolak(400, 'ID tidak valid');
    }

    return (int) $nilai;
}

// Validasi tanggal
function tanggalValid(mixed $nilai): string
{
    if (
        !is_string($nilai) ||
        !preg_match(
            '/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D',
            $nilai
        )
    ) {
        tolak(400, 'Gunakan format tanggal YYYY-MM-DD');
    }

    $tanggal = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $nilai
    );

    if (!$tanggal || $tanggal->format('Y-m-d') !== $nilai) {
        tolak(400, 'Tanggal tidak valid');
    }

    return $nilai;
}

// Validasi status ketersediaan
function statusSlot(mixed $nilai): int
{
    if (!in_array(
        $nilai,
        [0, 1, '0', '1', false, true],
        true
    )) {
        tolak(
            400,
            'Status tersedia harus bernilai 0 atau 1'
        );
    }

    return (int) $nilai;
}

// Mengambil dan mengunci jadwal
function ambilSlot(int $id): array
{
    $stmt = kueri(
        "SELECT * FROM jadwal_tersedia
         WHERE id_jadwal = ?
         FOR UPDATE",
        [$id]
    );

    $slot = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$slot) {
        tolak(404, 'Jadwal tidak ditemukan');
    }

    return $slot;
}

// Memeriksa reservasi pada jadwal
function adaBooking(
    int $id,
    bool $termasukBatal = false
): bool {

    $sql = "SELECT id_booking
            FROM booking_reservasi
            WHERE id_jadwal = ?";

    if (!$termasukBatal) {
        $sql .= " AND status_booking <> 'Dibatalkan'";
    }

    $sql .= " LIMIT 1 FOR UPDATE";

    $stmt = kueri($sql, [$id]);

    return (bool) $stmt->fetchColumn();
}

// Mengatur autentikasi, transaksi, dan response API
function endpointSalon(
    string $method,
    array $roles,
    callable $aksi
): never {

    global $pdo;

    if ($_SERVER['REQUEST_METHOD'] !== $method) {

        header('Allow: ' . $method);

        sendResponse(
            405,
            false,
            'Method tidak diizinkan'
        );
    }

    $user = requireRole($roles);

    $tulis = $method !== 'GET';

    $input = $tulis
        ? getJsonInput()
        : $_GET;

    $terkunci = false;
    $kunci = '';

    $hasil = [
        500,
        'Terjadi kesalahan pada server',
        null
    ];

    try {

        $pdo->exec("SET time_zone = '+07:00'");

        if ($tulis) {

            $database = $pdo->query(
                "SELECT DATABASE()"
            )->fetchColumn();

            $kunci = 'bt.salon.' . substr(
                hash('sha256', $database),
                0,
                32
            );

            // Mengunci perubahan jadwal dan reservasi
            $stmt = kueri(
                "SELECT GET_LOCK(?, 2)",
                [$kunci]
            );

            $terkunci = (int) $stmt->fetchColumn() === 1;

            if (!$terkunci) {
                tolak(
                    503,
                    'Jadwal sedang diperbarui, coba lagi'
                );
            }

            $pdo->beginTransaction();
        }

        $hasil = $aksi($input, $user);

        if ($tulis) {
            $pdo->commit();
        }

    } catch (KesalahanReservasi $e) {

        $hasil = [
            $e->getCode(),
            $e->getMessage(),
            null
        ];

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $hasil = [
            500,
            'Terjadi kesalahan pada server',
            null
        ];

        if (
            $e instanceof PDOException &&
            in_array(
                (int) ($e->errorInfo[1] ?? 0),
                [1062, 1451, 1213, 1205],
                true
            )
        ) {
            $hasil = [
                409,
                'Data berbenturan, muat ulang jadwal',
                null
            ];
        }

    } finally {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if ($terkunci) {
            kueri(
                "SELECT RELEASE_LOCK(?)",
                [$kunci]
            );
        }
    }

    [$kode, $pesan, $data] = $hasil;

    sendResponse(
        $kode,
        $kode < 400,
        $pesan,
        $data
    );
}