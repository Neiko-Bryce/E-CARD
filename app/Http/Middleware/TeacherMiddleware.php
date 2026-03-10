<?php
// app/Http/Middleware/TeacherMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && (auth()->user()->role === 'Teacher' || auth()->user()->role === 'Administrator')) {
            return $next($request);
        }

        return redirect('/dashboard')->with('error', 'Unauthorized access. Teacher privileges required.');
    }
}
