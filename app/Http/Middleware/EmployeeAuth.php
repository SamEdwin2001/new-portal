<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EmployeeAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('employee')->check()) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
