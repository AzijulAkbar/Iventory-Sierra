<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetGalon;
use App\Models\KemasanMasuk;
use App\Models\DropdownOption;
use App\Http\Requests\KemasanMasukRequest;
use Illuminate\Support\Facades\DB;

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
        $dropdownOptions = [
            'nama_pengirim' => DropdownOption::getOptions('nama_pengirim'),
            'nama_penerima' => DropdownOption::getOptions('nama_penerima'),
            'kebutuhan_peruntukan' => DropdownOption::getOptions('kebutuhan_peruntukan'),
            'deskripsi_barang' => DropdownOption::getProductsWithPrice(),
            'isi_pcs' => DropdownOption::getOptions('isi_pcs'),
        ];
        return view('inventory.kemasan-masuk', compact('data', 'dropdownOptions'));
    }

    public function storeKemasanMasuk(KemasanMasukRequest $request)
    {
        KemasanMasuk::create([
            'tanggal' => $request->tanggal,
            'nama_pengirim' => $request->nama_pengirim,
            'nama_penerima' => $request->nama_penerima,
            'kebutuhan_peruntukan' => $request->kebutuhan_peruntukan,
            'deskripsi_barang' => $request->deskripsi_barang,
            'isi_pcs' => $request->isi_pcs,
            'satuan_dus' => $request->satuan_dus,
            'harga_exc_ppn' => $request->harga_exc_ppn,
            'ppn' => $request->ppn,
            'harga_inc_ppn' => $request->harga_inc_ppn,
            'total' => 0 // Tidak digunakan lagi
        ]);

        return redirect()->route('kemasan-masuk')->with('success', 'Data kemasan masuk berhasil ditambahkan!');
    }

    public function editKemasanMasuk($id)
    {
        $item = KemasanMasuk::findOrFail($id);
        return response()->json($item);
    }

    public function updateKemasanMasuk(KemasanMasukRequest $request, $id)
    {
        $item = KemasanMasuk::findOrFail($id);
        
        $item->update([
            'tanggal' => $request->tanggal,
            'nama_pengirim' => $request->nama_pengirim,
            'nama_penerima' => $request->nama_penerima,
            'kebutuhan_peruntukan' => $request->kebutuhan_peruntukan,
            'deskripsi_barang' => $request->deskripsi_barang,
            'isi_pcs' => $request->isi_pcs,
            'satuan_dus' => $request->satuan_dus,
            'harga_exc_ppn' => $request->harga_exc_ppn,
            'ppn' => $request->ppn,
            'harga_inc_ppn' => $request->harga_inc_ppn
        ]);

        return redirect()->route('kemasan-masuk')->with('success', 'Data kemasan masuk berhasil diperbarui!');
    }

    public function deleteKemasanMasuk($id)
    {
        $item = KemasanMasuk::findOrFail($id);
        $item->delete();

        return redirect()->route('kemasan-masuk')->with('success', 'Data kemasan masuk berhasil dihapus!');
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

    public function addDropdownOption(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'value' => 'required|string',
            'harga_satuan' => 'nullable|numeric'
        ]);
        
        $exists = DropdownOption::where('category', $request->category)
            ->where('value', $request->value)
            ->exists();
            
        if (!$exists) {
            DropdownOption::create([
                'category' => $request->category,
                'value' => $request->value,
                'harga_satuan' => $request->harga_satuan
            ]);
            
            return response()->json(['success' => true, 'message' => 'Option berhasil ditambahkan']);
        }
        
        return response()->json(['success' => false, 'message' => 'Option sudah ada']);
    }

    public function deleteDropdownOption(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'value' => 'required|string'
        ]);
        
        $deleted = DropdownOption::where('category', $request->category)
            ->where('value', $request->value)
            ->delete();
            
        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Menu berhasil dihapus']);
        }
        
        return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan']);
    }

    public function galonKeluar()
    {
        return view('inventory.galon-keluar');
    }
}