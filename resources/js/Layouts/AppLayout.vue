<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const isSidebarClosed = ref(false);
const isMobileOverlayVisible = ref(false);

const isKemasanKeluarSubmenuOpen = ref(
    page.url.startsWith('/kemasan-keluar') || page.url.startsWith('/hpp-calculator')
);

const windowWidth = ref(window.innerWidth);
window.addEventListener('resize', () => {
    windowWidth.value = window.innerWidth;
});

const isScrolled = ref(false);
const handleScroll = (e) => {
    isScrolled.value = e.target.scrollTop > 20;
};

const form = useForm({});

const toggleSidebar = () => {
    if (window.innerWidth < 1024) {
        // Mobile behavior
        isMobileOverlayVisible.value = !isMobileOverlayVisible.value;
    } else {
        // Desktop behavior
        isSidebarClosed.value = !isSidebarClosed.value;
    }
};

const toggleSubmenu = () => {
    isKemasanKeluarSubmenuOpen.value = !isKemasanKeluarSubmenuOpen.value;
};

const confirmLogout = () => {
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
            form.post('/logout');
        }
    });
};
</script>

<template>
    <div class="flex min-h-screen relative">
        <!-- Sidebar -->
        <aside 
            :class="[
                'w-72 bg-slate-900 text-white fixed lg:sticky top-0 h-screen overflow-y-auto z-50 transition-transform duration-300 ease-in-out',
                { '-translate-x-full': isSidebarClosed || !isMobileOverlayVisible && windowWidth < 1024 },
                { 'lg:translate-x-0': !isSidebarClosed },
                { 'translate-x-0': isMobileOverlayVisible }
            ]"
        >
            <div class="p-8 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black tracking-tighter">DATA <span class="text-blue-500">SIERRA</span></h1>
                    <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-[0.2em]">Management System</p>
                </div>
                <button @click="toggleSidebar" class="lg:hidden text-slate-400"><i class="fas fa-times"></i></button>
            </div>
            
            <nav class="mt-4">
                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mb-2 tracking-widest">Utama</p>
                <Link href="/dashboard" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url === '/dashboard' }]">
                    <i class="fas fa-chart-pie w-6 group-hover:text-blue-400"></i> Dashboard
                </Link>
                
                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Air Kemasan</p>
                <Link href="/kemasan-masuk" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/kemasan-masuk') }]">
                    <i class="fas fa-arrow-down w-6 group-hover:text-green-400"></i> Kemasan Masuk
                </Link>
                <div>
                    <div @click="toggleSubmenu" :class="['nav-link flex items-center justify-between px-8 py-4 group cursor-pointer', { 'active': $page.url === '/kemasan-keluar' }]">
                        <div class="flex items-center">
                            <i class="fas fa-arrow-up w-6 group-hover:text-orange-400"></i> Kemasan Keluar
                        </div>
                        <button class="p-1">
                            <i :class="['fas text-xs transition-transform', isKemasanKeluarSubmenuOpen ? 'fa-chevron-up' : 'fa-chevron-down']"></i>
                        </button>
                    </div>
                    <div :class="['submenu', { 'open': isKemasanKeluarSubmenuOpen }]">
                        <Link href="/kemasan-keluar" :class="['nav-link submenu-link flex items-center py-3 group', { 'active': $page.url === '/kemasan-keluar' }]">
                            <i class="fas fa-box w-6 group-hover:text-orange-400"></i> Data Keluar
                        </Link>
                        <Link href="/hpp-calculator" :class="['nav-link submenu-link flex items-center py-3 group', { 'active': $page.url === '/hpp-calculator' }]">
                            <i class="fas fa-calculator w-6 group-hover:text-purple-400"></i> Kalkulator HPP
                        </Link>
                    </div>
                </div>

                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Air Galon 19Lt</p>
                <Link href="/galon-masuk" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/galon-masuk') }]">
                    <i class="fas fa-fill-drip w-6 group-hover:text-blue-400"></i> Galon Masuk
                </Link>
                <Link href="/galon-keluar" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/galon-keluar') }]">
                    <i class="fas fa-truck w-6 group-hover:text-orange-400"></i> Galon Keluar
                </Link>

                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Manajemen Aset & Master</p>
                <Link href="/asset-galon" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/asset-galon') }]">
                    <i class="fas fa-boxes-stacked w-6 group-hover:text-blue-400"></i> Asset Galon
                </Link>
                <Link href="/products" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/products') }]">
                    <i class="fas fa-tags w-6 group-hover:text-indigo-400"></i> Master Harga Produk
                </Link>
                
                <p class="px-8 text-[10px] font-bold text-slate-500 uppercase mt-6 mb-2 tracking-widest">Sistem</p>
                <Link href="/recycle-bin" :class="['nav-link flex items-center px-8 py-4 group', { 'active': $page.url.startsWith('/recycle-bin') }]">
                    <i class="fas fa-trash-alt w-6 group-hover:text-red-400"></i> Recycle Bin
                </Link>
                
                <div class="mt-6 border-t border-slate-800 pt-6">
                    <button @click="confirmLogout" class="nav-link flex items-center px-8 py-4 group w-full text-left hover:text-red-400">
                        <i class="fas fa-sign-out-alt w-6 group-hover:text-red-400"></i> Logout
                    </button>
                </div>
            </nav>
        </aside>

        <!-- Overlay for mobile -->
        <div v-show="isMobileOverlayVisible" @click="toggleSidebar" class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

        <!-- Main Area -->
        <main class="flex-1 w-full min-w-0 flex flex-col h-screen overflow-y-auto bg-slate-50/30" @scroll="handleScroll">
            <!-- Topbar (Glassmorphism & Shrinking Header) -->
            <header :class="[
                'sticky top-0 z-40 flex justify-between items-center transition-all duration-300',
                isScrolled ? 'bg-white/80 backdrop-blur-md border-b border-slate-200/50 shadow-sm py-2 px-4 lg:px-10' : 'bg-transparent py-4 px-4 lg:px-10'
            ]">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" class="lg:hidden text-slate-600 p-2 hover:bg-slate-100/50 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
                <div class="flex items-center gap-4" v-if="user">
                    <Link href="/account" class="flex items-center gap-4 group cursor-pointer hover:bg-slate-50 p-1 lg:p-2 rounded-xl transition-all">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ user?.name }}</p>
                            <p class="text-[10px] uppercase tracking-wider font-bold mt-0.5 " :class="user?.role === 'superadmin' ? 'text-indigo-500' : 'text-slate-400'">
                                {{ user?.role === 'superadmin' ? 'Super Administrator' : 'Administrator Biasa' }}
                            </p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-blue-600 group-hover:bg-indigo-600 transition-colors flex items-center justify-center text-white font-bold shadow-md shadow-blue-200">
                            {{ user?.name ? user.name.substring(0, 1).toUpperCase() : 'U' }}
                        </div>
                    </Link>
                </div>
            </header>

            <div class="p-4 lg:p-10 max-w-[1600px] mx-auto fade-in w-full">
                <!-- Global Flash Messages -->
                <div v-if="$page.props.flash?.success" class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ $page.props.flash.success }}</span>
                </div>
                <div v-if="$page.props.flash?.error" class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ $page.props.flash.error }}</span>
                </div>
                
                <slot />
            </div>
        </main>
    </div>
</template>

<style scoped>
.nav-link { 
    cursor: pointer; 
    transition: all 0.2s ease; 
    border-left: 4px solid transparent; 
}
.nav-link:hover { 
    background-color: #1e293b; 
    color: #3b82f6; 
}
.nav-link.active { 
    background-color: #1e293b; 
    color: #3b82f6; 
    border-left: 4px solid #3b82f6; 
}
.submenu { 
    max-height: 0; 
    overflow: hidden; 
    transition: max-height 0.3s ease; 
}
.submenu.open { 
    max-height: 200px; 
}
.submenu-link { 
    padding-left: 3.5rem; 
    font-size: 0.875rem; 
}
</style>
