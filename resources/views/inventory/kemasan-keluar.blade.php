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

<div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3 mb-6">
    <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
        <select id="filter_kategori" onchange="filterTable()" class="w-full sm:flex-1 px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none text-sm">
            <option value="">Semua Kategori</option>
            <option value="Koperasi INTI">Koperasi INTI</option>
            <option value="Corporate Secretary">Corporate Secretary</option>
            <option value="Grosir">Grosir</option>
            <option value="DKM Mesjid INTI">DKM Mesjid INTI</option>
            <option value="MBIP">MBIP</option>
            <option value="ITERA">ITERA</option>
            <option value="Kegiatan seminar kampus UKRI">Kegiatan seminar kampus UKRI</option>
        </select>
        <select id="filter_barang" onchange="filterTable()" class="w-full sm:flex-1 px-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none text-sm">
            <option value="">Semua Barang</option>
            <option value="Classic Cup 220ml">Classic Cup 220ml</option>
            <option value="Botol compact 220ml">Botol compact 220ml</option>
            <option value="Botol premium 350ml">Botol premium 350ml</option>
            <option value="Classic botol 600ml">Classic botol 600ml</option>
            <option value="Classic botol 1500ml">Classic botol 1500ml</option>
        </select>
    </div>
    <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
        <button onclick="openModalProfit()" class="w-full sm:w-auto bg-green-600 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-green-700 shadow-lg shadow-green-100 transition text-sm">
            <i class="fas fa-chart-line mr-2"></i> Input Profit
        </button>
        <button onclick="openModalNonProfit()" class="w-full sm:w-auto bg-blue-600 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition text-sm">
            <i class="fas fa-hand-holding-heart mr-2"></i> Input Non-Profit
        </button>
    </div>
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
                    <p class="text-xl font-black text-orange-700 month-total" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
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
                                <th class="p-5">CUSTOMER</th>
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
                                <tr class="data-row hover:bg-slate-50 transition {{ !$item->is_profit ? 'bg-blue-50/30' : '' }}" data-kategori="{{ $item->kebutuhan_peruntukan }}" data-barang="{{ $item->deskripsi_barang }}" data-total="{{ $item->harga_inc_ppn }}">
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
                            <tr class="bg-orange-50 font-bold text-orange-900 total-row">
                                <td colspan="9" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
                                <td class="p-5 font-mono total-value" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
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
                            @foreach($pengirimList as $pengirim)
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
                            @foreach($penerimaList as $penerima)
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
                    <input type="hidden" name="kebutuhan_peruntukan" id="kebutuhan_peruntukan" required>
                    <div class="relative">
                        <div onclick="toggleDropdown('kategori')" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
                            <span id="kategori_display" class="text-slate-400">Pilih Customer</span>
                            <i class="fas fa-chevron-down text-slate-400"></i>
                        </div>
                        <div id="kategori_dropdown" class="hidden absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            <div id="kategori_list"></div>
                            <div id="kategori_add_section" class="p-2 bg-slate-50">
                                <input type="text" id="new_kategori" placeholder="+ Tambah customer baru..." class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                <select id="price_type_select" class="w-full p-2 text-sm border border-slate-200 rounded-lg mb-2">
                                    <option value="">Pilih Tipe Harga</option>
                                    <option value="harga_inti">Harga Inti</option>
                                    <option value="harga_grosir">Harga Grosir</option>
                                    <option value="harga_ecer">Harga Ecer</option>
                                </select>
                                <button type="button" onclick="addNewKategori()" class="w-full px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus text-xs mr-1"></i> Tambah Customer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                    <input type="hidden" name="deskripsi_barang" id="deskripsi_barang" required>
                    <div class="relative">
                        <div onclick="toggleDropdown('barang')" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
                            <span id="barang_display" class="text-slate-400">Pilih Barang</span>
                            <i class="fas fa-chevron-down text-slate-400"></i>
                        </div>
                        <div id="barang_dropdown" class="hidden absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            <div id="barang_list"></div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Isi (Pcs)</label>
                    <div class="w-full p-3 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700" id="isi_pcs_display">-</div>
                    <input type="hidden" name="isi_pcs" id="isi_pcs">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Dus)</label>
                    <input type="number" name="satuan_dus" id="satuan_dus" required min="1" onchange="calculatePrice()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none">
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

