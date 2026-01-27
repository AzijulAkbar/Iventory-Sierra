@extends('layouts.modern')

@section('title', 'Kemasan Keluar - Sierra 2025')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black">Air Kemasan Keluar</h2>
        <p class="text-slate-500 italic">Log pengiriman produk kemasan ke customer</p>
    </div>
</div>

<!-- Balance Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="glass-card rounded-3xl p-6 border-l-4 border-green-500">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Profit</p>
        <p class="text-2xl font-black text-green-600">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
    </div>
    <div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Non-Profit</p>
        <p class="text-2xl font-black text-blue-600">Rp {{ number_format($totalNonProfit, 0, ',', '.') }}</p>
    </div>
    <div class="glass-card rounded-3xl p-6 border-l-4 border-orange-500">
        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Keseluruhan</p>
        <p class="text-2xl font-black text-orange-600">Rp {{ number_format($totalProfit + $totalNonProfit, 0, ',', '.') }}</p>
    </div>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        showSuccess('{{ session('success') }}');
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        showError('{{ session('error') }}');
    });
</script>
@endif

<div class="flex justify-end gap-3 mb-6">
    <button onclick="openModalProfit()" class="bg-green-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition">
        <i class="fas fa-chart-line mr-2"></i> Input Profit
    </button>
    <button onclick="openModalNonProfit()" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition">
        <i class="fas fa-hand-holding-heart mr-2"></i> Input Non-Profit
    </button>
</div>

