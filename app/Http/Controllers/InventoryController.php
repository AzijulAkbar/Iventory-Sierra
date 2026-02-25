<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetGalon;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;

class InventoryController extends Controller
{
    private $kemasanMasukPrices = [
        'Classic Cup 220ml' => 14807,
        'Botol compact 220ml' => 13784,
        'Botol premium 350ml' => 29099,
        'Classic botol 600ml' => 28073,
        'Classic botol 1500ml' => 28500
    ];

    public function assetGalon()
    {
        $assets = AssetGalon::orderBy('tanggal', 'desc')->get();
        $total = AssetGalon::sum('quantity');
        return view('inventory.asset-galon', compact('assets', 'total'));
    }

    public function assetGalonStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'pengirim' => 'required|string',
            'penerima' => 'required|string',
            'deskripsi' => 'required|string',
            'quantity' => 'required|integer',
        ]);

        AssetGalon::create($validated);
        return redirect()->route('asset-galon')->with('success', 'Data berhasil ditambahkan');
    }

    public function assetGalonUpdate(Request $request, $id)
    {
        $item = AssetGalon::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'pengirim' => 'required|string',
            'penerima' => 'required|string',
            'deskripsi' => 'required|string',
            'quantity' => 'required|integer',
        ]);

        $item->update($validated);
        return redirect()->route('asset-galon')->with('success', 'Data berhasil diupdate');
    }

    public function assetGalonDelete($id)
    {
        AssetGalon::findOrFail($id)->delete();
        return redirect()->route('asset-galon')->with('success', 'Data berhasil dihapus');
    }

    public function kemasanMasuk()
    {
        $data = KemasanMasuk::orderBy('tanggal', 'desc')->get();
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'masuk')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'masuk')->pluck('name');
        $customerList = \App\Models\Contact::where('type', 'customer')->where('category', 'masuk')->pluck('name');
        return view('inventory.kemasan-masuk', compact('data', 'pengirimList', 'penerimaList', 'customerList'));
    }

    public function kemasanMasukStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'isi_pcs' => 'required|integer',
            'satuan_dus' => 'required|integer',
        ]);

        $basePrice = $this->kemasanMasukPrices[$validated['deskripsi_barang']] ?? 0;
        $totalExc = $basePrice * $validated['satuan_dus'];
        $ppn = round($totalExc * 0.11);
        $totalInc = $totalExc + $ppn;

        $lastTotal = KemasanMasuk::orderBy('id', 'desc')->first();
        $newTotal = ($lastTotal ? $lastTotal->total : 0) + $totalInc;

        KemasanMasuk::create(array_merge($validated, [
            'harga_exc_ppn' => $totalExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $totalInc,
            'total' => $newTotal
        ]));

        return redirect()->route('kemasan-masuk')->with('success', 'Data berhasil ditambahkan');
    }

    public function kemasanMasukUpdate(Request $request, $id)
    {
        $item = KemasanMasuk::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'isi_pcs' => 'required|integer',
            'satuan_dus' => 'required|integer',
        ]);

        $basePrice = $this->kemasanMasukPrices[$validated['deskripsi_barang']] ?? 0;
        $totalExc = $basePrice * $validated['satuan_dus'];
        $ppn = round($totalExc * 0.11);
        $totalInc = $totalExc + $ppn;

        $item->update(array_merge($validated, [
            'harga_exc_ppn' => $totalExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $totalInc,
        ]));

        $this->recalculateKemasanMasukTotals();
        return redirect()->route('kemasan-masuk')->with('success', 'Data berhasil diupdate');
    }

    public function kemasanMasukDelete($id)
    {
        KemasanMasuk::findOrFail($id)->delete();
        $this->recalculateKemasanMasukTotals();
        return redirect()->route('kemasan-masuk')->with('success', 'Data berhasil dihapus');
    }

    private function recalculateKemasanMasukTotals()
    {
        $items = KemasanMasuk::orderBy('tanggal', 'asc')->orderBy('id', 'asc')->get();
        $runningTotal = 0;
        foreach ($items as $item) {
            $runningTotal += $item->harga_inc_ppn;
            $item->update(['total' => $runningTotal]);
        }
    }

    public function kemasanKeluar(Request $request)
    {
        $data = KemasanKeluar::orderBy('tanggal', 'desc')->get();
        
        $totalProfit = $data->where('is_profit', true)->sum('harga_inc_ppn');
        $totalNonProfit = $data->where('is_profit', false)->sum('harga_inc_ppn');
        
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'keluar')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'keluar')->pluck('name');
        
        return view('inventory.kemasan-keluar', compact('data', 'totalProfit', 'totalNonProfit', 'pengirimList', 'penerimaList'));
    }

    public function kemasanKeluarStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'isi_pcs' => 'required|integer',
            'satuan_dus' => 'required|integer',
        ]);

        $pricing = $this->calculateKemasanKeluarPrice(
            $validated['kebutuhan_peruntukan'],
            $validated['deskripsi_barang'],
            $validated['satuan_dus']
        );

        if (!$pricing) {
            return redirect()->back()->with('error', 'Produk tidak tersedia untuk kategori ini');
        }

        KemasanKeluar::create(array_merge($validated, $pricing));
        return redirect()->route('kemasan-keluar')->with('success', 'Data berhasil ditambahkan');
    }

    public function kemasanKeluarUpdate(Request $request, $id)
    {
        $item = KemasanKeluar::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'isi_pcs' => 'required|integer',
            'satuan_dus' => 'required|integer',
        ]);

        $pricing = $this->calculateKemasanKeluarPrice(
            $validated['kebutuhan_peruntukan'],
            $validated['deskripsi_barang'],
            $validated['satuan_dus']
        );

        if (!$pricing) {
            return redirect()->back()->with('error', 'Produk tidak tersedia untuk kategori ini');
        }

        $item->update(array_merge($validated, $pricing));
        return redirect()->route('kemasan-keluar')->with('success', 'Data berhasil diupdate');
    }

    public function kemasanKeluarDelete($id)
    {
        KemasanKeluar::findOrFail($id)->delete();
        return redirect()->route('kemasan-keluar')->with('success', 'Data berhasil dihapus');
    }

    private function calculateKemasanKeluarPrice($kebutuhan, $barang, $satuan)
    {
        $nonProfitCategories = ['DKM Mesjid INTI', 'MBIP', 'ITERA', 'Kegiatan seminar kampus UKRI'];
        
        $profitPrices = [
            'Koperasi INTI' => [
                'Classic Cup 220ml' => 16396,
                'Botol compact 220ml' => 16216,
                'Botol premium 350ml' => 32432,
                'Classic botol 600ml' => 31532,
                'Classic botol 1500ml' => 31982
            ],
            'Corporate Secretary' => [
                'Botol compact 220ml' => 38000,
                'Botol premium 350ml' => 38000,
            ],
            'Grosir' => [
                'Botol compact 220ml' => 17117,
                'Botol premium 350ml' => 32432,
                'Classic botol 600ml' => 31500,
            ]
        ];

        $basePrice = 0;
        $isProfit = !in_array($kebutuhan, $nonProfitCategories);

        if ($isProfit) {
            if (isset($profitPrices[$kebutuhan][$barang])) {
                $basePrice = $profitPrices[$kebutuhan][$barang];
            } else {
                return null;
            }
        } else {
            $basePrice = $this->kemasanMasukPrices[$barang] ?? 0;
            if ($basePrice === 0) return null;
        }

        $totalExc = $basePrice * $satuan;
        $ppn = round($totalExc * 0.11);
        $totalInc = $totalExc + $ppn;

        return [
            'harga_exc_ppn' => $totalExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $totalInc,
            'is_profit' => $isProfit
        ];
    }

    public function galonMasuk()
    {
        $data = \App\Models\GalonMasuk::orderBy('tanggal', 'desc')->get();
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'galon_masuk')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'galon_masuk')->pluck('name');
        $kebutuhanList = \App\Models\Contact::where('type', 'kebutuhan')->where('category', 'galon_masuk')->pluck('name');
        return view('inventory.galon-masuk', compact('data', 'totalKeseluruhan', 'pengirimList', 'penerimaList', 'kebutuhanList'));
    }

    public function galonMasukStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'nullable|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'satuan_galon' => 'required|integer',
        ]);

        $harga = 18000 * $validated['satuan_galon'];
        $ppn = round($harga * 0.11);
        $hargaInc = $harga + $ppn;

        \App\Models\GalonMasuk::create(array_merge($validated, [
            'harga' => $harga,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return redirect()->route('galon-masuk')->with('success', 'Data berhasil ditambahkan');
    }

    public function galonMasukUpdate(Request $request, $id)
    {
        $item = \App\Models\GalonMasuk::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'nullable|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'satuan_galon' => 'required|integer',
        ]);

        $harga = 18000 * $validated['satuan_galon'];
        $ppn = round($harga * 0.11);
        $hargaInc = $harga + $ppn;

        $item->update(array_merge($validated, [
            'harga' => $harga,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return redirect()->route('galon-masuk')->with('success', 'Data berhasil diupdate');
    }

    public function galonMasukDelete($id)
    {
        \App\Models\GalonMasuk::findOrFail($id)->delete();
        return redirect()->route('galon-masuk')->with('success', 'Data berhasil dihapus');
    }

    public function galonKeluar()
    {
        $data = \App\Models\GalonKeluar::orderBy('tanggal', 'desc')->get();
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'galon_keluar')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'galon_keluar')->pluck('name');
        return view('inventory.galon-keluar', compact('data', 'totalKeseluruhan', 'pengirimList', 'penerimaList'));
    }

    public function galonKeluarStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'nullable|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'satuan_galon' => 'required|integer',
        ]);

        $hargaPerLokasi = [
            'Lantai 4 IPMS' => 20000,
            'Lantai 4 DAPEN' => 20000,
            'Lantai 3 MGIU' => 20000,
            'Lantai 2 INTENS' => 20000,
            'Lantai 2 IBP' => 20000,
            'WBI' => 20000,
            'Palasari IPMS produksi' => 20000,
            'Palasari INTI Produksi' => 19000,
            'Palasari ME Produksi' => 19000,
            'Lantai 10' => 19000,
            'Lantai 9' => 19000,
            'Lantai 1 Lobby' => 19000,
            'ME' => 19000,
            'GEDUNG GKL' => 19000,
            'SEJATI' => 19000,
            'DOKUMEN' => 19000,
            'GUDANG' => 19000,
            'Lantai 3 MBIP' => 9910
        ];

        $hargaPerGalon = $hargaPerLokasi[$validated['kebutuhan_peruntukan']] ?? 20000;
        $hargaExc = $hargaPerGalon * $validated['satuan_galon'];
        $ppn = round($hargaExc * 0.11);
        $hargaInc = $hargaExc + $ppn;

        \App\Models\GalonKeluar::create(array_merge($validated, [
            'harga_exc_ppn' => $hargaExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return redirect()->route('galon-keluar')->with('success', 'Data berhasil ditambahkan');
    }

    public function galonKeluarUpdate(Request $request, $id)
    {
        $item = \App\Models\GalonKeluar::findOrFail($id);
        
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'nullable|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'satuan_galon' => 'required|integer',
        ]);

        $hargaPerLokasi = [
            'Lantai 4 IPMS' => 20000,
            'Lantai 4 DAPEN' => 20000,
            'Lantai 3 MGIU' => 20000,
            'Lantai 2 INTENS' => 20000,
            'Lantai 2 IBP' => 20000,
            'WBI' => 20000,
            'Palasari IPMS produksi' => 20000,
            'Palasari INTI Produksi' => 19000,
            'Palasari ME Produksi' => 19000,
            'Lantai 10' => 19000,
            'Lantai 9' => 19000,
            'Lantai 1 Lobby' => 19000,
            'ME' => 19000,
            'GEDUNG GKL' => 19000,
            'SEJATI' => 19000,
            'DOKUMEN' => 19000,
            'GUDANG' => 19000,
            'Lantai 3 MBIP' => 9910
        ];

        $hargaPerGalon = $hargaPerLokasi[$validated['kebutuhan_peruntukan']] ?? 20000;
        $hargaExc = $hargaPerGalon * $validated['satuan_galon'];
        $ppn = round($hargaExc * 0.11);
        $hargaInc = $hargaExc + $ppn;

        $item->update(array_merge($validated, [
            'harga_exc_ppn' => $hargaExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return redirect()->route('galon-keluar')->with('success', 'Data berhasil diupdate');
    }

    public function galonKeluarDelete($id)
    {
        \App\Models\GalonKeluar::findOrFail($id)->delete();
        return redirect()->route('galon-keluar')->with('success', 'Data berhasil dihapus');
    }

    public function storeContact(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'type' => 'required|in:pengirim,penerima,customer,kebutuhan',
                'category' => 'required|in:masuk,keluar,galon_masuk,galon_keluar',
                'price_type' => 'nullable|string'
            ]);

            $contact = \App\Models\Contact::firstOrCreate($validated);
            return response()->json(['success' => true, 'data' => $contact]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function deleteContact($name, $type, $category)
    {
        \App\Models\Contact::where('name', $name)->where('type', $type)->where('category', $category)->delete();
        return response()->json(['success' => true]);
    }

    public function hppCalculator()
    {
        return view('inventory.hpp-calculator');
    }
}