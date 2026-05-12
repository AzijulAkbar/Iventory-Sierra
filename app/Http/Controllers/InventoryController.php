<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetGalon;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\DropdownOption;
use App\Models\Product;
use App\Http\Requests\KemasanMasukRequest;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function assetGalon(Request $request)
    {
        $query = AssetGalon::query();
        
        // Filter tahun
        $year = $request->get('year', date('Y'));
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        
        // General search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pengirim', 'like', '%' . $search . '%')
                  ->orWhere('penerima', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhereDate('tanggal', $search);
            });
        }
        
        // Specific search filters
        if ($request->filled('search_pengirim')) {
            $query->where('pengirim', 'like', '%' . $request->search_pengirim . '%');
        }
        if ($request->filled('search_penerima')) {
            $query->where('penerima', 'like', '%' . $request->search_penerima . '%');
        }
        if ($request->filled('search_deskripsi')) {
            $query->where('deskripsi', 'like', '%' . $request->search_deskripsi . '%');
        }
        if ($request->filled('search_tanggal')) {
            $query->whereDate('tanggal', $request->search_tanggal);
        }
        
        $perPage = $request->get('per_page', 20);
        $assets = $perPage === 'all' ? $query->orderBy('tanggal', 'desc')->get() : $query->orderBy('tanggal', 'desc')->paginate($perPage);
        $years = AssetGalon::selectRaw('YEAR(tanggal) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $total = AssetGalon::sum('quantity');
        
        return Inertia::render('Inventory/AssetGalon', compact('assets', 'total', 'years', 'year'));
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

    public function kemasanMasuk(Request $request)
    {
        $query = KemasanMasuk::query();
        
        $year = $request->get('year', date('Y'));
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        
        // Universal search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengirim', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kebutuhan_peruntukan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_barang', 'like', '%' . $search . '%')
                  ->orWhereDate('tanggal', $search);
            });
        }
        
        $perPage = $request->get('per_page', 20);
        $data = $perPage === 'all' ? $query->orderBy('tanggal', 'desc')->get() : $query->orderBy('tanggal', 'desc')->paginate($perPage);
        $years = KemasanMasuk::selectRaw('YEAR(tanggal) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'masuk')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'masuk')->pluck('name');
        $kebutuhanList = \App\Models\Contact::where('type', 'customer')->where('category', 'masuk')->pluck('name');
        
        $dropdownOptions = [
            'nama_pengirim' => $pengirimList,
            'nama_penerima' => $penerimaList,
            'kebutuhan_peruntukan' => $kebutuhanList
        ];
        $products = Product::all();
        
        return Inertia::render('Inventory/KemasanMasuk', compact('data', 'pengirimList', 'penerimaList', 'kebutuhanList', 'years', 'year', 'dropdownOptions', 'products'));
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
            'total' => 0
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

    public function kemasanKeluar(Request $request)
    {
        $query = KemasanKeluar::query();
        
        // Filter tahun
        $year = $request->get('year', date('Y'));
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        
        // General search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengirim', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kebutuhan_peruntukan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_barang', 'like', '%' . $search . '%')
                  ->orWhereDate('tanggal', $search);
            });
        }
        
        // Specific search filters
        if ($request->filled('search_pengirim')) {
            $query->where('nama_pengirim', 'like', '%' . $request->search_pengirim . '%');
        }
        if ($request->filled('search_penerima')) {
            $query->where('nama_penerima', 'like', '%' . $request->search_penerima . '%');
        }
        if ($request->filled('search_kebutuhan')) {
            $query->where('kebutuhan_peruntukan', 'like', '%' . $request->search_kebutuhan . '%');
        }
        if ($request->filled('search_barang')) {
            $query->where('deskripsi_barang', 'like', '%' . $request->search_barang . '%');
        }
        if ($request->filled('search_tanggal')) {
            $query->whereDate('tanggal', $request->search_tanggal);
        }
        
        $perPage = $request->get('per_page', 20);
        $data = $perPage === 'all' ? $query->orderBy('tanggal', 'desc')->get() : $query->orderBy('tanggal', 'desc')->paginate($perPage);
        $years = KemasanKeluar::selectRaw('YEAR(tanggal) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        
        $totalProfit = $data->where('is_profit', true)->sum('harga_inc_ppn');
        $totalNonProfit = $data->where('is_profit', false)->sum('harga_inc_ppn');
        
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'keluar')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'keluar')->pluck('name');
        $products = Product::all();
        
        return Inertia::render('Inventory/KemasanKeluar', compact('data', 'totalProfit', 'totalNonProfit', 'years', 'year', 'pengirimList', 'penerimaList', 'products'));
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

    public function kemasanKeluarEdit($id)
    {
        $item = KemasanKeluar::findOrFail($id);
        return response()->json($item);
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
        
        $product = Product::where('nama_produk', $barang)->first();
        if (!$product) return null;

        $basePrice = 0;
        $isProfit = !in_array($kebutuhan, $nonProfitCategories);

        if ($isProfit) {
            $hargaJual = $product->harga_jual ?? [];
            if ($kebutuhan === 'Koperasi INTI' || $kebutuhan === 'Harga Inti') {
                $basePrice = $hargaJual['Harga Inti'] ?? 0;
            } else if ($kebutuhan === 'Grosir' || $kebutuhan === 'Harga Grosir') {
                $basePrice = $hargaJual['Harga Grosir'] ?? 0;
            } else if ($kebutuhan === 'Corporate Secretary') {
                $basePrice = $hargaJual['Harga Grosir'] ?? 0;
                if ($barang === 'Botol compact 220ml' || $barang === 'Botol premium 350ml') {
                    $basePrice = 38000;
                }
            } else {
                if (isset($hargaJual[$kebutuhan])) {
                    $basePrice = $hargaJual[$kebutuhan];
                } else {
                    $basePrice = $satuan < 5 ? ($hargaJual['Harga Ecer'] ?? 0) : ($hargaJual['Harga Grosir'] ?? 0);
                }
            }
        } else {
            $basePrice = $product->harga_sierra;
        }
        
        if ($basePrice == 0) return null;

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

    public function galonMasuk(Request $request)
    {
        $query = \App\Models\GalonMasuk::query();
        
        // Filter tahun
        $year = $request->get('year', date('Y'));
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        
        // General search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengirim', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kebutuhan_peruntukan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_barang', 'like', '%' . $search . '%')
                  ->orWhereDate('tanggal', $search);
            });
        }
        
        // Specific search filters
        if ($request->filled('search_pengirim')) {
            $query->where('nama_pengirim', 'like', '%' . $request->search_pengirim . '%');
        }
        if ($request->filled('search_penerima')) {
            $query->where('nama_penerima', 'like', '%' . $request->search_penerima . '%');
        }
        if ($request->filled('search_kebutuhan')) {
            $query->where('kebutuhan_peruntukan', 'like', '%' . $request->search_kebutuhan . '%');
        }
        if ($request->filled('search_barang')) {
            $query->where('deskripsi_barang', 'like', '%' . $request->search_barang . '%');
        }
        if ($request->filled('search_tanggal')) {
            $query->whereDate('tanggal', $request->search_tanggal);
        }
        
        $perPage = $request->get('per_page', 20);
        $data = $perPage === 'all' ? $query->orderBy('tanggal', 'desc')->get() : $query->orderBy('tanggal', 'desc')->paginate($perPage);
        $years = \App\Models\GalonMasuk::selectRaw('YEAR(tanggal) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'galon_masuk')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'galon_masuk')->pluck('name');
        $kebutuhanList = \App\Models\Contact::where('type', 'kebutuhan')->where('category', 'galon_masuk')->pluck('name');
        return Inertia::render('Inventory/GalonMasuk', compact('data', 'totalKeseluruhan', 'pengirimList', 'penerimaList', 'kebutuhanList', 'years', 'year'));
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

    public function galonKeluar(Request $request)
    {
        $query = \App\Models\GalonKeluar::query();
        
        // Filter tahun
        $year = $request->get('year', date('Y'));
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        
        // General search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengirim', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kebutuhan_peruntukan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi_barang', 'like', '%' . $search . '%')
                  ->orWhereDate('tanggal', $search);
            });
        }
        
        // Specific search filters
        if ($request->filled('search_pengirim')) {
            $query->where('nama_pengirim', 'like', '%' . $request->search_pengirim . '%');
        }
        if ($request->filled('search_penerima')) {
            $query->where('nama_penerima', 'like', '%' . $request->search_penerima . '%');
        }
        if ($request->filled('search_kebutuhan')) {
            $query->where('kebutuhan_peruntukan', 'like', '%' . $request->search_kebutuhan . '%');
        }
        if ($request->filled('search_barang')) {
            $query->where('deskripsi_barang', 'like', '%' . $request->search_barang . '%');
        }
        if ($request->filled('search_tanggal')) {
            $query->whereDate('tanggal', $request->search_tanggal);
        }
        
        $perPage = $request->get('per_page', 20);
        $data = $perPage === 'all' ? $query->orderBy('tanggal', 'desc')->get() : $query->orderBy('tanggal', 'desc')->paginate($perPage);
        $years = \App\Models\GalonKeluar::selectRaw('YEAR(tanggal) as year')->distinct()->orderBy('year', 'desc')->pluck('year');
        $totalKeseluruhan = $data->sum('harga_inc_ppn');
        $pengirimList = \App\Models\Contact::where('type', 'pengirim')->where('category', 'galon_keluar')->pluck('name');
        $penerimaList = \App\Models\Contact::where('type', 'penerima')->where('category', 'galon_keluar')->pluck('name');
        return Inertia::render('Inventory/GalonKeluar', compact('data', 'totalKeseluruhan', 'pengirimList', 'penerimaList', 'years', 'year'));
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
                'name' => 'required|string|max:255',
                'type' => 'required|in:pengirim,penerima,Kebutuhan & Peruntukan,kebutuhan',
                'category' => 'required|in:masuk,keluar,galon_masuk,galon_keluar',
                'price_type' => 'nullable|string'
            ]);

            // Check if contact already exists
            $existingContact = \App\Models\Contact::where('name', $validated['name'])
                ->where('type', $validated['type'])
                ->where('category', $validated['category'])
                ->first();
            
            if ($existingContact) {
                return response()->json(['success' => true, 'data' => $existingContact, 'message' => 'Contact already exists']);
            }

            $contact = \App\Models\Contact::create($validated);
            return response()->json(['success' => true, 'data' => $contact, 'message' => 'Contact created successfully']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'error' => 'Validation failed', 'details' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating contact: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()], 500);
        }
    }

    public function deleteContact($name, $type, $category)
    {
        \App\Models\Contact::where('name', $name)->where('type', $type)->where('category', $category)->delete();
        return response()->json(['success' => true]);
    }

    public function hppCalculator()
    {
        $products = Product::all();
        return Inertia::render('Inventory/HppCalculator', compact('products'));
    }
}