<!-- Search & Filter Section -->
<div class="glass-card rounded-3xl p-6 mb-6">
    <form method="GET" action="{{ route('kemasan-keluar') }}" class="space-y-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-slate-800">Filter & Pencarian</h3>
            <select name="year" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
                <option value="all" {{ $year == 'all' ? 'selected' : '' }}>Semua</option>
                @foreach($years as $yearOption)
                    <option value="{{ $yearOption }}" {{ $year == $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                @endforeach
            </select>
        </div>
        
        <!-- General Search -->
        <div class="mb-4">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari semua data (nama, barang, kebutuhan, tanggal...)" class="w-full px-4 py-3 pl-12 text-sm border-2 border-orange-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-orange-50">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-orange-500"></i>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal</label>
                <input type="date" name="search_tanggal" value="{{ request('search_tanggal') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Pengirim</label>
                <input type="text" name="search_pengirim" value="{{ request('search_pengirim') }}" placeholder="Cari pengirim..." class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Penerima</label>
                <input type="text" name="search_penerima" value="{{ request('search_penerima') }}" placeholder="Cari penerima..." class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kebutuhan</label>
                <input type="text" name="search_kebutuhan" value="{{ request('search_kebutuhan') }}" placeholder="Cari kebutuhan..." class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Barang</label>
                <input type="text" name="search_barang" value="{{ request('search_barang') }}" placeholder="Cari barang..." class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        
        <div class="flex gap-2">
            <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-xl hover:bg-orange-700 transition text-sm">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            <a href="{{ route('kemasan-keluar') }}" class="bg-slate-500 text-white px-4 py-2 rounded-xl hover:bg-slate-600 transition text-sm">
                <i class="fas fa-refresh mr-1"></i> Reset
            </a>
        </div>
    </form>
</div>

@php
    $groupedData = $data->groupBy(function($item) {
        return $item->tanggal->format('F Y');
    });
@endphp

<div class="space-y-4">
    @foreach($groupedData as $month => $items)
        <div class="glass-card rounded-3xl overflow-hidden shadow-sm">
            <button onclick="toggleMonth('month-{{ $loop->index }}')"
                    class="w-full p-5 bg-gradient-to-r from-orange-50 to-slate-50 hover:from-orange-100 hover:to-slate-100 transition flex justify-between items-center">
                <div class="text-left">
                    <h3 class="text-lg font-black text-slate-900">{{ strtoupper($month) }}</h3>
                    <p class="text-sm text-slate-600">{{ $items->count() }} transaksi</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-600">Total Bulan</p>
                    <p class="text-xl font-black text-orange-700">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
                </div>
            </button>
            
            <div id="month-{{ $loop->index }}" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-[11px] text-left">
                        <thead class="bg-slate-50 text-slate-500 border-b">
                            <tr>
                                <th class="p-5">TANGGAL</th>
                                <th class="p-5">PENGIRIM</th>
                                <th class="p-5">PENERIMA</th>
                                <th class="p-5">Customer</th>
                                <th class="p-5">DESKRIPSI BARANG</th>
                                <th class="p-5 text-center">ISI (Pcs)</th>
                                <th class="p-5 text-center">SATUAN (DUS)</th>
                                <th class="p-5">Harga Exc PPN</th>
                                <th class="p-5">PPN</th>
                                <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                <th class="p-5 text-center">TYPE</th>
                                <th class="p-5 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $item)
                                <tr class="hover:bg-slate-50 transition {{ !$item->is_profit ? 'bg-blue-50/30' : '' }}">
                                    <td class="p-5">{{ $item->tanggal->format('d-m-Y') }}</td>
                                    <td class="p-5 font-medium">{{ $item->nama_pengirim }}</td>
                                    <td class="p-5">{{ $item->nama_penerima }}</td>
                                    <td class="p-5">{{ $item->kebutuhan_peruntukan }}</td>
                                    <td class="p-5 font-bold">{{ $item->deskripsi_barang }}</td>
                                    <td class="p-5 text-center">{{ $item->isi_pcs }}</td>
                                    <td class="p-5 text-center">{{ $item->satuan_dus }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->harga_exc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-bold text-orange-700">Rp {{ number_format($item->harga_inc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 text-center">
                                        @if($item->is_profit)
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold">PROFIT</span>
                                        @else
                                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-bold">NON-PROFIT</span>
                                        @endif
                                    </td>
                                    <td class="p-5 text-center">
                                        <button onclick="editItem({{ $item->id }}, '{{ $item->tanggal->format('Y-m-d') }}', '{{ $item->nama_pengirim }}', '{{ $item->nama_penerima }}', '{{ $item->kebutuhan_peruntukan }}', '{{ $item->deskripsi_barang }}', {{ $item->isi_pcs }}, {{ $item->satuan_dus }})" class="text-orange-600 hover:text-orange-800 mr-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('kemasan-keluar.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="showConfirm('Hapus Data?', 'Data yang dihapus tidak dapat dikembalikan!', () => this.closest('form').submit())" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-orange-50 font-bold text-orange-900">
                                <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
                                <td class="p-5 font-mono">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
                                <td class="p-5"></td>
                                <td class="p-5"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-6 flex justify-between items-center">
    <div class="flex items-center gap-2">
        <span class="text-sm text-slate-600">Tampilkan:</span>
        <select name="per_page" onchange="window.location.href='{{ request()->url() }}?' + new URLSearchParams({...Object.fromEntries(new URLSearchParams(window.location.search)), per_page: this.value}).toString()" class="px-3 py-1 border border-slate-300 rounded-lg text-sm">
            <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
            <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua</option>
        </select>
    </div>
    @if(request('per_page') !== 'all')
        {{ $data->appends(request()->query())->links() }}
    @endif
</div>

<!-- Modal Form -->
<div id="formModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h3 id="modalTitle" class="text-2xl font-black mb-6">Tambah Data Kemasan Keluar</h3>
        <form id="dataForm" method="POST" action="{{ route('kemasan-keluar.store') }}">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Pengirim</label>
                    <input type="hidden" name="nama_pengirim" id="nama_pengirim" required>
                    <div class="relative">
                        <div onclick="toggleDropdown('pengirim')" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
                            <span id="pengirim_display" class="text-slate-400">Pilih Pengirim</span>
                            <i class="fas fa-chevron-down text-slate-400"></i>
                        </div>
                        <div id="pengirim_dropdown" class="hidden absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            @foreach($dropdownOptions['nama_pengirim'] as $pengirim)
                            <div class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                <span onclick="selectItem('pengirim', '{{ $pengirim }}')" class="flex-1">{{ $pengirim }}</span>
                                <button type="button" onclick="deleteContact('{{ $pengirim }}', 'pengirim')" class="text-red-600 hover:text-red-800 ml-2">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            @endforeach
                            <div class="p-2 bg-slate-50 flex gap-2">
                                <input type="text" id="new_pengirim" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" onkeypress="if(event.key==='Enter'){event.preventDefault();addNewContact('pengirim');}">
                                <button type="button" onclick="addNewContact('pengirim')" class="px-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Penerima</label>
                    <input type="hidden" name="nama_penerima" id="nama_penerima" required>
                    <div class="relative">
                        <div onclick="toggleDropdown('penerima')" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
                            <span id="penerima_display" class="text-slate-400">Pilih Penerima</span>
                            <i class="fas fa-chevron-down text-slate-400"></i>
                        </div>
                        <div id="penerima_dropdown" class="hidden absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            @foreach($dropdownOptions['nama_penerima'] as $penerima)
                            <div class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                <span onclick="selectItem('penerima', '{{ $penerima }}')" class="flex-1">{{ $penerima }}</span>
                                <button type="button" onclick="deleteContact('{{ $penerima }}', 'penerima')" class="text-red-600 hover:text-red-800 ml-2">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            @endforeach
                            <div class="p-2 bg-slate-50 flex gap-2">
                                <input type="text" id="new_penerima" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" onkeypress="if(event.key==='Enter'){event.preventDefault();addNewContact('penerima');}">
                                <button type="button" onclick="addNewContact('penerima')" class="px-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Customer</label>
                    <select name="kebutuhan_peruntukan" id="kebutuhan_peruntukan" required onchange="updateProductOptions()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                        <option value="">Pilih Kategori</option>
                        <option value="Koperasi INTI">Koperasi INTI</option>
                        <option value="Corporate Secretary">Corporate Secretary</option>
                        <option value="Grosir">Grosir</option>
                        <option value="DKM Mesjid INTI">DKM Mesjid INTI</option>
                        <option value="MBIP">MBIP</option>
                        <option value="ITERA">ITERA</option>
                        <option value="Kegiatan seminar kampus UKRI">Kegiatan seminar kampus UKRI</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                    <select name="deskripsi_barang" id="deskripsi_barang" required onchange="calculatePrice()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                        <option value="">Pilih Barang</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Isi (Pcs)</label>
                    <div class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700" id="isi_pcs_display">-</div>
                    <input type="hidden" name="isi_pcs" id="isi_pcs">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Dus)</label>
                    <input type="number" name="satuan_dus" id="satuan_dus" required onchange="calculatePrice()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
                </div>
            </div>

            <div class="mt-6 p-4 bg-orange-50 rounded-xl">
                <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (PPN 11%)</p>
                <div class="grid grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-slate-600">Harga Exc PPN:</span>
                        <p id="preview_exc" class="font-bold text-orange-700">Rp 0</p>
                    </div>
                    <div>
                        <span class="text-slate-600">PPN:</span>
                        <p id="preview_ppn" class="font-bold text-orange-700">Rp 0</p>
                    </div>
                    <div>
                        <span class="text-slate-600">Harga Inc PPN:</span>
                        <p id="preview_inc" class="font-bold text-orange-700">Rp 0</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <button type="button" onclick="closeModal()" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-orange-600 text-white py-3 rounded-xl font-bold hover:bg-orange-700 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const profitPrices = {
    'Koperasi INTI': {
        'Classic Cup 220ml': 16396,
        'Botol compact 220ml': 16216,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    },
    'Corporate Secretary': {
        'Classic Cup 220ml': 17117,
        'Botol compact 220ml': 17117,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    },
    'Grosir': {
        'Classic Cup 220ml': 17117,
        'Botol compact 220ml': 17117,
        'Botol premium 350ml': 32432,
        'Classic botol 600ml': 31532,
        'Classic botol 1500ml': 31982
    }
};

const nonProfitPrices = {
    'Classic Cup 220ml': 14807,
    'Botol compact 220ml': 13784,
    'Botol premium 350ml': 29099,
    'Classic botol 600ml': 28073,
    'Classic botol 1500ml': 28500
};

const isiPcs = {
    'Classic Cup 220ml': 48,
    'Botol compact 220ml': 24,
    'Botol premium 350ml': 24,
    'Classic botol 600ml': 24,
    'Classic botol 1500ml': 12
};

function toggleMonth(id) {
    document.getElementById(id).classList.toggle('hidden');
}

function openModalProfit() {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Tambah Data Kemasan Keluar - PROFIT';
    document.getElementById('dataForm').action = '{{ route("kemasan-keluar.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
    
    // Reset dropdown displays
    document.getElementById('pengirim_display').textContent = 'Pilih Pengirim';
    document.getElementById('pengirim_display').classList.add('text-slate-400');
    document.getElementById('pengirim_display').classList.remove('text-slate-900');
    document.getElementById('penerima_display').textContent = 'Pilih Penerima';
    document.getElementById('penerima_display').classList.add('text-slate-400');
    document.getElementById('penerima_display').classList.remove('text-slate-900');
    
    const select = document.getElementById('kebutuhan_peruntukan');
    select.innerHTML = '<option value="">Pilih Kategori</option>' +
        '<option value="Koperasi INTI">Koperasi INTI</option>' +
        '<option value="Corporate Secretary">Corporate Secretary</option>' +
        '<option value="Grosir">Grosir</option>';
    document.getElementById('deskripsi_barang').innerHTML = '<option value="">Pilih Barang</option>';
    document.getElementById('isi_pcs_display').textContent = '-';
    document.getElementById('preview_exc').textContent = 'Rp 0';
    document.getElementById('preview_ppn').textContent = 'Rp 0';
    document.getElementById('preview_inc').textContent = 'Rp 0';
}

function openModalNonProfit() {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Tambah Data Kemasan Keluar - NON-PROFIT';
    document.getElementById('dataForm').action = '{{ route("kemasan-keluar.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
    
    // Reset dropdown displays
    document.getElementById('pengirim_display').textContent = 'Pilih Pengirim';
    document.getElementById('pengirim_display').classList.add('text-slate-400');
    document.getElementById('pengirim_display').classList.remove('text-slate-900');
    document.getElementById('penerima_display').textContent = 'Pilih Penerima';
    document.getElementById('penerima_display').classList.add('text-slate-400');
    document.getElementById('penerima_display').classList.remove('text-slate-900');
    
    const select = document.getElementById('kebutuhan_peruntukan');
    select.innerHTML = '<option value="">Pilih Kategori</option>' +
        '<option value="DKM Mesjid INTI">DKM Mesjid INTI</option>' +
        '<option value="MBIP">MBIP</option>' +
        '<option value="ITERA">ITERA</option>' +
        '<option value="Kegiatan seminar kampus UKRI">Kegiatan seminar kampus UKRI</option>';
    document.getElementById('deskripsi_barang').innerHTML = '<option value="">Pilih Barang</option>';
    document.getElementById('isi_pcs_display').textContent = '-';
    document.getElementById('preview_exc').textContent = 'Rp 0';
    document.getElementById('preview_ppn').textContent = 'Rp 0';
    document.getElementById('preview_inc').textContent = 'Rp 0';
}

function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
}

function editItem(id, tanggal, pengirim, penerima, kebutuhan, barang, isi, satuan) {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Edit Data Kemasan Keluar';
    document.getElementById('dataForm').action = '/kemasan-keluar/' + id;
    document.getElementById('formMethod').value = 'PUT';
    
    document.getElementById('tanggal').value = tanggal;
    document.getElementById('nama_pengirim').value = pengirim;
    document.getElementById('pengirim_display').textContent = pengirim;
    document.getElementById('pengirim_display').classList.remove('text-slate-400');
    document.getElementById('pengirim_display').classList.add('text-slate-900');
    
    document.getElementById('nama_penerima').value = penerima;
    document.getElementById('penerima_display').textContent = penerima;
    document.getElementById('penerima_display').classList.remove('text-slate-400');
    document.getElementById('penerima_display').classList.add('text-slate-900');
    
    document.getElementById('kebutuhan_peruntukan').value = kebutuhan;
    document.getElementById('isi_pcs').value = isi;
    document.getElementById('satuan_dus').value = satuan;
    
    updateProductOptions();
    setTimeout(() => {
        document.getElementById('deskripsi_barang').value = barang;
        calculatePrice();
    }, 100);
}

function updateProductOptions() {
    const kategori = document.getElementById('kebutuhan_peruntukan').value;
    const barangSelect = document.getElementById('deskripsi_barang');
    barangSelect.innerHTML = '<option value="">Pilih Barang</option>';
    
    const nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];
    
    if (nonProfitCategories.includes(kategori)) {
        Object.keys(nonProfitPrices).forEach(item => {
            barangSelect.innerHTML += `<option value="${item}">${item}</option>`;
        });
    } else if (profitPrices[kategori]) {
        Object.keys(profitPrices[kategori]).forEach(item => {
            barangSelect.innerHTML += `<option value="${item}">${item}</option>`;
        });
    }
    document.getElementById('isi_pcs').value = '';
    document.getElementById('isi_pcs_display').textContent = '-';
}

