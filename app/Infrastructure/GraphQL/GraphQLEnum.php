<?php

namespace App\Infrastructure\GraphQL;

final class GraphQLEnum
{
    public static function parse(string $enumClass, mixed $value): mixed
    {
        if ($value instanceof $enumClass) {
            return $value;
        }

        if (is_object($value) && property_exists($value, 'value')) {
            return $enumClass::from($value->value);
        }

        return $enumClass::from((string) $value);
    }
}
