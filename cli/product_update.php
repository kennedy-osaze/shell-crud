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

    $product = Product::findById($id);

    if ($product === null) {
        CommandOutput::error("Product with id {$id} does not exist");

        return;
    }

    $product->setName($name)
        ->setPrice($price)
        ->update();

    $changedData = $product->getChangedData();
    $data = reset($changedData);

    Queue::push("Product updated: {$data}");

    CommandOutput::success("Product with id {$product->getId()} updated successfully");
}

main($argv);
