<?php

declare(strict_types=1);

function telegramBotApiUrl(array $config, string $method): string
{
    return sprintf(
        'https://api.telegram.org/bot%s/%s',
        $config['telegram']['bot_token'],
        ltrim($method, '/')
    );
}
