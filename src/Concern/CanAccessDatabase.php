<?php

declare(strict_types=1);

namespace App\Concern;

use App\Manager\DatabaseManager;
use App\Model\BaseModel;
use App\Util\Str;
use ReflectionClass;
use RuntimeException;

/** @mixin BaseModel&HasAttributes */
trait CanAccessDatabase
{
    public function create(): static
    {
        if (self::findById($this->getId())) {
            throw new RuntimeException('Record already exists with ID: ' . $this->getId());
        }

        DatabaseManager::create($this->getKey(), $this->serialize());

        $this->setChangedData();

        return $this;
    }

    public function update(): static
    {
        DatabaseManager::update($this->getKey(), $this->serialize());

        $this->setChangedData();

        return $this;
    }

    public static function findById(string $id): ?static
    {
        $object = new static($id);

        $record = DatabaseManager::findByKey($object->getKey());

        if (!$record) {
            return null;
        }

        $model = $object->unserialize($record);

        if (!$model) {
            return null;
        }

        return $model->setOriginalData();
    }

    public function delete(): void
    {
        DatabaseManager::delete($this->getKey());
    }

    public function getPrefix(): string
    {
        $className = (new ReflectionClass($this))->getShortName();

        return Str::snake($className) . '_';
    }
}
