<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Management</title>
    <style>
        /* Minimal built-in styles so no npm/vite build is needed. */
        * { box-sizing: border-box; }
        body { font-family: -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; margin: 0; background: #f4f5f7; color: #1f2937; }
        header { background: #1f2937; color: #fff; padding: 12px 24px; display: flex; align-items: center; gap: 16px; }
        header h1 { font-size: 18px; margin: 0; }
        nav a { color: #d1d5db; text-decoration: none; margin-right: 16px; font-size: 14px; }
        nav a:hover, nav a.active { color: #fff; }
        main { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #f9fafb; font-weight: 600; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 4px; }
        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #fff;
        }
        .required { color: #dc2626; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; border: 0; font-size: 14px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #1f2937; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-sm { padding: 4px 10px; font-size: 13px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .flash { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .errors { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .errors ul { margin: 4px 0 0 18px; padding: 0; }
        .form-row { margin-bottom: 8px; }
        .row-actions form { display: inline; }
        .muted { color: #6b7280; font-size: 13px; }
        .neg { color: #dc2626; }
        .pos { color: #166534; }
    </style>
</head>
<body>
    <header>
        <h1>Inventory Management</h1>
        <nav>
            {{-- Simple top nav so every screen the task requires is one click away. --}}
            <a href="{{ route('manage.index') }}" class="{{ request()->routeIs('manage.*') ? 'active' : '' }}">Manage</a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a>
            <a href="{{ route('materials.index') }}" class="{{ request()->routeIs('materials.*') ? 'active' : '' }}">Materials</a>
            <a href="{{ route('inwards.index') }}" class="{{ request()->routeIs('inwards.*') ? 'active' : '' }}">Inward / Outward</a>
        </nav>
    </header>
    <main>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                Please fix the following:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
