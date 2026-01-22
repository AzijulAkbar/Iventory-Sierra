<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory Air Sierra')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #e3f2fd 0%, #f8f9fa 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            box-shadow: 0 4px 20px rgba(13,71,161,0.2);
            border-bottom: none;
        }
        
        .navbar-brand {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 2px;
        }
        
        .navbar-brand:hover {
            color: #fff;
        }
        
        .sidebar {
            background: #fff;
            min-height: calc(100vh - 80px);
            box-shadow: 4px 0 20px rgba(0,0,0,0.08);
            border-right: none;
        }
        
        .sidebar .nav-link {
            color: #424242;
            padding: 16px 28px;
            margin: 6px 16px;
            font-weight: 500;
            border-left: 3px solid transparent;
        }
        
        .sidebar .nav-link:hover {
            background: #e3f2fd;
            color: #1565c0;
            border-left-color: #1565c0;
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, #e3f2fd, #fff);
            color: #0d47a1;
            font-weight: 700;
            border-left-color: #0d47a1;
        }
        
        .sidebar .nav-link.logout {
            color: #e53935;
            margin-top: 20px;
            border-top: 1px solid #f0f0f0;
            padding-top: 20px;
        }
        
        .sidebar .nav-link.logout:hover {
            background: #ffebee;
            color: #c62828;
            border-left-color: #e53935;
        }
        
        .main-content {
            background: transparent;
            border-radius: 0;
            box-shadow: none;
            margin: 30px;
            padding: 0;
        }
        
        .content-header {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                AIR SIERRA
            </a>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2">
                <div class="sidebar">
                    <nav class="nav flex-column pt-4">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('asset-galon') ? 'active' : '' }}" href="{{ route('asset-galon') }}">
                            Asset Galon Sierra
                        </a>
                        <a class="nav-link {{ request()->routeIs('kemasan-masuk') ? 'active' : '' }}" href="{{ route('kemasan-masuk') }}">
                            Kemasan Masuk
                        </a>
                        <a class="nav-link {{ request()->routeIs('kemasan-keluar') ? 'active' : '' }}" href="{{ route('kemasan-keluar') }}">
                            Kemasan Keluar
                        </a>
                        <a class="nav-link {{ request()->routeIs('galon-masuk') ? 'active' : '' }}" href="{{ route('galon-masuk') }}">
                            Galon Masuk
                        </a>
                        <a class="nav-link {{ request()->routeIs('galon-keluar') ? 'active' : '' }}" href="{{ route('galon-keluar') }}">
                            Galon Keluar
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link logout w-100 text-start" style="background: none; border: none; cursor: pointer;">
                                Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>