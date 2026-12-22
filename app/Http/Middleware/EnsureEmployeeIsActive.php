<?php

namespace App\Http\Middleware;

use App\Models\Employee;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $employee = Employee::find($request->session()->get('employee_id'));

        if (! $employee || ! $employee->is_active) {
            $request->session()->forget(['portal_authenticated', 'employee_id', 'is_admin']);
            return redirect()->route('login')->with('error', 'This employee account is inactive or unavailable.');
        }

        $request->attributes->set('portalEmployee', $employee);

        return $next($request);
    }
}
