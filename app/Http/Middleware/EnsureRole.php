<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check() || Auth::user()->role !== $role) {
            $loginRoute = $role === 'kasir' ? 'kasir.login' : 'tenant.login';
            return redirect()->route($loginRoute);
        }

        return $next($request);
    }
}
