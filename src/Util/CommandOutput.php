<?php

declare(strict_types=1);

namespace App\Util;

class CommandOutput
{
    public static function success(string $message): void
    {
        echo "\033[32m{$message}\033[0m" . PHP_EOL;
    }

    public static function error(string $message): void
    {
        echo "\033[31m{$message}\033[0m" . PHP_EOL;
    }

    public static function line(string $message): void
    {
        echo $message . PHP_EOL;
    }
}
