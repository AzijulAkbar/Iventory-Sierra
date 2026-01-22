@extends('layouts.modern')

@section('title', 'Galon Keluar - Sierra 2025')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-black">Air Galon Keluar</h2>
    <p class="text-slate-500 italic">Distribusi air galon ke unit/lantai</p>
</div>

<div class="flex justify-end mb-6">
    <button class="bg-orange-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-orange-100 transition">
        <i class="fas fa-truck mr-2"></i> Galon Keluar
    </button>
</div>

<div class="glass-card rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-[11px] text-left">
            <thead class="bg-slate-50 text-slate-500 border-b">
                <tr>
                    <th class="p-5">TANGGAL</th>
                    <th class="p-5">NAMA PENGIRIM</th>
                    <th class="p-5">NAMA PENERIMA</th>
                    <th class="p-5">KEBUTUHAN & PERUNTUKAN</th>
                    <th class="p-5">DESKRIPSI BARANG</th>
                    <th class="p-5 text-center">SATUAN (GALON)</th>
                    <th class="p-5">Harga Exc PPN</th>
                    <th class="p-5">PPN</th>
                    <th class="p-5 font-bold text-slate-900">Harga Inc PPN</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-5">14-10-2025</td>
                    <td class="p-5 font-medium">Miki</td>
                    <td class="p-5">Nana</td>
                    <td class="p-5">Lantai 10</td>
                    <td class="p-5 font-bold">Galon 19Lt Isi</td>
                    <td class="p-5 text-center">18</td>
                    <td class="p-5 font-mono">342.000</td>
                    <td class="p-5 font-mono">37.620</td>
                    <td class="p-5 font-bold text-orange-700">379.620</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection