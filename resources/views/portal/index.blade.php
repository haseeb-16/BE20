@extends('layouts.app')

@section('title', 'Employee Portal')

@section('content')
    <h2>Welcome, {{ $employee->name }}</h2>
    <p><strong>Employee code:</strong> {{ $employee->employee_code }}</p>
    <p><strong>Email:</strong> {{ $employee->email }}</p>
    <p><strong>Department:</strong> {{ $employee->department->name }}</p>
    <p><strong>Designation:</strong> {{ $employee->designation->title }}</p>
    <p><strong>Status:</strong> {{ $employee->is_active ? 'Active' : 'Inactive' }}</p>

    <hr>
    <h3>Temporary session note</h3>
    @if(session('portal_note'))
        <p class="success">Saved note: {{ session('portal_note') }}</p>
    @endif
    <form method="POST" action="{{ route('portal.note') }}">
        @csrf
        <label for="note">Note (maximum 250 characters)</label>
        <textarea id="note" name="note" rows="3" required>{{ old('note') }}</textarea>
        @error('note') <div class="field-error">{{ $message }}</div> @enderror
        <button type="submit">Save Note</button>
    </form>

    @if(session('is_admin'))
        <p><a class="button" href="{{ route('admin.dashboard') }}">Open Admin Dashboard</a></p>
    @else
        <p class="muted">You are signed in with the employee role. Admin dashboard is restricted.</p>
    @endif
@endsection
