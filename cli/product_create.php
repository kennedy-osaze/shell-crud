<?php

declare(strict_types=1);

require_once __DIR__ . '../../vendor/autoload.php';

use App\Model\Product;
use App\Queue\Queue;
use App\Util\CommandOutput;

function validate(array $inputs): ?string {
    return match (true) {
        !($inputs[1] ?? null) => 'The <id> argument is required',
        !($inputs[2] ?? null) => 'The <name> argument is required',
        !($inputs[3] ?? null) => 'The <price> argument is required',
        default => null,
    };
}

function main(array $inputs): void {
    if (($error = validate($inputs))) {
        CommandOutput::error($error);

        return;
    }

    [, $id, $name, $price] = $inputs;

    $product = Product::make($id)
        ->setName($name)
        ->setPrice($price)
        ->create();

    Queue::push(vsprintf("Product created: %s %s %s", [
        $product->getId(),
        $product->getName(),
        $product->getPrice()
    ]));

    CommandOutput::success("Product with id {$product->getId()} created successfully");
}

main($argv);
