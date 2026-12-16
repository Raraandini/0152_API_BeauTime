<?php

function getJwtConfig()
{
    $path = __DIR__ . '/../config/jwt.local.php';

    if (!is_file($path)) {
        throw new RuntimeException(
            'Konfigurasi JWT belum tersedia'
        );
    }

    $config = require $path;

    if (strlen($config['secret'] ?? '') < 32) {
        throw new RuntimeException(
            'JWT secret tidak valid'
        );
    }

    return $config;
}

function base64UrlEncode($data)
{
    return rtrim(
        strtr(base64_encode($data), '+/', '-_'),
        '='
    );
}

function base64UrlDecode($data)
{
    return base64_decode(
        strtr($data, '-_', '+/'),
        true
    );
}

function generateJwt($payload, $expiry = null)
{
    $config = getJwtConfig();

    $type = $payload['type'] ?? 'access';

    if (!in_array($type, ['access', 'refresh'], true)) {
        throw new InvalidArgumentException(
            'Tipe token tidak valid'
        );
    }

    if ($expiry === null) {
        $expiry = $type === 'refresh'
            ? $config['refresh_expiry']
            : $config['access_expiry'];
    }

    $header = [
        'typ' => 'JWT',
        'alg' => 'HS256'
    ];

    $payload['type'] = $type;
    $payload['iat'] = time();
    $payload['exp'] = time() + $expiry;
    $payload['iss'] = 'BeauTime';
    $payload['jti'] = bin2hex(random_bytes(16));

    $encodedHeader = base64UrlEncode(
        json_encode($header, JSON_THROW_ON_ERROR)
    );

    $encodedPayload = base64UrlEncode(
        json_encode($payload, JSON_THROW_ON_ERROR)
    );

    $signature = hash_hmac(
        'sha256',
        $encodedHeader . '.' . $encodedPayload,
        $config['secret'],
        true
    );

    return $encodedHeader . '.'
        . $encodedPayload . '.'
        . base64UrlEncode($signature);
}

function verifyJwt($token, $expectedType = 'access')
{
    $config = getJwtConfig();

    if (!is_string($token)) {
        return false;
    }

    $parts = explode('.', $token);

    if (count($parts) !== 3) {
        return false;
    }

    [$header, $payload, $signature] = $parts;

    $expectedSignature = base64UrlEncode(
        hash_hmac(
            'sha256',
            $header . '.' . $payload,
            $config['secret'],
            true
        )
    );

    if (!hash_equals($expectedSignature, $signature)) {
        return false;
    }

    $decodedHeader = json_decode(
        base64UrlDecode($header),
        true
    );

    if (($decodedHeader['alg'] ?? '') !== 'HS256') {
        return false;
    }

    $decodedPayload = json_decode(
        base64UrlDecode($payload),
        true
    );

    if (!is_array($decodedPayload)) {
        return false;
    }

    if (($decodedPayload['iss'] ?? '') !== 'BeauTime') {
        return false;
    }

    if (!isset($decodedPayload['exp'])
        || !is_int($decodedPayload['exp'])
        || $decodedPayload['exp'] <= time()) {
        return false;
    }

    if (($decodedPayload['type'] ?? '') !== $expectedType) {
        return false;
    }

    return $decodedPayload;
}