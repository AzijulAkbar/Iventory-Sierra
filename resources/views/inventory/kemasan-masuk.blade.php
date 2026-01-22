@extends('layouts.modern')

@section('title', 'Kemasan Masuk - Sierra 2025')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black">Air Kemasan Masuk</h2>
        <p class="text-slate-500 italic">Log penerimaan produk kemasan</p>
    </div>
</div>

<!-- Total Keseluruhan Card -->
<div class="glass-card rounded-3xl p-6 border-l-4 border-blue-500 mb-6">
    <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Total Keseluruhan</p>
    <p class="text-3xl font-black text-blue-600">Rp {{ number_format($data->last()->total ?? 0, 0, ',', '.') }}</p>
</div>

<div class="flex justify-end mb-6">
    <button class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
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
                                <th class="p-5">Harga Exc PPN</th>
                                <th class="p-5">PPN</th>
                                <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                                <th class="p-5 font-bold text-slate-900">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($items as $item)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-5">{{ $item->tanggal->format('d-m-Y') }}</td>
                                    <td class="p-5 font-medium">{{ $item->nama_pengirim }}</td>
                                    <td class="p-5">{{ $item->nama_penerima }}</td>
                                    <td class="p-5">{{ $item->kebutuhan_peruntukan }}</td>
                                    <td class="p-5 font-bold">{{ $item->deskripsi_barang }}</td>
                                    <td class="p-5 text-center">{{ $item->isi_pcs }}</td>
                                    <td class="p-5 text-center">{{ $item->satuan_dus }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->harga_exc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-mono">Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-bold text-blue-700">Rp {{ number_format($item->harga_inc_ppn, 0, ',', '.') }}</td>
                                    <td class="p-5 font-bold text-blue-700">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-blue-50 font-bold text-blue-900">
                                <td colspan="10" class="p-5 text-right">TOTAL BULAN {{ strtoupper($month) }}</td>
                                <td class="p-5 font-mono">Rp {{ number_format($items->sum('harga_inc_ppn'), 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
function toggleMonth(id) {
    const element = document.getElementById(id);
    element.classList.toggle('hidden');
}
</script>
@endsection