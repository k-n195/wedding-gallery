<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsPhotographer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->isPhotographer()) {
            abort(403);
        }

        return $next($request);
    }
}
