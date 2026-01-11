<?php

declare(strict_types=1);

namespace Tests\Helpers;

use ReflectionClass;
use ReflectionException;

trait AggregateReflectionTrait
{
    /** @throws ReflectionException */
    protected function setAggregateProperty(
        object $aggregate,
        string $property,
        mixed $value
    ): void {
        $reflection = new ReflectionClass($aggregate);
        $prop = $reflection->getProperty($property);
        $prop->setValue($aggregate, $value);
    }
}
