<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BE20 Employee Portal')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; color: #1f2937; }
        .container { max-width: 760px; margin: 40px auto; background: white; padding: 28px; border-radius: 12px; box-shadow: 0 2px 12px #0001; }
        label { display: block; margin: 14px 0 6px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 6px; }
        button, .button { display: inline-block; background: #2563eb; color: white; padding: 10px 15px; border: 0; border-radius: 6px; cursor: pointer; text-decoration: none; margin-top: 12px; }
        .success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 12px; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 12px; }
        .field-error { color: #b91c1c; font-size: .9rem; margin-top: 5px; }
        .muted { color: #64748b; font-size: .92rem; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <h1>BE20 Employee Portal</h1>
        @if(session('portal_authenticated'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
