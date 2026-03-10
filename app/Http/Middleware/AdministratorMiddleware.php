<?php
// app/Http/Middleware/AdministratorMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministratorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'Administrator') {
            return $next($request);
        }

        return redirect('/dashboard')->with('error', 'Unauthorized access. Administrator privileges required.');
    }
}
