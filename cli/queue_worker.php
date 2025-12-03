<?php

declare(strict_types=1);

require_once __DIR__ . '../../vendor/autoload.php';

use App\Queue\Queue;

function main(): string {
    $output = "";

    while ($message = Queue::pop()) {
        $output .= $message . PHP_EOL;
    }

    return $output;
}

echo main();
