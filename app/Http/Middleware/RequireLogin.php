<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $req, Closure $next): Response
    {
        if (! $req->session()->has('auth_id')) {
            return to_route("login");
        }

        return $next($req);
    }
}