<!-- Modal HPP Calculator -->
<div id="hppModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-2xl font-black mb-6 text-purple-700">Kalkulator HPP</h3>
        <div class="space-y-4">
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Pilih Barang</label>
                <select id="hpp_barang" onchange="calculateHpp()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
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
                <input type="number" id="hpp_dus" min="1" onchange="calculateHpp()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
            </div>
            <div>
                <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Harga Jual per Dus (Exc PPN)</label>
                <input type="number" id="hpp_harga" min="0" onchange="calculateHpp()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none">
            </div>
            <div class="p-4 bg-purple-50 rounded-xl">
                <p class="text-sm font-bold text-slate-700 mb-3">Hasil Perhitungan HPP</p>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">HPP per Dus:</span>
                        <p id="hpp_result_per_dus" class="font-bold text-purple-700">Rp 0</p>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total HPP:</span>
                        <p id="hpp_result_total" class="font-bold text-purple-700">Rp 0</p>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Total Harga Jual:</span>
                        <p id="hpp_result_jual" class="font-bold text-purple-700">Rp 0</p>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-purple-200">
                        <span class="text-slate-600 font-bold">Profit:</span>
                        <p id="hpp_result_profit" class="font-bold text-green-700">Rp 0</p>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600 font-bold">Margin (%):</span>
                        <p id="hpp_result_margin" class="font-bold text-green-700">0%</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex gap-4 mt-6">
            <button onclick="closeHppModal()" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
const defaultProfitCategories = ['Koperasi INTI', 'Corporate Secretary', 'Grosir'];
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

const hargaInti = {
    'Classic Cup 220ml': 16396,
    'Botol compact 220ml': 16216,
    'Botol premium 350ml': 32432,
    'Classic botol 600ml': 31532,
    'Classic botol 1500ml': 31982
};

const hargaGrosir = {
    'Classic Cup 220ml': 17117,
    'Botol compact 220ml': 17117,
    'Botol premium 350ml': 32432,
    'Classic botol 600ml': 31532,
    'Classic botol 1500ml': 31982
};

const hargaEcer = {
    'Classic Cup 220ml': 21621.62,
    'Botol compact 220ml': 18918.92,
    'Botol premium 350ml': 38738.74,
    'Classic botol 600ml': 37837.84,
    'Classic botol 1500ml': 37837.84
};

const customPricesLessThan5 = hargaEcer;
const customPricesMoreThan5 = hargaGrosir;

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
    document.querySelectorAll('[id^="month-"]').forEach(el => {
        if (el.id !== id) el.classList.add('hidden');
    });
    document.getElementById(id).classList.toggle('hidden');
    filterTable();
}

function filterTable() {
    const kategori = document.getElementById('filter_kategori').value.toLowerCase();
    const barang = document.getElementById('filter_barang').value.toLowerCase();
    const rows = document.querySelectorAll('.data-row');
    
    rows.forEach(row => {
        const rowKategori = row.getAttribute('data-kategori').toLowerCase();
        const rowBarang = row.getAttribute('data-barang').toLowerCase();
        
        const matchKategori = !kategori || rowKategori === kategori;
        const matchBarang = !barang || rowBarang === barang;
        
        row.style.display = (matchKategori && matchBarang) ? '' : 'none';
    });
    
    updateMonthTotals();
}

