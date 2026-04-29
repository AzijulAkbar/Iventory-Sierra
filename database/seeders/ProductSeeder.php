<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Classic Cup 220ml',
                'harga_sierra' => 14807,
                'harga_jual' => [
                    'Harga Inti' => 16396,
                    'Harga Grosir' => 17117,
                    'Harga Ecer' => 21621.62,
                    'Harga Koperasi' => 16000,
                ],
                'isi_pcs' => 48,
            ],
            [
                'nama_produk' => 'Botol compact 220ml',
                'harga_sierra' => 13784,
                'harga_jual' => [
                    'Harga Inti' => 16216,
                    'Harga Grosir' => 17117,
                    'Harga Ecer' => 18918.92,
                    'Harga Koperasi' => 16000,
                ],
                'isi_pcs' => 24,
            ],
            [
                'nama_produk' => 'Botol premium 350ml',
                'harga_sierra' => 29099,
                'harga_jual' => [
                    'Harga Inti' => 32432,
                    'Harga Grosir' => 32432,
                    'Harga Ecer' => 38738.74,
                    'Harga Koperasi' => 30000,
                ],
                'isi_pcs' => 24,
            ],
            [
                'nama_produk' => 'Classic botol 600ml',
                'harga_sierra' => 28073,
                'harga_jual' => [
                    'Harga Inti' => 31532,
                    'Harga Grosir' => 31532,
                    'Harga Ecer' => 37837.84,
                    'Harga Koperasi' => 30000,
                ],
                'isi_pcs' => 24,
            ],
            [
                'nama_produk' => 'Classic botol 1500ml',
                'harga_sierra' => 28500,
                'harga_jual' => [
                    'Harga Inti' => 31982,
                    'Harga Grosir' => 31982,
                    'Harga Ecer' => 37837.84,
                    'Harga Koperasi' => 30000,
                ],
                'isi_pcs' => 12,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
