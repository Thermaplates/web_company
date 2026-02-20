<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0a;
            --surface: #141414;
            --line: #2a2a2a;
            --text: #f2f2f2;
            --muted: #aaaaaa;
            --accent: #f3f3f3;
            --danger: #b63a3a;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: radial-gradient(circle at 14% -10%, rgba(255, 255, 255, 0.1), transparent 33%), var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            border-right: 1px solid var(--line);
            padding: 1.2rem;
            background: rgba(5, 5, 5, 0.95);
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            letter-spacing: 0.07em;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .nav-list {
            list-style: none;
            display: grid;
            gap: 0.45rem;
            margin-bottom: 1.2rem;
        }

        .nav-list a {
            display: block;
            padding: 0.62rem 0.72rem;
            border-radius: 10px;
            text-decoration: none;
            color: var(--muted);
            border: 1px solid transparent;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .nav-list a:hover {
            color: var(--text);
            border-color: var(--line);
            background: rgba(255, 255, 255, 0.04);
        }

        .nav-list a.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #111;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid var(--line);
            color: var(--text);
            padding: 0.62rem 0.72rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            text-align: left;
        }

        .logout-btn:hover {
            border-color: var(--danger);
            color: #ffb6b6;
        }

        .main {
            padding: 1.5rem;
        }

        .topbar {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0.9rem 1rem;
            margin-bottom: 1.2rem;
            background: rgba(255, 255, 255, 0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .page {
            border: 1px solid var(--line);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            padding: 1.2rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            gap: 1rem;
        }

        .admin-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            text-transform: uppercase;
        }

        .text-muted { color: var(--muted); font-size: 0.9rem; }

        .btn {
            display: inline-block;
            border: 1px solid var(--accent);
            background: var(--accent);
            color: #111;
            padding: 0.55rem 0.95rem;
            border-radius: 999px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .btn-secondary {
            background: transparent;
            border-color: var(--line);
            color: var(--text);
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .stat-card {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.02);
        }

        .stat-card strong { font-size: 1.8rem; display: block; margin: 0.4rem 0 1rem; }

        .table-wrap {
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .admin-table th, .admin-table td {
            border-bottom: 1px solid var(--line);
            padding: 0.75rem 0.85rem;
            text-align: left;
            font-size: 0.88rem;
            vertical-align: top;
        }

        .admin-table th { color: var(--muted); text-transform: uppercase; font-size: 0.78rem; letter-spacing: 0.06em; }
        .admin-table tr:last-child td { border-bottom: none; }

        .actions-inline {
            display: flex;
            gap: 0.4rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-panel {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 1rem;
        }

        .field { margin-bottom: 0.9rem; }
        .field label { display: block; margin-bottom: 0.3rem; font-size: 0.88rem; font-weight: 600; }
        .field input, .field textarea, .field select {
            width: 100%;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            background: #0d0d0d;
            color: var(--text);
            padding: 0.58rem 0.65rem;
            font-family: inherit;
        }
        .field small { color: var(--muted); font-size: 0.78rem; }

        .checkbox-row label { display: inline-flex; align-items: center; gap: 0.5rem; }
        .checkbox-row input { width: auto; }

        .alert-success, .alert-error {
            margin-bottom: 1rem;
            border-radius: 10px;
            padding: 0.7rem 0.85rem;
        }
        .alert-success { border: 1px solid #2f6f48; background: rgba(47, 111, 72, 0.2); }
        .alert-error { border: 1px solid #7f3030; background: rgba(127, 48, 48, 0.2); }

        .pagination {
            display: flex;
            gap: 0.45rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            color: var(--text);
            text-decoration: none;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
            font-size: 0.85rem;
        }

        .pagination .active {
            background: var(--accent);
            border-color: var(--accent);
            color: #111;
        }

        .preview-image {
            width: 160px;
            border-radius: 10px;
            border: 1px solid var(--line);
            margin-top: 0.5rem;
        }

        @media (max-width: 980px) {
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar {
                position: static;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid var(--line);
            }
            .admin-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="brand">ZBS Admin</div>
            <ul class="nav-list">
                <li><a href="{{ route('admin.dashboard') }}" class="@if(Route::currentRouteName() === 'admin.dashboard') active @endif">Dashboard</a></li>
                <li><a href="{{ route('admin.games.index') }}" class="@if(str_starts_with(Route::currentRouteName() ?? '', 'admin.games.')) active @endif">Games</a></li>
                <li><a href="{{ route('admin.news.index') }}" class="@if(str_starts_with(Route::currentRouteName() ?? '', 'admin.news.')) active @endif">News</a></li>
                <li><a href="{{ route('admin.stories.index') }}" class="@if(str_starts_with(Route::currentRouteName() ?? '', 'admin.stories.')) active @endif">Stories</a></li>
                <li><a href="{{ route('admin.team-members.index') }}" class="@if(str_starts_with(Route::currentRouteName() ?? '', 'admin.team-members.')) active @endif">Team</a></li>
                <li><a href="{{ route('admin.settings.hero.edit') }}" class="@if(str_starts_with(Route::currentRouteName() ?? '', 'admin.settings.')) active @endif">Hero Settings</a></li>
            </ul>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </aside>

        <main class="main">
            <div class="topbar">
                <p><strong>Admin Panel</strong></p>
                <p class="text-muted">{{ auth()->user()->email ?? '' }}</p>
            </div>
            <div class="page">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>