function updateMonthTotals() {
    const totalRows = document.querySelectorAll('.total-value');
    const monthTotals = document.querySelectorAll('.month-total');
    
    totalRows.forEach(totalCell => {
        const monthIndex = totalCell.getAttribute('data-month');
        const monthContainer = document.getElementById('month-' + monthIndex);
        const visibleRows = monthContainer.querySelectorAll('.data-row:not([style*="display: none"])');
        
        let total = 0;
        visibleRows.forEach(row => {
            total += parseFloat(row.getAttribute('data-total')) || 0;
        });
        
        totalCell.textContent = 'Rp ' + total.toLocaleString('id-ID');
        
        const headerTotal = document.querySelector('.month-total[data-month="' + monthIndex + '"]');
        if (headerTotal) {
            headerTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    });
}

let currentMode = '';
let customCategories = JSON.parse(localStorage.getItem('customProfitCategories') || '[]');
let categoryPriceTypes = JSON.parse(localStorage.getItem('categoryPriceTypes') || '{}');

function openModalProfit() {
    currentMode = 'profit';
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Tambah Data Kemasan Keluar - PROFIT';
    document.getElementById('dataForm').action = '{{ route("kemasan-keluar.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
    
    loadKategoriList();
    document.getElementById('kategori_add_section').classList.remove('hidden');
    document.getElementById('kategori_display').textContent = 'Pilih Customer';
    document.getElementById('kategori_display').classList.add('text-slate-400');
    document.getElementById('barang_display').textContent = 'Pilih Barang';
    document.getElementById('barang_display').classList.add('text-slate-400');
    document.getElementById('kebutuhan_peruntukan').value = '';
    document.getElementById('deskripsi_barang').value = '';
    document.getElementById('barang_list').innerHTML = '';
    document.getElementById('isi_pcs_display').textContent = '-';
    document.getElementById('preview_exc').textContent = 'Rp 0';
    document.getElementById('preview_ppn').textContent = 'Rp 0';
    document.getElementById('preview_inc').textContent = 'Rp 0';
}

function openModalNonProfit() {
    currentMode = 'nonprofit';
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Tambah Data Kemasan Keluar - NON-PROFIT';
    document.getElementById('dataForm').action = '{{ route("kemasan-keluar.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
    
    const list = document.getElementById('kategori_list');
    list.innerHTML = '';
    ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'].forEach(cat => {
        list.innerHTML += `<div class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" onclick="selectKategori('${cat}')">${cat}</div>`;
    });
    document.getElementById('kategori_add_section').classList.add('hidden');
    document.getElementById('kategori_display').textContent = 'Pilih Customer';
    document.getElementById('kategori_display').classList.add('text-slate-400');
    document.getElementById('barang_display').textContent = 'Pilih Barang';
    document.getElementById('barang_display').classList.add('text-slate-400');
    document.getElementById('kebutuhan_peruntukan').value = '';
    document.getElementById('deskripsi_barang').value = '';
    document.getElementById('barang_list').innerHTML = '';
    document.getElementById('isi_pcs_display').textContent = '-';
    document.getElementById('preview_exc').textContent = 'Rp 0';
    document.getElementById('preview_ppn').textContent = 'Rp 0';
    document.getElementById('preview_inc').textContent = 'Rp 0';
}

function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
    document.getElementById('pengirim_dropdown').classList.add('hidden');
    document.getElementById('penerima_dropdown').classList.add('hidden');
    document.getElementById('kategori_dropdown').classList.add('hidden');
    document.getElementById('barang_dropdown').classList.add('hidden');
}

function editItem(id, tanggal, pengirim, penerima, kebutuhan, barang, isi, satuan) {
    const nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];
    currentMode = nonProfitCategories.includes(kebutuhan) ? 'nonprofit' : 'profit';
    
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
    document.getElementById('kategori_display').textContent = kebutuhan;
    document.getElementById('kategori_display').classList.remove('text-slate-400');
    document.getElementById('kategori_display').classList.add('text-slate-900');
    document.getElementById('isi_pcs').value = isi;
    document.getElementById('satuan_dus').value = satuan;
    
    if (currentMode === 'profit') {
        loadKategoriList();
        document.getElementById('kategori_add_section').classList.remove('hidden');
    } else {
        const list = document.getElementById('kategori_list');
        list.innerHTML = '';
        nonProfitCategories.forEach(cat => {
            list.innerHTML += `<div class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" onclick="selectKategori('${cat}')">${cat}</div>`;
        });
        document.getElementById('kategori_add_section').classList.add('hidden');
    }
    
    updateProductOptions();
    setTimeout(() => {
        selectBarang(barang);
    }, 100);
}

function loadKategoriList() {
    const list = document.getElementById('kategori_list');
    list.innerHTML = '';
    
    defaultProfitCategories.forEach(cat => {
        list.innerHTML += `<div class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
            <span onclick="selectKategori('${cat}')" class="flex-1">${cat}</span>
        </div>`;
    });
    
    customCategories.forEach(cat => {
        list.innerHTML += `<div class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
            <span onclick="selectKategori('${cat}')" class="flex-1">${cat}</span>
            <button type="button" onclick="deleteKategori('${cat}')" class="text-red-600 hover:text-red-800 ml-2">
                <i class="fas fa-trash text-xs"></i>
            </button>
        </div>`;
    });
}

function selectKategori(kategori) {
    document.getElementById('kebutuhan_peruntukan').value = kategori;
    document.getElementById('kategori_display').textContent = kategori;
    document.getElementById('kategori_display').classList.remove('text-slate-400');
    document.getElementById('kategori_display').classList.add('text-slate-900');
    document.getElementById('kategori_dropdown').classList.add('hidden');
    updateProductOptions();
}

