<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sierra Inventory System 2025')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @if(request()->routeIs('kemasan-masuk'))
        <link href="{{ asset('css/kemasan-masuk.css') }}" rel="stylesheet">
    @endif
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 1); }
        .nav-link { cursor: pointer; transition: all 0.2s ease; border-left: 4px solid transparent; }
        .nav-link:hover { background-color: #1e293b; color: #3b82f6; }
        .nav-link.active { background-color: #1e293b; color: #3b82f6; border-left: 4px solid #3b82f6; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        #sidebar { transition: transform 0.3s ease-in-out; }
        @media (max-width: 1024px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="text-slate-800 overflow-x-hidden">
    <div class="flex min-h-screen relative">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-slate-900 text-white fixed lg:sticky top-0 h-screen overflow-y-auto z-50 lg:block">
            <div class="p-8 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black tracking-tighter">SIERRA <span class="text-blue-500">2025</span></h1>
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
                <a href="{{ route('kemasan-keluar') }}" class="nav-link {{ request()->routeIs('kemasan-keluar') ? 'active' : '' }} flex items-center px-8 py-4 group">
                    <i class="fas fa-arrow-up w-6 group-hover:text-orange-400"></i> Kemasan Keluar
                </a>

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
                
                <form method="POST" action="{{ route('logout') }}" class="mt-6 border-t border-slate-800 pt-6">
                    @csrf
                    <button type="submit" class="nav-link flex items-center px-8 py-4 group w-full text-left hover:text-red-400">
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

    <!-- Global Delete Option Modal -->
    <div id="delete-option-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold mb-4">Hapus Menu Dropdown</h3>
                <p class="text-slate-600 mb-6">Pilih menu yang ingin dihapus:</p>
                
                <div id="delete-options-list" class="space-y-2 mb-6 max-h-60 overflow-y-auto">
                    <!-- Options will be populated here -->
                </div>
                
                <div class="flex justify-center space-x-4">
                    <button onclick="closeDeleteOptionModal()" class="px-6 py-3 border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button id="confirm-delete-option" onclick="confirmDeleteOption()" class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition" disabled>
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        }

        // Global functions untuk dropdown management
        window.dropdownManager = {
            showDeleteOptions: function(category) {
                const modal = document.getElementById('delete-option-modal');
                if (!modal) return;
                
                const optionsList = document.getElementById('delete-options-list');
                const confirmBtn = document.getElementById('confirm-delete-option');
                
                // Reset
                optionsList.innerHTML = '';
                window.selectedDeleteCategory = category;
                window.selectedDeleteValue = null;
                confirmBtn.disabled = true;
                
                // Get options from select
                const select = document.getElementById(category);
                const options = Array.from(select.options).filter(option => 
                    option.value !== '' && option.value !== '__ADD_NEW__'
                );
                
                if (options.length === 0) {
                    optionsList.innerHTML = '<p class="text-slate-500 text-sm">Tidak ada menu untuk dihapus</p>';
                } else {
                    options.forEach(option => {
                        const div = document.createElement('div');
                        div.className = 'flex items-center p-2 border rounded-lg hover:bg-red-50 cursor-pointer transition';
                        div.innerHTML = `
                            <input type="radio" name="delete-option" value="${option.value}" id="delete-${option.value}" class="mr-3">
                            <label for="delete-${option.value}" class="flex-1 text-left cursor-pointer">${option.textContent}</label>
                        `;
                        
                        div.addEventListener('click', () => {
                            const radio = div.querySelector('input[type="radio"]');
                            radio.checked = true;
                            window.selectedDeleteValue = radio.value;
                            confirmBtn.disabled = false;
                            
                            // Remove selection from others
                            document.querySelectorAll('#delete-options-list > div').forEach(d => {
                                d.classList.remove('bg-red-100', 'border-red-300');
                            });
                            div.classList.add('bg-red-100', 'border-red-300');
                        });
                        
                        optionsList.appendChild(div);
                    });
                }
                
                modal.classList.remove('hidden');
            },

            closeDeleteOptionModal: function() {
                const modal = document.getElementById('delete-option-modal');
                if (modal) {
                    modal.classList.add('hidden');
                    window.selectedDeleteCategory = null;
                    window.selectedDeleteValue = null;
                }
            },

            confirmDeleteOption: function() {
                if (!window.selectedDeleteCategory || !window.selectedDeleteValue) {
                    alert('Silakan pilih menu yang ingin dihapus');
                    return;
                }
                
                // Kirim request hapus ke server
                fetch('/api/dropdown-option/delete', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        category: window.selectedDeleteCategory,
                        value: window.selectedDeleteValue
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Hapus option dari select
                        const select = document.getElementById(window.selectedDeleteCategory);
                        const optionToRemove = select.querySelector(`option[value="${window.selectedDeleteValue}"]`);
                        if (optionToRemove) {
                            optionToRemove.remove();
                        }
                        
                        // Reset select jika option yang dihapus sedang dipilih
                        if (select.value === window.selectedDeleteValue) {
                            select.value = '';
                            // Trigger change event jika ada
                            const event = new Event('change');
                            select.dispatchEvent(event);
                        }
                        
                        this.closeDeleteOptionModal();
                        this.showSuccessToast(`Menu "${window.selectedDeleteValue}" berhasil dihapus!`);
                    } else {
                        alert(data.message || 'Terjadi kesalahan saat menghapus menu');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus menu');
                });
            },

            showSuccessToast: function(message) {
                // Buat toast notification dengan animasi opacity
                const toast = document.createElement('div');
                toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 opacity-0 transition-opacity duration-300';
                toast.innerHTML = `<i class="fas fa-check mr-2"></i>${message}`;
                
                document.body.appendChild(toast);
                
                // Animate in dengan opacity
                setTimeout(() => {
                    toast.style.opacity = '1';
                }, 100);
                
                // Animate out dan remove
                setTimeout(() => {
                    toast.style.opacity = '0';
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                }, 3000);
            }
        };

        // Global functions untuk backward compatibility
        function showDeleteOptions(category) {
            window.dropdownManager.showDeleteOptions(category);
        }

        function closeDeleteOptionModal() {
            window.dropdownManager.closeDeleteOptionModal();
        }

        function confirmDeleteOption() {
            window.dropdownManager.confirmDeleteOption();
        }
    </script>
</body>
</html>