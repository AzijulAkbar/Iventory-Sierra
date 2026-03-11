<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetGalon;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\GalonMasuk;
use App\Models\GalonKeluar;
use App\Models\Contact;

class InventoryController extends Controller
{
    // Asset Galon
    public function assetGalon()
    {
        $assets = AssetGalon::orderBy('tanggal', 'desc')->get();
        $total = AssetGalon::sum('quantity');
        return response()->json(['data' => $assets, 'total' => $total]);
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

        $asset = AssetGalon::create($validated);
        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $asset], 201);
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
        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $item]);
    }

    public function assetGalonDelete($id)
    {
        AssetGalon::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    // Kemasan Masuk
    public function kemasanMasuk()
    {
        $data = KemasanMasuk::orderBy('tanggal', 'desc')->get();
        $pengirimList = Contact::where('type', 'pengirim')->where('category', 'masuk')->pluck('name');
        $penerimaList = Contact::where('type', 'penerima')->where('category', 'masuk')->pluck('name');
        return response()->json(['data' => $data, 'pengirim_list' => $pengirimList, 'penerima_list' => $penerimaList]);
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

        $prices = [
            'Classic Cup 220ml' => 14807,
            'Botol compact 220ml' => 13784,
            'Botol premium 350ml' => 29099,
            'Classic botol 600ml' => 28073,
            'Classic botol 1500ml' => 28500
        ];

        $basePrice = $prices[$validated['deskripsi_barang']] ?? 0;
        $totalExc = $basePrice * $validated['satuan_dus'];
        $ppn = round($totalExc * 0.11);
        $totalInc = $totalExc + $ppn;

        $lastTotal = KemasanMasuk::orderBy('id', 'desc')->first();
        $newTotal = ($lastTotal ? $lastTotal->total : 0) + $totalInc;

        $item = KemasanMasuk::create(array_merge($validated, [
            'harga_exc_ppn' => $totalExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $totalInc,
            'total' => $newTotal
        ]));

        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $item], 201);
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

        $prices = [
            'Classic Cup 220ml' => 14807,
            'Botol compact 220ml' => 13784,
            'Botol premium 350ml' => 29099,
            'Classic botol 600ml' => 28073,
            'Classic botol 1500ml' => 28500
        ];

        $basePrice = $prices[$validated['deskripsi_barang']] ?? 0;
        $totalExc = $basePrice * $validated['satuan_dus'];
        $ppn = round($totalExc * 0.11);
        $totalInc = $totalExc + $ppn;

        $item->update(array_merge($validated, [
            'harga_exc_ppn' => $totalExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $totalInc,
        ]));

        $this->recalculateKemasanMasukTotals();
        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $item]);
    }

    public function kemasanMasukDelete($id)
    {
        KemasanMasuk::findOrFail($id)->delete();
        $this->recalculateKemasanMasukTotals();
        return response()->json(['message' => 'Data berhasil dihapus']);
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

    // Kemasan Keluar
    public function kemasanKeluar()
    {
        $data = KemasanKeluar::orderBy('tanggal', 'desc')->get();
        $totalProfit = $data->where('is_profit', true)->sum('harga_inc_ppn');
        $totalNonProfit = $data->where('is_profit', false)->sum('harga_inc_ppn');
        $pengirimList = Contact::where('type', 'pengirim')->where('category', 'keluar')->pluck('name');
        $penerimaList = Contact::where('type', 'penerima')->where('category', 'keluar')->pluck('name');
        
        return response()->json([
            'data' => $data,
            'total_profit' => $totalProfit,
            'total_non_profit' => $totalNonProfit,
            'pengirim_list' => $pengirimList,
            'penerima_list' => $penerimaList
        ]);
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
            return response()->json(['message' => 'Produk tidak tersedia untuk kategori ini'], 400);
        }

        $item = KemasanKeluar::create(array_merge($validated, $pricing));
        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $item], 201);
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
            return response()->json(['message' => 'Produk tidak tersedia untuk kategori ini'], 400);
        }

        $item->update(array_merge($validated, $pricing));
        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $item]);
    }

    public function kemasanKeluarDelete($id)
    {
        KemasanKeluar::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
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
                'Classic Cup 220ml' => 17117,
                'Botol compact 220ml' => 17117,
                'Botol premium 350ml' => 32432,
                'Classic botol 600ml' => 31532,
                'Classic botol 1500ml' => 31982
            ],
            'Grosir' => [
                'Classic Cup 220ml' => 17117,
                'Botol compact 220ml' => 17117,
                'Botol premium 350ml' => 32432,
                'Classic botol 600ml' => 31532,
                'Classic botol 1500ml' => 31982
            ]
        ];

        $nonProfitPrices = [
            'Classic Cup 220ml' => 14807,
            'Botol compact 220ml' => 13784,
            'Botol premium 350ml' => 29099,
            'Classic botol 600ml' => 28073,
            'Classic botol 1500ml' => 28500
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
            $basePrice = $nonProfitPrices[$barang] ?? 0;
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

    // Galon Masuk
    public function galonMasuk()
    {
        $data = GalonMasuk::orderBy('tanggal', 'desc')->get();
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        return response()->json(['data' => $data, 'total' => $totalKeseluruhan]);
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

        $item = GalonMasuk::create(array_merge($validated, [
            'harga' => $harga,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $item], 201);
    }

    public function galonMasukUpdate(Request $request, $id)
    {
        $item = GalonMasuk::findOrFail($id);
        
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

        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $item]);
    }

    public function galonMasukDelete($id)
    {
        GalonMasuk::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    // Galon Keluar
    public function galonKeluar()
    {
        $data = GalonKeluar::orderBy('tanggal', 'desc')->get();
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        return response()->json(['data' => $data, 'total' => $totalKeseluruhan]);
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

        $item = GalonKeluar::create(array_merge($validated, [
            'harga_exc_ppn' => $hargaExc,
            'ppn' => $ppn,
            'harga_inc_ppn' => $hargaInc
        ]));

        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $item], 201);
    }

    public function galonKeluarUpdate(Request $request, $id)
    {
        $item = GalonKeluar::findOrFail($id);
        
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

        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $item]);
    }

    public function galonKeluarDelete($id)
    {
        GalonKeluar::findOrFail($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    // Contacts
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:pengirim,penerima',
            'category' => 'required|in:masuk,keluar'
        ]);

        $contact = Contact::firstOrCreate($validated);
        return response()->json(['message' => 'Contact berhasil ditambahkan', 'data' => $contact], 201);
    }

    public function deleteContact($name, $type, $category)
    {
        Contact::where('name', $name)->where('type', $type)->where('category', $category)->delete();
        return response()->json(['message' => 'Contact berhasil dihapus']);
    }
}
