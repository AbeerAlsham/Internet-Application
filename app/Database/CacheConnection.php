<?php

namespace App\Database;

use App\Database\Utils\CacheableRegistry;
use App\Database\Utils\QueryMatcher;
use Illuminate\Database\MySqlConnection as BaseConnection;
use Illuminate\Support\Facades\Cache;

class CacheConnection extends BaseConnection
{
    public function select($query, $bindings = [], $useReadPdo = true)
    {
        if (QueryMatcher::checkQueryAcceptable($query) && config('cacheable.enable')) {

            $tableName = QueryMatcher::parseQuery($query);

            if (CacheableRegistry::isRegistered($tableName)) {

                $relatedTables = QueryMatcher::parseQueryRelations($query);

                CacheableRegistry::registerRelated($tableName, $relatedTables);

                $cacheKey = 'query:' . md5($query . serialize($bindings));

                if (Cache::tags($tableName)->has($cacheKey)) {
                    return Cache::tags($tableName)->get($cacheKey);
                }

                $result = parent::select($query, $bindings, $useReadPdo);

                Cache::tags($tableName)->forever($cacheKey, $result);

                return $result;
            }
        }

        return parent::select($query, $bindings, $useReadPdo);
    }
}
