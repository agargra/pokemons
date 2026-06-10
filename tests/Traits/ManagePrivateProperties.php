<?php

namespace App\Tests\Traits;

use ReflectionProperty;

trait ManagePrivateProperties
{
    protected function setPrivateProperty(object $object, string $propertyName, $value): void
    {
        $reflection = new ReflectionProperty(get_class($object), $propertyName);
        $reflection->setAccessible(true);
        $reflection->setValue($object, $value);
    }
}
