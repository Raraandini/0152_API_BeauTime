
<?php

require_once __DIR__ . '/auth.php';

function requireRole($allowedRoles)
{
    $user = requireAuth();

    if (is_string($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    if (!in_array(
        $user['role'],
        $allowedRoles,
        true
    )) {
        sendResponse(
            403,
            false,
            'Anda tidak memiliki hak akses'
        );
    }

    return $user;
}
