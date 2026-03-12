<script setup>
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

const hppData = {
    'Classic Cup 220ml': 14807,
    'Botol compact 220ml': 13784,
    'Botol premium 350ml': 29099,
    'Classic botol 600ml': 28073,
    'Classic botol 1500ml': 28500
};

const form = ref({
    barang: '',
    dus: '',
    hargaJual: ''
});

const calculated = computed(() => {
    const barang = form.value.barang;
    const dus = parseInt(form.value.dus) || 0;
    const hargaJual = parseInt(form.value.hargaJual) || 0;
    
    if (barang && dus > 0 && hargaJual > 0) {
        const hppPerDus = hppData[barang] || 0;
        const ppnPerDus = Math.round(hppPerDus * 0.11);
        const hppPlusPpn = hppPerDus + ppnPerDus;
        const totalHpp = hppPerDus * dus;
        const totalJual = hargaJual * dus;
        const profit = totalJual - totalHpp;
        const margin = totalJual > 0 ? ((profit / totalJual) * 100).toFixed(2) : 0;
        
        return {
            valid: true,
            hppPerDus,
            ppnPerDus,
            hppPlusPpn,
            totalHpp,
            totalJual,
            profit,
            margin
        };
    }
    
    return {
        valid: false,
        hppPerDus: 0,
        ppnPerDus: 0,
        hppPlusPpn: 0,
        totalHpp: 0,
        totalJual: 0,
        profit: 0,
        margin: 0
    };
});

const formatRupiah = (val) => 'Rp ' + Math.floor(val || 0).toLocaleString('id-ID');
</script>

