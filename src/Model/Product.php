<?php

declare(strict_types=1);

namespace App\Model;

use App\Attribute\Field;

class Product extends BaseModel
{
    #[Field]
    private string $name;

    #[Field]
    private string $price;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function setPrice(string $price): self
    {
        $this->price = $price;

        return $this;
    }
}
