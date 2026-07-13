<?php

declare(strict_types=1);

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    exit;
}

function jsonError(string $message, int $status = 400, ?string $code = null): never
{
    $payload = [
        'ok' => false,
        'error' => $message,
    ];

    if ($code !== null) {
        $payload['code'] = $code;
    }

    jsonResponse($payload, $status);
}

function requireMethod(string $method): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== strtoupper($method)) {
        jsonError('Method not allowed.', 405, 'method_not_allowed');
    }
}
