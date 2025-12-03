<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Util\CommandOutput;

// Id: 42, Name: John Doe, Price: 100
echo shell_exec('php cli/product_create.php 42 "John Doe" 100.00');
echo shell_exec('php cli/product_update.php 42 "John Doe" 150.00');
echo shell_exec('php cli/product_delete.php 42');

$output = shell_exec('php cli/queue_worker.php');

if ($output === "Product created: 42 John Doe 100.00\nProduct updated: 150.00\nProduct deleted: 42\n") {
    CommandOutput::success('It works!');
} else {
    CommandOutput::error('Something went wrong!');
}
