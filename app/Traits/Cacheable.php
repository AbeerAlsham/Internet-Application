<?php

namespace App\Traits;

use App\Database\CacheConnection;
use App\Database\Utils\CacheableRegistry;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;

trait Cacheable
{
    protected array $relatedModelsInstance = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        if (!CacheableRegistry::isRegistered($this->getTable()))
            CacheableRegistry::register($this->getTable());
    }

    public static function bootCacheable()
    {
        static::saved(function ($model) {
            $model->relatedModelsInstance = array_merge($model->relatedModelsInstance, (array_keys($model->getAvailableRelations())));
            $model->flushCache();
        });

        static::deleted(function ($model) {
            $model->relatedModelsInstance = array_merge($model->relatedModelsInstance, (array_keys($model->getAvailableRelations())));
            $model->flushCache();
        });

        static::updated(function ($model) {
            $model->relatedModelsInstance = array_merge($model->relatedModelsInstance, (array_keys($model->getAvailableRelations())));
            $model->flushCache();
        });
    }

    public function flushCache()
    {
        Cache::tags($this->getTable())->flush();

        foreach ($this->relatedModelsInstance as $relatedModel) {
            Cache::tags([$relatedModel])->flush();
        }

        // Clear the relatedModelsInstance array after flushing the cache
        $this->relatedModelsInstance = [];

        // Clear the availableRelations array after flushing the cache
        static::$availableRelations[static::class] = [];
    }

    // a method to register the model as cacheable in the connection
    public function registerAsCacheable()
    {
        // get the connection instance
        $connection = $this->getConnection();

        // check if the connection is an instance of CacheConnection
        if ($connection instanceof CacheConnection) {
            // get the model class name
            $modelClass = $this->getMorphClass();

            // add the model class name to the cacheableModels array of the connection
            $connection->cacheableModels[] = $modelClass;
        }
    }


    /**
     * Available relationships for the model.
     *
     * @var array
     */
    protected static array $availableRelations = [];

    /**
     * Gets the list of available relations for this model
     * and stores it in the variable for future use.
     *
     * @return array
     */
    public static function getAvailableRelations(): array
    {
        return static::$availableRelations[static::class] ?? static::setAvailableRelations(
                array_reduce(
                    (new ReflectionClass(static::class))->getMethods(ReflectionMethod::IS_PUBLIC),
                    function ($result, ReflectionMethod $method) {
                        // If this function has a return type
                        $returnType = (string)$method->getReturnType();

                        // And this function returns a relation
                        if (is_subclass_of($returnType, Relation::class)) {
                            // Add the name of this method to the relations array
                            $relationName = $method->getName();
                            $relationName = str_replace('_', ' ', $relationName);
                            $relationName = Str::plural(Str::snake($relationName));
                            $relationName = str_replace(' ', '_', $relationName);
                            $result = array_merge($result, [$relationName => $returnType]);
                        }

                        return $result;
                    },
                    []
                )
            );
    }

    /**
     * Stores relationships for future use.
     *
     * @param  array  $relations
     * @return array
     */
    public static function setAvailableRelations(array $relations)
    {
        static::$availableRelations[static::class] = $relations;

        return $relations;
    }

}
