<?php

function getJwtConfig(): array
{
    $path = __DIR__ . '/../config/jwt.local.php';

    if (!is_file($path)) {
        throw new RuntimeException(
            'Konfigurasi JWT belum tersedia'
        );
    }

    $config = require $path;

    if (
        !is_array($config) ||
        !is_string($config['secret'] ?? null) ||
        strlen($config['secret']) < 32
    ) {
        throw new RuntimeException(
            'JWT secret tidak valid'
        );
    }

    return $config;
}

// Encoding Base64 URL
function base64UrlEncode($data)
{
    return rtrim(
        strtr(base64_encode($data), '+/', '-_'),
        '='
    );
}

// Decoding Base64 URL
function base64UrlDecode($data)
{
    return base64_decode(
        strtr($data, '-_', '+/'),
        true
    );
}

// Membuat token JWT
function generateJwt(
    array $payload,
    $expiry = null
): string {

    $config = getJwtConfig();

    $type = $payload['type'] ?? 'access';

    if (!in_array(
        $type,
        ['access', 'refresh'],
        true
    )) {
        throw new InvalidArgumentException(
            'Tipe token tidak valid'
        );
    }

    $key = $type === 'refresh'
        ? 'refresh_expiry'
        : 'access_expiry';

    $ttl = filter_var(
        $expiry ?? $config[$key] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($ttl === false) {
        throw new RuntimeException(
            'Masa berlaku token tidak valid'
        );
    }

    $header = [
        'typ' => 'JWT',
        'alg' => 'HS256'
    ];

    $now = time();

    $payload['type'] = $type;
    $payload['iat'] = $now;
    $payload['exp'] = $now + $ttl;
    $payload['iss'] = 'BeauTime';
    $payload['jti'] = bin2hex(random_bytes(16));

    $head = base64UrlEncode(
        json_encode($header, JSON_THROW_ON_ERROR)
    );

    $body = base64UrlEncode(
        json_encode($payload, JSON_THROW_ON_ERROR)
    );

    $input = $head . '.' . $body;

    $signature = hash_hmac(
        'sha256',
        $input,
        $config['secret'],
        true
    );

    return $input . '.' . base64UrlEncode($signature);
}

// Memverifikasi token JWT
function verifyJwt(
    $token,
    $expectedType = 'access'
) {

    if (
        !is_string($token) ||
        !in_array(
            $expectedType,
            ['access', 'refresh'],
            true
        )
    ) {
        return false;
    }

    $parts = explode('.', $token);

    if (count($parts) !== 3) {
        return false;
    }

    [$head, $body, $signature] = $parts;

    $config = getJwtConfig();

    $expected = base64UrlEncode(
        hash_hmac(
            'sha256',
            $head . '.' . $body,
            $config['secret'],
            true
        )
    );

    if (!hash_equals($expected, $signature)) {
        return false;
    }

    $rawHeader = base64UrlDecode($head);
    $rawPayload = base64UrlDecode($body);

    if (
        $rawHeader === false ||
        $rawPayload === false
    ) {
        return false;
    }

    $header = json_decode($rawHeader, true);
    $payload = json_decode($rawPayload, true);

    if (
        !is_array($header) ||
        !is_array($payload) ||
        ($header['alg'] ?? null) !== 'HS256' ||
        ($header['typ'] ?? null) !== 'JWT' ||
        ($payload['iss'] ?? null) !== 'BeauTime' ||
        ($payload['type'] ?? null) !== $expectedType ||
        !is_int($payload['id_user'] ?? null) ||
        $payload['id_user'] < 1 ||
        !is_int($payload['exp'] ?? null) ||
        $payload['exp'] <= time()
    ) {
        return false;
    }

    return $payload;
}

// Membuat identitas sesi pengguna
function sessionIdForRefreshHash(
    string $refreshHash
): string {

    return hash(
        'sha256',
        'BeauTime/session/' . $refreshHash
    );
}

// Membuat pasangan access token dan refresh token
function createTokenPair(array $user): array
{
    $refreshToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'type' => 'refresh'
    ]);

    $refreshHash = hash(
        'sha256',
        $refreshToken
    );

    $accessToken = generateJwt([
        'id_user' => (int) $user['id_user'],
        'email' => $user['email'],
        'role' => $user['role'],
        'type' => 'access',
        'sid' => sessionIdForRefreshHash(
            $refreshHash
        )
    ]);

    return [
        'access_token' => $accessToken,
        'refresh_token' => $refreshToken
    ];
}