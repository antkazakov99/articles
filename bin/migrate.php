<?php

declare(strict_types=1);

use Articles\Database;

require_once __DIR__ . '/../vendor/autoload.php';

$database = Database::fromEnv();

$path = __DIR__ . '/../database/init.sql';
if (!is_file($path)) {
    fwrite(STDERR, "Migration file not found: {$path}\n");
    exit(1);
}

$query = file_get_contents($path);
if ($query === false) {
    fwrite(STDERR, "Failed to read database/init.sql\n");
    exit(1);
}

$database->execute($query);

echo "Migration completed successfully.\n";
