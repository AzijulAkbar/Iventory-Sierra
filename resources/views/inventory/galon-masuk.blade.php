@extends('layouts.modern')

@section('title', 'Galon Masuk - Sierra 2025')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-black">Air Galon Masuk 19Lt</h2>
    <p class="text-slate-500 italic">Penerimaan stok air galon 19Lt</p>
</div>

<!-- Total Bulan Ini Card -->
@php
    $currentMonth = now()->format('F Y');
    $currentMonthData = $data->filter(function($item) use ($currentMonth) {
        return $item->tanggal->format('F Y') === $currentMonth;
    });
    $totalBulanIni = $currentMonthData->sum('harga_inc_ppn');
@endphp
<div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500 mb-6">
    <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Bulan {{ strtoupper($currentMonth) }}</p>
    <p class="text-3xl font-black text-blue-600">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</p>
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

<div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 mb-6">
    <!-- Search Bar -->
    <div class="flex-1 relative">
        <form method="GET" action="{{ route('galon-masuk') }}" class="w-full">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik untuk mencari... (pengirim, penerima, kebutuhan, barang, tanggal)" class="w-full px-4 lg:px-6 py-4 pl-12 lg:pl-14 text-sm lg:text-base border-2 border-blue-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-blue-50/50 shadow-lg transition font-medium">
            <i class="fas fa-search absolute left-4 lg:left-5 top-1/2 transform -translate-y-1/2 text-blue-500 text-base lg:text-lg"></i>
            @if(request('search'))
                <button type="button" onclick="document.querySelector('input[name=search]').value=''; this.closest('form').submit();" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-blue-400 hover:text-blue-600 text-lg">
                    <i class="fas fa-times-circle"></i>
                </button>
            @endif
        </form>
    </div>
    
    <!-- Action Button -->
    <div class="w-full lg:w-auto">
        <button onclick="openModal()" class="w-full bg-blue-600 text-white px-4 lg:px-6 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition text-sm whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i>Input Masuk
        </button>
    </div>
</div>

