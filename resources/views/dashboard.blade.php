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

<!-- Main Balance Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="glass-card p-6 rounded-3xl shadow-lg border-l-4 border-green-500">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-slate-500 uppercase tracking-wider">Total Pemasukan</p>
            <i class="fas fa-arrow-down text-green-500 text-xl"></i>
        </div>
        <p class="text-3xl font-black text-green-600">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">Kemasan + Galon</p>
    </div>
    
    <div class="glass-card p-6 rounded-3xl shadow-lg border-l-4 border-orange-500">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-slate-500 uppercase tracking-wider">Total Pengeluaran</p>
            <i class="fas fa-arrow-up text-orange-500 text-xl"></i>
        </div>
        <p class="text-3xl font-black text-orange-600">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">Kemasan + Galon</p>
    </div>
    
    <div class="glass-card p-6 rounded-3xl shadow-lg border-l-4 {{ $overallBalance >= 0 ? 'border-blue-500' : 'border-red-500' }}">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-slate-500 uppercase tracking-wider">Balance Keseluruhan</p>
            <i class="fas fa-balance-scale {{ $overallBalance >= 0 ? 'text-blue-500' : 'text-red-500' }} text-xl"></i>
        </div>
        <p class="text-3xl font-black {{ $overallBalance >= 0 ? 'text-blue-600' : 'text-red-600' }}">Rp {{ number_format($overallBalance, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">{{ $overallBalance >= 0 ? 'Profit' : 'Loss' }}</p>
    </div>
</div>

<!-- Kemasan Stats -->
<div class="mb-6">
    <h3 class="text-lg font-black mb-4 flex items-center"><i class="fas fa-wine-bottle text-blue-600 mr-2"></i> Statistik Air Kemasan</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Masuk Total</p>
            <p class="text-xl font-black text-green-600">Rp {{ number_format($kemasanMasukTotal, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Keluar Total</p>
            <p class="text-xl font-black text-orange-600">Rp {{ number_format($kemasanKeluarTotal, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Profit</p>
            <p class="text-xl font-black text-green-700">Rp {{ number_format($kemasanProfit, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Non-Profit</p>
            <p class="text-xl font-black text-blue-700">Rp {{ number_format($kemasanNonProfit, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<!-- Galon Stats -->
<div class="mb-6">
    <h3 class="text-lg font-black mb-4 flex items-center"><i class="fas fa-fill-drip text-indigo-600 mr-2"></i> Statistik Air Galon</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Masuk Total</p>
            <p class="text-xl font-black text-green-600">Rp {{ number_format($galonMasukTotal, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Keluar Total</p>
            <p class="text-xl font-black text-orange-600">Rp {{ number_format($galonKeluarTotal, 0, ',', '.') }}</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Asset Galon</p>
            <p class="text-xl font-black text-purple-600">{{ $totalAssetGalon }} Pcs</p>
        </div>
        <div class="glass-card p-5 rounded-2xl">
            <p class="text-xs text-slate-500 uppercase mb-1">Lokasi Asset</p>
            <p class="text-xl font-black text-purple-600">{{ $assetLocations }} Titik</p>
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
                    <span class="font-bold {{ $kemasanBalance >= 0 ? 'text-green-600' : 'text-red-600' }}">Rp {{ number_format($kemasanBalance, 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-3">
                    <div class="{{ $kemasanBalance >= 0 ? 'bg-green-500' : 'bg-red-500' }} h-3 rounded-full" style="width: {{ min(abs($kemasanBalance) / max($kemasanMasukTotal, 1) * 100, 100) }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="font-semibold">Galon Balance</span>
                    <span class="font-bold {{ $galonBalance >= 0 ? 'text-green-600' : 'text-red-600' }}">Rp {{ number_format($galonBalance, 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-3">
                    <div class="{{ $galonBalance >= 0 ? 'bg-green-500' : 'bg-red-500' }} h-3 rounded-full" style="width: {{ min(abs($galonBalance) / max($galonMasukTotal, 1) * 100, 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Profit Distribution -->
    <div class="glass-card p-6 rounded-3xl">
        <h3 class="text-lg font-black mb-4">Distribusi Kemasan Keluar</h3>
        <div style="height: 300px;">
            <canvas id="profitChart"></canvas>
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
                @foreach($recentTransactions as $trans)
                <tr class="hover:bg-slate-50/50">
                    <td class="px-6 py-4 text-xs text-slate-500">{{ $trans['tanggal']->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase
                            {{ str_contains($trans['type'], 'Masuk') ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $trans['type'] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-semibold">{{ $trans['item'] }}</td>
                    <td class="px-6 py-4">{{ $trans['penerima'] }}</td>
                    <td class="px-6 py-4 text-right font-mono text-xs">{{ $trans['qty'] }}</td>
                    <td class="px-6 py-4 text-right font-bold text-blue-600">Rp {{ number_format($trans['total'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

// Profit Distribution Line Chart
new Chart(document.getElementById('profitChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyStats, 'month')) !!},
        datasets: [
            {
                label: 'Profit',
                data: {!! json_encode(array_column($monthlyStats, 'profit')) !!},
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6
            },
            {
                label: 'Non-Profit',
                data: {!! json_encode(array_column($monthlyStats, 'nonProfit')) !!},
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
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: { size: 11, weight: 'bold' } }
            }
        },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection