<?php

declare(strict_types=1);

namespace Tests\Util;

use App\Util\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class StrTest extends TestCase
{
    #[DataProvider('provider')]
    public function testSnake($value, $expected): void
    {
        $this->assertEquals($expected, Str::snake($value));
    }

    public static function provider(): array
    {
        return [
            'empty string' => ['', ''],
            'pascal case string' => ['HelloWorld',  'hello_world'],
            'kebab case string' => ['hello-world', 'hello_world'],
            'camel case string' => ['helloWorld',  'hello_world'],
            'space separated string' => ['hello world', 'hello_world'],
            'constant case string' => ['HELLO_WORLD', 'hello_world'],
        ];
    }
}
