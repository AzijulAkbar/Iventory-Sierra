@extends('layouts.modern')

@section('title', 'Detail Kemasan Keluar - Sierra 2025')

@section('content')
<div class="mb-6">
    <a href="{{ route('kemasan-keluar') }}" class="inline-flex items-center text-sm text-slate-600 hover:text-orange-600 mb-4">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Bulan
    </a>
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-black">{{ strtoupper($monthName) }}</h2>
            <p class="text-slate-500 italic">Detail transaksi kemasan keluar</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-slate-500 uppercase tracking-wider">Total Bulan</p>
            <p class="text-2xl font-black text-orange-600">Rp {{ number_format($totalMonth, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="flex justify-end mb-6">
    <button class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-orange-700 shadow-lg shadow-orange-100 transition">
        <i class="fas fa-minus mr-2"></i> Input Keluar
    </button>
</div>

<div class="glass-card rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-[11px] text-left">
            <thead class="bg-slate-50 text-slate-500 border-b">
                <tr>
                    <th class="p-5">TANGGAL</th>
                    <th class="p-5">PENGIRIM</th>
                    <th class="p-5">PENERIMA</th>
                    <th class="p-5">KEBUTUHAN & PERUNTUKAN</th>
                    <th class="p-5">DESKRIPSI BARANG</th>
                    <th class="p-5 text-center">ISI (Pcs)</th>
                    <th class="p-5 text-center">SATUAN (DUS)</th>
                    <th class="p-5">Harga Exc PPN</th>
                    <th class="p-5">PPN</th>
                    <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                    <th class="p-5 text-center">TYPE</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($data as $item)
                <tr class="hover:bg-slate-50 transition {{ !$item->is_profit ? 'bg-blue-50/30' : '' }}">
                    <td class="p-5">{{ $item->tanggal->locale('id')->translatedFormat('l, d F Y') }}</td>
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
