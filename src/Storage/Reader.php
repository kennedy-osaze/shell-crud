<?php

declare(strict_types=1);

namespace App\Storage;

use RuntimeException;

class Reader
{
    private const STORAGE_PATH = __DIR__ . '/../../storage/';

    public function read(string $key) : string
    {
        if ($this->exists($key) === false) {
            throw new RuntimeException('File with key does not exist: ' . $key);
        }

        $fileName = $this->createFileName($key);
        $data = file_get_contents($fileName);

        if ($data === false) {
            throw new RuntimeException('File with key could not be read: ' . $key);
        }

        return $data;
    }

    public function exists(string $key): bool
    {
        $fileName = $this->createFileName($key);

        return file_exists($fileName);
    }

    private function createFileName(string $key) : string
    {
        return self::STORAGE_PATH . $key;
    }
}
