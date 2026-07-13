<?php

declare(strict_types=1);

return [
    'app' => [
        'environment' => env('APP_ENV', 'production'),
        'debug' => env('APP_DEBUG', 'false') === 'true',
        'url' => env('APP_URL', ''),
        'timezone' => env('APP_TIMEZONE', 'Europe/Warsaw'),
        'contact_email' => env('APP_CONTACT_EMAIL', ''),
    ],

    'database' => [
        'host' => env('DB_HOST', 'localhost'),
        'port' => env('DB_PORT', '3306'),
        'name' => env('DB_NAME'),
        'user' => env('DB_USER'),
        'password' => env('DB_PASSWORD'),
        'charset' => 'utf8mb4',
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'bot_username' => env(
            'TELEGRAM_BOT_USERNAME',
            'ecohunt_bot'
        ),
        'target_chat_id' => env(
            'TELEGRAM_TARGET_CHAT_ID'
        ),
        'webhook_secret' => env(
            'TELEGRAM_WEBHOOK_SECRET'
        ),
        'init_data_max_age' => 3600,
    ],

    'uploads' => [
        'max_bytes' => (int) env(
            'MAX_UPLOAD_BYTES',
            '10485760'
        ),
    ],

    'treasures' => [
        'expiry_hours' => (int) env(
            'TREASURE_EXPIRY_HOURS',
            '24'
        ),
    ],
];