<!-- Filter Section -->
<div class="glass-card rounded-3xl p-6 mb-6">
    <form method="GET" action="{{ route('galon-masuk') }}">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <h3 class="text-lg font-bold text-slate-800">🔧 Filter Lanjutan</h3>
            <div class="flex flex-wrap gap-3">
                <select id="filter_kategori" onchange="filterTable()" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                    <option value="">Semua Lokasi</option>
                </select>
                <select id="filter_barang" onchange="filterTable()" class="px-4 py-3 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold shadow-sm">
                    <option value="">Semua Barang</option>
                    <option value="Air Galon 19Lt">Air Galon 19Lt</option>
                </select>
                <div class="flex items-center gap-2">
                    <label class="text-sm font-semibold text-slate-600">Tahun:</label>
                    <select name="year" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm font-medium">
                        <option value="all" {{ $year == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach($years as $yearOption)
                            <option value="{{ $yearOption }}" {{ $year == $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm font-semibold text-slate-600">Tampilkan:</label>
                    <select name="per_page" onchange="this.form.submit()" class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm font-medium">
                        <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Semua</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-2">
            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition text-sm">
                <i class="fas fa-search mr-2"></i>Cari
            </button>
            @if(request()->hasAny(['search', 'year']))
                <a href="{{ route('galon-masuk') }}" class="w-full sm:w-auto bg-slate-200 text-slate-700 px-4 lg:px-6 py-3 rounded-2xl font-bold hover:bg-slate-300 shadow-sm transition text-sm text-center">
                    <i class="fas fa-redo mr-2"></i>Reset Filter
                </a>
            @endif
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
                    class="w-full p-5 bg-gradient-to-r from-blue-50 to-slate-50 hover:from-blue-100 hover:to-slate-100 transition flex justify-between items-center">
                <div class="text-left">
                    <h3 class="text-lg font-black text-slate-900">{{ strtoupper($month) }}</h3>
                    <p class="text-sm text-slate-600">{{ $items->count() }} transaksi</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-600">Total Bulan</p>
                    <p class="text-xl font-black text-blue-700 month-total" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
                </div>
            </button>
            
            <div id="month-{{ $loop->index }}" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-[11px] text-left">
                        <thead class="bg-slate-50 text-slate-500 border-b">
                            <tr>
                                <th class="p-5">TANGGAL</th>
                                <th class="p-5">NAMA PENGIRIM</th>
                                <th class="p-5">NAMA PENERIMA</th>
                                <th class="p-5">Customer</th>
                                <th class="p-5">DESKRIPSI BARANG</th>
                                <th class="p-5 text-center">SATUAN (Galon)</th>
                                <th class="p-5">Harga</th>
                                <th class="p-5">PPN</th>
                                <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                <th class="p-5 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $item)
                                <tr class="data-row hover:bg-slate-50 transition" data-kategori="{{ $item->kebutuhan_peruntukan }}" data-barang="{{ $item->deskripsi_barang }}" data-total="{{ $item->harga_inc_ppn }}">
                                    <td class="p-5">{{ $item->tanggal->format('d-m-Y') }}</td>
                                    <td class="p-5 font-medium">{{ $item->nama_pengirim ?: '-' }}</td>
                                    <td class="p-5">{{ $item->nama_penerima }}</td>
                                    <td class="p-5">{{ $item->kebutuhan_peruntukan }}</td>
                                    <td class="p-5 font-bold">{{ $item->deskripsi_barang }}</td>
                                    <td class="p-5 text-center">{{ $item->satuan_galon }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-bold text-blue-700">Rp {{ number_format($item->harga_inc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 text-center">
                                        <button onclick="editItem({{ $item->id }}, '{{ $item->tanggal->format('Y-m-d') }}', '{{ $item->nama_pengirim }}', '{{ $item->nama_penerima }}', '{{ $item->kebutuhan_peruntukan }}', '{{ $item->deskripsi_barang }}', {{ $item->satuan_galon }})" class="text-blue-600 hover:text-blue-800 mr-2">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('galon-masuk.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="showConfirm('Hapus Data?', 'Data yang dihapus tidak dapat dikembalikan!', () => this.closest('form').submit())" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-blue-50 font-bold text-blue-900 total-row">
                                <td colspan="8" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
                                <td class="p-5 font-mono total-value" data-month="{{ $loop->index }}">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Pagination -->
@if(request('per_page') !== 'all')
<div class="mt-6 flex justify-center">
    {{ $data->appends(request()->query())->links() }}
</div>
@endif

<!-- Modal Form -->
<div id="formModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h3 id="modalTitle" class="text-2xl font-black mb-6">Tambah Data Galon Masuk</h3>
        <form id="dataForm" method="POST" action="{{ route('galon-masuk.store') }}">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Nama Pengirim</label>
                    <input type="hidden" name="nama_pengirim" id="nama_pengirim">
                    <div class="relative">
                        <div onclick="toggleDropdown('pengirim', event)" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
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
                                <button type="button" onclick="addNewContact('pengirim')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700">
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
                        <div onclick="toggleDropdown('penerima', event)" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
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
                                <button type="button" onclick="addNewContact('penerima')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Kebutuhan & Peruntukan</label>
                    <input type="hidden" name="kebutuhan_peruntukan" id="kebutuhan_peruntukan" required>
                    <div class="relative">
                        <div onclick="toggleDropdown('kebutuhan', event)" class="w-full p-3 border border-slate-200 rounded-xl bg-white cursor-pointer flex justify-between items-center">
                            <span id="kebutuhan_display" class="text-slate-400">Pilih Kebutuhan</span>
                            <i class="fas fa-chevron-down text-slate-400"></i>
                        </div>
                        <div id="kebutuhan_dropdown" class="hidden absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto">
                            @foreach($kebutuhanList as $kebutuhan)
                            <div class="flex justify-between items-center p-3 hover:bg-slate-50 cursor-pointer border-b border-slate-100">
                                <span onclick="selectItem('kebutuhan', '{{ $kebutuhan }}')" class="flex-1">{{ $kebutuhan }}</span>
                                <button type="button" onclick="deleteContact('{{ $kebutuhan }}', 'kebutuhan')" class="text-red-600 hover:text-red-800 ml-2">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                            @endforeach
                            <div class="p-2 bg-slate-50 flex gap-2">
                                <input type="text" id="new_kebutuhan" placeholder="+ Tambah baru..." class="flex-1 p-2 text-sm border border-slate-200 rounded-lg" onkeypress="if(event.key==='Enter'){event.preventDefault();addNewContact('kebutuhan');}">
                                <button type="button" onclick="addNewContact('kebutuhan')" class="px-3 bg-blue-700 text-white rounded-lg hover:bg-green-700">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi Barang</label>
                    <input type="text" name="deskripsi_barang" id="deskripsi_barang" required value="Air Galon 19Lt" onchange="autoSetSatuan()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Satuan (Galon)</label>
                    <input type="number" name="satuan_galon" id="satuan_galon" required min="1" value="1" onchange="calculatePrice()" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                <p class="text-sm font-bold text-slate-700 mb-2">Perhitungan Otomatis (Rp 18.000/galon + PPN 11%)</p>
                <div class="grid grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-slate-600">Harga:</span>
                        <p id="preview_harga" class="font-bold text-blue-700">Rp 0</p>
                    </div>
                    <div>
                        <span class="text-slate-600">PPN:</span>
                        <p id="preview_ppn" class="font-bold text-blue-700">Rp 0</p>
                    </div>
                    <div>
                        <span class="text-slate-600">Harga Inc PPN:</span>
                        <p id="preview_inc" class="font-bold text-blue-700">Rp 0</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <button type="button" onclick="closeModal()" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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

// Populate lokasi filter
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.data-row');
    const lokasi = new Set();
    rows.forEach(row => {
        lokasi.add(row.getAttribute('data-kategori'));
    });
    const filterKategori = document.getElementById('filter_kategori');
    lokasi.forEach(loc => {
        const option = document.createElement('option');
        option.value = loc;
        option.textContent = loc;
        filterKategori.appendChild(option);
    });
});

function autoSetSatuan() {
    if (!document.getElementById('satuan_galon').value) {
        document.getElementById('satuan_galon').value = 1;
    }
}

function openModal() {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Tambah Data Galon Masuk';
    document.getElementById('dataForm').action = '{{ route("galon-masuk.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
    document.getElementById('pengirim_display').textContent = 'Pilih Pengirim';
    document.getElementById('pengirim_display').classList.add('text-slate-400');
    document.getElementById('pengirim_display').classList.remove('text-slate-900');
    document.getElementById('penerima_display').textContent = 'Pilih Penerima';
    document.getElementById('penerima_display').classList.add('text-slate-400');
    document.getElementById('penerima_display').classList.remove('text-slate-900');
    document.getElementById('kebutuhan_display').textContent = 'Pilih Kebutuhan';
    document.getElementById('kebutuhan_display').classList.add('text-slate-400');
    document.getElementById('kebutuhan_display').classList.remove('text-slate-900');
    document.getElementById('deskripsi_barang').value = 'Air Galon 19Lt';
    document.getElementById('preview_harga').textContent = 'Rp 0';
    document.getElementById('preview_ppn').textContent = 'Rp 0';
    document.getElementById('preview_inc').textContent = 'Rp 0';
}

function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
    document.getElementById('pengirim_dropdown').classList.add('hidden');
    document.getElementById('penerima_dropdown').classList.add('hidden');
    document.getElementById('kebutuhan_dropdown').classList.add('hidden');
}

function toggleDropdown(type, event) {
    if (event) event.stopPropagation();
    document.getElementById('pengirim_dropdown').classList.add('hidden');
    document.getElementById('penerima_dropdown').classList.add('hidden');
    document.getElementById('kebutuhan_dropdown').classList.add('hidden');
    document.getElementById(type + '_dropdown').classList.toggle('hidden');
}

function selectItem(type, value) {
    if (type === 'kebutuhan') {
        document.getElementById('kebutuhan_peruntukan').value = value;
        document.getElementById('kebutuhan_display').textContent = value;
        document.getElementById('kebutuhan_display').classList.remove('text-slate-400');
        document.getElementById('kebutuhan_display').classList.add('text-slate-900');
        document.getElementById('kebutuhan_dropdown').classList.add('hidden');
    } else {
        document.getElementById('nama_' + type).value = value;
        document.getElementById(type + '_display').textContent = value;
        document.getElementById(type + '_display').classList.remove('text-slate-400');
        document.getElementById(type + '_display').classList.add('text-slate-900');
        document.getElementById(type + '_dropdown').classList.add('hidden');
    }
}

function addNewContact(type) {
    if (event) event.stopPropagation();
    const input = document.getElementById('new_' + type);
    const nama = input.value.trim();
    
    if (!nama) {
        alert('Nama tidak boleh kosong!');
        return;
    }
    
    fetch('/api/contacts', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ name: nama, type: type, category: 'galon_masuk' })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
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
        } else {
            alert('Gagal menambahkan data.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal menambahkan data. Silakan coba lagi.');
    });
}

