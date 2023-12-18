<?php

namespace App\Database\Utils;

class CacheableRegistry
{
    protected static array $tables = [];

    public static function register(string $table)
    {
        static::$tables[] = $table;
    }

    public static function isRegistered(string $table): bool
    {
        return in_array($table, static::$tables);
    }
}

