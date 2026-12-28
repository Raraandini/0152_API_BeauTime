<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/response.php';

// Mengambil Bearer Token dari header HTTP
function getBearerToken()
{
    $authorization = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (preg_match(
        '/^Bearer\s+(\S+)$/i',
        trim($authorization),
        $matches
    )) {
        return $matches[1];
    }

    return null;
}

// Memeriksa autentikasi pengguna
function requireAuth()
{
    global $pdo;

    $token = getBearerToken();

    if (!$token) {
        sendResponse(
            401,
            false,
            'Access token wajib disertakan'
        );
    }

    try {

        // Memvalidasi access token JWT
        $payload = verifyJwt($token, 'access');

        if (
            $payload === false ||
            !is_int($payload['id_user'] ?? null) ||
            $payload['id_user'] < 1
        ) {
            sendResponse(
                401,
                false,
                'Access token tidak valid atau kedaluwarsa'
            );
        }

        // Mengambil data pengguna terbaru
        $stmt = $pdo->prepare(
            "SELECT id_user, nama, email, no_hp,
                    role, refresh_token
             FROM `user`
             WHERE id_user = ?"
        );

        $stmt->execute([
            $payload['id_user']
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Memeriksa keberadaan akun
        if (!$user) {
            sendResponse(
                401,
                false,
                'Akun pengguna sudah tidak tersedia'
            );
        }

        // Mengambil hash refresh token
        $refreshHash = $user['refresh_token'];

        // Mencegah refresh token dikembalikan ke klien
        unset($user['refresh_token']);

        // Memeriksa status sesi pengguna
        if (
            !is_string($refreshHash) ||
            $refreshHash === '' ||
            !is_string($payload['sid'] ?? null) ||
            !hash_equals(
                sessionIdForRefreshHash($refreshHash),
                $payload['sid']
            )
        ) {
            sendResponse(
                401,
                false,
                'Sesi sudah berakhir, silakan login kembali'
            );
        }

        // Menyesuaikan tipe data ID pengguna
        $user['id_user'] = (int) $user['id_user'];

        return $user;

    } catch (Throwable $e) {

        error_log($e->getMessage());

        sendResponse(
            500,
            false,
            'Terjadi kesalahan pada server'
        );
    }
}