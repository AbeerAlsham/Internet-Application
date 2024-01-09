<?php

namespace App\Database\Utils;

use Illuminate\Support\Facades\Cache;

class CacheableFlusher
{
    public static function FlushTable($tableName)
    {
        Cache::tags($tableName)->flush();

        $loadedRelatedTables = CacheableRegistry::getRelated($tableName);

        if ($loadedRelatedTables)
            foreach ($loadedRelatedTables as $relatedTable) {
                Cache::tags($relatedTable)->flush();
            }
    }
}
