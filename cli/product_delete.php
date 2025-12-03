<?php

declare(strict_types=1);

require_once __DIR__ . '../../vendor/autoload.php';

use App\Model\Product;
use App\Queue\Queue;
use App\Util\CommandOutput;

function main(array $inputs): void {
    if (! ($inputs[1] ?? null)) {
        CommandOutput::error('The <id> argument is required');

        return;
    }

    $product = Product::findById($inputs[1]);

    if ($product === null) {
        CommandOutput::error("Product with id {$inputs[1]} does not exist");

        return;
    }

    $product->delete();

    Queue::push("Product deleted: {$product->getId()}");

    CommandOutput::success("Product with id {$product->getId()} deleted successfully");
}

main($argv);
