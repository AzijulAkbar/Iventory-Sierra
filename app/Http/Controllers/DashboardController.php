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
        $kemasanMasukTotal = (float) KemasanMasuk::sum('harga_inc_ppn');
        $kemasanKeluarTotal = (float) KemasanKeluar::sum('harga_inc_ppn');
        $kemasanProfit = (float) KemasanKeluar::where('is_profit', true)->sum('harga_inc_ppn');
        $kemasanNonProfit = (float) KemasanKeluar::where('is_profit', false)->sum('harga_inc_ppn');
        $kemasanBalance = $kemasanKeluarTotal - $kemasanMasukTotal;
        
        // Galon Stats
        $galonMasukTotal = (float) GalonMasuk::sum('harga_inc_ppn');
        $galonKeluarTotal = (float) GalonKeluar::sum('harga_inc_ppn');
        $galonBalance = $galonKeluarTotal - $galonMasukTotal;
        
        // Galon Stats by Price (Latest Month with Data)
        $latestGalonDate = GalonKeluar::orderBy('tanggal', 'desc')->first();
        
        if ($latestGalonDate) {
            $galon20k = GalonKeluar::where(function($query) {
                    $query->where('kebutuhan_peruntukan', 'Lantai 4 IPMS')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 4 DAPEN')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 3 MGIU')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 2 INTENS')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 2 IBP')
                        ->orWhere('kebutuhan_peruntukan', 'WBI')
                        ->orWhere('kebutuhan_peruntukan', 'Palasari IPMS produksi');
                })
                ->selectRaw('SUM(harga_inc_ppn) as total, SUM(satuan_galon) as qty')
                ->first();
            
            $galon19k = GalonKeluar::where(function($query) {
                    $query->where('kebutuhan_peruntukan', 'Palasari INTI Produksi')
                        ->orWhere('kebutuhan_peruntukan', 'Palasari ME Produksi')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 10')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 9')
                        ->orWhere('kebutuhan_peruntukan', 'Lantai 1 Lobby')
                        ->orWhere('kebutuhan_peruntukan', 'ME')
                        ->orWhere('kebutuhan_peruntukan', 'GEDUNG GKL')
                        ->orWhere('kebutuhan_peruntukan', 'SEJATI')
                        ->orWhere('kebutuhan_peruntukan', 'DOKUMEN')
                        ->orWhere('kebutuhan_peruntukan', 'GUDANG');
                })
                ->selectRaw('SUM(harga_inc_ppn) as total, SUM(satuan_galon) as qty')
                ->first();
            
            $galon9k = GalonKeluar::where('kebutuhan_peruntukan', 'Lantai 3 MBIP')
                ->selectRaw('SUM(harga_inc_ppn) as total, SUM(satuan_galon) as qty')
                ->first();
        } else {
            $galon20k = (object)['total' => 0, 'qty' => 0];
            $galon19k = (object)['total' => 0, 'qty' => 0];
            $galon9k = (object)['total' => 0, 'qty' => 0];
        }
        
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
        
        // All Data for Filter
        $allData = collect();
        
        KemasanMasuk::all()->each(function($item) use (&$allData) {
            $allData->push([
                'tanggal' => $item->tanggal->format('Y-m-d'),
                'category' => 'kemasan',
                'type' => 'masuk',
                'harga_inc_ppn' => $item->harga_inc_ppn,
                'is_profit' => false
            ]);
        });
        
        KemasanKeluar::all()->each(function($item) use (&$allData) {
            $allData->push([
                'tanggal' => $item->tanggal->format('Y-m-d'),
                'category' => 'kemasan',
                'type' => 'keluar',
                'harga_inc_ppn' => $item->harga_inc_ppn,
                'is_profit' => $item->is_profit
            ]);
        });
        
        GalonMasuk::all()->each(function($item) use (&$allData) {
            $allData->push([
                'tanggal' => $item->tanggal->format('Y-m-d'),
                'category' => 'galon',
                'type' => 'masuk',
                'harga_inc_ppn' => $item->harga_inc_ppn,
                'is_profit' => false
            ]);
        });
        
        GalonKeluar::all()->each(function($item) use (&$allData) {
            $allData->push([
                'tanggal' => $item->tanggal->format('Y-m-d'),
                'category' => 'galon',
                'type' => 'keluar',
                'harga_inc_ppn' => $item->harga_inc_ppn,
                'is_profit' => false,
                'kebutuhan_peruntukan' => $item->kebutuhan_peruntukan,
                'satuan_galon' => $item->satuan_galon
            ]);
        });
        
        return \Inertia\Inertia::render('Dashboard', [
            'kemasanMasukTotal' => $kemasanMasukTotal,
            'kemasanKeluarTotal' => $kemasanKeluarTotal,
            'kemasanProfit' => $kemasanProfit,
            'kemasanNonProfit' => $kemasanNonProfit,
            'kemasanBalance' => $kemasanBalance,
            'galonMasukTotal' => $galonMasukTotal,
            'galonKeluarTotal' => $galonKeluarTotal,
            'galonBalance' => $galonBalance,
            'galon20k' => $galon20k,
            'galon19k' => $galon19k,
            'galon9k' => $galon9k,
            'totalAssetGalon' => $totalAssetGalon,
            'assetLocations' => $assetLocations,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'overallBalance' => $overallBalance,
            'recentTransactions' => $recentTransactions,
            'monthlyStats' => $monthlyStats,
            'allData' => $allData
        ]);
    }
}