<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()->role !== 'admin'){
            return response()->json([
                'success'=>false,
                'message'=>'You are not an admin'
            ], 403); // HTTP status 403 Forbidden
        }
        return $next($request);
    }
}
