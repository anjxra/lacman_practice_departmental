<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Blood Donation System') }} — @yield('title', 'Dashboard')</title>

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * { font-family: 'Inter', sans-serif; }
            body { background: #f8f9fa; }

            /* Navbar */
            .bds-nav {
                background: linear-gradient(135deg, #8B0000 0%, #C0392B 100%);
                box-shadow: 0 4px 20px rgba(139,0,0,0.3);
                position: sticky; top: 0; z-index: 1000;
            }
            .bds-nav .brand {
                color: #fff; font-weight: 800; font-size: 1.1rem;
                display: flex; align-items: center; gap: 10px;
                text-decoration: none;
            }
            .bds-nav .brand i { font-size: 1.4rem; }
            .nav-links { display: flex; align-items: center; gap: 6px; }
            .nav-link-btn {
                color: rgba(255,255,255,0.85);
                text-decoration: none;
                padding: 8px 16px;
                border-radius: 8px;
                font-size: 0.875rem;
                font-weight: 500;
                transition: all 0.2s;
                display: flex; align-items: center; gap: 7px;
            }
            .nav-link-btn:hover, .nav-link-btn.active {
                background: rgba(255,255,255,0.2);
                color: #fff;
            }
            .nav-link-btn i { font-size: 0.85rem; }

            /* User dropdown */
            .user-menu { position: relative; }
            .user-btn {
                background: rgba(255,255,255,0.15);
                border: 1px solid rgba(255,255,255,0.25);
                color: #fff; border-radius: 10px;
                padding: 8px 14px; cursor: pointer;
                display: flex; align-items: center; gap: 8px;
                font-size: 0.875rem; font-weight: 500;
                transition: all 0.2s;
            }
            .user-btn:hover { background: rgba(255,255,255,0.25); }
            .dropdown-menu {
                display: none; position: absolute; right: 0; top: calc(100% + 8px);
                background: #fff; border-radius: 12px; min-width: 180px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.15);
                overflow: hidden; z-index: 999;
            }
            .dropdown-menu.show { display: block; }
            .dropdown-menu a, .dropdown-menu button {
                display: flex; align-items: center; gap: 10px;
                padding: 12px 16px; color: #374151;
                text-decoration: none; font-size: 0.875rem;
                border: none; background: none; width: 100%; cursor: pointer;
                transition: background 0.15s;
            }
            .dropdown-menu a:hover, .dropdown-menu button:hover { background: #FEF2F2; color: #C0392B; }
            .dropdown-divider { border-top: 1px solid #e5e7eb; }

            /* Page header */
            .page-header {
                background: linear-gradient(135deg, #8B0000 0%, #C0392B 60%, #E74C3C 100%);
                padding: 28px 32px; color: #fff;
                margin-bottom: 28px;
            }
            .page-header h1 { font-size: 1.6rem; font-weight: 700; margin: 0; }
            .page-header p { margin: 4px 0 0; opacity: 0.85; font-size: 0.9rem; }

            /* Cards */
            .stat-card {
                background: #fff; border-radius: 16px;
                padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.06);
                display: flex; align-items: center; gap: 18px;
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
            .stat-icon {
                width: 56px; height: 56px; border-radius: 14px;
                display: flex; align-items: center; justify-content: center;
                font-size: 1.4rem; flex-shrink: 0;
            }
            .stat-icon.red    { background: #FEE2E2; color: #C0392B; }
            .stat-icon.green  { background: #D1FAE5; color: #059669; }
            .stat-icon.blue   { background: #DBEAFE; color: #2563EB; }
            .stat-icon.orange { background: #FEF3C7; color: #D97706; }
            .stat-label { font-size: 0.8rem; color: #6B7280; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }
            .stat-value { font-size: 1.8rem; font-weight: 800; color: #111827; line-height: 1; }

            /* Tables */
            .bds-table { width: 100%; border-collapse: collapse; }
            .bds-table thead th {
                background: #FEF2F2; color: #7F1D1D; font-size: 0.78rem;
                font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;
                padding: 12px 16px; text-align: left; border-bottom: 2px solid #FECACA;
            }
            .bds-table tbody tr { transition: background 0.15s; }
            .bds-table tbody tr:hover { background: #FFF5F5; }
            .bds-table tbody td { padding: 14px 16px; border-bottom: 1px solid #F3F4F6; font-size: 0.875rem; color: #374151; }

            /* Badges */
            .badge {
                display: inline-flex; align-items: center; gap: 4px;
                padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600;
            }
            .badge-available { background: #D1FAE5; color: #065F46; }
            .badge-used      { background: #DBEAFE; color: #1E40AF; }
            .badge-expired   { background: #FEE2E2; color: #991B1B; }
            .badge-blood {
                background: #C0392B; color: #fff;
                padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;
            }

            /* Buttons */
            .btn-primary {
                background: linear-gradient(135deg, #8B0000, #C0392B);
                color: #fff; border: none; padding: 10px 20px; border-radius: 10px;
                font-size: 0.875rem; font-weight: 600; cursor: pointer;
                display: inline-flex; align-items: center; gap: 8px;
                text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 12px rgba(192,57,43,0.3);
            }
            .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(192,57,43,0.4); color: #fff; }
            .btn-success {
                background: linear-gradient(135deg, #059669, #10B981);
                color: #fff; border: none; padding: 10px 20px; border-radius: 10px;
                font-size: 0.875rem; font-weight: 600; cursor: pointer;
                display: inline-flex; align-items: center; gap: 8px;
                text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 12px rgba(5,150,105,0.3);
            }
            .btn-success:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(5,150,105,0.4); color: #fff; }
            .btn-warning {
                background: linear-gradient(135deg, #D97706, #F59E0B);
                color: #fff; border: none; padding: 7px 14px; border-radius: 8px;
                font-size: 0.8rem; font-weight: 600; cursor: pointer;
                display: inline-flex; align-items: center; gap: 6px;
                text-decoration: none; transition: all 0.2s;
            }
            .btn-warning:hover { color: #fff; opacity: 0.9; }
            .btn-danger {
                background: linear-gradient(135deg, #DC2626, #EF4444);
                color: #fff; border: none; padding: 7px 14px; border-radius: 8px;
                font-size: 0.8rem; font-weight: 600; cursor: pointer;
                display: inline-flex; align-items: center; gap: 6px;
                text-decoration: none; transition: all 0.2s;
            }
            .btn-danger:hover { color: #fff; opacity: 0.9; }
            .btn-outline {
                background: transparent; color: #C0392B;
                border: 2px solid #C0392B; padding: 10px 20px; border-radius: 10px;
                font-size: 0.875rem; font-weight: 600; cursor: pointer;
                display: inline-flex; align-items: center; gap: 8px;
                text-decoration: none; transition: all 0.2s;
            }
            .btn-outline:hover { background: #C0392B; color: #fff; }

            /* Alert */
            .alert-success {
                background: #D1FAE5; border-left: 4px solid #059669; color: #065F46;
                padding: 14px 18px; border-radius: 10px; margin-bottom: 20px;
                display: flex; align-items: center; gap: 10px; font-size: 0.875rem;
            }

            /* Form */
            .form-label { font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 6px; display: block; }
            .form-control {
                width: 100%; padding: 10px 14px; border: 2px solid #E5E7EB; border-radius: 10px;
                font-size: 0.875rem; color: #111827; transition: border-color 0.2s;
                background: #fff; box-sizing: border-box;
            }
            .form-control:focus { outline: none; border-color: #C0392B; box-shadow: 0 0 0 3px rgba(192,57,43,0.1); }
            .invalid-feedback { color: #DC2626; font-size: 0.78rem; margin-top: 4px; }
            .is-invalid { border-color: #DC2626 !important; }

            /* Card */
            .card {
                background: #fff; border-radius: 16px;
                box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden;
            }
            .card-header {
                padding: 20px 24px; border-bottom: 1px solid #F3F4F6;
                display: flex; align-items: center; justify-content: space-between;
            }
            .card-title { font-size: 1rem; font-weight: 700; color: #111827; }
            .card-body { padding: 24px; }

            /* Container */
            .main-container { max-width: 1200px; margin: 0 auto; padding: 0 24px 40px; }

            /* Hamburger */
            .hamburger { display: none; }
            .mobile-menu { display: none; }
            @media (max-width: 768px) {
                .nav-links { display: none; }
                .hamburger { display: block; background: none; border: none; color: #fff; font-size: 1.4rem; cursor: pointer; }
                .mobile-menu.show { display: block; background: #8B0000; padding: 12px; }
                .mobile-menu a { display: block; color: #fff; padding: 10px 16px; text-decoration: none; border-radius: 8px; }
                .mobile-menu a:hover { background: rgba(255,255,255,0.1); }
                .stat-grid { grid-template-columns: 1fr 1fr !important; }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="bds-nav">
            <div style="max-width:1200px;margin:0 auto;padding:0 24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;height:64px;">
                    <!-- Brand -->
                    <a href="{{ route('dashboard') }}" class="brand">
                        <i class="fas fa-tint"></i>
                        Blood Donation System
                    </a>

                    <!-- Nav Links -->
                    <div class="nav-links">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link-btn {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="{{ route('blood-donations.index') }}"
                           class="nav-link-btn {{ request()->routeIs('blood-donations.*') ? 'active' : '' }}">
                            <i class="fas fa-tint"></i> Manage Blood
                        </a>
                        <a href="{{ route('blood-reports.index') }}"
                           class="nav-link-btn {{ request()->routeIs('blood-reports.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i> Blood Reports
                        </a>
                    </div>

                    <!-- User Dropdown -->
                    <div class="user-menu" style="display:flex;align-items:center;gap:12px;">
                        <button class="hamburger" onclick="toggleMobile()">
                            <i class="fas fa-bars"></i>
                        </button>
                        <button class="user-btn" onclick="toggleDropdown()">
                            <i class="fas fa-user-circle"></i>
                            {{ Auth::user()->name }}
                            <i class="fas fa-chevron-down" style="font-size:0.7rem;opacity:0.7;"></i>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <a href="{{ route('profile.edit') }}">
                                <i class="fas fa-user" style="color:#C0392B;"></i> My Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">
                                    <i class="fas fa-sign-out-alt" style="color:#C0392B;"></i> Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu -->
            <div class="mobile-menu" id="mobileMenu">
                <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                <a href="{{ route('blood-donations.index') }}"><i class="fas fa-tint"></i> Manage Blood</a>
                <a href="{{ route('blood-reports.index') }}"><i class="fas fa-chart-bar"></i> Blood Reports</a>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            {{ $header }}
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <script>
            function toggleDropdown() {
                document.getElementById('userDropdown').classList.toggle('show');
            }
            function toggleMobile() {
                document.getElementById('mobileMenu').classList.toggle('show');
            }
            document.addEventListener('click', function(e) {
                const menu = document.getElementById('userDropdown');
                if (!e.target.closest('.user-menu')) menu.classList.remove('show');
            });
        </script>
    </body>
</html>
