<?php

declare(strict_types=1);

namespace Tests\Model;

use App\Model\Product;
use PHPUnit\Framework\TestCase;

final class ProductTest extends TestCase
{
    private Product $product;

    protected function setUp(): void
    {
        $this->product = Product::make('100');
    }

    public function testKeyCanBeGotten(): void
    {
        $this->assertEquals('product_100', $this->product->getKey());
    }

    public function testOriginalDataCanBeRetrieved(): void
    {
        $productData = [
            'id' => '100',
            'name' => 'Test Product',
            'price' => '29.99'
        ];

        $this->product->setName($productData['name'])->setPrice($productData['price']);
        $this->product->setOriginalData();

        $this->assertEqualsCanonicalizing($productData, $this->product->getOriginalData());
    }

    public function testChangedDataCanBeRetrieved(): void
    {
        $productData = [
            'id' => '100',
            'name' => 'Test Product',
            'price' => '29.99'
        ];

        $this->product->setName($productData['name'])->setPrice($productData['price']);
        $this->product->setOriginalData();

        $updatedProductData = [
            'name' => 'Updated Test Product',
            'price' => '30.00'
        ];

        $this->product->setName($updatedProductData['name'])->setPrice($updatedProductData['price']);
        $this->product->setChangedData();

        $this->assertEqualsCanonicalizing($updatedProductData, $this->product->getChangedData());
    }
}
