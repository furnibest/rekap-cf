<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Cacam Furniture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── TOKENS ─────────────────────────────────────── */
        :root {
            --sidebar-w : 248px;
            --accent    : #4f46e5;   /* indigo-600  */
            --accent-lt : #eef2ff;   /* indigo-50   */
            --accent-txt: #4338ca;   /* indigo-700  */
            --surface   : #ffffff;
            --bg        : #f8fafc;   /* slate-50    */
            --border    : #e2e8f0;   /* slate-200   */
            --text      : #0f172a;   /* slate-900   */
            --text-muted: #64748b;   /* slate-500   */
            --success   : #16a34a;
            --danger    : #dc2626;
            --warning   : #d97706;
            --radius    : 10px;
        }

        /* ── BASE ───────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background : var(--bg);
            color      : var(--text);
            font-size  : 14px;
            margin     : 0;
        }

        /* ── SIDEBAR ────────────────────────────────────── */
        .sidebar {
            width       : var(--sidebar-w);
            min-height  : 100vh;
            background  : #0f172a;
            border-right: none;
            position    : fixed;
            top: 0; left: 0;
            z-index     : 1000;
            display     : flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding    : 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display    : flex;
            align-items: center;
            gap        : 0.625rem;
        }
        .sidebar-brand .brand-icon {
            width           : 34px; height: 34px;
            background      : var(--accent);
            border-radius   : 8px;
            display         : flex;
            align-items     : center;
            justify-content : center;
            color           : #fff;
            font-size       : 16px;
            flex-shrink     : 0;
        }
        .sidebar-brand .brand-name {
            font-weight : 700;
            font-size   : 14px;
            color       : #fff;
            line-height : 1.2;
        }
        .sidebar-brand .brand-sub {
            font-size  : 11px;
            color      : rgba(255,255,255,.45);
            font-weight: 400;
        }
        .sidebar-nav {
            padding : 1rem 0.75rem;
            flex    : 1;
            list-style: none;
            margin  : 0;
        }
        .sidebar-nav .nav-label {
            font-size  : 10px;
            font-weight: 600;
            color      : rgba(255,255,255,.3);
            text-transform: uppercase;
            letter-spacing: .08em;
            padding    : 0.5rem 0.75rem 0.25rem;
            margin-top : 0.5rem;
        }
        .sidebar-nav .nav-link {
            display    : flex;
            align-items: center;
            gap        : 0.625rem;
            padding    : 0.6rem 0.75rem;
            border-radius: 8px;
            color      : rgba(255,255,255,.6);
            font-weight: 500;
            font-size  : 13.5px;
            transition : all 0.15s;
            text-decoration: none;
            margin-bottom: 2px;
        }
        .sidebar-nav .nav-link i { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-nav .nav-link:hover {
            color     : #fff;
            background: rgba(255,255,255,.08);
        }
        .sidebar-nav .nav-link.active {
            color     : #fff;
            background: var(--accent);
            font-weight: 600;
        }
        .sidebar-nav .nav-link.active i { color: #fff; }

        /* ── MAIN ───────────────────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height : 100vh;
            display    : flex;
            flex-direction: column;
        }

        /* ── TOPBAR ─────────────────────────────────────── */
        .topbar {
            background    : var(--surface);
            border-bottom : 1px solid var(--border);
            padding       : 0.875rem 1.75rem;
            display       : flex;
            align-items   : center;
            justify-content: space-between;
            position      : sticky;
            top: 0; z-index: 100;
        }
        .topbar .page-title {
            font-weight: 600;
            font-size  : 15px;
            color      : var(--text);
        }
        .topbar .topbar-right {
            font-size: 12px;
            color    : var(--text-muted);
            display  : flex;
            align-items: center;
            gap      : 0.5rem;
        }

        /* ── CONTENT ────────────────────────────────────── */
        .content-area { padding: 1.75rem; flex: 1; }

        /* ── CARDS ──────────────────────────────────────── */
        .card {
            background   : var(--surface);
            border       : 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow   : 0 1px 2px rgba(0,0,0,.04);
        }
        .card-header {
            background   : var(--surface);
            border-bottom: 1px solid var(--border);
            padding      : 0.875rem 1.25rem;
            font-weight  : 600;
            font-size    : 13.5px;
            border-radius: var(--radius) var(--radius) 0 0 !important;
        }

        /* ── STAT CARDS ─────────────────────────────────── */
        .stat-card {
            border-left: 3px solid var(--accent) !important;
        }
        .stat-card .stat-value {
            font-size  : 1.45rem;
            font-weight: 700;
            color      : var(--text);
            line-height: 1.2;
            margin-top : 0.25rem;
        }

        /* ── BUTTONS ────────────────────────────────────── */
        .btn { font-size: 13px; font-weight: 500; border-radius: 7px; }
        .btn-primary {
            background  : var(--accent);
            border-color: var(--accent);
            color       : #fff;
        }
        .btn-primary:hover {
            background  : var(--accent-txt);
            border-color: var(--accent-txt);
        }
        .btn-outline-primary { color: var(--accent); border-color: var(--accent); }
        .btn-outline-primary:hover { background: var(--accent); border-color: var(--accent); }

        /* ── TABLES ─────────────────────────────────────── */
        .table { font-size: 13.5px; }
        .table th {
            font-weight   : 600;
            font-size     : 11px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color         : var(--text-muted);
            background    : var(--bg);
            border-bottom : 1px solid var(--border) !important;
            padding       : 0.7rem 0.875rem;
        }
        .table td { padding: 0.75rem 0.875rem; vertical-align: middle; border-color: var(--border); }
        .table-hover tbody tr:hover td { background: var(--bg); }

        /* ── FORMS ──────────────────────────────────────── */
        .form-control, .form-select {
            font-size    : 13.5px;
            border-color : var(--border);
            border-radius: 7px;
            color        : var(--text);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow  : 0 0 0 3px rgba(79,70,229,.12);
        }
        .form-label { font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: .35rem; }

        /* ── BADGES ─────────────────────────────────────── */
        .badge { font-weight: 500; font-size: 11px; border-radius: 5px; }

        /* ── TABS ───────────────────────────────────────── */
        .nav-tabs { border-bottom: 1px solid var(--border); gap: 2px; }
        .nav-tabs .nav-link {
            color        : var(--text-muted);
            font-size    : 13.5px;
            font-weight  : 500;
            border       : none;
            border-bottom: 2px solid transparent;
            padding      : 0.6rem 1rem;
            border-radius: 0;
            transition   : all 0.15s;
        }
        .nav-tabs .nav-link:hover { color: var(--text); background: transparent; border-bottom-color: var(--border); }
        .nav-tabs .nav-link.active {
            color            : var(--accent);
            background       : transparent;
            border-bottom    : 2px solid var(--accent);
            font-weight      : 600;
        }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert { font-size: 13.5px; border-radius: var(--radius); border: 1px solid; }
        .alert-success { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
        .alert-danger  { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }

        /* ── MODAL ──────────────────────────────────────── */
        .modal-content { border: 1px solid var(--border); border-radius: var(--radius); box-shadow: 0 20px 60px rgba(0,0,0,.12); }
        .modal-header { border-bottom: 1px solid var(--border); padding: 1rem 1.25rem; }
        .modal-footer { border-top: 1px solid var(--border); padding: 1rem 1.25rem; }

        /* ── RESPONSIVE ─────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.25s cubic-bezier(.4,0,.2,1); }
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,.1); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
        <div>
            <div class="brand-name">Cacam Furniture</div>
            <div class="brand-sub">Sistem Manajemen</div>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li class="nav-label">Menu</li>
        <li>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-squares"></i> Dashboard
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('penjualans.*') ? 'active' : '' }}" href="{{ route('penjualans.index') }}">
                <i class="bi bi-file-earmark-plus"></i> Input Penjualan
            </a>
        </li>

        <li>
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i> Produk
            </a>
        </li>

        <li class="nav-label">Keuangan</li>
        <li>
            <a class="nav-link {{ request()->routeIs('admin-keuangan.*') ? 'active' : '' }}" href="{{ route('admin-keuangan.index') }}">
                <i class="bi bi-credit-card"></i> Administrasi
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                <i class="bi bi-bar-chart"></i> Laporan
            </a>
        </li>
    </ul>
</nav>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-md-none p-1 px-2"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="page-title">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <span class="d-none d-sm-inline text-muted">{{ date('l, d F Y') }}</span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline ms-3">
                @csrf
                <button type="submit" class="btn btn-sm"
                    style="font-size:12px; color:#64748b; background:none; border:1px solid #e2e8f0;
                           border-radius:6px; padding:4px 10px; cursor:pointer;"
                    title="Logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
