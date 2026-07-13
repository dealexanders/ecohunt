<?php

declare(strict_types=1);

function telegramInitDataMaxAge(array $config): int
{
    return (int) $config['telegram']['init_data_max_age'];
}
