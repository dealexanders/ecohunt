<?php

declare(strict_types=1);

$candidates = [
    dirname(__DIR__) . '/private/bootstrap.php',
    dirname(__DIR__, 2) . '/ecohunt_private/bootstrap.php',
];

foreach ($candidates as $bootstrap) {
    if (is_file($bootstrap)) {
        require_once $bootstrap;
        return;
    }
}

http_response_code(500);
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'ok' => false,
    'error' => 'Application bootstrap not found.',
]);

exit;
