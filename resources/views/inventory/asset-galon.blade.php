@extends('layouts.modern')

@section('title', 'Asset Galon - Sierra 2025')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-black">Asset Galon Sierra</h2>
    <p class="text-slate-500 italic">Peminjaman dan pelacakan unit galon kosong</p>
</div>

@if(session('success'))
<div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl mb-6">
    <p class="font-semibold">{{ session('success') }}</p>
</div>
@endif

<div class="flex justify-end mb-6">
    <button onclick="openModal()" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-slate-800 transition">
        Catat Pinjam/Kembali
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 glass-card rounded-3xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 border-b">
                    <tr>
                        <th class="p-5">TANGGAL</th>
                        <th class="p-5">PENGIRIM</th>
                        <th class="p-5">PENERIMA</th>
                        <th class="p-5">DESKRIPSI</th>
                        <th class="p-5 text-center">QUANTITY</th>
                        <th class="p-5 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($assets as $asset)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-5">{{ $asset->tanggal->format('d-m-Y') }}</td>
                        <td class="p-5 font-medium">{{ $asset->pengirim }}</td>
                        <td class="p-5">{{ $asset->penerima }}</td>
                        <td class="p-5 italic text-slate-500">{{ $asset->deskripsi }}</td>
                        <td class="p-5 text-center font-bold text-blue-600">{{ $asset->quantity }}</td>
                        <td class="p-5 text-center">
                            <button onclick="editItem({{ $asset->id }}, '{{ $asset->tanggal->format('Y-m-d') }}', '{{ $asset->pengirim }}', '{{ $asset->penerima }}', '{{ $asset->deskripsi }}', {{ $asset->quantity }})" class="text-slate-600 hover:text-slate-800 mr-2">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('asset-galon.destroy', $asset->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    <tr class="bg-slate-100 font-bold">
                        <td class="p-5" colspan="4">JUMLAH</td>
                        <td class="p-5 text-center text-blue-700">{{ $total }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="space-y-6">
        <div class="glass-card p-6 rounded-3xl shadow-sm">
            <h4 class="font-bold text-sm mb-4">Penyebaran Terbesar</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold">INTENS (Derbi)</span>
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg font-bold text-xs">11 Galon</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold">IBP (Narto)</span>
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg font-bold text-xs">8 Galon</span>
                </div>
            </div>
        </div>
        <div class="bg-slate-900 text-white p-6 rounded-3xl shadow-xl">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Total Asset Dipinjam</p>
            <h3 class="text-4xl font-black">{{ $total }} <span class="text-lg font-normal">Pcs</span></h3>
            <p class="text-[10px] text-slate-500 mt-4 leading-relaxed">Nilai aset galon kosong yang beredar di mitra kerja per Oktober 2025.</p>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div id="formModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h3 id="modalTitle" class="text-2xl font-black mb-6">Catat Pinjam/Kembali Galon</h3>
        <form id="dataForm" method="POST" action="{{ route('asset-galon.store') }}">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Pengirim</label>
                    <input type="text" name="pengirim" id="pengirim" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Penerima</label>
                    <input type="text" name="penerima" id="penerima" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Quantity (Galon)</label>
                    <input type="number" name="quantity" id="quantity" required class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none">
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-600 uppercase mb-2 block">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" required rows="3" class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-500 outline-none"></textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <button type="button" onclick="closeModal()" class="flex-1 bg-slate-200 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-300 transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-xl font-bold hover:bg-slate-800 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Catat Pinjam/Kembali Galon';
    document.getElementById('dataForm').action = '{{ route("asset-galon.store") }}';
    document.getElementById('formMethod').value = '';
    document.getElementById('dataForm').reset();
}

function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
}

function editItem(id, tanggal, pengirim, penerima, deskripsi, quantity) {
    document.getElementById('formModal').classList.remove('hidden');
    document.getElementById('modalTitle').textContent = 'Edit Data Asset Galon';
    document.getElementById('dataForm').action = '/asset-galon/' + id;
    document.getElementById('formMethod').value = 'PUT';
    
    document.getElementById('tanggal').value = tanggal;
    document.getElementById('pengirim').value = pengirim;
    document.getElementById('penerima').value = penerima;
    document.getElementById('deskripsi').value = deskripsi;
    document.getElementById('quantity').value = quantity;
}
</script>
@endsection