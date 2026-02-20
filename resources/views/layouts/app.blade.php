<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Zero Brain Studio - Indie Game Developer')</title>
    @if(!empty($navbarMiniLogo))
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $navbarMiniLogo) }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $navbarMiniLogo) }}">
    @endif
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #060606;
            --bg-soft: #0e0e0e;
            --surface: #141414;
            --surface-hover: #1b1b1b;
            --line: #2a2a2a;
            --line-strong: #444444;
            --text: #f4f4f4;
            --text-muted: #a6a6a6;
            --primary-color: #f3f3f3;
            --accent: #ffffff;
            --radius: 18px;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(circle at 12% -8%, rgba(255, 255, 255, 0.1) 0%, transparent 34%),
                radial-gradient(circle at 85% 10%, rgba(255, 255, 255, 0.08) 0%, transparent 30%),
                var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        nav {
            background: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
            padding: 0.8rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        nav.navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            gap: 3rem;
            flex-direction: row;
            width: 100%;
            min-height: 60px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: var(--accent);
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.45rem;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            flex-shrink: 0;
            line-height: 1;
        }

        .nav-brand:hover {
            opacity: 0.85;
        }

        .nav-brand-logo {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--accent) 0%, rgba(255, 255, 255, 0.9) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            color: #000;
            font-size: 1.1rem;
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.14);
            transition: all 0.3s ease;
        }

        .nav-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
            display: block;
        }

        .nav-brand:hover .nav-brand-logo {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(255, 255, 255, 0.18);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 0.5rem;
            justify-content: flex-end;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            line-height: 1;
        }

        .nav-links a:hover {
            color: var(--text);
            border-color: var(--line-strong);
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-1px);
        }

        .nav-links a.active {
            color: #000;
            background: var(--primary-color);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(243, 243, 243, 0.2);
        }

        .hero {
            background:
                radial-gradient(circle at 12% 50%, rgba(255, 255, 255, 0.12) 0%, transparent 35%),
                linear-gradient(180deg, #0e0e0e 0%, #070707 100%);
            padding: 10rem 2rem 12rem;
            text-align: center;
            border-bottom: 1px solid var(--line);
            position: relative;
            overflow: hidden;
            min-height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: auto auto -140px 50%;
            width: 540px;
            height: 250px;
            transform: translateX(-50%);
            background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.14), transparent 72%);
            filter: blur(2px);
        }

        .hero > * {
            position: relative;
            z-index: 1;
        }

        .hero-kicker {
            display: inline-block;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            padding: 0.38rem 0.72rem;
            border: 1px solid var(--line-strong);
            border-radius: 999px;
            margin-bottom: 1rem;
            color: var(--text-muted);
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.45rem, 5vw, 4.2rem);
            margin-bottom: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .hero p {
            font-size: clamp(0.98rem, 2.3vw, 1.16rem);
            color: var(--text-muted);
            max-width: 660px;
            margin: 0 auto;
            font-weight: 500;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        section {
            padding: 7.5rem 0;
        }

        .hero + section {
            padding-top: 13rem;
        }

        section.container {
            padding: 7.5rem 0 10rem;
        }

        section > h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 4vw, 3.1rem);
            text-align: center;
            margin-bottom: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        section > .subtitle {
            text-align: center;
            color: var(--text-muted);
            margin-bottom: 3.8rem;
            font-size: 1rem;
            font-weight: 500;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.4rem;
        }

        .card {
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0));
            border-radius: var(--radius);
            padding: 1.4rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--line);
            overflow: hidden;
            position: relative;
            backdrop-filter: blur(2px);
        }

        .card::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            border: 1px solid transparent;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: var(--line-strong);
            background: linear-gradient(160deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.01));
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }

        .card > * {
            position: relative;
            z-index: 1;
        }

        .card img {
            width: 100%;
            height: 210px;
            border-radius: 12px;
            margin-bottom: 1.2rem;
            object-fit: cover;
            border: 1px solid var(--line);
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.35);
        }

        .card h3 {
            font-size: 1.16rem;
            margin-bottom: 0.65rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .card .role {
            color: var(--text);
            font-weight: 700;
            margin-bottom: 0.8rem;
            font-size: 0.78rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            display: inline-flex;
            gap: 0.35rem;
            align-items: center;
            border: 1px solid var(--line-strong);
            border-radius: 999px;
            padding: 0.28rem 0.7rem;
        }

        .card p {
            color: var(--text-muted);
            font-size: 0.92rem;
            line-height: 1.75;
        }

        .btn {
            display: inline-block;
            padding: 0.72rem 1.6rem;
            background: var(--primary-color);
            color: #050505;
            text-decoration: none;
            border-radius: 999px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--primary-color);
            cursor: pointer;
            font-weight: 700;
            font-size: 0.88rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .btn:hover {
            transform: translateY(-2px);
            background: #ffffff;
            box-shadow: 0 10px 20px rgba(255, 255, 255, 0.12);
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid var(--line-strong);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--surface-hover);
            color: var(--accent);
            border-color: var(--accent);
        }

        .btn-danger {
            background: #a82b2b;
            border-color: #a82b2b;
            color: #fff;
        }

        .btn-danger:hover {
            background: #c03737;
            border-color: #c03737;
            box-shadow: none;
            color: #fff;
        }

        footer {
            background: #050505;
            border-top: 1px solid var(--line);
            padding: 3rem 2rem;
            text-align: center;
            color: var(--text-muted);
            margin-top: 4rem;
        }

        footer p {
            margin: 0.5rem 0;
        }

        footer strong {
            color: var(--text);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.65rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 0.6rem 0.92rem;
            border: 1px solid var(--line-strong);
            color: var(--text);
            text-decoration: none;
            border-radius: 999px;
            transition: all 0.3s ease;
            font-weight: 600;
            min-width: 42px;
            text-align: center;
        }

        .pagination a:hover {
            background: var(--primary-color);
            color: #050505;
            border-color: var(--primary-color);
            transform: translateY(-1px);
        }

        .pagination .active {
            background: var(--primary-color);
            color: #050505;
            border-color: var(--primary-color);
        }

        .cover-fallback {
            width: 100%;
            height: 210px;
            border-radius: 12px;
            border: 1px solid var(--line);
            margin-bottom: 1.2rem;
            background: linear-gradient(145deg, #242424 0%, #151515 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-weight: 700;
            text-align: center;
            padding: 1rem;
        }

        .avatar-fallback {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #2a2a2a, #181818);
            border: 1px solid var(--line-strong);
            color: var(--text);
            font-size: 2rem;
            font-weight: 700;
        }

        .meta-line {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 0.9rem;
        }

        .detail-shell {
            max-width: 900px;
            margin: 0 auto;
        }

        .detail-cover {
            width: 100%;
            border-radius: 14px;
            margin-bottom: 1.8rem;
            max-height: 500px;
            object-fit: cover;
            border: 1px solid var(--line);
            box-shadow: 0 22px 40px rgba(0, 0, 0, 0.38);
        }

        .content-panel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1.6rem;
            margin-bottom: 1.5rem;
        }

        .author-box {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            margin-top: 1rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1.2rem;
        }

        .author-box img {
            width: 86px;
            height: 86px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--line-strong);
            margin: 0;
        }

        .content-prose {
            line-height: 1.9;
            color: var(--text);
            font-size: 1.02rem;
        }

        .content-prose p {
            margin-bottom: 1rem;
            color: #d9d9d9;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 0.85rem;
            margin-top: 1rem;
        }

        .feature-item {
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 0.9rem;
            color: #d8d8d8;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--text-muted);
            padding: 2.4rem 1rem;
            border: 1px dashed var(--line-strong);
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.02);
        }

        .admin-shell {
            max-width: 1180px;
            margin: 3.5rem auto 2.5rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.4rem;
        }

        .admin-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .admin-grid {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(3, 1fr);
            margin-bottom: 1.2rem;
        }

        .admin-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1.2rem;
            background: rgba(255, 255, 255, 0.03);
        }

        .stat-card h3 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .stat-card strong {
            display: block;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .table-wrap {
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.02);
        }

        .table-wrap h3 {
            padding: 1rem 1rem 0;
            font-size: 1rem;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            text-align: left;
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
            font-size: 0.9rem;
        }

        .admin-table th {
            color: var(--text-muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .form-panel {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1.2rem;
            background: rgba(255, 255, 255, 0.03);
        }

        .field {
            margin-bottom: 1rem;
        }

        .field label {
            display: block;
            margin-bottom: 0.35rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            border: 1px solid var(--line-strong);
            border-radius: 10px;
            background: #0d0d0d;
            color: var(--text);
            padding: 0.65rem 0.75rem;
            font-family: inherit;
        }

        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 1px var(--accent);
        }

        .checkbox-row label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-row input {
            width: auto;
        }

        .helper {
            color: var(--text-muted);
            margin-top: 0.3rem;
            display: inline-block;
            font-size: 0.8rem;
        }

        .alert-success,
        .alert-error {
            border-radius: 10px;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            border: 1px solid #2f6f48;
            background: rgba(47, 111, 72, 0.2);
        }

        .alert-error {
            border: 1px solid #7f3030;
            background: rgba(127, 48, 48, 0.2);
        }

        .alert-error ul {
            margin-left: 1rem;
        }

        .actions-inline {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            nav.navbar {
                flex-direction: column;
                gap: 1.2rem;
                align-items: stretch;
            }

            .nav-brand {
                justify-content: flex-start;
                margin-bottom: 0.5rem;
            }

            .nav-links {
                gap: 0.3rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links a {
                padding: 0.5rem 0.9rem;
                font-size: 0.85rem;
            }

            section {
                padding: 5rem 0;
            }

            section > h2 {
                margin-bottom: 0.6rem;
            }

            section > .subtitle {
                margin-bottom: 2.8rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 5rem 1.2rem 4.4rem;
                min-height: 70vh;
            }

            .container {
                padding: 0 1.2rem;
            }

            .author-box {
                flex-direction: column;
                align-items: flex-start;
            }

            .admin-grid,
            .admin-grid-2 {
                grid-template-columns: 1fr;
            }

            .admin-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="navbar">
            <a href="{{ route('home') }}" class="nav-brand">
                <div class="nav-brand-logo">
                    @if(!empty($navbarMiniLogo))
                        <img src="{{ asset('storage/' . $navbarMiniLogo) }}" alt="Zero Brain Studio logo">
                    @else
                        ZBS
                    @endif
                </div>
                ZERO BRAIN STUDIO
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="@if(Route::currentRouteName() === 'home') active @endif">Home</a></li>
                <li><a href="{{ route('games.index') }}" class="@if(Route::currentRouteName() === 'games.index') active @endif">Games</a></li>
                <li><a href="{{ route('about') }}" class="@if(Route::currentRouteName() === 'about') active @endif">About</a></li>
                <li><a href="{{ route('news.index') }}" class="@if(Route::currentRouteName() === 'news.index') active @endif">News</a></li>
                <li><a href="{{ route('stories.index') }}" class="@if(Route::currentRouteName() === 'stories.index') active @endif">Stories</a></li>
            </ul>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Zero Brain Studio. All rights reserved.</p>
            <p style="margin-top: 1rem; font-size: 0.9rem;">Making indie games with passion and creativity</p>
        </div>
    </footer>
</body>
</html>
