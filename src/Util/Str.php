<?php

declare(strict_types=1);

namespace App\Util;

class Str
{
    public static function snake(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        $value = preg_replace('/[\s-]+/', '_', $value);
        $value = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1_$2', $value);
        $value = preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $value);
        $value = preg_replace('/__+/', '_', $value);

        return strtolower(trim($value, '_'));
    }
}
