<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (
            auth()->check() &&
            auth()->user()->isGovernanceCouncilMember()
        ) {
            return $next($request);
        }

        abort(403, 'Unauthorized audit access.');
    }
}