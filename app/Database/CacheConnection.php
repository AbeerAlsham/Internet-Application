<?php

namespace App\Database;

use App\Database\Utils\CacheableRegistry;
use Illuminate\Database\MySqlConnection as BaseConnection;
use Illuminate\Support\Facades\Cache;

class CacheConnection extends BaseConnection
{
    public function select($query, $bindings = [], $useReadPdo = true)
    {
        $tableName = $this->parse_query($query);

        if (CacheableRegistry::isRegistered($tableName)) {

            $cacheKey = 'query:' . md5($query . serialize($bindings));

            if (Cache::tags($tableName)->has($cacheKey)) {
                return Cache::tags($tableName)->get($cacheKey);
            }

            $result = parent::select($query, $bindings, $useReadPdo);

            Cache::tags($tableName)->forever($cacheKey, $result);
            return $result;
        }
        return parent::select($query, $bindings, $useReadPdo);
    }

    // a simple function to parse the query and get the table name
    public function parse_query($query): ?string
    {
        $matches = [];
        $pattern = '/from\s+([^\s;]+)/i'; // Regular expression pattern to match the table name after "FROM"

        if (preg_match($pattern, $query, $matches)) {
            $tableName = $matches[1];
            $tableName = trim($tableName, "'`\""); // Remove quotation marks

            if (str_contains($tableName, '.')) {
                $parts = explode('.', $tableName);
                return $parts[0];
            } else {
                return $tableName;
            }
        }
        return null; // return null if no table name is found
    }
}
