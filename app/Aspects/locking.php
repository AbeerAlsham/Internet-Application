<?php

namespace App\Aspects;

use AhmadVoid\SimpleAOP\Aspect;

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
class locking implements Aspect
{
private string $message ;
    // The constructor can accept parameters for the attribute
    public function __construct()
    {
    
    }

    public function executeBefore($request, $controller, $method)
    {
     var_dump('before');
     
    }

    public function executeAfter($request, $controller, $method, $response)
    {
     var_dump('after');
    }

    public function executeException($request, $controller, $method, $exception)
    {
        // TODO: Implement executeException() method.
    }
}
