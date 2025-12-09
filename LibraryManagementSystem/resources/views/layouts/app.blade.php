<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Library System')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Tahoma, "Segoe UI", sans-serif;
            background-color: #f5f7fb;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            background-color: #111827;
            color: #e5e7eb;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 18px;
            font-weight: 700;
            padding: 0 20px 20px 20px;
            border-bottom: 1px solid #1f2937;
            margin-bottom: 10px;
        }

        .nav-section-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            padding: 10px 20px 4px 20px;
        }

        .nav-link {
            display: block;
            padding: 10px 20px;
            font-size: 14px;
            color: #e5e7eb;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .nav-link:hover {
            background-color: #1f2937;
            color: #ffffff;
        }

        .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
        }

        .main {
            flex: 1;
            padding: 20px 24px;
        }

        .page-header {
            margin-bottom: 18px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .page-header p {
            font-size: 13px;
            color: #6b7280;
        }

        .card {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 16px 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            margin-bottom: 16px;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .form-group {
            flex: 1;
        }

        label {
            display: block;
            font-size: 12px;
            margin-bottom: 2px;
            color: #4b5563;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 6px 8px;
            font-size: 13px;
            border-radius: 4px;
            border: 1px solid #d1d5db;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 11px;
            border-radius: 999px;
        }

        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #e5e7eb; color: #374151; }

        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 12px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }

        @media (max-width: 900px) {
            .grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .sidebar { display: none; }
            body { flex-direction: column; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>📚 Library Management System</h2>

        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Records</div>
            <a href="{{ route('books.index') }}"
               class="nav-link {{ request()->is('books*') ? 'active' : '' }}">
                📘 Books
            </a>
            <a href="{{ route('students.index') }}"
               class="nav-link {{ request()->is('students*') ? 'active' : '' }}">
                👥 Students
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Transactions</div>
            <a href="{{ route('borrow-return.index') }}"
               class="nav-link {{ request()->is('borrow-return*') ? 'active' : '' }}">
                🔄 Borrow / Return
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Reports</div>
            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->is('reports*') ? 'active' : '' }}">
                📑 Reports
            </a>
        </div>
    </aside>

    <main class="main">
        @yield('content')
    </main>
</body>
</html>
