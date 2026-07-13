<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

set_exception_handler(static function (Throwable $exception): void {
    $debug = env('APP_DEBUG', 'false') === 'true';
    $environment = env('APP_ENV', 'production');
    $showDetails = $debug && $environment !== 'production';

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    $payload = [
        'ok' => false,
        'error' => $showDetails ? $exception->getMessage() : 'Internal server error.',
    ];

    if ($showDetails) {
        $payload['trace'] = $exception->getTrace();
    }

    echo json_encode($payload, JSON_UNESCAPED_SLASHES);

    exit;
});

$envPath = __DIR__ . '/.env';

if (is_file($envPath)) {
    loadEnvFile($envPath);
} else {
    $appEnvironment = env('APP_ENV', 'production');

    if (!in_array($appEnvironment, ['local', 'test', 'testing'], true)) {
        throw new RuntimeException('Production environment file is missing.');
    }
}

$config = require __DIR__ . '/config.php';

$requiredProductionSettings = [
    'DB_NAME' => $config['database']['name'],
    'DB_USER' => $config['database']['user'],
    'DB_PASSWORD' => $config['database']['password'],
    'TELEGRAM_BOT_TOKEN' => $config['telegram']['bot_token'],
];

if ($config['app']['environment'] === 'production') {
    foreach ($requiredProductionSettings as $setting => $value) {
        if ($value === null || $value === '') {
            throw new RuntimeException(sprintf('Required production setting %s is missing.', $setting));
        }
    }
}

date_default_timezone_set($config['app']['timezone']);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/response.php';
