<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role !== 'staff') {
            return response()->json([
                'success' => false,
                'message' => 'You are not a staff member'
            ], 403);
        }

        return $next($request);
    }
}
