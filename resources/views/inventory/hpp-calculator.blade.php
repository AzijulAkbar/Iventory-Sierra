@extends('layouts.modern')

@section('title', 'Kalkulator HPP - Sierra 2025')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-black">Kalkulator HPP</h2>
    <p class="text-slate-500 italic">Hitung Harga Pokok Penjualan dan Profit Margin</p>
</div>

<div class="glass-card rounded-3xl p-8 max-w-3xl">
    <div class="space-y-6">
        <div>
            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Pilih Barang</label>
            <select id="hpp_barang" onchange="calculateHpp()" autocomplete="off" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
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
            <input type="number" id="hpp_dus" min="1" oninput="calculateHpp()" placeholder="Masukkan jumlah dus" autocomplete="off" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
        </div>
        
        <div>
            <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Harga Jual per Dus (Exc PPN)</label>
            <input type="number" id="hpp_harga" min="0" oninput="calculateHpp()" placeholder="Masukkan harga jual" autocomplete="off" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
        </div>

        <div class="p-6 bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl border border-purple-100">
            <p class="text-sm font-bold text-slate-700 mb-4 flex items-center gap-2">
                <i class="fas fa-calculator text-purple-600"></i>
                Hasil Perhitungan HPP
            </p>
            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                    <span class="text-slate-600 font-medium">HPP per Dus:</span>
                    <p id="hpp_result_per_dus" class="font-bold text-purple-700 text-lg">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                    <span class="text-slate-600 font-medium">PPN 11%:</span>
                    <p id="hpp_result_ppn" class="font-bold text-purple-700 text-lg">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                    <span class="text-slate-600 font-medium">HPP + PPN:</span>
                    <p id="hpp_result_hpp_ppn" class="font-bold text-purple-700 text-lg">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                    <span class="text-slate-600 font-medium">Total HPP:</span>
                    <p id="hpp_result_total" class="font-bold text-purple-700 text-lg">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-white rounded-xl">
                    <span class="text-slate-600 font-medium">Total Harga Jual:</span>
                    <p id="hpp_result_jual" class="font-bold text-purple-700 text-lg">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200">
                    <span class="text-slate-700 font-bold flex items-center gap-2">
                        <i class="fas fa-coins text-green-600"></i>
                        Profit:
                    </span>
                    <p id="hpp_result_profit" class="font-black text-green-700 text-xl">Rp 0</p>
                </div>
                <div class="flex justify-between items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-200">
                    <span class="text-slate-700 font-bold flex items-center gap-2">
                        <i class="fas fa-percentage text-green-600"></i>
                        Margin:
                    </span>
                    <p id="hpp_result_margin" class="font-black text-green-700 text-xl">0%</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const hppData = {
    'Classic Cup 220ml': 14807,
    'Botol compact 220ml': 13784,
    'Botol premium 350ml': 29099,
    'Classic botol 600ml': 28073,
    'Classic botol 1500ml': 28500
};

window.onload = function() {
    document.getElementById('hpp_barang').value = '';
    document.getElementById('hpp_dus').value = '';
    document.getElementById('hpp_harga').value = '';
};

function calculateHpp() {
    const barang = document.getElementById('hpp_barang').value;
    const dus = parseInt(document.getElementById('hpp_dus').value) || 0;
    const hargaJual = parseInt(document.getElementById('hpp_harga').value) || 0;
    
    if (barang && dus > 0 && hargaJual > 0) {
        const hppPerDus = hppData[barang] || 0;
        const ppnPerDus = Math.round(hppPerDus * 0.11);
        const hppPlusPpn = hppPerDus + ppnPerDus;
        const totalHpp = hppPerDus * dus;
        const totalJual = hargaJual * dus;
        const profit = totalJual - totalHpp;
        const margin = totalJual > 0 ? ((profit / totalJual) * 100).toFixed(2) : 0;
        
        document.getElementById('hpp_result_per_dus').textContent = 'Rp ' + hppPerDus.toLocaleString('id-ID');
        document.getElementById('hpp_result_ppn').textContent = 'Rp ' + ppnPerDus.toLocaleString('id-ID');
        document.getElementById('hpp_result_hpp_ppn').textContent = 'Rp ' + hppPlusPpn.toLocaleString('id-ID');
        document.getElementById('hpp_result_total').textContent = 'Rp ' + totalHpp.toLocaleString('id-ID');
        document.getElementById('hpp_result_jual').textContent = 'Rp ' + totalJual.toLocaleString('id-ID');
        document.getElementById('hpp_result_profit').textContent = 'Rp ' + profit.toLocaleString('id-ID');
        document.getElementById('hpp_result_margin').textContent = margin + '%';
    } else {
        document.getElementById('hpp_result_per_dus').textContent = 'Rp 0';
        document.getElementById('hpp_result_ppn').textContent = 'Rp 0';
        document.getElementById('hpp_result_hpp_ppn').textContent = 'Rp 0';
        document.getElementById('hpp_result_total').textContent = 'Rp 0';
        document.getElementById('hpp_result_jual').textContent = 'Rp 0';
        document.getElementById('hpp_result_profit').textContent = 'Rp 0';
        document.getElementById('hpp_result_margin').textContent = '0%';
    }
}
</script>
@endsection