function calculatePrice() {
    const kategori = document.getElementById('kebutuhan_peruntukan').value;
    const barang = document.getElementById('deskripsi_barang').value;
    const satuan = parseInt(document.getElementById('satuan_dus').value) || 0;
    
    if (barang) {
        const isi = isiPcs[barang] || '';
        document.getElementById('isi_pcs').value = isi;
        document.getElementById('isi_pcs_display').textContent = isi ? isi + ' pcs' : '-';
    }
    
    if (barang && satuan > 0) {
        const nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];
        let basePrice = 0;
        
        if (nonProfitCategories.includes(kategori)) {
            basePrice = nonProfitPrices[barang] || 0;
        } else if (profitPrices[kategori] && profitPrices[kategori][barang]) {
            basePrice = profitPrices[kategori][barang];
        }
        
        const totalExc = basePrice * satuan;
        const ppn = Math.round(totalExc * 0.11);
        const totalInc = totalExc + ppn;
        
        document.getElementById('preview_exc').textContent = 'Rp ' + totalExc.toLocaleString('id-ID');
        document.getElementById('preview_ppn').textContent = 'Rp ' + ppn.toLocaleString('id-ID');
        document.getElementById('preview_inc').textContent = 'Rp ' + totalInc.toLocaleString('id-ID');
    } else {
        document.getElementById('preview_exc').textContent = 'Rp 0';
        document.getElementById('preview_ppn').textContent = 'Rp 0';
        document.getElementById('preview_inc').textContent = 'Rp 0';
    }
}

