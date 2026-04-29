<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return Inertia::render('Settings/Products', [
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|unique:products,nama_produk',
            'harga_sierra' => 'required|numeric',
            'harga_jual' => 'required|array',
            'isi_pcs' => 'required|integer'
        ]);

        Product::create($validated);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'nama_produk' => 'required|string|unique:products,nama_produk,' . $id,
            'harga_sierra' => 'required|numeric',
            'harga_jual' => 'required|array',
            'isi_pcs' => 'required|integer'
        ]);

        $product->update($validated);
        return redirect()->back()->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }

    public function addCategory(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $name = $request->name;
        
        $products = Product::all();
        foreach($products as $product) {
            $prices = $product->harga_jual ?? [];
            if(!isset($prices[$name])) {
                $prices[$name] = 0;
                $product->harga_jual = $prices;
                $product->save();
            }
        }
        return redirect()->back()->with('success', 'Kategori harga berhasil ditambahkan');
    }

    public function deleteCategory($name)
    {
        $products = Product::all();
        foreach($products as $product) {
            $prices = $product->harga_jual ?? [];
            if(isset($prices[$name])) {
                unset($prices[$name]);
                $product->harga_jual = $prices;
                $product->save();
            }
        }
        return redirect()->back()->with('success', 'Kategori harga berhasil dihapus');
    }
}
