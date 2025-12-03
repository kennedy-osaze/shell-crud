<?php

declare(strict_types=1);

namespace App\Concern;

use App\Attribute\Field;
use App\Model\BaseModel;
use Closure;
use ReflectionClass;
use ReflectionProperty;

/** @mixin BaseModel */
trait HasAttributes
{
    /**
     * @var array<string, mixed>
    */
    private array $originalData = [];

    /**
     * @var array<string, mixed>
    */
    private array $changedData = [];

    /**
     * @return array<string, mixed>
     */
    public function getOriginalData(): array
    {
        return $this->originalData;
    }

    public function setOriginalData(): static
    {
        $this->originalData = $this->getCurrentAttributes();

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getChangedData(): array
    {
        return $this->changedData;
    }

    public function setChangedData(): static
    {
        if (empty($this->originalData)) {
            $this->setOriginalData();
            $this->changedData = $this->getOriginalData();

            return $this;
        }

        $this->changedData = array_diff_assoc($this->getCurrentAttributes(), $this->originalData);

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    private function getCurrentAttributes(): array
    {
        $attributes = [];
        $reflection = new ReflectionClass($this);

        foreach ($this->getFieldProperties($reflection) as $property) {
            if ($property->isInitialized($this)) {
                $attributes[$property->getName()] = $this->readPropertyValue($property);
            }
        }

        return $attributes;
    }

    /**
     * @return array<string, ReflectionProperty>
     */
    private function getFieldProperties(ReflectionClass $class): array
    {
        $properties = [];

        foreach ($class->getProperties() as $property) {
            $name = $property->getName();

            if (!isset($properties[$name]) && !empty($property->getAttributes(Field::class))) {
                $properties[$name] = $property;
            }
        }

        if ($parent = $class->getParentClass()) {
            $properties += $this->getFieldProperties($parent);
        }

        return $properties;
    }

    private function readPropertyValue(ReflectionProperty $property): mixed
    {
        if ($property->isPublic()) {
            return $property->getValue($this);
        }

        $name = $property->getName();
        $scope = $property->getDeclaringClass()->getName();

        return Closure::bind(fn () => $this->$name, $this, $scope)();
    }
}