function toggleDropdown(type) {
    const dropdown = document.getElementById(type + '_dropdown');
    dropdown.classList.toggle('hidden');
}

function selectItem(type, value) {
    document.getElementById('nama_' + type).value = value;
    document.getElementById(type + '_display').textContent = value;
    document.getElementById(type + '_display').classList.remove('text-slate-400');
    document.getElementById(type + '_display').classList.add('text-slate-900');
    document.getElementById(type + '_dropdown').classList.add('hidden');
}

function addNewContact(type) {
    const input = document.getElementById('new_' + type);
    const nama = input.value.trim();
    
    if (nama) {
        fetch('/api/dropdown-option', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                category: 'nama_' + type, 
                value: nama 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const dropdown = document.getElementById(type + '_dropdown');
                const lastItem = dropdown.querySelector('.bg-slate-50');
                const newItem = document.createElement('div');
                newItem.className = 'flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100';
                newItem.innerHTML = `<span onclick="selectItem('${type}', '${nama}')" class="flex-1">${nama}</span><button type="button" onclick="deleteContact('${nama}', '${type}')" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>`;
                dropdown.insertBefore(newItem, lastItem);
                
                selectItem(type, nama);
                input.value = '';
                showSuccess('Menu berhasil ditambahkan!');
            } else {
                showError(data.message || 'Gagal menambahkan menu');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Terjadi kesalahan saat menambahkan menu');
        });
    }
}

function deleteContact(nama, type) {
    showConfirm('Hapus Menu?', 'Hapus "' + nama + '" dari daftar?', () => {
        fetch('/api/dropdown-option/delete', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                category: 'nama_' + type, 
                value: nama 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const dropdown = document.getElementById(type + '_dropdown');
                const items = dropdown.querySelectorAll('.flex.justify-between');
                items.forEach(item => {
                    if (item.textContent.includes(nama)) {
                        item.remove();
                    }
                });
                
                if (document.getElementById('nama_' + type).value === nama) {
                    document.getElementById('nama_' + type).value = '';
                    document.getElementById(type + '_display').textContent = 'Pilih ' + (type === 'pengirim' ? 'Pengirim' : 'Penerima');
                    document.getElementById(type + '_display').classList.add('text-slate-400');
                    document.getElementById(type + '_display').classList.remove('text-slate-900');
                }
                showSuccess('Menu berhasil dihapus!');
            } else {
                showError(data.message || 'Gagal menghapus menu');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Terjadi kesalahan saat menghapus menu');
        });
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.relative')) {
        document.getElementById('pengirim_dropdown').classList.add('hidden');
        document.getElementById('penerima_dropdown').classList.add('hidden');
    }
});
</script>
@endsection