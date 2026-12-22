@extends('layouts.app')

@section('title', 'Login - BE20')

@section('content')
    <h2>Employee Login</h2>
    <p class="muted">Demo portal access. Use an active employee code to sign in.</p>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <label for="employee_code">Employee Code</label>
        <input id="employee_code" name="employee_code" value="{{ old('employee_code', 'EMP-0001') }}" required>
        @error('employee_code') <div class="field-error">{{ $message }}</div> @enderror

        <label for="role">Demo Role</label>
        <select id="role" name="role" required>
            <option value="employee" @selected(old('role') === 'employee')>Employee</option>
            <option value="admin" @selected(old('role') === 'admin')>Admin (demo only)</option>
        </select>
        @error('role') <div class="field-error">{{ $message }}</div> @enderror

        <button type="submit">Log In</button>
    </form>

    <hr>
    <p><strong>Active account:</strong> EMP-0001</p>
    <p><strong>Inactive account:</strong> EMP-0002 (use this to test inactive access)</p>
    <p class="muted">The role selector is only for demonstrating middleware. Never allow users to choose their own admin role in a real application.</p>
@endsection
