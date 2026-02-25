<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sierra Inventory System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 1); }
        .nav-link { cursor: pointer; transition: all 0.2s ease; border-left: 4px solid transparent; }
        .nav-link:hover { background-color: #1e293b; color: #3b82f6; }
        .nav-link.active { background-color: #1e293b; color: #3b82f6; border-left: 4px solid #3b82f6; }
        .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
        .submenu.open { max-height: 200px; }
        .submenu-link { padding-left: 3.5rem; font-size: 0.875rem; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        #sidebar { transition: transform 0.3s ease-in-out; }
        @media (max-width: 1024px) {
            #sidebar.closed { transform: translateX(-100%); }
        }
        .overflow-x-auto { -webkit-overflow-scrolling: touch; }
        @media (max-width: 768px) {
            .overflow-x-auto table { min-width: 1000px; }
        }
    </style>
</head>
<body class="text-slate-800 overflow-x-hidden">
    <div class="flex min-h-screen relative">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-slate-900 text-white fixed lg:sticky top-0 h-screen overflow-y-auto z-50 closed lg:block">
            <div class="p-8 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black tracking-tighter">DATA <span class="text-blue-500">SIERRA</span></h1>
                    <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-[0.2em]">Management System</p>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400"><i class="fas fa-times"></i></button>
            </div>
            
            <nav class="mt-4">
                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mb-2 tracking-widest">Utama</p>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-chart-pie w-6 group-hover:text-blue-400"></i> Dashboard
                </a>
                
                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Air Kemasan</p>
                <a href="{{ route('kemasan-masuk') }}" class="nav-link {{ request()->routeIs('kemasan-masuk') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-arrow-down w-6 group-hover:text-green-400"></i> Kemasan Masuk
                </a>
                <div>
                    <a href="{{ route('kemasan-keluar') }}" class="nav-link {{ request()->routeIs('kemasan-keluar') && !request()->routeIs('hpp-calculator') ? 'active' : '' }} flex items-center justify-between px-8 py-4 group">
                        <div class="flex items-center">
                            <i class="fas fa-arrow-up w-6 group-hover:text-orange-400"></i> Kemasan Keluar
                        </div>
                        <button onclick="event.preventDefault(); event.stopPropagation(); toggleSubmenu('kemasan-keluar-submenu')" class="p-1">
                            <i id="kemasan-keluar-chevron" class="fas fa-chevron-down text-xs transition-transform"></i>
                        </button>
                    </a>
                    <div id="kemasan-keluar-submenu" class="submenu {{ request()->routeIs('kemasan-keluar') || request()->routeIs('hpp-calculator') ? 'open' : '' }}">
                        <a href="{{ route('kemasan-keluar') }}" class="nav-link submenu-link {{ request()->routeIs('kemasan-keluar') && !request()->routeIs('hpp-calculator') ? 'active' : '' }} flex items-center py-3 group">
                            <i class="fas fa-box w-6 group-hover:text-orange-400"></i> Data Keluar
                        </a>
                        <a href="{{ route('hpp-calculator') }}" class="nav-link submenu-link {{ request()->routeIs('hpp-calculator') ? 'active' : '' }} flex items-center py-3 group">
                            <i class="fas fa-calculator w-6 group-hover:text-purple-400"></i> Kalkulator HPP
                        </a>
                    </div>
                </div>

                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Air Galon 19Lt</p>
                <a href="{{ route('galon-masuk') }}" class="nav-link {{ request()->routeIs('galon-masuk') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-fill-drip w-6 group-hover:text-blue-400"></i> Galon Masuk
                </a>
                <a href="{{ route('galon-keluar') }}" class="nav-link {{ request()->routeIs('galon-keluar') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-truck w-6 group-hover:text-orange-400"></i> Galon Keluar
                </a>

                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Manajemen Aset</p>
                <a href="{{ route('asset-galon') }}" class="nav-link {{ request()->routeIs('asset-galon') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-boxes-stacked w-6 group-hover:text-blue-400"></i> Asset Galon
                </a>
                
                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="mt-6 border-t border-slate-800 pt-6">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="nav-link flex items-center px-8 py-4 group w-full text-left hover:text-red-400">
                        <i class="fas fa-sign-out-alt w-6 group-hover:text-red-400"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Overlay for mobile -->
        <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- Main Area -->
        <main class="flex-1 w-full min-w-0">
            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 p-4 sticky top-0 z-30 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-600 p-2 hover:bg-slate-100 rounded-lg">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-500">Inventory Officer</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-md shadow-blue-200">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                </div>
            </header>

            <div class="p-4 lg:p-10 max-w-[1600px] mx-auto fade-in">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('closed');
            overlay.classList.toggle('hidden');
        }

        function toggleSubmenu(id) {
            const submenu = document.getElementById(id);
            const chevron = document.getElementById(id.replace('-submenu', '-chevron'));
            submenu.classList.toggle('open');
            chevron.classList.toggle('fa-chevron-down');
            chevron.classList.toggle('fa-chevron-up');
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: "Apakah Anda yakin ingin keluar dari sistem?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logoutForm').submit();
                }
            });
        }

        // Global alert functions
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message,
                confirmButtonColor: '#3b82f6'
            });
        }

        function showConfirm(title, text, callback) {
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }
    </script>
</body>
</html>