<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | AlertMe!' : 'AlertMe! Admin' }}</title>
    <style>
        :root {
            --bg: #eef3f7;
            --panel: #ffffff;
            --ink: #18212f;
            --muted: #697586;
            --line: #dbe4ea;
            --brand: #0756aa;
            --brand-dark: #042f6f;
            --brand-soft: #e6f2ff;
            --accent: #ff8a00;
            --accent-soft: #fff3dc;
            --danger: #b42318;
            --danger-soft: #fff1f0;
            --violet: #6d5dfc;
            --shadow: 0 18px 45px rgba(15, 23, 42, .08);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at top left, rgba(15, 118, 110, .14), transparent 30%),
                linear-gradient(180deg, #f8fbfd 0%, var(--bg) 100%);
            color: var(--ink);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .app-shell { min-height: 100vh; }
        .header {
            background: rgba(255, 255, 255, .82);
            border-bottom: 1px solid rgba(219, 228, 234, .9);
            backdrop-filter: blur(18px);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .header-inner {
            align-items: center;
            display: flex;
            gap: 22px;
            justify-content: space-between;
            margin: 0 auto;
            max-width: 1180px;
            padding: 16px 22px;
        }
        .brand {
            align-items: center;
            display: flex;
            gap: 12px;
            font-weight: 900;
        }
        .brand-mark {
            align-items: center;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: inline-flex;
            height: 38px;
            justify-content: center;
            overflow: hidden;
            padding: 3px;
            width: 38px;
        }
        .brand-mark img { display: block; height: 100%; width: 100%; }
        .brand small { color: var(--muted); display: block; font-size: 12px; font-weight: 700; margin-top: 2px; }
        .nav { align-items: center; display: flex; gap: 8px; }
        .nav a {
            border-radius: 8px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
            padding: 10px 14px;
        }
        .nav a:hover, .nav a.active { background: var(--brand-soft); color: var(--brand-dark); }
        .main {
            margin: 0 auto;
            max-width: 1180px;
            padding: 30px 22px 48px;
        }
        .topbar {
            align-items: flex-end;
            display: flex;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        h1 { font-size: clamp(26px, 4vw, 38px); letter-spacing: 0; line-height: 1.05; margin: 0; }
        h2 { font-size: 18px; margin: 0 0 16px; }
        h3 { font-size: 15px; margin: 0; }
        .subtitle { color: var(--muted); margin: 8px 0 0; max-width: 640px; }
        .grid { display: grid; gap: 18px; }
        .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .content-grid { align-items: start; grid-template-columns: minmax(0, 1fr) 340px; }
        .panel, .stat-card {
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(219, 228, 234, .95);
            border-radius: 8px;
            box-shadow: var(--shadow);
            padding: 20px;
        }
        .stat-card {
            overflow: hidden;
            position: relative;
        }
        .stat-card:after {
            background: var(--brand-soft);
            border-radius: 999px;
            content: "";
            height: 86px;
            position: absolute;
            right: -34px;
            top: -36px;
            width: 86px;
        }
        .stat-card.orange:after { background: var(--accent-soft); }
        .stat-card.violet:after { background: #ece9ff; }
        .stat-card span { color: var(--muted); display: block; font-size: 13px; font-weight: 800; }
        .stat-card strong { display: block; font-size: 36px; line-height: 1; margin-top: 12px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .button {
            align-items: center;
            background: var(--brand);
            border: 0;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            font-size: 14px;
            font-weight: 900;
            justify-content: center;
            min-height: 42px;
            padding: 10px 15px;
        }
        .button.secondary { background: #e8eff3; color: var(--ink); }
        .button.danger { background: var(--danger); }
        .button:hover { background: var(--brand-dark); }
        .button.secondary:hover { background: #d8e3e9; }
        .button.danger:hover { background: #8f1d14; }
        .table-wrap { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid var(--line); padding: 14px 10px; text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 12px; letter-spacing: .04em; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        .badge {
            background: var(--brand-soft);
            border-radius: 999px;
            color: var(--brand-dark);
            display: inline-block;
            font-size: 12px;
            font-weight: 900;
            padding: 6px 10px;
            white-space: nowrap;
        }
        .description { max-width: 360px; }
        .muted { color: var(--muted); }
        .alert, .errors {
            border-radius: 8px;
            margin-bottom: 18px;
            padding: 13px 15px;
        }
        .alert { background: #e8f7ed; border: 1px solid #b7e1c4; color: #14532d; }
        .errors { background: var(--danger-soft); border: 1px solid #ffccc7; color: var(--danger); }
        .form-grid { display: grid; gap: 16px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .form-row { display: grid; gap: 7px; }
        .form-row.full { grid-column: 1 / -1; }
        label { color: #344250; font-size: 13px; font-weight: 900; }
        input, select, textarea {
            background: #fbfdfe;
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--ink);
            font: inherit;
            padding: 12px 13px;
            width: 100%;
        }
        .radio-group { display: grid; gap: 8px; }
        .radio-option {
            align-items: center;
            background: #fbfdfe;
            border: 1px solid var(--line);
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            gap: 10px;
            min-height: 44px;
            padding: 10px 12px;
        }
        .radio-option input { flex: 0 0 auto; width: auto; }
        .radio-option span { font-size: 14px; font-weight: 800; }
        .radio-option:has(input:checked) {
            background: var(--brand-soft);
            border-color: var(--brand);
            color: var(--brand-dark);
        }
        input:focus, select:focus, textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, .12);
            outline: 0;
        }
        textarea { min-height: 130px; resize: vertical; }
        .inline-form { display: inline; }
        .pagination { margin-top: 18px; }
        .pagination nav > div:first-child { display: none; }
        .bar-list { display: grid; gap: 14px; }
        .bar-row { display: grid; gap: 7px; }
        .bar-label { align-items: center; display: flex; font-size: 13px; font-weight: 900; justify-content: space-between; }
        .bar-track { background: #e8eff3; border-radius: 999px; height: 10px; overflow: hidden; }
        .bar-fill { background: linear-gradient(90deg, var(--brand), var(--accent)); border-radius: inherit; height: 100%; min-width: 6px; }
        .trend { align-items: end; display: grid; gap: 10px; grid-template-columns: repeat(7, minmax(28px, 1fr)); min-height: 170px; }
        .trend-item { display: grid; gap: 8px; justify-items: center; }
        .trend-bar { background: linear-gradient(180deg, var(--accent), var(--brand)); border-radius: 8px 8px 3px 3px; min-height: 8px; width: 100%; }
        .trend-label { color: var(--muted); font-size: 11px; font-weight: 800; }
        .category-list { display: grid; gap: 10px; margin-top: 16px; }
        .category-item {
            align-items: center;
            background: #f8fbfd;
            border: 1px solid var(--line);
            border-radius: 8px;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            padding: 10px 12px;
        }
        .split-header { align-items: center; display: flex; gap: 12px; justify-content: space-between; margin-bottom: 16px; }
        @media (max-width: 900px) {
            .header-inner, .topbar { align-items: flex-start; flex-direction: column; }
            .nav { width: 100%; }
            .nav a { flex: 1; text-align: center; }
            .stats, .content-grid, .form-grid { grid-template-columns: 1fr; }
            .main { padding: 22px 16px 38px; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <header class="header">
            <div class="header-inner">
                <a class="brand" href="{{ route('dashboard') }}">
                    <span class="brand-mark">
                        <img src="{{ asset('alertme-logo.svg') }}" alt="AlertMe! logo">
                    </span>
                    <span>
                        AlertMe!
                        <small>Admin Control Panel</small>
                    </span>
                </a>
                <nav class="nav">
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('hazards.index') || request()->routeIs('hazards.create') || request()->routeIs('hazards.edit') ? 'active' : '' }}" href="{{ route('hazards.index') }}">Hazard Report List</a>
                    <a class="{{ request()->routeIs('hazards.categories') ? 'active' : '' }}" href="{{ route('hazards.categories') }}">Categories List</a>
                </nav>
            </div>
        </header>

        <main class="main">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="errors">
                    <strong>Please check this:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
