<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeePortalAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->get('employee_logged_in', false)) {
            return redirect()
                ->route('login')
                ->with('error', 'Please login to access the employee portal.');
        }

        return $next($request);
    }
}
