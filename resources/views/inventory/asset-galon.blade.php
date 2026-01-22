@extends('layouts.modern')

@section('title', 'Asset Galon - Sierra 2025')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-black">Asset Galon Sierra</h2>
    <p class="text-slate-500 italic">Peminjaman dan pelacakan unit galon kosong</p>
</div>

<div class="flex justify-end mb-6">
    <button class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-slate-800 transition">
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
                    </tr>
                    @endforeach
                    <tr class="bg-slate-100 font-bold">
                        <td class="p-5" colspan="4">JUMLAH</td>
                        <td class="p-5 text-center text-blue-700">{{ $total }}</td>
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
@endsection