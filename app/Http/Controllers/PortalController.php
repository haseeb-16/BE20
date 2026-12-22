<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'exists:employees,employee_code'],
            'role' => ['required', 'in:employee,admin'],
        ], [
            'employee_code.exists' => 'The employee code was not found.',
        ]);

        $employee = Employee::where('employee_code', $validated['employee_code'])->firstOrFail();

        if (! $employee->is_active) {
            return back()->withInput()->with('error', 'This employee account is inactive.');
        }

        // DEMO ONLY: role is selected on the login form to demonstrate middleware.
        // A real application must derive admin permissions from trusted server-side accounts.
        $request->session()->regenerate();
        $request->session()->put([
            'portal_authenticated' => true,
            'employee_id' => $employee->id,
            'is_admin' => $validated['role'] === 'admin',
        ]);

        return redirect()->route('portal')->with('success', 'Welcome, '.$employee->name.'!');
    }

    public function portal(Request $request): View
    {
        $employee = $request->attributes->get('portalEmployee');

        return view('portal.index', compact('employee'));
    }

    public function storeNote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:250'],
        ]);

        $request->session()->flash('portal_note', $validated['note']);

        return redirect()->route('portal')->with('success', 'Your temporary note was saved in the session.');
    }

    public function adminDashboard(): View
    {
        return view('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
