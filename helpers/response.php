<?php

function sendResponse(
    $statusCode,
    $success,
    $message,
    $data = null
) {
    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');

    $response = [
        'success' => $success,
        'message' => $message,
        'data' => $data
    ];

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

function getJsonInput()
{
    $input = file_get_contents('php://input');

    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE
        || !is_array($data)) {
        sendResponse(
            400,
            false,
            'Format JSON tidak valid'
        );
    }

    return $data;
}