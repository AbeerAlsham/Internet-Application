<?php

namespace App\Aspects;
use AhmadVoid\SimpleAOP\Aspect;
use Illuminate\Support\Facades\Cache;

// Aspect to Ensure that only one task is being executed for a method on a server at a time

#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD)]
class AtomicLock implements Aspect
{

    // The constructor can accept parameters for the attribute
    public function __construct(
        public $expiration = 10,
        public $maxAttemptingTime = 5,
        public $key = null
    )
    {

    }

    public function executeBefore($request, $controller, $method)
    {
        // Get or generating a unique key
        $lockKey = $this->key ?? $controller . '_' . $method;

        $lock = Cache::lock($lockKey, $this->expiration);

        // Attempt to acquire the lock for the given number of seconds
        $lock->block($this->maxAttemptingTime);

        // Store the lock instance in the request attributes
        $request->attributes->set('lock', $lock);
    }

    public function executeAfter($request, $controller, $method, $response)
    {
        // Get the lock instance from the request attributes
        $lock = $request->attributes->get('lock');

        // Release the lock
        $lock->release();
    }

    public function executeException($request, $controller, $method, $exception)
    {
        // Get the lock instance from the request attributes
        $lock = $request->attributes->get('lock');

        // Release the lock
        $lock?->release();
    }
}
