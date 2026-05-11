<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SDI Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed: 0px;
            --topbar-height: 64px;
            --bg-main: #f0f2f7;
            --bg-sidebar: #0f172a;
            --bg-sidebar-hover: #1e293b;
            --bg-sidebar-active: #1d4ed8;
            --accent: #2563eb;
            --accent-light: #dbeafe;
            --accent-dark: #1e40af;
            --text-sidebar: #94a3b8;
            --text-sidebar-active: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --card-bg: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.10);
            --shadow-lg: 0 8px 32px rgba(0,0,0,0.13);
            --radius: 12px;
            --radius-sm: 8px;
            --transition: 0.25s cubic-bezier(0.4,0,0.2,1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-sidebar);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform var(--transition);
            overflow: hidden;
        }

        #sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 38px; height: 38px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            flex-shrink: 0;
        }

        .brand-text { color: #fff; }
        .brand-text .title { font-weight: 700; font-size: 15px; letter-spacing: 0.3px; }
        .brand-text .subtitle { font-size: 11px; color: var(--text-sidebar); margin-top: 1px; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 10px;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #475569;
            text-transform: uppercase;
            padding: 12px 12px 6px;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-sidebar);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: background var(--transition), color var(--transition);
            white-space: nowrap;
            margin-bottom: 2px;
        }

        .nav-link-item:hover {
            background: var(--bg-sidebar-hover);
            color: #e2e8f0;
        }

        .nav-link-item.active {
            background: var(--bg-sidebar-active);
            color: var(--text-sidebar-active);
        }

        .nav-link-item i { font-size: 16px; flex-shrink: 0; width: 20px; text-align: center; }

        .nav-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-sidebar);
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: background var(--transition), color var(--transition);
            user-select: none;
            margin-bottom: 2px;
        }

        .nav-dropdown-toggle:hover { background: var(--bg-sidebar-hover); color: #e2e8f0; }
        .nav-dropdown-toggle i.nav-icon { font-size: 16px; width: 20px; text-align: center; }
        .nav-dropdown-toggle .chevron { margin-left: auto; font-size: 12px; transition: transform var(--transition); }
        .nav-dropdown-toggle.open .chevron { transform: rotate(90deg); }

        .nav-submenu {
            display: none;
            padding-left: 16px;
            margin-bottom: 4px;
        }

        .nav-submenu.show { display: block; }

        .nav-submenu .nav-link-item {
            font-size: 13px;
            padding: 7px 12px;
        }

        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid rgba(255,255,255,0.07);
            flex-shrink: 0;
        }

        .sidebar-footer form .btn-logout {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border-radius: 8px;
            color: #f87171;
            background: transparent;
            border: none;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: background var(--transition);
        }

        .sidebar-footer form .btn-logout:hover { background: rgba(239,68,68,0.12); }
        .sidebar-footer form .btn-logout i { font-size: 16px; }

        /* ── OVERLAY ── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1039;
            backdrop-filter: blur(2px);
        }

        #sidebar-overlay.show { display: block; }

        /* ── TOPBAR ── */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
            z-index: 1030;
            transition: left var(--transition);
            box-shadow: var(--shadow-sm);
        }

        #topbar.sidebar-hidden { left: 0; }

        .hamburger-btn {
            width: 38px; height: 38px;
            border: none;
            background: var(--bg-main);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-primary);
            font-size: 18px;
            flex-shrink: 0;
            transition: background var(--transition);
        }

        .hamburger-btn:hover { background: var(--border); }

        .topbar-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 6px;
            background: var(--bg-main);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .topbar-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--accent);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700;
        }

        /* ── MAIN CONTENT ── */
        #main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: margin-left var(--transition);
        }

        #main-content.sidebar-hidden { margin-left: 0; }

        .content-area {
            padding: 28px 28px;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-header .page-title { font-size: 22px; font-weight: 800; color: var(--text-primary); }
        .page-header .page-subtitle { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }

        /* ── CARDS ── */
        .card-modern {
            background: var(--card-bg);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        /* ── BUTTONS ── */
        .btn-primary-modern {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            text-decoration: none;
            transition: background var(--transition), transform var(--transition), box-shadow var(--transition);
        }

        .btn-primary-modern:hover {
            background: var(--accent-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37,99,235,0.35);
        }

        .btn-outline-modern {
            background: transparent;
            color: var(--accent);
            border: 1.5px solid var(--accent);
            border-radius: var(--radius-sm);
            padding: 8px 16px;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            text-decoration: none;
            transition: all var(--transition);
        }

        .btn-outline-modern:hover {
            background: var(--accent);
            color: #fff;
        }

        /* ── ALERTS ── */
        .alert-modern {
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 500;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-success-modern {
            background: #f0fdf4;
            color: #15803d;
            border-left: 4px solid #22c55e;
        }

        .alert-danger-modern {
            background: #fef2f2;
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.mobile-open { transform: translateX(0); }
            #topbar { left: 0 !important; }
            #main-content { margin-left: 0 !important; }
            .content-area { padding: 20px 16px; }
        }

        @media (max-width: 575.98px) {
            .content-area { padding: 16px 12px; }
            .page-header .page-title { font-size: 18px; }
            .topbar-user span { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR OVERLAY -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-hospital"></i></div>
        <div class="brand-text">
            <div class="title">SDI Admin</div>
            <div class="subtitle">Sistem Informasi SDI</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('pegawai.index') }}" class="nav-link-item {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Pegawai
        </a>
        <a href="{{ route('jadwal.index') }}" class="nav-link-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Jadwal
        </a>
        <a href="{{ route('absensi.index') }}" class="nav-link-item {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
            <i class="bi bi-fingerprint"></i> Absensi
        </a>
        <a href="{{ route('pengajuan-absen.index') }}" class="nav-link-item {{ request()->routeIs('pengajuan-absen.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Pengajuan Absen
        </a>
        <a href="{{ route('cuti.index') }}" class="nav-link-item {{ request()->routeIs('cuti.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Cuti
        </a>
        <a href="{{ route('tukar-dinas.index') }}" class="nav-link-item {{ request()->routeIs('tukar-dinas.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Tukar Dinas
        </a>

        <div class="nav-label" style="margin-top:6px">Keuangan</div>
        <a href="{{ route('kompensasi.index') }}" class="nav-link-item {{ request()->routeIs('kompensasi.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> Kompensasi
        </a>
        <a href="{{ route('slip.index') }}" class="nav-link-item {{ request()->routeIs('slip.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Slip Gaji
        </a>

        <div class="nav-label" style="margin-top:6px">Akun & Sistem</div>
        <a href="{{ route('keycloak-users.index') }}" class="nav-link-item {{ request()->routeIs('keycloak-users.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock"></i> Akun Keycloak
        </a>
        <a href="{{ route('sync.index') }}" class="nav-link-item {{ request()->routeIs('sync.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-repeat"></i> Sync Keycloak
        </a>

        <div class="nav-label" style="margin-top:6px">Master Data</div>
        <div class="nav-dropdown-toggle" onclick="toggleDropdown(this)">
            <i class="bi bi-database nav-icon"></i>
            <span>Master</span>
            <i class="bi bi-chevron-right chevron"></i>
        </div>
        <div class="nav-submenu">
            <a href="{{ route('unit.index') }}" class="nav-link-item"><i class="bi bi-building"></i> Unit</a>
            <a href="{{ route('jabatan.index') }}" class="nav-link-item"><i class="bi bi-briefcase"></i> Jabatan</a>
            <a href="{{ route('bidang.index') }}" class="nav-link-item"><i class="bi bi-diagram-3"></i> Bidang</a>
            <a href="{{ route('departemen.index') }}" class="nav-link-item"><i class="bi bi-layers"></i> Departemen</a>
            <a href="{{ route('status-kerja.index') }}" class="nav-link-item"><i class="bi bi-toggle-on"></i> Status Kerja</a>
            <a href="{{ route('shift.index') }}" class="nav-link-item"><i class="bi bi-clock"></i> Shift</a>
            <a href="{{ route('kategori-cuti.index') }}" class="nav-link-item"><i class="bi bi-tag"></i> Kategori Cuti</a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- TOPBAR -->
<header id="topbar">
    <button class="hamburger-btn" onclick="toggleSidebar()" id="hamburger-btn">
        <i class="bi bi-list"></i>
    </button>
    <span class="topbar-title">@yield('title')</span>
    <div class="topbar-right">
        <div class="topbar-user">
            <div class="topbar-avatar">A</div>
            <span>Admin</span>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main id="main-content">
    <div class="content-area">
        @if(session('success'))
            <div class="alert-modern alert-success-modern">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-modern alert-danger-modern">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const topbar = document.getElementById('topbar');
    const mainContent = document.getElementById('main-content');
    const isMobile = () => window.innerWidth < 992;

    // Desktop: collapsed state persisted
    let desktopCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';

    function applyDesktopState() {
        if (desktopCollapsed) {
            sidebar.classList.add('collapsed');
            topbar.classList.add('sidebar-hidden');
            mainContent.classList.add('sidebar-hidden');
        } else {
            sidebar.classList.remove('collapsed');
            topbar.classList.remove('sidebar-hidden');
            mainContent.classList.remove('sidebar-hidden');
        }
    }

    function toggleSidebar() {
        if (isMobile()) {
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('show');
        } else {
            desktopCollapsed = !desktopCollapsed;
            localStorage.setItem('sidebar-collapsed', desktopCollapsed);
            applyDesktopState();
        }
    }

    function closeSidebar() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('show');
    }

    function toggleDropdown(el) {
        el.classList.toggle('open');
        const submenu = el.nextElementSibling;
        submenu.classList.toggle('show');
    }

    // Init
    if (!isMobile()) applyDesktopState();

    // Auto-open dropdown if child is active
    document.querySelectorAll('.nav-submenu .nav-link-item.active').forEach(item => {
        const submenu = item.closest('.nav-submenu');
        const toggle = submenu?.previousElementSibling;
        if (submenu && toggle) {
            submenu.classList.add('show');
            toggle.classList.add('open');
        }
    });

    window.addEventListener('resize', () => {
        if (!isMobile()) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('show');
            applyDesktopState();
        }
    });
</script>
@stack('scripts')
</body>
</html>
