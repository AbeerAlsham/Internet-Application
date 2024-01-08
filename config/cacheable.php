<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Query Cache Enable
    |--------------------------------------------------------------------------
    |
    | This option controls enabling the cache functionality for select queries
    |
    */

    'enable' => true,

    /*
    |--------------------------------------------------------------------------
    | Cache Relations
    |--------------------------------------------------------------------------
    |
    | This option controls the cache functionality for relations accessed
    | by reflection in the model that using trait Cacheable
    | this would be benefit when production to set value to 'true'
    |
    */

    'cache_relations' => env('CACHE_RELATIONS', false),
];
