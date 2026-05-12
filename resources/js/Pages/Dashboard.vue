<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import Chart from 'chart.js/auto';

const props = defineProps({
    kemasanMasukTotal: Number,
    kemasanKeluarTotal: Number,
    kemasanProfit: Number,
    kemasanNonProfit: Number,
    kemasanBalance: Number,
    galonMasukTotal: Number,
    galonKeluarTotal: Number,
    galonBalance: Number,
    galon20k: Object,
    galon19k: Object,
    galon9k: Object,
    totalAssetGalon: Number,
    assetLocations: Number,
    totalMasuk: Number,
    totalKeluar: Number,
    overallBalance: Number,
    recentTransactions: [Array, Object],
    monthlyStats: [Array, Object],
    allData: [Array, Object]
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const currentTime = ref('00:00:00');
const currentDate = ref('Loading...');
let clockInterval = null;

const formatRupiah = (value) => {
    return 'Rp. ' + Math.floor(value || 0).toLocaleString('id-ID');
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID');
};

// Clock
const updateClock = () => {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    currentTime.value = `${hours}:${minutes}:${seconds}`;
    
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    currentDate.value = now.toLocaleDateString('id-ID', options);
};

// Filter logic
const selectedMonth = ref('');
const availableMonths = ref([]);

const getMonthIndex = (monthName) => {
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return months.indexOf(monthName);
};

const populateMonthFilter = () => {
    const months = new Set();
    props.allData.forEach(item => {
        const date = new Date(item.tanggal);
        const monthYear = date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        months.add(monthYear);
    });
    
    availableMonths.value = Array.from(months).sort((a, b) => {
        const dateA = new Date(a.split(' ')[1], getMonthIndex(a.split(' ')[0]));
        const dateB = new Date(b.split(' ')[1], getMonthIndex(b.split(' ')[0]));
        return dateB - dateA;
    });
};

// Local reactive state for stats so they can be filtered
const stats = ref({
    totalMasuk: props.totalMasuk,
    totalKeluar: props.totalKeluar,
    overallBalance: props.overallBalance,
    kemasanMasukTotal: props.kemasanMasukTotal,
    kemasanKeluarTotal: props.kemasanKeluarTotal,
    kemasanProfit: props.kemasanProfit,
    kemasanNonProfit: props.kemasanNonProfit,
    kemasanBalance: props.kemasanBalance,
    galonMasukTotal: props.galonMasukTotal,
    galonKeluarTotal: props.galonKeluarTotal,
    galonBalance: props.galonBalance,
});

const galonStats = ref({
    galon20k_total: props.galon20k?.total || 0,
    galon20k_qty: props.galon20k?.qty || 0,
    galon19k_total: props.galon19k?.total || 0,
    galon19k_qty: props.galon19k?.qty || 0,
    galon9k_total: props.galon9k?.total || 0,
    galon9k_qty: props.galon9k?.qty || 0,
});

const filterByMonth = () => {
    if (!selectedMonth.value) {
        // Reset to original
        stats.value = {
            totalMasuk: props.totalMasuk,
            totalKeluar: props.totalKeluar,
            overallBalance: props.overallBalance,
            kemasanMasukTotal: props.kemasanMasukTotal,
            kemasanKeluarTotal: props.kemasanKeluarTotal,
            kemasanProfit: props.kemasanProfit,
            kemasanNonProfit: props.kemasanNonProfit,
            kemasanBalance: props.kemasanBalance,
            galonMasukTotal: props.galonMasukTotal,
            galonKeluarTotal: props.galonKeluarTotal,
            galonBalance: props.galonBalance,
        };
        galonStats.value = {
            galon20k_total: props.galon20k?.total || 0,
            galon20k_qty: props.galon20k?.qty || 0,
            galon19k_total: props.galon19k?.total || 0,
            galon19k_qty: props.galon19k?.qty || 0,
            galon9k_total: props.galon9k?.total || 0,
            galon9k_qty: props.galon9k?.qty || 0,
        };
        return;
    }
    
    const filteredData = props.allData.filter(item => {
        const date = new Date(item.tanggal);
        const monthYear = date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        return monthYear === selectedMonth.value;
    });
    
    stats.value.totalMasuk = filteredData.filter(i => i.type === 'masuk').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.totalKeluar = filteredData.filter(i => i.type === 'keluar').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.kemasanMasukTotal = filteredData.filter(i => i.category === 'kemasan' && i.type === 'masuk').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.kemasanKeluarTotal = filteredData.filter(i => i.category === 'kemasan' && i.type === 'keluar').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.kemasanProfit = filteredData.filter(i => i.category === 'kemasan' && i.type === 'keluar' && i.is_profit).reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.kemasanNonProfit = filteredData.filter(i => i.category === 'kemasan' && i.type === 'keluar' && !i.is_profit).reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.galonMasukTotal = filteredData.filter(i => i.category === 'galon' && i.type === 'masuk').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    stats.value.galonKeluarTotal = filteredData.filter(i => i.category === 'galon' && i.type === 'keluar').reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    
    stats.value.overallBalance = stats.value.totalKeluar - stats.value.totalMasuk;
    stats.value.kemasanBalance = stats.value.kemasanKeluarTotal - stats.value.kemasanMasukTotal;
    stats.value.galonBalance = stats.value.galonKeluarTotal - stats.value.galonMasukTotal;

    // Galon stats filtering
    const lokasi20k = ['Lantai 4 IPMS', 'Lantai 4 DAPEN', 'Lantai 3 MGIU', 'Lantai 2 INTENS', 'Lantai 2 IBP', 'WBI', 'Palasari IPMS produksi'];
    const lokasi19k = ['Palasari INTI Produksi', 'Palasari ME Produksi', 'Lantai 10', 'Lantai 9', 'Lantai 1 Lobby', 'ME', 'GEDUNG GKL', 'SEJATI', 'DOKUMEN', 'GUDANG'];
    const lokasi9k = ['Lantai 3 MBIP'];

    const galonData = filteredData.filter(i => i.category === 'galon' && i.type === 'keluar');
    
    const f20k = galonData.filter(i => lokasi20k.includes(i.kebutuhan_peruntukan));
    galonStats.value.galon20k_total = f20k.reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    galonStats.value.galon20k_qty = f20k.reduce((sum, i) => sum + parseInt(i.satuan_galon || 0), 0);
    
    const f19k = galonData.filter(i => lokasi19k.includes(i.kebutuhan_peruntukan));
    galonStats.value.galon19k_total = f19k.reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    galonStats.value.galon19k_qty = f19k.reduce((sum, i) => sum + parseInt(i.satuan_galon || 0), 0);
    
    const f9k = galonData.filter(i => lokasi9k.includes(i.kebutuhan_peruntukan));
    galonStats.value.galon9k_total = f9k.reduce((sum, i) => sum + parseFloat(i.harga_inc_ppn || 0), 0);
    galonStats.value.galon9k_qty = f9k.reduce((sum, i) => sum + parseInt(i.satuan_galon || 0), 0);
};

// Chart setup
const chartCanvas = ref(null);
let charInstance = null;

onMounted(() => {
    updateClock();
    clockInterval = setInterval(updateClock, 1000);
    populateMonthFilter();

    if (chartCanvas.value && props.monthlyStats) {
        charInstance = new Chart(chartCanvas.value, {
            type: 'line',
            data: {
                labels: props.monthlyStats.map(m => m.month),
                datasets: [
                    {
                        label: 'Profit',
                        data: props.monthlyStats.map(m => m.profit),
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Non-Profit',
                        data: props.monthlyStats.map(m => m.nonProfit),
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 11, weight: 'bold' } }
                    }
                },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});

onBeforeUnmount(() => {
    if (clockInterval) clearInterval(clockInterval);
    if (charInstance) charInstance.destroy();
});
</script>

<template>
    <AppLayout>
        <Head title="Dashboard - Sierra Inventory System" />

        <div class="mb-8 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div class="flex-1">
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Selamat Datang, {{ user?.name }}</h2>
                <p class="text-slate-500 italic text-sm">Sistem Inventory Management Air Sierra</p>
            </div>
            <div class="flex flex-row items-center gap-4 flex-wrap justify-end">
                <a href="/export/all?year=all" target="_blank" class="px-4 py-2 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-sm transition text-sm flex items-center">
                    <i class="fas fa-file-excel mr-2"></i> Download Semua
                </a>
                <select v-model="selectedMonth" @change="filterByMonth" class="px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold bg-white shadow-sm">
                    <option value="">Semua Bulan</option>
                    <option v-for="month in availableMonths" :key="month" :value="month">{{ month }}</option>
                </select>
                <div class="text-right border-l-2 pl-4 border-slate-200">
                    <div class="text-xl font-black text-blue-600 leading-none mb-1">{{ currentTime }}</div>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">{{ currentDate }}</p>
                </div>
            </div>
        </div>

        <!-- Main Balance Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="glass-card p-6 rounded-3xl shadow-lg border-l-4 border-green-500">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm text-slate-500 font-bold">Uang Masuk (Omset Total)</p>
                    <i class="fas fa-arrow-up border p-1.5 rounded-lg bg-green-50/50 border-green-200 text-green-500 text-sm"></i>
                </div>
                <p class="text-3xl font-black text-slate-900">{{ formatRupiah(stats.totalKeluar) }}</p>
                <p class="text-xs text-slate-500 mt-2 font-medium">Kms ({{ formatRupiah(stats.kemasanKeluarTotal) }}) + Gln ({{ formatRupiah(stats.galonKeluarTotal) }})</p>
            </div>
            
            <div class="glass-card p-6 rounded-3xl shadow-lg border-l-4 border-orange-500">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm text-slate-500 font-bold">Uang Keluar (Belanja Total)</p>
                    <i class="fas fa-arrow-down border p-1.5 rounded-lg bg-orange-50/50 border-orange-200 text-orange-500 text-sm"></i>
                </div>
                <p class="text-3xl font-black text-slate-900">{{ formatRupiah(stats.totalMasuk) }}</p>
                <p class="text-xs text-slate-500 mt-2 font-medium">Kms ({{ formatRupiah(stats.kemasanMasukTotal) }}) + Gln ({{ formatRupiah(stats.galonMasukTotal) }})</p>
            </div>
            
            <div :class="['glass-card p-6 rounded-3xl shadow-lg border-l-4', stats.overallBalance >= 0 ? 'border-blue-500' : 'border-red-500']">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm text-slate-500 font-bold">Balance Keseluruhan</p>
                    <i :class="['fas fa-balance-scale border p-1.5 rounded-lg text-sm', stats.overallBalance >= 0 ? 'bg-blue-50/50 border-blue-200 text-blue-500' : 'bg-red-50/50 border-red-200 text-red-500']"></i>
                </div>
                <p class="text-3xl font-black text-slate-900">{{ formatRupiah(stats.overallBalance) }}</p>
                <p class="text-xs text-slate-500 mt-2 font-semibold">{{ stats.overallBalance >= 0 ? 'Profit Bersih (Plus)' : 'Defisit (Minus)' }}</p>
            </div>
        </div>

        <!-- Kemasan Stats -->
        <div class="mb-8">
            <h3 class="text-lg font-black mb-4 flex items-center"><i class="fas fa-wine-bottle border p-1.5 rounded-lg bg-blue-50 border-blue-200 text-blue-600 mr-2 text-sm"></i> Statistik Air Kemasan</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="glass-card p-6 rounded-2xl border-l-4 border-orange-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-truck-loading"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Belanja Restock (Masuk)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.kemasanMasukTotal) }}</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-green-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-box-open"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Omset Penjualan (Keluar)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.kemasanKeluarTotal) }}</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-emerald-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-chart-line"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Profit (Komersial)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.kemasanProfit) }}</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-slate-400 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-hand-holding-heart"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Nilai Non-Profit (Keluar)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.kemasanNonProfit) }}</p>
                </div>
            </div>
        </div>

        <!-- Galon Stats -->
        <div class="mb-8">
            <h3 class="text-lg font-black mb-4 flex items-center"><i class="fas fa-fill-drip border p-1.5 rounded-lg bg-indigo-50 border-indigo-200 text-indigo-600 mr-2 text-sm"></i> Statistik Air Galon</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="glass-card p-6 rounded-2xl border-l-4 border-orange-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-truck-loading"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Belanja Restock (Masuk)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.galonMasukTotal) }}</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-green-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-parachute-box"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Omset Penjualan (Keluar)</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ formatRupiah(stats.galonKeluarTotal) }}</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-purple-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-database"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Total Asset Fisik Galon</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ totalAssetGalon }} Pcs</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-pink-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-map-marked-alt"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Penyebaran Distribusi</p>
                    <p class="text-xl font-black text-slate-900 relative z-10">{{ assetLocations }} Titik Lokasi</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div class="glass-card p-6 rounded-2xl border-l-4 border-blue-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-tags"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Distribusi Tier 1 (± Rp 20rb)</p>
                    <p class="text-2xl font-black text-slate-900 relative z-10">{{ formatRupiah(galonStats.galon20k_total) }}</p>
                    <p class="text-xs text-slate-500 mt-1 font-semibold relative z-10">{{ galonStats.galon20k_qty }} Galon Terjual</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-indigo-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-tags"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Distribusi Tier 2 (± Rp 19rb)</p>
                    <p class="text-2xl font-black text-slate-900 relative z-10">{{ formatRupiah(galonStats.galon19k_total) }}</p>
                    <p class="text-xs text-slate-500 mt-1 font-semibold relative z-10">{{ galonStats.galon19k_qty }} Galon Terjual</p>
                </div>
                <div class="glass-card p-6 rounded-2xl border-l-4 border-purple-500 relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.04] text-5xl pointer-events-none"><i class="fas fa-tags"></i></div>
                    <p class="text-sm text-slate-500 font-bold mb-1 relative z-10">Distribusi Dasar (± Rp 9rb)</p>
                    <p class="text-2xl font-black text-slate-900 relative z-10">{{ formatRupiah(galonStats.galon9k_total) }}</p>
                    <p class="text-xs text-slate-500 mt-1 font-semibold relative z-10">{{ galonStats.galon9k_qty }} Galon Terjual</p>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Balance Comparison -->
            <div class="glass-card p-6 rounded-3xl">
                <h3 class="text-lg font-black mb-4">Balance Comparison</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Kemasan Balance</span>
                            <span :class="['font-bold', stats.kemasanBalance >= 0 ? 'text-green-600' : 'text-red-600']">{{ formatRupiah(stats.kemasanBalance) }}</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3">
                            <div :class="[stats.kemasanBalance >= 0 ? 'bg-green-500' : 'bg-red-500', 'h-3 rounded-full']" :style="{ width: Math.min(Math.abs(stats.kemasanBalance) / Math.max(stats.kemasanMasukTotal, 1) * 100, 100) + '%' }"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Galon Balance</span>
                            <span :class="['font-bold', stats.galonBalance >= 0 ? 'text-green-600' : 'text-red-600']">{{ formatRupiah(stats.galonBalance) }}</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3">
                            <div :class="[stats.galonBalance >= 0 ? 'bg-green-500' : 'bg-red-500', 'h-3 rounded-full']" :style="{ width: Math.min(Math.abs(stats.galonBalance) / Math.max(stats.galonMasukTotal, 1) * 100, 100) + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profit Distribution -->
            <div class="glass-card p-6 rounded-3xl">
                <h3 class="text-lg font-black mb-4">Distribusi Kemasan Keluar</h3>
                <div style="height: 300px;">
                    <canvas ref="chartCanvas"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="glass-card rounded-3xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-xl font-black">Transaksi Terbaru</h3>
                <p class="text-sm text-slate-500">8 Transaksi terakhir lintas kategori</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Item</th>
                            <th class="px-6 py-4">Penerima/Lokasi</th>
                            <th class="px-6 py-4 text-right">Qty</th>
                            <th class="px-6 py-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <tr v-for="(trans, index) in recentTransactions" :key="index" class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 text-xs text-slate-500">{{ formatDate(trans.tanggal) }}</td>
                            <td class="px-6 py-4">
                                <span :class="['px-3 py-1 rounded-full text-[10px] font-bold uppercase', trans.type.includes('Masuk') ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700']">
                                    {{ trans.type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ trans.item }}</td>
                            <td class="px-6 py-4">{{ trans.penerima }}</td>
                            <td class="px-6 py-4 text-right font-mono text-xs">{{ trans.qty }}</td>
                            <td class="px-6 py-4 text-right font-bold text-blue-600">{{ formatRupiah(trans.total) }}</td>
                        </tr>
                        <tr v-if="!recentTransactions?.length">
                            <td colspan="6" class="px-6 py-4 text-center text-slate-500">Belum ada transaksi</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
