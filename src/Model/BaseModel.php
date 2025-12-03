<?php

declare(strict_types=1);

namespace App\Model;

use App\Attribute\Field;
use App\Concern\CanAccessDatabase;
use App\Concern\HasAttributes;

abstract class BaseModel
{
    use CanAccessDatabase;
    use HasAttributes;

    public function __construct(#[Field] private string $id) {}

    public static function make(string $id): static
    {
        return new static($id);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getKey(): string
    {
        return $this->getPrefix() . $this->getId();
    }

    public function serialize(): string
    {
        return serialize($this);
    }

    public function unserialize(string $data): static
    {
        return unserialize($data, ['allowed_classes' => [static::class]]);
    }
}