function addNewKategori() {
    const input = document.getElementById('new_kategori');
    const priceTypeSelect = document.getElementById('price_type_select');
    const nama = input.value.trim();
    const priceType = priceTypeSelect.value;
    
    if (!nama) {
        alert('Nama customer harus diisi!');
        return;
    }
    
    if (!priceType) {
        alert('Pilih tipe harga terlebih dahulu!');
        return;
    }
    
    if (customCategories.includes(nama) || defaultProfitCategories.includes(nama)) {
        alert('Customer sudah ada!');
        return;
    }
    
    customCategories.push(nama);
    categoryPriceTypes[nama] = priceType;
    localStorage.setItem('customProfitCategories', JSON.stringify(customCategories));
    localStorage.setItem('categoryPriceTypes', JSON.stringify(categoryPriceTypes));
    loadKategoriList();
    selectKategori(nama);
    input.value = '';
    priceTypeSelect.value = '';
}

function deleteKategori(kategori) {
    if (confirm('Hapus kategori "' + kategori + '"?')) {
        customCategories = customCategories.filter(c => c !== kategori);
        localStorage.setItem('customProfitCategories', JSON.stringify(customCategories));
        loadKategoriList();
        
        if (document.getElementById('kebutuhan_peruntukan').value === kategori) {
            document.getElementById('kebutuhan_peruntukan').value = '';
            document.getElementById('kategori_display').textContent = 'Pilih Customer';
            document.getElementById('kategori_display').classList.add('text-slate-400');
            document.getElementById('kategori_display').classList.remove('text-slate-900');
        }
    }
}

function updateProductOptions() {
    const kategori = document.getElementById('kebutuhan_peruntukan').value;
    const barangList = document.getElementById('barang_list');
    barangList.innerHTML = '';
    
    const nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];
    let items = [];
    
    if (nonProfitCategories.includes(kategori)) {
        items = Object.keys(nonProfitPrices);
    } else if (profitPrices[kategori]) {
        items = Object.keys(profitPrices[kategori]);
    } else if (customCategories.includes(kategori)) {
        items = Object.keys(customPricesLessThan5);
    }
    
    items.forEach(item => {
        barangList.innerHTML += `<div class="p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100" onclick="selectBarang('${item}')">${item}</div>`;
    });
    
    document.getElementById('isi_pcs').value = '';
    document.getElementById('isi_pcs_display').textContent = '-';
}

function selectBarang(barang) {
    document.getElementById('deskripsi_barang').value = barang;
    document.getElementById('barang_display').textContent = barang;
    document.getElementById('barang_display').classList.remove('text-slate-400');
    document.getElementById('barang_display').classList.add('text-slate-900');
    document.getElementById('barang_dropdown').classList.add('hidden');
    autoSetSatuan();
    calculatePrice();
}

function autoSetSatuan() {
    const barang = document.getElementById('deskripsi_barang').value;
    if (barang && !document.getElementById('satuan_dus').value) {
        document.getElementById('satuan_dus').value = 1;
    }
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
        } else if (customCategories.includes(kategori)) {
            const priceType = categoryPriceTypes[kategori];
            if (priceType === 'harga_inti') {
                basePrice = hargaInti[barang] || 0;
            } else if (priceType === 'harga_grosir') {
                basePrice = hargaGrosir[barang] || 0;
            } else if (priceType === 'harga_ecer') {
                basePrice = hargaEcer[barang] || 0;
            } else {
                basePrice = satuan < 5 ? (customPricesLessThan5[barang] || 0) : (customPricesMoreThan5[barang] || 0);
            }
        }
        
        const totalExc = Math.round(basePrice * satuan);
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
    document.getElementById('pengirim_dropdown').classList.add('hidden');
    document.getElementById('penerima_dropdown').classList.add('hidden');
    document.getElementById('kategori_dropdown').classList.add('hidden');
    document.getElementById('barang_dropdown').classList.add('hidden');
    document.getElementById(type + '_dropdown').classList.toggle('hidden');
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
        fetch('/api/contacts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ name: nama, type: type, category: 'keluar' })
        })
        .then(response => response.json())
        .then(data => {
            const dropdown = document.getElementById(type + '_dropdown');
            const lastItem = dropdown.querySelector('.bg-slate-50');
            const newItem = document.createElement('div');
            newItem.className = 'flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100';
            newItem.innerHTML = `<span onclick="selectItem('${type}', '${nama}')" class="flex-1">${nama}</span><button type="button" onclick="deleteContact('${nama}', '${type}')" class="text-red-600 hover:text-red-800 ml-2"><i class="fas fa-trash text-xs"></i></button>`;
            dropdown.insertBefore(newItem, lastItem);
            
            selectItem(type, nama);
            input.value = '';
        });
    }
}

