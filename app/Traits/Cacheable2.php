<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;

trait Cacheable2
{
    protected static array $relatedModels = [];

    public static function bootCacheable()
    {
        static::saved(function ($model) {
            static::$relatedModels = array_merge(static::$relatedModels, $model->getRelatedModelClassNames());
            $model->flushCache();
        });

        static::deleted(function ($model) {
            $model->flushCache();
        });

        static::updated(function ($model) {
            $model->flushCache();
        });

        static::addGlobalScope('cacheable', function (Builder $builder) {
            $builder->macro('get', function (Builder $builder) {
                // Check if caching is enabled for this model or query
                if (config('cache.cache_models') && $this->isCacheable()) {
                    // Use the cacheKey() method to generate a unique cache key
                    $cacheKey = 'query:' . $builder->cacheKey();
                    return Cache::tags([self::class])->rememberForever($cacheKey, function () use ($builder) {
                        return $builder->getModels();
                    });
                } else {
                    // Otherwise, just return the models without caching
                    return $builder->getModels();
                }
            });
        });
    }

    public function flushCache()
    {
        Cache::tags([self::class])->flush();

        if (config('cache.cache_relations')) {
            foreach (static::$relatedModels as $relatedModel) {
                Cache::tags([$relatedModel])->flush();
            }
        }
    }

    public function getRelatedModelClassNames(): array
    {
        $relations = [];
        foreach ($this->getRelations() as $relation => $items)
        {
            // Ensure $items is an array and contains objects
            if (is_array($items)) {
                foreach ($items as $item) {
                    // Check if $item is an object before using get_class
                    if (is_object($item)) {
                        $relations[] = get_class($item);
                    }
                }
            }
        }
        return array_unique($relations);
    }

    // Add a method to check if the model or query is cacheable
    public function isCacheable(): bool
    {
        // You can add your own logic here to determine if the model or query should be cached
        // For example, you can use a property or a scope to indicate if the model or query is cacheable
        // return $this->cacheable ?? true;
        // return $this->scopeIsCacheable($query);
        // Or you can use a default value
        return true;
    }
}
