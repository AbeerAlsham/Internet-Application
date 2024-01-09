<?php

namespace App\Traits;

use App\Database\Utils\CacheableFlusher;
use App\Database\Utils\CacheableRegistry;

trait Cacheable
{
    public static function bootCacheable()
    {
        $obj = (new static);
        $tableName = $obj->getTable();
        CacheableRegistry::register($tableName);

        if (isset($obj->relatedTables)) {
            CacheableRegistry::registerRelated($tableName, $obj->relatedTables);
        }

        static::saved(function ($model) {
            $model->flushCache();
        });

        static::deleted(function ($model) {
            $model->flushCache();
        });

        static::updated(function ($model) {
            $model->flushCache();
        });
    }

    public function flushCache()
    {
        CacheableFlusher::FlushTable($this->getTable());
    }
}