function deleteContact(nama, type) {
    if (confirm('Hapus "' + nama + '"?')) {
        fetch('/api/contacts/' + encodeURIComponent(nama) + '/' + type + '/galon_masuk', {
            method: 'DELETE',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        })
        .then(response => response.json())
        .then(data => {
            const dropdown = document.getElementById(type + '_dropdown');
            const items = dropdown.querySelectorAll('.flex.justify-between');
            items.forEach(item => {
                if (item.textContent.includes(nama)) item.remove();
            });
        });
    }
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#pengirim_dropdown') && !e.target.closest('#penerima_dropdown') && !e.target.closest('#kebutuhan_dropdown') && !e.target.closest('[onclick*="toggleDropdown"]')) {
        document.getElementById('pengirim_dropdown').classList.add('hidden');
        document.getElementById('penerima_dropdown').classList.add('hidden');
        document.getElementById('kebutuhan_dropdown').classList.add('hidden');
    }
});

function editItem(id, tanggal, pengirim, penerima, kebutuhan, barang, satuan) {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Edit Data Galon Masuk';
    document.getElementById('dataForm').action = '/galon-masuk/' + id;
    document.getElementById('formMethod').value = 'PUT';
    
    document.getElementById('tanggal').value = tanggal;
    document.getElementById('nama_pengirim').value = pengirim;
    document.getElementById('pengirim_display').textContent = pengirim || '-';
    document.getElementById('pengirim_display').classList.remove('text-slate-400');
    document.getElementById('pengirim_display').classList.add('text-slate-900');
    document.getElementById('nama_penerima').value = penerima;
    document.getElementById('penerima_display').textContent = penerima;
    document.getElementById('penerima_display').classList.remove('text-slate-400');
    document.getElementById('penerima_display').classList.add('text-slate-900');
    document.getElementById('kebutuhan_peruntukan').value = kebutuhan;
    document.getElementById('kebutuhan_display').textContent = kebutuhan;
    document.getElementById('kebutuhan_display').classList.remove('text-slate-400');
    document.getElementById('kebutuhan_display').classList.add('text-slate-900');
    document.getElementById('deskripsi_barang').value = barang;
    document.getElementById('satuan_galon').value = satuan;
    
    calculatePrice();
}

function calculatePrice() {
    const satuan = parseInt(document.getElementById('satuan_galon').value) || 0;
    const harga = 18000 * satuan;
    const ppn = Math.round(harga * 0.11);
    const hargaInc = harga + ppn;
    
    document.getElementById('preview_harga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
    document.getElementById('preview_ppn').textContent = 'Rp ' + ppn.toLocaleString('id-ID');
    document.getElementById('preview_inc').textContent = 'Rp ' + hargaInc.toLocaleString('id-ID');
}
</script>
@endsection