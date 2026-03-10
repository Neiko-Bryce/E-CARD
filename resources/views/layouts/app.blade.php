<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PROJECT E-CARD </title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('template/dist/img/bilbao.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <!-- Custom Global Styles -->
    <style type="text/css">
    :root {
        --primary-color: #A00028;      /* Main brand color */
        --primary-dark: #7a001f;       /* Darker shade for gradients, hovers, borders */
        --primary-light: #e84a6a;      /* Lighter shade for highlights, backgrounds */
        --secondary-color: #FFD6E0;    /* Accent color for badges, highlights */
        --text-dark: #2D3748;
        --text-light: #718096;
        --bg-white: #FFFFFF;
        --bg-gray: #F7FAFC;
        --border-color: #E2E8F0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        height: 100%;
        font-size: 14px;
        background: var(--bg-gray);
        overflow-x: hidden;
    }

    /* Main App Container */
    .app-container {
        min-height: 100vh;
        display: flex;
        background: var(--bg-gray);
        position: relative;
    }

    /* Sidebar Styles */
    .sidebar {
        width: 280px;
        background: linear-gradient(180deg, var(--bg-white) 0%, #fafafa 100%);
        box-shadow: 4px 0 20px rgba(128, 0, 32, 0.1);
        padding: 0;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1000;
        transition: all 0.3s ease;
        border-right: 1px solid var(--border-color);
    }

    .sidebar-header {
        padding: 1rem 1rem;
        border-bottom: 1px solid rgba(128, 0, 32, 0.1);
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .sidebar-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 0%, rgba(255,255,255,0.1) 100%);
    }

    .logo-container-centered {
        margin-bottom: .5rem;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .circular-logo {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: white;
        padding: .1px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: 2px solid rgba(255,255,255,0.2);
        object-fit: contain;
    }

    .system-info {
        color: white;
        position: relative;
        z-index: 2;
    }

    .system-title {
        font-size: 1rem;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .system-subtitle {
        font-size: 0.8rem;
        opacity: 0.9;
        font-weight: 500;
    }

    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        padding: 1rem 0;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 3px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: var(--primary-light);
        border-radius: 2px;
    }

    .nav-section {
        padding: 0.5rem 0;
        margin-bottom: 0.5rem;
    }

    .nav-section-title {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 1rem 0 0.75rem;
        padding: 0 1.25rem;
        opacity: 0.7;
        border-bottom: 1px solid rgba(128, 0, 32, 0.1);
        padding-bottom: 0.5rem;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.85rem 1.25rem;
        color: var(--text-dark);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        gap: 0.75rem;
        border-left: 4px solid transparent;
        margin: 0.15rem 0.75rem;
        border-radius: 8px;
        position: relative;
    }

    .nav-link:hover {
        background: linear-gradient(135deg, rgba(128, 0, 32, 0.08), rgba(128, 0, 32, 0.05));
        color: var(--primary-color);
        transform: translateX(4px);
        border-left-color: var(--primary-light);
    }

    .nav-link.active {
        background: linear-gradient(135deg, rgba(128, 0, 32, 0.12), rgba(128, 0, 32, 0.08));
        color: var(--primary-color);
        border-left-color: var(--primary-color);
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(128, 0, 32, 0.15);
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 60%;
        background: var(--primary-color);
        border-radius: 0 2px 2px 0;
    }

    .nav-icon {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .nav-link:hover .nav-icon {
        transform: scale(1.1);
    }

    .nav-text {
        flex: 1;
        font-size: 0.9rem;
    }

    .nav-badge {
        background: var(--primary-color);
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.2rem 0.5rem;
        border-radius: 12px;
        min-width: 20px;
        text-align: center;
        line-height: 1;
    }

    .nav-badge.badge-alert {
        background: #EF4444;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Sidebar Footer */
    .sidebar-footer {
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border-color);
        background: rgba(128, 0, 32, 0.03);
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .user-avatar-small {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 0.9rem;
        box-shadow: 0 2px 8px rgba(128, 0, 32, 0.2);
    }

    .user-info-small .user-name {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-dark);
    }

    .user-info-small .user-role {
        font-size: 0.75rem;
        color: var(--text-light);
    }

    /* Main Content Area */
    .main-content {
        flex: 1;
        margin-left: 280px;
        min-height: 100vh;
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .content-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        padding: 1.5rem 2rem;
        color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .content-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .content-subtitle {
        opacity: 0.9;
        font-size: 1rem;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255,255,255,0.08);
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: var(--primary-color);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border: 2px solid #fff;
    }

    .user-name {
        font-size: 1rem;
        font-weight: 700;
    }

    .user-role {
        font-size: 0.85rem;
        color: #FFD6E0;
    }

    .logout-btn {
        background: #fff;
        color: var(--primary-color);
        border: 1px solid #fff;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .logout-btn:hover {
        background: rgba(255, 255, 255, 0.9);
    }

    /* Page Content */
    .page-content {
        padding: 2rem;
        flex: 1;
    }

    /* Main Footer - Balanced with Sidebar Footer */
    .main-footer {
        margin-left: 0px;
        background: var(--bg-white);
        border-top: 1px solid var(--border-color);
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(128, 0, 32, 0.03);
        flex-shrink: 0;
    }

    .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .footer-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .footer-app-name {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-dark);
    }

    .footer-copyright {
        font-size: 0.75rem;
        color: var(--text-light);
    }

    .footer-links {
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }

    .footer-link {
        color: var(--text-light);
        text-decoration: none;
        font-size: 0.75rem;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: var(--primary-color);
    }

    .footer-version {
        background: var(--primary-color);
        color: white;
        padding: 0.2rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    /* Dashboard Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--bg-white);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    }

    .stat-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .stat-info {
        flex: 1;
    }

    .stat-number {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: var(--text-light);
        font-weight: 500;
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.7;
        margin-left: 1rem;
    }

    .view-details {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: none;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .view-details:hover {
        gap: 0.75rem;
        color: var(--primary-dark);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .sidebar {
            width: 250px;
        }
        .main-content {
            margin-left: 250px;
        }
        .main-footer {
            margin-left: 250px;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            box-shadow: 8px 0 30px rgba(128, 0, 32, 0.2);
        }
        .sidebar.mobile-open {
            transform: translateX(0);
        }
        .main-content {
            margin-left: 0;
        }
        .main-footer {
            margin-left: 0;
            padding: 1rem;
        }
        .footer-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        .footer-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .page-content {
            padding: 1rem;
        }
        .mobile-menu-btn {
            display: block;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.5rem;
            cursor: pointer;
            font-size: 1.25rem;
        }
        .content-header {
            padding: 1rem;
        }
        .content-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .user-menu {
            flex-direction: column;
            align-items: flex-start;
        }
        .user-avatar {
            margin-bottom: 0.5rem;
        }
        .footer-links {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-container">
        @include('layouts.sidebar')

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="content-header" style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h3 class="content-title">{{ $header ?? __('Dashboard') }}</h3>
                </div>
                <div class="user-menu" style="background: rgba(255,255,255,0.08); border-radius: 8px; padding: 0.5rem 1rem;">
                    <div class="user-avatar" style="box-shadow: 0 2px 8px rgba(128,0,32,0.10); border: 2px solid #fff;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    @php $role = strtolower(optional(Auth::user())->role ?? ''); @endphp

                    @if (!in_array($role, ['student', 'teacher']))
                        <a href="{{ route('profile.edit') }}" class="user-info" style="margin-left: 0.5rem; text-decoration: none;">
                            <div class="user-name" style="font-size: 1rem; font-weight: 700;">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="user-role" style="font-size: 0.85rem; color: #FFD6E0;">
                                {{ Auth::user()->role }}
                            </div>
                        </a>
                    @else
                        <div class="user-info" style="margin-left: 0.5rem;">
                            <div class="user-name" style="font-size: 1rem; font-weight: 700;">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="user-role" style="font-size: 0.85rem; color: #FFD6E0;">
                                {{ Auth::user()->role }}
                            </div>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="margin-left: 1rem;">
                        @csrf
                        <button type="submit" class="logout-btn" style="background: #fff; color: var(--primary-color); font-weight: 600; border: 1px solid #fff;">
                            <i class="fa fa-sign-out-alt" style="margin-right: 0.5rem;"></i> Log Out
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content">
                {{ $slot }}
            </div>

            <!-- Main Footer -->
            <footer class="main-footer">
                <div class="footer-content">
                    <div class="footer-info">
                        <div class="footer-app-name">PROJECT E-CARDS</div>
                        <div class="footer-copyright">&copy; {{ date('Y') }} Created by: DON RYAN T. GALAN / EGILLEN D. GENEBLAZA</div>
                    </div>
                    <div class="footer-links">
                        <span class="footer-version">RMB-NBF</span>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobileMenuBtn" style="display: none;">☰</button>

    <script>
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');

            // Show mobile menu button on small screens
            function checkScreenSize() {
                if (window.innerWidth <= 768) {
                    mobileMenuBtn.style.display = 'block';
                } else {
                    mobileMenuBtn.style.display = 'none';
                    sidebar.classList.remove('mobile-open');
                }
            }

            mobileMenuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('mobile-open');
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768 &&
                    !sidebar.contains(event.target) &&
                    !mobileMenuBtn.contains(event.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            });

            window.addEventListener('resize', checkScreenSize);
            checkScreenSize();
        });
    </script>

    <!-- Bootstrap 5 JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
