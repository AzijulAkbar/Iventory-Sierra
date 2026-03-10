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

const formatRupiah = (val) => 'Rp ' + (val || 0).toLocaleString('id-ID');
</script>

<template>
    <AppLayout>
        <Head title="Kalkulator HPP - Sierra 2025" />

        <div class="mb-6">
            <h2 class="text-2xl font-black">Kalkulator HPP</h2>
            <p class="text-slate-500 italic">Hitung Harga Pokok Penjualan dan Profit Margin</p>
        </div>

        <div class="glass-card rounded-3xl p-8 max-w-3xl">
            <div class="space-y-6">
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Pilih Barang</label>
                    <select v-model="form.barang" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
                        <option value="">Pilih Barang</option>
                        <option value="Classic Cup 220ml">Classic Cup 220ml</option>
                        <option value="Botol compact 220ml">Botol compact 220ml</option>
                        <option value="Botol premium 350ml">Botol premium 350ml</option>
                        <option value="Classic botol 600ml">Classic botol 600ml</option>
                        <option value="Classic botol 1500ml">Classic botol 1500ml</option>
                    </select>
                </div>
                
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Jumlah Dus</label>
                    <input type="number" v-model="form.dus" min="1" placeholder="Masukkan jumlah dus" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
                </div>
                
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Harga Jual per Dus (Exc PPN)</label>
                    <input type="number" v-model="form.hargaJual" min="0" placeholder="Masukkan harga jual" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
                </div>

                <div class="p-6 bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl border border-purple-100">
                    <p class="text-sm font-bold text-slate-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-calculator text-purple-600"></i>
                        Hasil Perhitungan HPP
                    </p>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                            <span class="text-slate-600 font-medium">HPP per Dus:</span>
                            <p class="font-bold text-purple-700 text-lg">{{ formatRupiah(calculated.hppPerDus) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                            <span class="text-slate-600 font-medium">PPN 11%:</span>
                            <p class="font-bold text-purple-700 text-lg">{{ formatRupiah(calculated.ppnPerDus) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                            <span class="text-slate-600 font-medium">HPP + PPN:</span>
                            <p class="font-bold text-purple-700 text-lg">{{ formatRupiah(calculated.hppPlusPpn) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                            <span class="text-slate-600 font-medium">Total HPP:</span>
                            <p class="font-bold text-purple-700 text-lg">{{ formatRupiah(calculated.totalHpp) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                            <span class="text-slate-600 font-medium">Total Harga Jual:</span>
                            <p class="font-bold text-purple-700 text-lg">{{ formatRupiah(calculated.totalJual) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200">
                            <span class="text-slate-700 font-bold flex items-center gap-2">
                                <i class="fas fa-coins text-green-600"></i>
                                Profit:
                            </span>
                            <p class="font-black text-green-700 text-xl">{{ formatRupiah(calculated.profit) }}</p>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200">
                            <span class="text-slate-700 font-bold flex items-center gap-2">
                                <i class="fas fa-percentage text-green-600"></i>
                                Margin:
                            </span>
                            <p class="font-black text-green-700 text-xl">{{ calculated.margin }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
