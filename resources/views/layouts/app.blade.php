<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kesaria Textile Company - AI Virtual Mannequin Admin Panel')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/kesaria_logo.png') }}">
    <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --bg-main: #f8fafc;
            --bg-sidebar: #ffffff;
            --bg-header: rgba(255, 255, 255, 0.92);
            --bg-card: #ffffff;
            --bg-card-hover: #f1f5f9;
            --border-glass: #e2e8f0;
            --border-gold: #e11d48;
            --gold-primary: #d91c24;
            --gold-light: #b91c1c;
            --gold-gradient: linear-gradient(135deg, #d91c24 0%, #e11d48 55%, #f59e0b 100%);
            --accent-emerald: #059669;
            --accent-rose: #e11d48;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --sidebar-width: 270px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            min-height: 100vh;
            background-image: 
                radial-gradient(at 20% 0%, rgba(217, 28, 36, 0.04) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        /* =========================================================
           ADMIN PANEL SHELL (SIDEBAR + MAIN WORKSPACE)
           ========================================================= */
        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Fixed Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-glass);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 200;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.04);
        }

        .sidebar-brand {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border-glass);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            text-decoration: none;
            color: var(--text-primary);
        }

        .brand-logo-img {
            width: 224px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.2s ease;
        }

        .brand-logo:hover .brand-logo-img {
            transform: scale(1.02);
        }

        /* Sidebar Navigation Menu */
        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 20px 14px;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .nav-section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-muted);
            padding: 0 12px;
            margin: 18px 0 8px;
        }

        .nav-section-title:first-child {
            margin-top: 0;
        }

        .side-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            border-radius: 11px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .side-nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .side-nav-item i.nav-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
            color: var(--text-muted);
            transition: color 0.2s ease;
        }

        .side-nav-item:hover {
            background: #f1f5f9;
            color: var(--text-primary);
        }

        .side-nav-item:hover i.nav-icon {
            color: var(--gold-primary);
        }

        .side-nav-item.active {
            background: linear-gradient(90deg, rgba(217, 28, 36, 0.09) 0%, rgba(217, 28, 36, 0.02) 100%);
            border-color: rgba(217, 28, 36, 0.25);
            color: var(--gold-primary);
            box-shadow: 0 2px 10px rgba(217, 28, 36, 0.06);
        }

        .side-nav-item.active i.nav-icon {
            color: var(--gold-primary);
        }

        .nav-pill-live {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        /* =========================================================
           MAIN WORKSPACE (RIGHT OF SIDEBAR)
           ========================================================= */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }

        /* Sticky Top Admin Header */
        .admin-topbar {
            height: 60px;
            background: var(--bg-header);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-glass);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .mobile-menu-btn {
            display: none;
            background: #f8fafc;
            border: 1px solid var(--border-glass);
            color: var(--text-primary);
            width: 38px;
            height: 38px;
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
        }

        .breadcrumb-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }

        .breadcrumb-bar .crumb-root {
            color: var(--text-muted);
            font-weight: 600;
        }

        .breadcrumb-bar .crumb-active {
            color: var(--text-primary);
            font-weight: 700;
        }

        .nav-badges {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Topbar Admin Profile Dropdown */
        .admin-dropdown {
            position: relative;
        }

        .admin-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 15px;
            border-radius: 999px;
            background: #fff5f5;
            border: 1px solid rgba(217, 28, 36, 0.28);
            font-size: 13px;
            font-weight: 700;
            color: var(--gold-primary);
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .admin-dropdown-btn:hover {
            background: #fee2e2;
            box-shadow: 0 4px 12px rgba(217, 28, 36, 0.12);
        }

        .admin-dropdown-chevron {
            font-size: 10px;
            color: var(--gold-primary);
            transition: transform 0.2s ease;
        }

        .admin-dropdown.open .admin-dropdown-chevron {
            transform: rotate(180deg);
        }

        .admin-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: #ffffff;
            border: 1px solid var(--border-glass);
            border-radius: 14px;
            padding: 8px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.12);
            display: none;
            z-index: 300;
        }

        .admin-dropdown.open .admin-dropdown-menu {
            display: block;
            animation: dropdownFade 0.18s ease-out;
        }

        @keyframes dropdownFade {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-header {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-glass);
            margin-bottom: 6px;
        }

        .dropdown-header-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .dropdown-header-email {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: all 0.15s ease;
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
            font-size: 13.5px;
            color: var(--gold-primary);
        }

        .dropdown-item:hover {
            background: #f1f5f9;
            color: var(--text-primary);
        }

        .dropdown-item-danger {
            color: #dc2626;
            margin-top: 4px;
            border-top: 1px solid var(--border-glass);
            padding-top: 10px;
            border-radius: 0 0 9px 9px;
        }

        .dropdown-item-danger i {
            color: #dc2626;
        }

        .dropdown-item-danger:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        /* Card Classes */
        .glass-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-glass);
            border-radius: 16px;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.06);
        }

        .glass-panel-gold {
            background: linear-gradient(145deg, #ffffff, #fffafa);
            border: 1px solid rgba(217, 28, 36, 0.22);
            border-radius: 16px;
            box-shadow: 0 12px 32px -10px rgba(217, 28, 36, 0.08);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            border: none;
        }

        .btn-gold {
            background: var(--gold-gradient);
            color: #ffffff;
            box-shadow: 0 4px 18px rgba(217, 28, 36, 0.28);
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(217, 28, 36, 0.38);
        }

        .btn-secondary {
            background: #f8fafc;
            color: var(--text-primary);
            border: 1px solid var(--border-glass);
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            transform: translateY(-1px);
        }

        /* Workspace Content Container */
        .container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 14px 16px;
            flex: 1;
        }

        /* Clean Admin Panel Footer */
        .admin-footer {
            margin-top: auto;
            background: #ffffff;
            border-top: 1px solid var(--border-glass);
            padding: 12px 24px;
            font-size: 12.5px;
            color: var(--text-secondary);
        }

        .admin-footer a {
            color: var(--gold-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .admin-footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Mobile Sidebar Drawer */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(3px);
            z-index: 150;
        }

        @media (max-width: 900px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop.open {
                display: block;
            }
            .admin-main {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .admin-topbar {
                padding: 0 16px;
            }
            .container {
                padding: 18px 14px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="admin-shell">
        <!-- Mobile Backdrop -->
        <div class="sidebar-backdrop" id="sidebar-backdrop" onclick="toggleSidebar()"></div>

        <!-- =========================================================
             LEFT ADMIN SIDEBAR
             ========================================================= -->
        <aside class="admin-sidebar" id="admin-sidebar">
            <!-- Brand Logo Header -->
            <div class="sidebar-brand">
                <a href="{{ route('studio.index') }}" class="brand-logo" id="logo-link">
                    <img src="{{ asset('images/kesaria_logo.webp') }}" alt="KTC Kesaria Textile Company" class="brand-logo-img">
                </a>
            </div>

            <!-- Navigation Menu -->
            <div class="sidebar-scroll">
                <div class="nav-section-title">Main Console</div>

                <a href="{{ route('studio.index') }}" class="side-nav-item {{ request()->routeIs('studio.index') ? 'active' : '' }}">
                    <div class="side-nav-left">
                        <i class="fa-solid fa-gauge-high nav-icon"></i>
                        <span>Studio Dashboard</span>
                    </div>
                    <span class="nav-pill-live">Live</span>
                </a>

                <a href="{{ route('studio.create') }}" class="side-nav-item {{ request()->routeIs('studio.create') ? 'active' : '' }}">
                    <div class="side-nav-left">
                        <i class="fa-solid fa-wand-magic-sparkles nav-icon"></i>
                        <span>New Draping Job</span>
                    </div>
                    <i class="fa-solid fa-plus" style="font-size:11px; color:var(--gold-primary);"></i>
                </a>

                <a href="{{ route('studio.history') }}" class="side-nav-item {{ request()->routeIs('studio.history') || request()->routeIs('studio.show') ? 'active' : '' }}">
                    <div class="side-nav-left">
                        <i class="fa-solid fa-clock-rotate-left nav-icon"></i>
                        <span>Draping History</span>
                    </div>
                </a>
            </div>
        </aside>

        <!-- =========================================================
             RIGHT MAIN WORKSPACE (TOPBAR + CONTENT)
             ========================================================= -->
        <div class="admin-main">
            <!-- Top Admin Header Bar -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <div class="breadcrumb-bar">
                        <span class="crumb-root"><i class="fa-solid fa-layer-group" style="color:var(--gold-primary); margin-right:6px;"></i>KTC Admin Panel</span>
                        <i class="fa-solid fa-chevron-right" style="font-size:10px; color:var(--text-muted);"></i>
                        <span class="crumb-active">
                            @if(request()->routeIs('studio.show'))
                                4-Angle Mannequin Inspection
                            @elseif(request()->routeIs('studio.create'))
                                New Draping Job
                            @elseif(request()->routeIs('studio.history'))
                                Draping History
                            @elseif(request()->routeIs('admin.profile'))
                                Admin Profile
                            @else
                                Studio Dashboard
                            @endif
                        </span>
                    </div>
                </div>

                <div class="nav-badges">
                    @auth
                    <div class="admin-dropdown" id="admin-dropdown">
                        <button type="button" class="admin-dropdown-btn" onclick="toggleAdminDropdown(event)">
                            <i class="fa-solid fa-user-shield" style="color: var(--gold-primary);"></i>
                            <span>{{ Auth::user()->name ?? 'KTC Admin' }}</span>
                            <i class="fa-solid fa-chevron-down admin-dropdown-chevron"></i>
                        </button>

                        <div class="admin-dropdown-menu" id="admin-dropdown-menu">
                            <div class="dropdown-header">
                                <div class="dropdown-header-name">{{ Auth::user()->name ?? 'KTC Admin' }}</div>
                                <div class="dropdown-header-email">{{ Auth::user()->email ?? 'admin@kesaria.com' }}</div>
                            </div>

                            <a href="{{ route('admin.profile') }}" class="dropdown-item">
                                <i class="fa-solid fa-user-gear"></i>
                                <span>Profile</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-item-danger">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="container">
                @yield('content')
            </main>

            <!-- Admin Footer -->
            <footer class="admin-footer">
                <strong>Copyright &copy; <a href="{{ route('studio.index') }}">Kesaria Textile Company</a>.</strong> All rights reserved.
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('admin-sidebar').classList.toggle('open');
            document.getElementById('sidebar-backdrop').classList.toggle('open');
        }

        function toggleAdminDropdown(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('admin-dropdown');
            if (dropdown) {
                dropdown.classList.toggle('open');
            }
        }

        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('admin-dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                dropdown.classList.remove('open');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
