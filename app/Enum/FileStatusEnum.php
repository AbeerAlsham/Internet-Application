<?php


namespace App\Enum;


class FileStatusEnum
{
    public const LOCKED = 'locked';
    public const FREE = 'free';

    public static function getStatus(): array
    {
        return [
            self::FREE,
            self::LOCKED
        ];
    }
}
