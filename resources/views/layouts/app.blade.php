<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengelolaan Surat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #F5FAFE;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 215px;
            min-height: 100vh;
            background: #E8F4FD;
            border-right: 0.5px solid #BBDEFB;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 16px;
            border-bottom: 0.5px solid #BBDEFB;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #2196F3, #1565C0);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand {
            font-size: 12px;
            font-weight: 500;
            color: #0D47A1;
            line-height: 1.3;
        }

        .brand-sub {
            font-size: 10px;
            color: #1976D2;
            margin-top: 1px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 10px 0;
            overflow-y: auto;
        }

        .nav-section {
            padding: 8px 14px 3px;
            font-size: 9px;
            color: #90CAF9;
            letter-spacing: .08em;
            text-transform: uppercase;
            font-weight: 500;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 14px;
            font-size: 12px;
            color: #1565C0;
            text-decoration: none;
            border-left: 2.5px solid transparent;
            transition: all .15s;
        }

        .nav-item:hover {
            background: #BBDEFB44;
            color: #0D47A1;
        }

        .nav-item.active {
            background: #BBDEFB;
            color: #0D47A1;
            border-left: 2.5px solid #1565C0;
            font-weight: 500;
        }

        .nav-item .nav-badge {
            margin-left: auto;
            background: #2196F3;
            color: white;
            font-size: 9px;
            padding: 1px 7px;
            border-radius: 10px;
            font-weight: 500;
        }

        .sidebar-user {
            padding: 12px 14px;
            border-top: 0.5px solid #BBDEFB;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #DAEEFB;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 500;
            flex-shrink: 0;
        }

        .av-admin {
            background: #2196F3;
            color: white;
        }

        .av-kabag {
            background: #4CAF50;
            color: white;
        }

        .u-name {
            font-size: 12px;
            font-weight: 500;
            color: #0D47A1;
        }

        .u-role {
            font-size: 10px;
            color: #1976D2;
        }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: 215px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            border-bottom: 0.5px solid #BBDEFB;
            padding: 11px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 500;
            color: #0D47A1;
        }

        .topbar-date {
            font-size: 10px;
            color: #90CAF9;
            margin-top: 1px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 6px;
            border: 0.5px solid #90CAF9;
            border-radius: 8px;
            padding: 6px 10px;
            background: #F0F8FF;
        }

        .search-box input {
            border: none;
            background: transparent;
            font-size: 12px;
            color: #0D47A1;
            outline: none;
            width: 160px;
        }

        .search-box input::placeholder {
            color: #90CAF9;
        }

        .content {
            flex: 1;
            padding: 16px;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: white;
            border: 0.5px solid #BBDEFB;
            border-radius: 12px;
            padding: 12px 14px;
            border-top: 3px solid #2196F3;
        }

        .stat-card.green {
            border-top-color: #4CAF50;
        }

        .stat-card.amber {
            border-top-color: #FF9800;
        }

        .stat-card.teal {
            border-top-color: #00BCD4;
        }

        .stat-label {
            font-size: 10px;
            color: #1976D2;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 500;
            color: #0D47A1;
        }

        .stat-sub {
            font-size: 10px;
            color: #90CAF9;
            margin-top: 3px;
        }

        /* ── CARD ── */
        .card-surat {
            background: white;
            border: 0.5px solid #BBDEFB;
            border-radius: 12px;
            padding: 14px;
        }

        .card-title-sm {
            font-size: 13px;
            font-weight: 500;
            color: #0D47A1;
        }

        /* ── TABLE ── */
        .tbl-head th {
            font-size: 10px;
            color: #90CAF9;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 0.5px solid #E3F2FD;
            padding: 0 8px 7px;
            background: white;
        }

        .tbl-body td {
            font-size: 12px;
            color: #0D47A1;
            padding: 7px 8px;
            border-bottom: 0.5px solid #F0F8FF;
            vertical-align: middle;
        }

        .tbl-body tr:last-child td {
            border-bottom: none;
        }

        .tbl-body tr:hover td {
            background: #F5FAFE;
        }

        /* ── PILLS ── */
        .pill {
            display: inline-flex;
            align-items: center;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 500;
        }

        .pill-blue {
            background: #E3F2FD;
            color: #1565C0;
        }

        .pill-green {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .pill-amber {
            background: #FFF8E1;
            color: #E65100;
        }

        .pill-red {
            background: #FFEBEE;
            color: #C62828;
        }

        .pill-gray {
            background: #F5F5F5;
            color: #616161;
        }

        /* ── BUTTONS ── */
        .btn-primary-sm {
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            padding: 4px 10px;
            font-weight: 500;
            cursor: pointer;
            transition: background .15s;
        }

        .btn-primary-sm:hover {
            background: #1976D2;
        }

        .btn-outline-sm {
            background: transparent;
            color: #1565C0;
            border: 0.5px solid #90CAF9;
            border-radius: 6px;
            font-size: 11px;
            padding: 4px 10px;
            cursor: pointer;
        }

        .btn-outline-sm:hover {
            background: #E3F2FD;
        }

        .btn-danger-sm {
            background: #FFEBEE;
            color: #C62828;
            border: 0.5px solid #FFCDD2;
            border-radius: 6px;
            font-size: 11px;
            padding: 4px 10px;
            cursor: pointer;
        }

        .btn-danger-sm:hover {
            background: #FFCDD2;
        }

        /* ── FORM ── */
        .form-label-sm {
            font-size: 11px;
            color: #1565C0;
            font-weight: 500;
        }

        .form-control-sm-custom {
            border: 0.5px solid #90CAF9;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12px;
            color: #0D47A1;
            outline: none;
            width: 100%;
        }

        .form-control-sm-custom:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 3px #E3F2FD;
        }

        /* ── ALERT INFO (Kabag) ── */
        .alert-info-custom {
            background: #E3F2FD;
            border: 0.5px solid #90CAF9;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12px;
            color: #1565C0;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        /* ── PAGINATION ── */
        .page-btn {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 0.5px solid #BBDEFB;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #1565C0;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s;
        }

        .page-btn:hover {
            background: #E3F2FD;
        }

        .page-btn.active {
            background: #2196F3;
            color: white;
            border-color: #2196F3;
        }
    </style>
    @stack('styles')
</head>

<body>

    <div class="d-flex">
        {{-- ── SIDEBAR ── --}}
        <div class="sidebar">
            {{-- Logo --}}
            <div class="sidebar-logo">
                <div class="logo-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="white">
                        <path d="M20 4H4C2.9 4 2 4.9 2 6v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                    </svg>
                </div>
                <div>
                    <div class="brand">Pengelolaan Surat</div>
                    <div class="brand-sub">PT Citra Wahana Nusantara</div>
                </div>
            </div>

            {{-- Navigation --}}
            <div class="sidebar-nav">
                <div class="nav-section">Utama</div>

                <a href="{{ route('dashboard') }}"
                    class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill" style="font-size:13px;"></i> Dashboard
                </a>

                <a href="{{ route('surat-masuk.index') }}"
                    class="nav-item {{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-arrow-down-fill" style="font-size:13px;"></i>
                    Surat Masuk
                    @if($suratMasukBaru ?? 0 > 0)
                    <span class="nav-badge">{{ $suratMasukBaru }}</span>
                    @endif
                </a>

                <a href="{{ route('surat-keluar.index') }}"
                    class="nav-item {{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-arrow-up-fill" style="font-size:13px;"></i>
                    Surat Keluar
                </a>

                <a href="{{ route('rekap.index') }}"
                    class="nav-item {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill" style="font-size:13px;"></i>
                    Rekap Laporan
                </a>

                @if(auth()->user()->isAdmin())
                <div class="nav-section">Admin</div>

                <a href="{{ route('users.index') }}"
                    class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill" style="font-size:13px;"></i>
                    Manajemen User
                </a>

                <a href="{{ route('pencarian.index') }}"
                    class="nav-item {{ request()->routeIs('pencarian.*') ? 'active' : '' }}">
                    <i class="bi bi-search" style="font-size:13px;"></i>
                    Pencarian
                </a>
                @endif
            </div>

            {{-- User Info --}}
            <div class="sidebar-user">
                <div class="avatar {{ auth()->user()->isAdmin() ? 'av-admin' : 'av-kabag' }}">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="u-name text-truncate">{{ auth()->user()->name }}</div>
                    <div class="u-role">{{ auth()->user()->isAdmin() ? 'Admin' : 'Kepala Bagian' }}</div>
                </div>
                <a href="{{ route('profil.index') }}" style="color:#90CAF9;font-size:14px;" title="Profil">
                    <i class="bi bi-gear-fill"></i>
                </a>
            </div>
        </div>

        {{-- ── MAIN WRAPPER ── --}}
        <div class="main-wrapper w-100">
            {{-- Topbar --}}
            <div class="topbar">
                <div>
                    <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
                    <div class="topbar-date">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    {{-- Search Box --}}
                    <form action="{{ route('pencarian.index') }}" method="GET">
                        <div class="search-box">
                            <i class="bi bi-search" style="color:#90CAF9;font-size:12px;"></i>
                            <input type="text" name="q" placeholder="Cari surat...">
                        </div>
                    </form>

                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('surat-masuk.create') }}" class="btn-primary-sm">
                        <i class="bi bi-plus-lg"></i> Tambah Surat
                    </a>
                    @endif

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline-sm" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Flash Message --}}
            @if(session('success'))
            <div class="mx-3 mt-3 alert py-2 px-3"
                style="background:#E8F5E9;color:#2E7D32;border:0.5px solid #C8E6C9;border-radius:8px;font-size:12px;">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mx-3 mt-3 alert py-2 px-3"
                style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;border-radius:8px;font-size:12px;">
                <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
            </div>
            @endif

            {{-- Content --}}
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>