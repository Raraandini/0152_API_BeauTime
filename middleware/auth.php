
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/jwt.php';
require_once __DIR__ . '/../helpers/response.php';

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

        $payload = verifyJwt($token, 'access');

        if (
            $payload === false ||
            empty($payload['id_user'])
        ) {
            sendResponse(
                401,
                false,
                'Access token tidak valid atau kedaluwarsa'
            );
        }

        $stmt = $pdo->prepare(
            "SELECT id_user, nama, email, no_hp, role
             FROM `user`
             WHERE id_user = ?"
        );

        $stmt->execute([$payload['id_user']]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            sendResponse(
                401,
                false,
                'Akun pengguna sudah tidak tersedia'
            );
        }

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