function deleteContact(nama, type) {
    if (confirm('Hapus "' + nama + '"?')) {
        fetch('/api/contacts/' + encodeURIComponent(nama) + '/' + type + '/keluar', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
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
        });
    }
}

const hppData = {
    'Classic Cup 220ml': 14807,
    'Botol compact 220ml': 13784,
    'Botol premium 350ml': 29099,
    'Classic botol 600ml': 28073,
    'Classic botol 1500ml': 28500
};

function toggleHppMenu() {
    const menu = document.getElementById('hpp_menu');
    const chevron = document.getElementById('hpp_chevron');
    menu.classList.toggle('hidden');
    chevron.classList.toggle('fa-chevron-down');
    chevron.classList.toggle('fa-chevron-up');
}

function closeHppMenu() {
    document.getElementById('hpp_menu').classList.add('hidden');
    document.getElementById('hpp_chevron').classList.remove('fa-chevron-up');
    document.getElementById('hpp_chevron').classList.add('fa-chevron-down');
}

function openHppCalculator() {
    document.getElementById('hppModal').classList.remove('hidden');
    document.getElementById('hpp_menu').classList.add('hidden');
    document.getElementById('hpp_chevron').classList.remove('fa-chevron-up');
    document.getElementById('hpp_chevron').classList.add('fa-chevron-down');
}

function closeHppModal() {
    document.getElementById('hppModal').classList.add('hidden');
    document.getElementById('hpp_barang').value = '';
    document.getElementById('hpp_dus').value = '';
    document.getElementById('hpp_harga').value = '';
    document.getElementById('hpp_result_per_dus').textContent = 'Rp 0';
    document.getElementById('hpp_result_total').textContent = 'Rp 0';
    document.getElementById('hpp_result_jual').textContent = 'Rp 0';
    document.getElementById('hpp_result_profit').textContent = 'Rp 0';
    document.getElementById('hpp_result_margin').textContent = '0%';
}

function calculateHpp() {
    const barang = document.getElementById('hpp_barang').value;
    const dus = parseInt(document.getElementById('hpp_dus').value) || 0;
    const hargaJual = parseInt(document.getElementById('hpp_harga').value) || 0;
    
    if (barang && dus > 0 && hargaJual > 0) {
        const hppPerDus = hppData[barang] || 0;
        const totalHpp = hppPerDus * dus;
        const totalJual = hargaJual * dus;
        const profit = totalJual - totalHpp;
        const margin = totalJual > 0 ? ((profit / totalJual) * 100).toFixed(2) : 0;
        
        document.getElementById('hpp_result_per_dus').textContent = 'Rp ' + hppPerDus.toLocaleString('id-ID');
        document.getElementById('hpp_result_total').textContent = 'Rp ' + totalHpp.toLocaleString('id-ID');
        document.getElementById('hpp_result_jual').textContent = 'Rp ' + totalJual.toLocaleString('id-ID');
        document.getElementById('hpp_result_profit').textContent = 'Rp ' + profit.toLocaleString('id-ID');
        document.getElementById('hpp_result_margin').textContent = margin + '%';
    } else {
        document.getElementById('hpp_result_per_dus').textContent = 'Rp 0';
        document.getElementById('hpp_result_total').textContent = 'Rp 0';
        document.getElementById('hpp_result_jual').textContent = 'Rp 0';
        document.getElementById('hpp_result_profit').textContent = 'Rp 0';
        document.getElementById('hpp_result_margin').textContent = '0%';
    }
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#pengirim_dropdown') && !e.target.closest('#penerima_dropdown') && !e.target.closest('#kategori_dropdown') && !e.target.closest('#barang_dropdown') && !e.target.closest('[onclick*="toggleDropdown"]')) {
        document.getElementById('pengirim_dropdown').classList.add('hidden');
        document.getElementById('penerima_dropdown').classList.add('hidden');
        document.getElementById('kategori_dropdown').classList.add('hidden');
        document.getElementById('barang_dropdown').classList.add('hidden');
    }
    if (!e.target.closest('[onclick*="toggleHppMenu"]') && !e.target.closest('#hpp_menu')) {
        document.getElementById('hpp_menu').classList.add('hidden');
        document.getElementById('hpp_chevron').classList.remove('fa-chevron-up');
        document.getElementById('hpp_chevron').classList.add('fa-chevron-down');
    }
});
</script>
@endsection