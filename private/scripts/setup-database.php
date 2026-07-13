<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$pdo = db($config);
$schemaPath = dirname(__DIR__) . '/database/schema.sql';
$schema = file_get_contents($schemaPath);

if ($schema === false) {
    throw new RuntimeException('Unable to read database schema.');
}

$pdo->exec($schema);

echo "Database setup complete.\n";
