@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h2>Admin Dashboard</h2>
    <p>You reached this page because the <code>admin</code> middleware allowed the request.</p>
    <a class="button" href="{{ route('portal') }}">Back to Employee Portal</a>
@endsection
