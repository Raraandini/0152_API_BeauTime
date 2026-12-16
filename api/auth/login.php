<?php
// api/auth/login.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/response.php';
require_once __DIR__ . '/../../helpers/jwt.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, false, "Method tidak diizinkan. Gunakan POST.");
}

$input    = getJsonInput();
$email    = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if ($email === '' || $password === '') {
    sendResponse(400, false, "Email dan kata sandi wajib diisi.");
}

$stmt = $pdo->prepare("SELECT * FROM `user` WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    sendResponse(401, false, "Email atau kata sandi tidak valid.");
}

$accessToken = generateJwt([
    "type"    => "access",
    "id_user" => (int) $user['id_user'],
    "email"   => $user['email'],
    "role"    => $user['role']
], ACCESS_TOKEN_TTL);

$refreshToken = generateJwt([
    "type"    => "refresh",
    "id_user" => (int) $user['id_user']
], REFRESH_TOKEN_TTL);

// Simpan refresh_token aktif ke database
$stmtUpdate = $pdo->prepare("UPDATE `user` SET refresh_token = ? WHERE id_user = ?");
$stmtUpdate->execute([$refreshToken, $user['id_user']]);

sendResponse(200, true, "Login berhasil.", [
    "access_token"  => $accessToken,
    "refresh_token" => $refreshToken,
    "user" => [
        "id_user" => (int) $user['id_user'],
        "nama"    => $user['nama'],
        "email"   => $user['email'],
        "no_hp"   => $user['no_hp'],
        "role"    => $user['role']
    ]
]);