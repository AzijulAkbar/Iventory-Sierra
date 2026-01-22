<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetGalon;
use App\Models\KemasanMasuk;

class InventoryController extends Controller
{
    public function assetGalon()
    {
        $assets = AssetGalon::orderBy('tanggal', 'desc')->get();
        $total = AssetGalon::sum('quantity');
        return view('inventory.asset-galon', compact('assets', 'total'));
    }

    public function kemasanMasuk()
    {
        $data = KemasanMasuk::orderBy('tanggal', 'asc')->get();
        return view('inventory.kemasan-masuk', compact('data'));
    }

    public function kemasanKeluar(Request $request)
    {
        $data = \App\Models\KemasanKeluar::orderBy('tanggal', 'asc')->get();
        
        $totalProfit = $data->where('is_profit', true)->sum('harga_inc_ppn');
        $totalNonProfit = $data->where('is_profit', false)->sum('harga_inc_ppn');
        
        return view('inventory.kemasan-keluar', compact('data', 'totalProfit', 'totalNonProfit'));
    }

    public function galonMasuk()
    {
        $data = \App\Models\GalonMasuk::orderBy('tanggal', 'asc')->get();
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        return view('inventory.galon-masuk', compact('data', 'totalKeseluruhan'));
    }

    public function galonKeluar()
    {
        return view('inventory.galon-keluar');
    }
}