<?php

declare(strict_types=1);

namespace App\Queue;

use App\Manager\DatabaseManager;

class Queue
{
    public static function push(string $message): void
    {
        /** @var ?string $messages */
        $messages = DatabaseManager::findByKey(self::getKey());

        if ($messages === null) {
            self::createMessage($message);

            return;
        }

        self::appendMessage($messages, $message);
    }

    public static function pop(): ?string
    {
        $messages = self::get();

        if (empty($messages)) {
            return null;
        }

        $message = array_shift($messages);

        DatabaseManager::update(self::getKey(), implode(PHP_EOL, $messages));

        return $message;
    }

    public static function get(): array
    {
        $messages = DatabaseManager::findByKey(self::getKey());

        if (!$messages) {
            return [];
        }

        return explode(PHP_EOL, $messages);
    }

    private static function createMessage(string $message)
    {
        DatabaseManager::create(self::getKey(), self::formatMessage($message));
    }

    private static function appendMessage(string $messages, string $message): void
    {
        $messages .= self::formatMessage($message);

        DatabaseManager::update(self::getKey(), $messages);
    }

    private static function formatMessage(string $message): string
    {
        return $message . PHP_EOL;
    }

    private static function getKey(): string
    {
        return 'queue';
    }
}
