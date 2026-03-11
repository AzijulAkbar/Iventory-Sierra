<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\GalonMasuk;
use App\Models\GalonKeluar;
use App\Models\AssetGalon;

class DashboardController extends Controller
{
    public function index()
    {
        $kemasanMasukTotal = KemasanMasuk::sum('harga_inc_ppn');
        $kemasanKeluarTotal = KemasanKeluar::sum('harga_inc_ppn');
        $kemasanProfit = KemasanKeluar::where('is_profit', true)->sum('harga_inc_ppn');
        $kemasanNonProfit = KemasanKeluar::where('is_profit', false)->sum('harga_inc_ppn');
        $kemasanBalance = $kemasanKeluarTotal - $kemasanMasukTotal;
        
        $galonMasukTotal = GalonMasuk::sum('harga_inc_ppn');
        $galonKeluarTotal = GalonKeluar::sum('harga_inc_ppn');
        $galonBalance = $galonKeluarTotal - $galonMasukTotal;
        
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
        
        $totalAssetGalon = AssetGalon::sum('quantity');
        $assetLocations = AssetGalon::count();
        
        $totalMasuk = $kemasanMasukTotal + $galonMasukTotal;
        $totalKeluar = $kemasanKeluarTotal + $galonKeluarTotal;
        $overallBalance = $totalKeluar - $totalMasuk;
        
        $recentTransactions = collect();
        
        KemasanMasuk::orderBy('tanggal', 'desc')->limit(3)->get()->each(function($item) use (&$recentTransactions) {
            $recentTransactions->push([
                'type' => 'Kemasan Masuk',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->nama_penerima,
                'qty' => $item->satuan_dus . ' dus',
                'total' => $item->harga_inc_ppn
            ]);
        });
        
        KemasanKeluar::orderBy('tanggal', 'desc')->limit(3)->get()->each(function($item) use (&$recentTransactions) {
            $recentTransactions->push([
                'type' => 'Kemasan Keluar',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->nama_penerima,
                'qty' => $item->satuan_dus . ' dus',
                'total' => $item->harga_inc_ppn
            ]);
        });
        
        GalonKeluar::orderBy('tanggal', 'desc')->limit(3)->get()->each(function($item) use (&$recentTransactions) {
            $recentTransactions->push([
                'type' => 'Galon Keluar',
                'tanggal' => $item->tanggal,
                'item' => $item->deskripsi_barang,
                'penerima' => $item->kebutuhan_peruntukan,
                'qty' => $item->satuan_galon . ' galon',
                'total' => $item->harga_inc_ppn
            ]);
        });
        
        $recentTransactions = $recentTransactions->sortByDesc('tanggal')->take(8)->values();
        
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
        
        return response()->json([
            'kemasan' => [
                'masuk_total' => $kemasanMasukTotal,
                'keluar_total' => $kemasanKeluarTotal,
                'profit' => $kemasanProfit,
                'non_profit' => $kemasanNonProfit,
                'balance' => $kemasanBalance
            ],
            'galon' => [
                'masuk_total' => $galonMasukTotal,
                'keluar_total' => $galonKeluarTotal,
                'balance' => $galonBalance,
                'galon_20k' => $galon20k,
                'galon_19k' => $galon19k,
                'galon_9k' => $galon9k
            ],
            'asset' => [
                'total_galon' => $totalAssetGalon,
                'locations' => $assetLocations
            ],
            'overall' => [
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'balance' => $overallBalance
            ],
            'recent_transactions' => $recentTransactions,
            'monthly_stats' => $monthlyStats
        ]);
    }
}
