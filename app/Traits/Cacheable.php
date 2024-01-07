<?php

namespace App\Traits;

use App\Database\Utils\CacheableRegistry;
use Illuminate\Support\Facades\Cache;

trait Cacheable
{
    public static function bootCacheable()
    {
        CacheableRegistry::register((new static)->getTable());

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
        Cache::tags($this->getTable())->flush();

        $loadedRelatedTables = CacheableRegistry::getRelated($this->getTable());

        if($loadedRelatedTables)
            foreach ($loadedRelatedTables as $relatedTable) {
                Cache::tags($relatedTable)->flush();
            }
    }
}
