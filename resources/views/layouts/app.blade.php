{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Kuchex Laundry')</title>
    <style>
        :root {
            --bg: #f4efe7;
            --brand: #0f766e;
            --brand-dark: #0a5c56;
            --brand-2: #c85c2e;
            --text: #1f2a2e;
            --muted: #617177;
            --line: #e6ddd2;
            --card: rgba(255,255,255,0.92);
            --shadow: 0 4px 20px rgba(17,24,39,.10);
            --danger: #dc2626;
            --success: #16a34a;
            --warn: #d97706;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background: linear-gradient(160deg, #f8f2ea, #e7efe9);
            min-height: 100vh;
            color: var(--text);
        }
        /* Navbar */
        .navbar {
            background: var(--brand);
            color: #fff;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            box-shadow: 0 2px 12px rgba(0,0,0,.2);
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 10px;
            font-size: 1.2rem; font-weight: 800; letter-spacing: -.02em; color: #fff; text-decoration: none;
        }
        .navbar-nav { display: flex; align-items: center; gap: 4px; }
        .nav-link {
            color: rgba(255,255,255,.85);
            text-decoration: none; padding: 8px 12px; border-radius: 8px;
            font-size: .85rem; font-weight: 600; transition: background .15s;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,.15); color: #fff; }
        .nav-badge {
            background: var(--brand-2);
            color: #fff; font-size: .7rem; font-weight: 800;
            padding: 2px 7px; border-radius: 999px; margin-left: 4px;
        }
        .btn-logout {
            background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.3);
            color: #fff; padding: 7px 14px; border-radius: 8px;
            font-size: .85rem; font-weight: 700; cursor: pointer;
        }
        .btn-logout:hover { background: rgba(255,255,255,.25); }
        /* Main */
        .main { max-width: 1200px; margin: 0 auto; padding: 24px; }
        /* Alerts */
        .alert {
            padding: 12px 16px; border-radius: 12px; margin-bottom: 18px;
            font-size: .9rem; font-weight: 600;
        }
        .alert-success { background: #dcfce7; color: #14532d; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fee2e2; color: #7f1d1d; border: 1px solid #fecaca; }
        /* Cards */
        .card {
            background: var(--card); border: 1px solid var(--line);
            border-radius: 18px; box-shadow: var(--shadow); padding: 24px;
        }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
        }
        .card-title { font-size: 1.2rem; font-weight: 800; }
        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px; border-radius: 10px; font-size: .875rem;
            font-weight: 700; cursor: pointer; text-decoration: none;
            border: none; transition: opacity .15s, transform .1s;
        }
        .btn:hover { opacity: .88; }
        .btn:active { transform: scale(.97); }
        .btn-primary  { background: var(--brand); color: #fff; }
        .btn-danger   { background: var(--danger); color: #fff; }
        .btn-warning  { background: var(--warn); color: #fff; }
        .btn-ghost    { background: transparent; border: 1px solid var(--line); color: var(--text); }
        .btn-sm       { padding: 6px 12px; font-size: .8rem; border-radius: 8px; }
        /* Table */
        .table { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .table th {
            text-align: left; padding: 10px 14px;
            background: rgba(15,118,110,.07); font-size: .78rem;
            text-transform: uppercase; letter-spacing: .05em; color: #375156;
            border-bottom: 1px solid var(--line);
        }
        .table td { padding: 12px 14px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        .table tr:last-child td { border-bottom: 0; }
        .table tr:hover td { background: rgba(15,118,110,.03); }
        /* Form */
        .form-group { display: grid; gap: 6px; margin-bottom: 16px; }
        .form-label { font-size: .85rem; font-weight: 700; color: #36454a; }
        .form-control {
            width: 100%; border: 1px solid #d8d0c7;
            border-radius: 12px; background: rgba(255,255,255,.6);
            padding: 10px 14px; font-size: .9rem; color: var(--text);
            font-family: inherit; outline: none; transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(15,118,110,.12);
        }
        .is-invalid { border-color: var(--danger) !important; }
        .invalid-feedback { color: var(--danger); font-size: .8rem; font-weight: 600; }
        /* Badge */
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 999px;
            font-size: .75rem; font-weight: 700;
        }
        .badge-green  { background: #dcfce7; color: #14532d; }
        .badge-red    { background: #fee2e2; color: #7f1d1d; }
        .badge-blue   { background: #dbeafe; color: #1e3a8a; }
        .badge-orange { background: #ffedd5; color: #7c2d12; }
        /* Grid */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        @media (max-width: 768px) {
            .grid-2, .grid-4 { grid-template-columns: 1fr; }
            .navbar-nav .nav-link span { display: none; }
        }
        /* Stat card */
        .stat-card {
            background: var(--card); border: 1px solid var(--line);
            border-radius: 16px; padding: 20px; box-shadow: var(--shadow);
        }
        .stat-label { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); font-weight: 700; }
        .stat-value { font-size: 2rem; font-weight: 800; margin: 6px 0 2px; }
        /* Pagination */
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 20px; }
        .pagination a, .pagination span {
            padding: 7px 13px; border-radius: 8px; font-size: .82rem;
            font-weight: 700; text-decoration: none;
            border: 1px solid var(--line); color: var(--text);
        }
        .pagination .active span { background: var(--brand); color: #fff; border-color: var(--brand); }
        /* Search bar */
        .search-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .search-bar .form-control { max-width: 280px; }
        select.form-control { cursor: pointer; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        🧺 <span>Kuchex Laundry</span>
    </a>
    <div class="navbar-nav">
        <a href="{{ route('dashboard') }}"  class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>Dashboard</span></a>
        <a href="{{ route('layanan.index') }}" class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}"><span>Layanan</span></a>
        <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}"><span>Pelanggan</span></a>
        <a href="{{ route('cart.index') }}" class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
            🛒 <span>Keranjang</span>
            @php $cartCount = Cart::getContent()->count(); @endphp
            @if($cartCount > 0)<span class="nav-badge">{{ $cartCount }}</span>@endif
        </a>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Keluar</button>
    </form>
</nav>

<main class="main">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
