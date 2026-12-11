<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route middleware: `role:admin` or `role:admin,staff`.
 * Lets the request through when the user has any of the listed roles.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasRole(...$roles)) {
            abort(Response::HTTP_FORBIDDEN, 'You do not have access to this page.');
        }

        return $next($request);
    }
}
