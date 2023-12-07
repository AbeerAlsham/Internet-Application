<?php

namespace App\Aspects;

use AhmadVoid\SimpleAOP\Aspect;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
class SyncUser implements Aspect
{

    // The constructor can accept parameters for the attribute
    public function __construct(
        public $fieldName = 'user_id'
    )
    {

    }

    public function executeBefore($request, $controller, $method)
    {
        // Get the user who sent the request
        $user = $request->user();

        // Replace the user_id parameter with the user's id
        $request->merge([$this->fieldName => $user->id]);
    }

    public function executeAfter($request, $controller, $method, $response)
    {
        // TODO: Implement executeAfter() method.
    }

    public function executeException($request, $controller, $method, $exception)
    {
        // TODO: Implement executeException() method.
    }
}
