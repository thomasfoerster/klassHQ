<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class DebugMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::debug('Request URL: ' . $request->fullUrl());
        Log::debug('Request Method: ' . $request->method());
        Log::debug('Request Data: ' . json_encode($request->all()));
        
        $response = $next($request);
        
        Log::debug('Session Data: ' . json_encode(session()->all()));
        
        Log::debug('Flash Data: ' . json_encode(session()->get('_flash')));
        
        return $response;
    }
}