<template>
    <AppLayout>
        <Head title="Kalkulator HPP - Sierra 2025" />

        <div class="mb-8">
            <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Kalkulator HPP & Margin</h2>
            <p class="text-slate-500 italic text-sm">Hitung simulasi Harga Pokok Penjualan (HPP) dan Proyeksi Keuntungan</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Column: Inputs -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-card rounded-3xl p-6 shadow-sm border border-slate-100">
                    <h3 class="text-lg font-black mb-6 flex items-center text-slate-800">
                        <i class="fas fa-keyboard border p-1.5 rounded-lg bg-indigo-50 border-indigo-200 text-indigo-600 mr-3 text-sm"></i>
                        Parameter Simulasi
                    </h3>
                    
                    <div class="space-y-5">
                        <!-- Pilih Barang -->
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Pilih Varian Kemasan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-box text-slate-400"></i>
                                </div>
                                <select v-model="form.barang" class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none appearance-none bg-white font-medium text-slate-700 transition-all shadow-sm">
                                    <option value="" disabled hidden>-- Pilih Produk --</option>
                                    <option value="Classic Cup 220ml">Classic Cup 220ml</option>
                                    <option value="Botol compact 220ml">Botol compact 220ml</option>
                                    <option value="Botol premium 350ml">Botol premium 350ml</option>
                                    <option value="Classic botol 600ml">Classic botol 600ml</option>
                                    <option value="Classic botol 1500ml">Classic botol 1500ml</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-slate-400 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Jumlah Dus -->
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Volume Penjualan (Dus)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-layer-group text-slate-400"></i>
                                </div>
                                <input type="number" v-model="form.dus" min="1" placeholder="Cth: 50" class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white font-medium text-slate-700 transition-all shadow-sm">
                            </div>
                        </div>
                        
                        <!-- Harga Jual -->
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block flex justify-between">
                                Harga Jual per Dus 
                                <span class="text-red-400 tracking-normal capitalize text-[10px]">(Di Luar PPN)</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 font-bold">Rp</span>
                                </div>
                                <input type="number" v-model="form.hargaJual" min="0" placeholder="Cth: 18000" class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none bg-white font-medium text-slate-700 transition-all shadow-sm">
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="!calculated.valid" class="mt-6 p-4 rounded-xl border border-indigo-100 bg-indigo-50/50">
                        <p class="text-sm text-indigo-800 text-center font-medium">Lengkapi seluruh kolom di atas untuk memuat hasil kalkulasi.</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Results Dashboard -->
            <div class="lg:col-span-8 relative">
                <!-- Overlay Blur if Invalid -->
                <div v-if="!calculated.valid" class="absolute inset-0 z-10 backdrop-blur-sm bg-white/40 flex items-center justify-center rounded-3xl transition-all duration-300">
                    <div class="bg-white px-6 py-4 rounded-2xl shadow-xl flex items-center gap-3">
                        <i class="fas fa-lock text-slate-300 text-2xl"></i>
                        <span class="font-bold text-slate-400 uppercase tracking-widest text-sm">Menunggu Input Data</span>
                    </div>
                </div>

                <div :class="['transition-all duration-500', !calculated.valid ? 'opacity-30 pointer-events-none grayscale' : 'opacity-100']">
                    <!-- Top Highlight Cards (Profit & Margin) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="glass-card p-6 rounded-3xl border-l-4 border-emerald-500 relative overflow-hidden flex flex-col justify-center shadow-md bg-gradient-to-br from-white to-emerald-50/30">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.03] text-7xl pointer-events-none"><i class="fas fa-hand-holding-usd"></i></div>
                            <p class="text-sm text-emerald-600/80 font-bold uppercase tracking-wider mb-1 relative z-10">Proyeksi Laba Bersih</p>
                            <p class="text-4xl font-black text-slate-900 relative z-10 tracking-tight">{{ formatRupiah(calculated.profit) }}</p>
                            <p class="text-xs text-slate-500 mt-2 font-medium relative z-10">{{ form.dus || 0 }} Dus × (Omset - Modal)</p>
                        </div>

                        <div class="glass-card p-6 rounded-3xl border-l-4 border-blue-500 relative overflow-hidden flex flex-col justify-center shadow-md bg-gradient-to-br from-white to-blue-50/30">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-[0.03] text-7xl pointer-events-none"><i class="fas fa-percent"></i></div>
                            <p class="text-sm text-blue-600/80 font-bold uppercase tracking-wider mb-1 relative z-10">Rasio Margin Keuntungan</p>
                            <div class="flex items-baseline relative z-10 gap-1 mt-1">
                                <p class="text-4xl font-black text-slate-900 tracking-tight">{{ calculated.margin }}</p>
                                <span class="text-2xl font-black text-slate-900">%</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-2 font-medium relative z-10">Dari {{ formatRupiah(calculated.totalJual) }} (Omset Penjualan)</p>
                        </div>
                    </div>

                    <!-- Breakdown Metrics Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Per Dus Metrics -->
                        <div class="glass-card p-5 rounded-2xl border border-slate-100 flex flex-col">
                            <p class="text-xs text-slate-500 uppercase font-bold mb-3 flex items-center"><i class="fas fa-tag text-slate-400 mr-2"></i>Komponen Harga Per Dus</p>
                            <div class="space-y-3 mt-auto">
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase font-bold">HPP Dasar Paberik</p>
                                    <p class="text-lg font-black text-slate-800">{{ formatRupiah(calculated.hppPerDus) }}</p>
                                </div>
                                <div class="pt-3 border-t border-slate-100">
                                    <p class="text-[10px] text-slate-400 uppercase font-bold">Beban Pajak PPN (11%)</p>
                                    <p class="text-lg font-black text-red-500">{{ formatRupiah(calculated.ppnPerDus) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Keseluruhan -->
                        <div class="glass-card p-5 rounded-2xl border border-slate-100 relative overflow-hidden bg-slate-50/50 flex flex-col">
                            <div class="absolute right-2 bottom-2 opacity-5 text-4xl pointer-events-none text-red-500"><i class="fas fa-wallet"></i></div>
                            <p class="text-xs text-slate-500 uppercase font-bold mb-1 flex items-center relative z-10"><i class="fas fa-arrow-down text-red-500 mr-2"></i>Total Modal / Cost</p>
                            <div class="mt-auto">
                                <p class="text-2xl font-black text-slate-900 relative z-10 block">{{ formatRupiah(calculated.totalHpp) }}</p>
                                <p class="text-[10px] text-slate-500 mt-1 relative z-10">Termasuk Ppn ({{ formatRupiah(calculated.hppPlusPpn) }} / Dus)</p>
                            </div>
                        </div>

                        <!-- Omset Keseluruhan -->
                        <div class="glass-card p-5 rounded-2xl border border-slate-100 relative overflow-hidden bg-emerald-50/10 flex flex-col">
                            <div class="absolute right-2 bottom-2 opacity-5 text-4xl pointer-events-none text-emerald-500"><i class="fas fa-sack-dollar"></i></div>
                            <p class="text-xs text-slate-500 uppercase font-bold mb-1 flex items-center relative z-10"><i class="fas fa-arrow-up text-emerald-500 mr-2"></i>Total Penjualan / Omset</p>
                            <div class="mt-auto">
                                <p class="text-2xl font-black text-slate-900 relative z-10 block">{{ formatRupiah(calculated.totalJual) }}</p>
                                <p class="text-[10px] text-slate-500 mt-1 relative z-10">Kustom ({{ formatRupiah(form.hargaJual) }} / Dus)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
