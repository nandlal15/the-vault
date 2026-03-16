<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request; 
use Illuminate\Routing\Middleware\ThrottleRequests as BaseThrottleRequests;
 
class CustomThrottleRequests extends BaseThrottleRequests
{
    protected function buildResponse($key, $maxAttempts)
    {
        $retryAfter = $this->limiter->availableIn($key);
        dd($retryAfter);
 
        return response()->json([
            'success'     => false,
            'message'     => $retryAfter
                ? "Too many requests. Please try again in {$retryAfter} seconds."
                : 'Too many requests. Please wait a moment and try again.',
            'retry_after' => $retryAfter
        ], 429);
    }
}
