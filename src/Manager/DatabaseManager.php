<?php

declare(strict_types=1);

namespace App\Manager;

use App\Storage\Reader;
use App\Storage\Writer;
use Throwable;

class DatabaseManager
{
    private const KEY_SUFFIX = '.txt';

    private static Writer $writer;

    private static Reader $reader;

    public static function create(string $key, string $data): void
    {
        self::getWriter()->create(self::formatKey($key), $data);
    }

    public static function update(string $key, string $data): void
    {
        self::getWriter()->update(self::formatKey($key), $data);
    }

    public static function findByKey(string $key): ?string
    {
        try {
            return self::getReader()->read(self::formatKey($key));
        } catch (Throwable $e) {
            return null;
        }
    }

    public static function delete(string $key): void
    {
        self::getWriter()->delete(self::formatKey($key));
    }

    private static function getWriter(): Writer
    {
        return self::$writer ??= new Writer();
    }

    private static function getReader(): Reader
    {
        return self::$reader ??= new Reader();
    }

    private static function formatKey(string $key): string
    {
        return $key . self::KEY_SUFFIX;
    }
}
