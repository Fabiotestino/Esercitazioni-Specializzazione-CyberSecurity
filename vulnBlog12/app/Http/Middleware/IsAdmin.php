<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Allow the request only if the authenticated user is an admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::user()?->isAdmin()) {
            return redirect()->route('home')->with('message', 'Not authorized');
        }

        return $next($request);
    }
}
