<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use RHDevelopment\ArgParser\ArgParser;

// Register expected options
ArgParser::option('name')->asString();
ArgParser::option('count')->asInt()->default(1);
ArgParser::option('verbose');

// Parse CLI args
try {
    $values = ArgParser::parse();
} catch (Exception $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . PHP_EOL);
    exit(2);
}

// If name not provided, prompt interactively
if (empty($values['name'])) {
    $values['name'] = ArgParser::prompt('Enter your name', 'guest');
}

// Simple output (use echo and flush to ensure visibility)
if (!empty($values['verbose'])) {
    echo "Running in verbose mode" . PHP_EOL;
    fflush(STDOUT);
}

echo "Hello " . ($values['name'] ?? 'guest') . PHP_EOL;
fflush(STDOUT);

echo "Count: " . ($values['count'] ?? 0) . PHP_EOL;
fflush(STDOUT);

return 0;
