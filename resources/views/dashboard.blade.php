@extends('layouts.modern')

@section('title', 'Dashboard - Sierra Inventory System 2025')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang, {{ Auth::user()->name }}</h2>
        <p class="text-slate-500 italic">Sistem Inventory Management Air Sierra</p>
    </div>
    <div class="text-right">
        <div class="text-2xl font-black text-blue-600" id="clock">00:00:00</div>
        <p class="text-sm text-slate-500" id="date">Loading...</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="glass-card p-6 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-2xl"><i class="fas fa-wine-bottle text-xl"></i></div>
            <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full">+4.5%</span>
        </div>
        <p class="text-sm text-slate-500 font-medium">Stok Kemasan</p>
        <h3 class="text-3xl font-black mt-1">435 <span class="text-sm text-slate-400 font-normal tracking-tight">Dus</span></h3>
    </div>
    
    <div class="glass-card p-6 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-2xl"><i class="fas fa-fill-drip text-xl"></i></div>
            <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-full">Stabil</span>
        </div>
        <p class="text-sm text-slate-500 font-medium">Stok Galon</p>
        <h3 class="text-3xl font-black mt-1">35 <span class="text-sm text-slate-400 font-normal tracking-tight">Pcs</span></h3>
    </div>
    
    <div class="glass-card p-6 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-orange-100 text-orange-600 rounded-2xl"><i class="fas fa-box text-xl"></i></div>
            <span class="text-[10px] font-bold text-orange-600 bg-orange-50 px-2 py-1 rounded-full">135 Pcs</span>
        </div>
        <p class="text-sm text-slate-500 font-medium">Asset di Luar</p>
        <h3 class="text-3xl font-black mt-1">45 <span class="text-sm text-slate-400 font-normal tracking-tight">Titik</span></h3>
    </div>
    
    <div class="glass-card p-6 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
        <div class="flex justify-between items-start mb-4">
            <div class="p-3 bg-purple-100 text-purple-600 rounded-2xl"><i class="fas fa-file-invoice-dollar text-xl"></i></div>
            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">PPN 11%</span>
        </div>
        <p class="text-sm text-slate-500 font-medium">Potensi PPN</p>
        <h3 class="text-2xl font-black mt-1 text-purple-700">Rp 1,4M</h3>
    </div>
</div>

<!-- Recent Transactions Table -->
<div class="glass-card rounded-3xl overflow-hidden shadow-sm">
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-xl font-bold">Arus Barang Terbaru</h3>
            <p class="text-sm text-slate-500">5 Transaksi terakhir lintas kategori</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest">
                <tr>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Item</th>
                    <th class="px-8 py-4">Penerima</th>
                    <th class="px-8 py-4 text-right">Qty</th>
                    <th class="px-8 py-4 text-right">Total (Inc PPN)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <tr class="hover:bg-slate-50/50">
                    <td class="px-8 py-5"><span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Masuk</span></td>
                    <td class="px-8 py-5 font-semibold">Galon 19Lt Isi</td>
                    <td class="px-8 py-5">Geusan (Moch Toha)</td>
                    <td class="px-8 py-5 text-right font-mono">50</td>
                    <td class="px-8 py-5 text-right font-bold text-blue-600">Rp 550.005</td>
                </tr>
                <tr class="hover:bg-slate-50/50">
                    <td class="px-8 py-5"><span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase">Keluar</span></td>
                    <td class="px-8 py-5 font-semibold">Botol Compact 220ml</td>
                    <td class="px-8 py-5">Sobur (UKRI)</td>
                    <td class="px-8 py-5 text-right font-mono">24</td>
                    <td class="px-8 py-5 text-right font-bold text-blue-600">Rp 367.205</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
    
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('date').textContent = now.toLocaleDateString('id-ID', options);
}
updateClock();
setInterval(updateClock, 1000);
</script>
@endsection