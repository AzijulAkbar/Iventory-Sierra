<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\GalonMasuk;
use App\Models\GalonKeluar;
use App\Models\AssetGalon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Kemasan Stats
        $kemasanMasukTotal = KemasanMasuk::sum('harga_inc_ppn');
        $kemasanKeluarTotal = KemasanKeluar::sum('harga_inc_ppn');
        $kemasanProfit = KemasanKeluar::where('is_profit', true)->sum('harga_inc_ppn');
        $kemasanNonProfit = KemasanKeluar::where('is_profit', false)->sum('harga_inc_ppn');
        $kemasanBalance = $kemasanKeluarTotal - $kemasanMasukTotal;
        
        // Galon Stats
        $galonMasukTotal = GalonMasuk::sum('harga_inc_ppn');
        $galonKeluarTotal = GalonKeluar::sum('harga_inc_ppn');
        $galonBalance = $galonKeluarTotal - $galonMasukTotal;
        
        // Asset Galon
        $totalAssetGalon = AssetGalon::sum('quantity');
        $assetLocations = AssetGalon::count();
        
        // Overall Balance
        $totalMasuk = $kemasanMasukTotal + $galonMasukTotal;
        $totalKeluar = $kemasanKeluarTotal + $galonKeluarTotal;
        $overallBalance = $totalKeluar - $totalMasuk;
        
        // Recent Transactions
        $recentKemasanMasuk = KemasanMasuk::orderBy('tanggal', 'desc')->limit(3)->get()->map(function($item) {
            return [
                'type' => 'Kemasan Masuk',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->nama_penerima,
                'qty' => $item->satuan_dus . ' dus',
                'total' => $item->harga_inc_ppn
            ];
        });
        
        $recentKemasanKeluar = KemasanKeluar::orderBy('tanggal', 'desc')->limit(3)->get()->map(function($item) {
            return [
                'type' => 'Kemasan Keluar',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->nama_penerima,
                'qty' => $item->satuan_dus . ' dus',
                'total' => $item->harga_inc_ppn
            ];
        });
        
        $recentGalonKeluar = GalonKeluar::orderBy('tanggal', 'desc')->limit(3)->get()->map(function($item) {
            return [
                'type' => 'Galon Keluar',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->kebutuhan_peruntukan,
                'qty' => $item->satuan_galon . ' galon',
                'total' => $item->harga_inc_ppn
            ];
        });
        
        $recentTransactions = $recentKemasanMasuk->concat($recentKemasanKeluar)->concat($recentGalonKeluar)
            ->sortByDesc('tanggal')->take(8);
        
        // Monthly Stats (Last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $month->format('M'),
                'profit' => KemasanKeluar::where('is_profit', true)
                    ->whereYear('tanggal', $month->year)
                    ->whereMonth('tanggal', $month->month)->sum('harga_inc_ppn') / 1000000,
                'nonProfit' => KemasanKeluar::where('is_profit', false)
                    ->whereYear('tanggal', $month->year)
                    ->whereMonth('tanggal', $month->month)->sum('harga_inc_ppn') / 1000000
            ];
        }
        
        return view('dashboard', compact(
            'kemasanMasukTotal', 'kemasanKeluarTotal', 'kemasanProfit', 'kemasanNonProfit', 'kemasanBalance',
            'galonMasukTotal', 'galonKeluarTotal', 'galonBalance',
            'totalAssetGalon', 'assetLocations',
            'totalMasuk', 'totalKeluar', 'overallBalance',
            'recentTransactions', 'monthlyStats'
        ));
    }
}