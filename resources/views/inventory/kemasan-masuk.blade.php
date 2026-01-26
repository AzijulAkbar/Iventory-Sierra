@extends('layouts.modern')

@section('title', 'Kemasan Masuk - Sierra 2025')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black">Air Kemasan Masuk</h2>
        <p class="text-slate-500 italic">Log penerimaan produk kemasan</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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

<div class="flex justify-end mb-6">
    <button onclick="openModal()" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
        <i class="fas fa-plus mr-2"></i> Input Masuk
    </button>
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
                    <p class="text-xl font-black text-blue-700">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</p>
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
                                <th class="p-5">KEBUTUHAN & PERUNTUKAN</th>
                                <th class="p-5">DESKRIPSI BARANG</th>
                                <th class="p-5 text-center">ISI (Pcs)</th>
                                <th class="p-5 text-center">SATUAN (DUS)</th>
                                <th class="p-5">Harga Satuan</th>
                                <th class="p-5">Harga Exc PPN</th>
                                <th class="p-5">PPN</th>
                                <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                <th class="p-5 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $item)
                                @php
                                    // Cari harga satuan dari database dropdown_options berdasarkan deskripsi_barang
                                    $dropdownProduct = \App\Models\DropdownOption::where('category', 'deskripsi_barang')
                                        ->where('value', $item->deskripsi_barang)
                                        ->first();
                                    $hargaSatuanFromDB = $dropdownProduct ? $dropdownProduct->harga_satuan : 0;
                                    
                                    // Jika tidak ada di database, hitung dari data yang ada
                                    $hargaSatuan = $hargaSatuanFromDB > 0 ? $hargaSatuanFromDB : 
                                        (($item->isi_pcs > 0 && $item->satuan_dus > 0) ? 
                                            $item->harga_exc_ppn / ($item->isi_pcs * $item->satuan_dus) : 0);
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-5">{{ $item->tanggal->format('d-m-Y') }}</td>
                                    <td class="p-5 font-medium">{{ $item->nama_pengirim }}</td>
                                    <td class="p-5">{{ $item->nama_penerima }}</td>
                                    <td class="p-5">{{ $item->kebutuhan_peruntukan }}</td>
                                    <td class="p-5 font-bold">{{ $item->deskripsi_barang }}</td>
                                    <td class="p-5 text-center">{{ $item->isi_pcs }}</td>
                                    <td class="p-5 text-center">{{ $item->satuan_dus }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->harga_exc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-bold text-blue-700">Rp {{ number_format($item->harga_inc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <button onclick="editItem({{ $item->id }})" class="bg-yellow-500 text-white px-3 py-1 rounded-lg text-xs hover:bg-yellow-600 transition">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteItem({{ $item->id }})" class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs hover:bg-red-600 transition">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-blue-50 font-bold text-blue-900">
                                <td colspan="11" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
                                <td class="p-5 font-mono">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal Form -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 id="modal-title" class="text-2xl font-black">Tambah Data Kemasan Masuk</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="kemasan-form" method="POST" action="{{ route('kemasan-masuk.store') }}">
            @csrf
            <input type="hidden" id="method-field" name="_method" value="">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pengirim</label>
                    <div class="relative">
                        <select name="nama_pengirim" id="nama_pengirim" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih Pengirim</option>
                            @foreach($dropdownOptions['nama_pengirim'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                            <option value="__ADD_NEW__" class="text-blue-600 font-bold">+ Tambah Pengirim Baru</option>
                        </select>
                        <button type="button" onclick="showDeleteOptions('nama_pengirim')" class="absolute right-12 top-1/2 transform -translate-y-1/2 text-red-500 hover:text-red-700 text-sm" title="Hapus Menu">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div id="add-nama_pengirim" class="hidden mt-2">
                        <div class="flex gap-1">
                            <input type="text" name="new_nama_pengirim" id="new-nama_pengirim" placeholder="Nama pengirim baru" class="flex-1 px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500">
                            <button type="button" onclick="addNewOption('nama_pengirim')" class="w-6 h-6 bg-blue-500 text-white rounded text-xs hover:bg-blue-600">
                                ✓
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Penerima</label>
                    <div class="relative">
                        <select name="nama_penerima" id="nama_penerima" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih Penerima</option>
                            @foreach($dropdownOptions['nama_penerima'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                            <option value="__ADD_NEW__" class="text-blue-600 font-bold">+ Tambah Penerima Baru</option>
                        </select>
                        <button type="button" onclick="showDeleteOptions('nama_penerima')" class="absolute right-12 top-1/2 transform -translate-y-1/2 text-red-500 hover:text-red-700 text-sm" title="Hapus Menu">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div id="add-nama_penerima" class="hidden mt-2">
                        <div class="flex gap-1">
                            <input type="text" name="new_nama_penerima" id="new-nama_penerima" placeholder="Nama penerima baru" class="flex-1 px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500">
                            <button type="button" onclick="addNewOption('nama_penerima')" class="w-6 h-6 bg-blue-500 text-white rounded text-xs hover:bg-blue-600">
                                ✓
                            </button>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kebutuhan & Peruntukan</label>
                    <div class="relative">
                        <select name="kebutuhan_peruntukan" id="kebutuhan_peruntukan" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih Kebutuhan</option>
                            @foreach($dropdownOptions['kebutuhan_peruntukan'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                            <option value="__ADD_NEW__" class="text-blue-600 font-bold">+ Tambah Kebutuhan Baru</option>
                        </select>
                        <button type="button" onclick="showDeleteOptions('kebutuhan_peruntukan')" class="absolute right-12 top-1/2 transform -translate-y-1/2 text-red-500 hover:text-red-700 text-sm" title="Hapus Menu">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div id="add-kebutuhan_peruntukan" class="hidden mt-2">
                        <div class="flex gap-1">
                            <input type="text" name="new_kebutuhan_peruntukan" id="new-kebutuhan_peruntukan" placeholder="Kebutuhan & peruntukan baru" class="flex-1 px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500">
                            <button type="button" onclick="addNewOption('kebutuhan_peruntukan')" class="w-6 h-6 bg-blue-500 text-white rounded text-xs hover:bg-blue-600">
                                ✓
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Barang</label>
                <div class="relative">
                    <select name="deskripsi_barang" id="deskripsi_barang" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="updateHargaSatuan()">
                        <option value="">Pilih Produk</option>
                        @foreach($dropdownOptions['deskripsi_barang'] as $product)
                            <option value="{{ $product->value }}" data-harga="{{ $product->harga_satuan }}">{{ $product->value }}</option>
                        @endforeach
                        <option value="__ADD_NEW__" class="text-blue-600 font-bold">+ Tambah Produk Baru</option>
                    </select>
                    <button type="button" onclick="showDeleteOptions('deskripsi_barang')" class="absolute right-12 top-1/2 transform -translate-y-1/2 text-red-500 hover:text-red-700 text-sm" title="Hapus Menu">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div id="add-deskripsi_barang" class="hidden mt-2">
                    <div class="space-y-2">
                        <input type="text" name="new_deskripsi_barang" id="new-deskripsi_barang" placeholder="Nama produk (contoh: Botol premium 500ml)" class="w-full px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500">
                        <input type="text" name="new_harga_satuan" id="new-harga_satuan" placeholder="Harga satuan (contoh: 25000)" class="w-full px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500">
                        <button type="button" onclick="addNewProduct()" class="w-full bg-blue-500 text-white rounded text-xs py-1 hover:bg-blue-600">
                            ✓ Tambah Produk
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Isi (Pcs)</label>
                    <div class="relative">
                        <select name="isi_pcs" id="isi_pcs" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="calculateHarga()">
                            <option value="">Pilih Isi</option>
                            @foreach($dropdownOptions['isi_pcs'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                            <option value="__ADD_NEW__" class="text-blue-600 font-bold">+ Tambah Isi Baru</option>
                        </select>
                        <button type="button" onclick="showDeleteOptions('isi_pcs')" class="absolute right-12 top-1/2 transform -translate-y-1/2 text-red-500 hover:text-red-700 text-sm" title="Hapus Menu">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div id="add-isi_pcs" class="hidden mt-2">
                        <div class="flex gap-1">
                            <input type="text" name="new_isi_pcs" id="new-isi_pcs" placeholder="Jumlah pcs" class="flex-1 px-2 py-1 text-xs border border-blue-300 rounded focus:ring-1 focus:ring-blue-500" pattern="[0-9]+">
                            <button type="button" onclick="addNewOption('isi_pcs')" class="w-6 h-6 bg-blue-500 text-white rounded text-xs hover:bg-blue-600">
                                ✓
                            </button>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Satuan (Dus)</label>
                    <input type="text" name="satuan_dus" id="satuan_dus" required pattern="[0-9]+" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent" oninput="this.value = this.value.replace(/[^0-9]/g, ''); calculateHarga()" placeholder="Jumlah dus">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Satuan</label>
                    <input type="text" id="harga_satuan" readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" placeholder="Auto calculated">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Exc PPN</label>
                    <input type="text" name="harga_exc_ppn" id="harga_exc_ppn" required readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" placeholder="Auto calculated">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">PPN (11%)</label>
                    <input type="text" name="ppn" id="ppn" required readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" placeholder="Auto calculated">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Inc PPN</label>
                    <input type="text" name="harga_inc_ppn" id="harga_inc_ppn" required readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" placeholder="Auto calculated">
                </div>
            </div>
            
            <!-- Total Running Card -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-4 mb-6 border border-blue-200 transition-all duration-300" id="total-card">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs text-blue-600 uppercase tracking-wider mb-1" id="total-label">Total Bulan Ini Setelah Input</p>
                        <p class="text-2xl font-black text-blue-700 transition-all duration-300" id="total-preview">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</p>
                        <p class="text-xs text-blue-500 mt-1" id="difference-indicator"></p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-calculator text-2xl" id="total-icon"></i>
                    </div>
                </div>
                <p class="text-xs text-blue-500 mt-2">*Total bulan ini akan otomatis terupdate setelah data disimpan</p>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeModal()" class="px-6 py-3 border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                    <span id="submit-text">Simpan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full mx-4">
        <div class="text-center">
            <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
            <h3 class="text-xl font-bold mb-4">Konfirmasi Hapus</h3>
            <p class="text-slate-600 mb-6">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            
            <div class="flex justify-center space-x-4">
                <button onclick="closeDeleteModal()" class="px-6 py-3 border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition">
                    Batal
                </button>
                <form id="delete-form" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let editingId = null;
let currentTotal = {{ $totalBulanIni }};
let originalHargaIncPpn = 0; // Untuk menyimpan harga asli saat edit

function toggleMonth(id) {
    const element = document.getElementById(id);
    element.classList.toggle('hidden');
}

function openModal() {
    editingId = null;
    originalHargaIncPpn = 0;
    document.getElementById('modal-title').textContent = 'Tambah Data Kemasan Masuk';
    document.getElementById('submit-text').textContent = 'Simpan';
    document.getElementById('kemasan-form').action = '{{ route("kemasan-masuk.store") }}';
    document.getElementById('method-field').value = '';
    document.getElementById('kemasan-form').reset();
    
    // Reset total preview
    resetTotalPreview();
    
    document.getElementById('modal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    resetTotalPreview();
}

function resetTotalPreview() {
    const totalElement = document.getElementById('total-preview');
    const cardElement = document.getElementById('total-card');
    const iconElement = document.getElementById('total-icon');
    const differenceElement = document.getElementById('difference-indicator');
    const labelElement = document.getElementById('total-label');
    
    // Reset ke nilai awal
    totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(currentTotal);
    totalElement.style.transform = 'scale(1)';
    cardElement.style.boxShadow = '';
    differenceElement.textContent = '';
    iconElement.className = 'fas fa-calculator text-2xl text-blue-500';
    labelElement.textContent = 'Total Bulan Ini Setelah Input';
}

function editItem(id) {
    editingId = id;
    document.getElementById('modal-title').textContent = 'Edit Data Kemasan Masuk';
    document.getElementById('submit-text').textContent = 'Update';
    document.getElementById('kemasan-form').action = `/kemasan-masuk/${id}`;
    document.getElementById('method-field').value = 'PUT';
    
    // Fetch data
    fetch(`/kemasan-masuk/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('tanggal').value = data.tanggal;
            document.getElementById('nama_pengirim').value = data.nama_pengirim;
            document.getElementById('nama_penerima').value = data.nama_penerima;
            document.getElementById('kebutuhan_peruntukan').value = data.kebutuhan_peruntukan;
            document.getElementById('deskripsi_barang').value = data.deskripsi_barang;
            document.getElementById('isi_pcs').value = data.isi_pcs;
            document.getElementById('satuan_dus').value = data.satuan_dus;
            
            // Update harga satuan berdasarkan produk yang dipilih
            updateHargaSatuan();
            
            // Set nilai harga yang sudah ada (untuk edit)
            document.getElementById('harga_exc_ppn').value = formatNumber(data.harga_exc_ppn);
            document.getElementById('ppn').value = formatNumber(data.ppn);
            document.getElementById('harga_inc_ppn').value = formatNumber(data.harga_inc_ppn);
            
            // Simpan harga asli untuk perhitungan edit
            originalHargaIncPpn = parseFloat(data.harga_inc_ppn);
            updateTotalPreview();
            
            document.getElementById('modal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data');
        });
}

function deleteItem(id) {
    document.getElementById('delete-form').action = `/kemasan-masuk/${id}`;
    document.getElementById('delete-modal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
}

function calculateHarga() {
    const isiPcs = parseInt(document.getElementById('isi_pcs').value) || 0;
    const satuanDus = parseInt(document.getElementById('satuan_dus').value) || 0;
    const hargaSatuan = parseFloat(document.getElementById('harga_satuan').value.replace(/[^0-9.]/g, '')) || 0;
    
    if (isiPcs > 0 && satuanDus > 0 && hargaSatuan > 0) {
        // Rumus sesuai Excel: Total Pcs = Isi Pcs * Satuan Dus
        const totalPcs = isiPcs * satuanDus;
        
        // Harga Exc PPN = Total Pcs * Harga Satuan
        const hargaExc = totalPcs * hargaSatuan;
        
        // PPN 11%
        const ppn = hargaExc * 0.11;
        
        // Harga Inc PPN
        const hargaInc = hargaExc + ppn;
        
        document.getElementById('harga_exc_ppn').value = formatNumber(hargaExc);
        document.getElementById('ppn').value = formatNumber(ppn);
        document.getElementById('harga_inc_ppn').value = formatNumber(hargaInc);
        
        updateTotalPreview();
    }
}

function updateHargaSatuan() {
    const select = document.getElementById('deskripsi_barang');
    const selectedOption = select.options[select.selectedIndex];
    const hargaSatuan = selectedOption.getAttribute('data-harga') || 0;
    
    document.getElementById('harga_satuan').value = formatNumber(parseFloat(hargaSatuan));
    calculateHarga();
}

function calculateTotal() {
    // Fungsi ini sekarang dipanggil oleh calculateHarga()
    const hargaExc = getNumericValue('harga_exc_ppn');
    const ppn = getNumericValue('ppn');
    const hargaInc = hargaExc + ppn;
    
    document.getElementById('harga_inc_ppn').value = formatNumber(hargaInc);
    updateTotalPreview();
}

function formatCurrency(input) {
    let value = input.value.replace(/[^0-9.]/g, '');
    if (value) {
        input.value = formatNumber(parseFloat(value));
    }
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }).format(num);
}

function getNumericValue(elementId) {
    const value = document.getElementById(elementId).value.replace(/[^0-9.]/g, '');
    return parseFloat(value) || 0;
}

function updateTotalPreview() {
    const hargaIncPpn = getNumericValue('harga_inc_ppn');
    let newTotal;
    let difference = 0;
    
    if (editingId) {
        // Jika edit, kurangi harga asli dan tambah harga baru
        newTotal = currentTotal - originalHargaIncPpn + hargaIncPpn;
        difference = hargaIncPpn - originalHargaIncPpn;
        document.getElementById('total-label').textContent = 'Total Bulan Ini Setelah Edit';
    } else {
        // Jika tambah baru, tambahkan ke total saat ini
        newTotal = currentTotal + hargaIncPpn;
        difference = hargaIncPpn;
        document.getElementById('total-label').textContent = 'Total Bulan Ini Setelah Input';
    }
    
    // Update total dengan animasi
    const totalElement = document.getElementById('total-preview');
    const cardElement = document.getElementById('total-card');
    const iconElement = document.getElementById('total-icon');
    const differenceElement = document.getElementById('difference-indicator');
    
    // Animasi perubahan
    totalElement.style.transform = 'scale(1.05)';
    cardElement.style.boxShadow = '0 10px 25px rgba(59, 130, 246, 0.2)';
    
    setTimeout(() => {
        totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(newTotal);
        totalElement.style.transform = 'scale(1)';
        cardElement.style.boxShadow = '';
    }, 150);
    
    // Update indikator perubahan
    if (difference > 0) {
        differenceElement.innerHTML = `<i class="fas fa-arrow-up text-green-500"></i> +Rp ${new Intl.NumberFormat('id-ID').format(difference)}`;
        differenceElement.className = 'text-xs text-green-600 mt-1';
        iconElement.className = 'fas fa-plus-circle text-2xl text-green-500';
    } else if (difference < 0) {
        differenceElement.innerHTML = `<i class="fas fa-arrow-down text-red-500"></i> Rp ${new Intl.NumberFormat('id-ID').format(Math.abs(difference))}`;
        differenceElement.className = 'text-xs text-red-600 mt-1';
        iconElement.className = 'fas fa-minus-circle text-2xl text-red-500';
    } else {
        differenceElement.textContent = '';
        iconElement.className = 'fas fa-calculator text-2xl text-blue-500';
    }
}

// Validasi form sebelum submit
document.getElementById('kemasan-form').addEventListener('submit', function(e) {
    const hargaIncPpn = getNumericValue('harga_inc_ppn');
    const isiPcs = document.getElementById('isi_pcs').value;
    const satuanDus = parseInt(document.getElementById('satuan_dus').value) || 0;
    
    if (hargaIncPpn <= 0) {
        e.preventDefault();
        alert('Silakan pilih produk dan isi form dengan lengkap!');
        return false;
    }
    
    if (!isiPcs) {
        e.preventDefault();
        alert('Isi (Pcs) harus dipilih!');
        return false;
    }
    
    if (satuanDus <= 0) {
        e.preventDefault();
        alert('Satuan (Dus) harus diisi!');
        return false;
    }
    
    // Convert formatted values back to numeric for submission
    document.getElementById('harga_exc_ppn').value = getNumericValue('harga_exc_ppn');
    document.getElementById('ppn').value = getNumericValue('ppn');
    document.getElementById('harga_inc_ppn').value = getNumericValue('harga_inc_ppn');
    
    // Tampilkan loading state
    const submitBtn = document.querySelector('#kemasan-form button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
    submitBtn.disabled = true;
    
    // Reset jika ada error (akan di-handle oleh browser jika redirect gagal)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Fungsi untuk menangani add new option
function toggleAddNew(fieldName) {
    const addDiv = document.getElementById(`add-${fieldName}`);
    
    if (addDiv.classList.contains('hidden')) {
        addDiv.classList.remove('hidden');
        document.getElementById(`new-${fieldName}`).focus();
    } else {
        cancelAddNew(fieldName);
    }
}

function addNewOption(fieldName) {
    const newValue = document.getElementById(`new-${fieldName}`).value.trim();
    
    if (!newValue) {
        alert('Silakan isi nilai baru!');
        return;
    }
    
    // Kirim ke server via AJAX
    fetch('/api/dropdown-option', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            category: fieldName,
            value: newValue
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const select = document.getElementById(fieldName);
            const addNewOption = select.querySelector('option[value="__ADD_NEW__"]');
            
            // Buat option baru
            const newOption = document.createElement('option');
            newOption.value = newValue;
            newOption.textContent = newValue;
            
            // Insert sebelum option "+ Tambah Baru"
            select.insertBefore(newOption, addNewOption);
            
            // Pilih option yang baru ditambahkan
            select.value = newValue;
            
            // Trigger change event jika ada
            if (fieldName === 'isi_pcs') {
                calculateHarga();
            }
            
            // Tutup form add new
            cancelAddNew(fieldName);
            
            // Show success feedback
            showSuccessToast(`${newValue} berhasil ditambahkan dan tersimpan!`);
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan data');
    });
}

function addNewProduct() {
    const newProduct = document.getElementById('new-deskripsi_barang').value.trim();
    const newHarga = document.getElementById('new-harga_satuan').value.trim();
    
    if (!newProduct) {
        alert('Silakan isi nama produk!');
        return;
    }
    
    if (!newHarga || isNaN(newHarga)) {
        alert('Silakan isi harga satuan dengan angka!');
        return;
    }
    
    // Kirim ke server via AJAX
    fetch('/api/dropdown-option', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            category: 'deskripsi_barang',
            value: newProduct,
            harga_satuan: parseFloat(newHarga)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const select = document.getElementById('deskripsi_barang');
            const addNewOption = select.querySelector('option[value="__ADD_NEW__"]');
            
            // Buat option baru dengan harga
            const newOption = document.createElement('option');
            newOption.value = newProduct;
            newOption.textContent = newProduct;
            newOption.setAttribute('data-harga', newHarga);
            
            // Insert sebelum option "+ Tambah Baru"
            select.insertBefore(newOption, addNewOption);
            
            // Pilih option yang baru ditambahkan
            select.value = newProduct;
            
            // Update harga satuan
            updateHargaSatuan();
            
            // Tutup form add new
            cancelAddNew('deskripsi_barang');
            
            // Show success feedback
            showSuccessToast(`Produk ${newProduct} berhasil ditambahkan dan tersimpan!`);
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan data');
    });
}

function cancelAddNew(fieldName) {
    const addDiv = document.getElementById(`add-${fieldName}`);
    const select = document.getElementById(fieldName);
    
    addDiv.classList.add('hidden');
    // Reset input values
    if (fieldName === 'deskripsi_barang') {
        document.getElementById('new-deskripsi_barang').value = '';
        document.getElementById('new-harga_satuan').value = '';
    } else {
        document.getElementById(`new-${fieldName}`).value = '';
    }
    
    // Reset select jika memilih "+ Tambah Baru"
    if (select.value === '__ADD_NEW__') {
        select.value = '';
    }
}

function showSuccessToast(message) {
    if (window.dropdownManager && window.dropdownManager.showSuccessToast) {
        window.dropdownManager.showSuccessToast(message);
    } else {
        // Fallback jika global function belum tersedia
        alert(message);
    }
}

// Handle select change untuk mendeteksi "+ Tambah Baru"
document.addEventListener('DOMContentLoaded', function() {
    const selects = ['nama_pengirim', 'nama_penerima', 'kebutuhan_peruntukan', 'deskripsi_barang', 'isi_pcs'];
    
    selects.forEach(selectId => {
        const select = document.getElementById(selectId);
        select.addEventListener('change', function() {
            if (this.value === '__ADD_NEW__') {
                toggleAddNew(selectId);
            } else if (selectId === 'isi_pcs') {
                calculateHarga();
            }
        });
    });
    
    // Handle Enter key pada input add new
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const target = e.target;
            if (target.id.startsWith('new-')) {
                e.preventDefault();
                const fieldName = target.id.replace('new-', '');
                if (fieldName === 'deskripsi_barang') {
                    addNewProduct();
                } else {
                    addNewOption(fieldName);
                }
            }
        }
        
        // Handle ESC key
        if (e.key === 'Escape') {
            // Check if any add new form is open
            const addForms = ['nama_pengirim', 'nama_penerima', 'kebutuhan_peruntukan', 'deskripsi_barang'];
            let formClosed = false;
            
            addForms.forEach(fieldName => {
                const addDiv = document.getElementById(`add-${fieldName}`);
                if (!addDiv.classList.contains('hidden')) {
                    cancelAddNew(fieldName);
                    formClosed = true;
                }
            });
            
            // If no add form was open, close modals
            if (!formClosed) {
                closeModal();
                closeDeleteModal();
            }
        }
    });
});
</script>
@endsection