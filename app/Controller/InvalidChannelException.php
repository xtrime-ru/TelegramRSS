<?php

namespace TelegramRSS\Controller;

final class InvalidChannelException extends \RuntimeException
{
    private const ACCESS_ERRORS = [
        'BOTS NOT ALLOWED',
        'This is not a public channel',
        'CHANNEL_PRIVATE',
        'PEER NOT ALLOWED',
        'USERNAME_INVALID',
        'USERNAME_NOT_OCCUPIED',
        'This peer is not present in the internal peer database',
    ];

    public static function countsTowardBan(\Throwable $error): bool
    {
        return $error instanceof self || in_array($error->getMessage(), self::ACCESS_ERRORS, true);
    }

    public static function fromThrowable(\Throwable $error): \Throwable
    {
        return !$error instanceof self && self::countsTowardBan($error)
            ? new self($error->getMessage(), $error->getCode(), $error)
            : $error;
    }
}
