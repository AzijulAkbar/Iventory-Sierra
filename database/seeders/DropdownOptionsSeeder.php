<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DropdownOptionsSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            // Nama Pengirim
            ['category' => 'nama_pengirim', 'value' => 'Ridha Rachdhlana', 'harga_satuan' => null],
            ['category' => 'nama_pengirim', 'value' => 'Rifan Hidayat', 'harga_satuan' => null],
            ['category' => 'nama_pengirim', 'value' => 'Teguh Eki', 'harga_satuan' => null],
            ['category' => 'nama_pengirim', 'value' => 'Teguh Agus', 'harga_satuan' => null],
            
            // Nama Penerima
            ['category' => 'nama_penerima', 'value' => 'Geusan', 'harga_satuan' => null],
            ['category' => 'nama_penerima', 'value' => 'Indra', 'harga_satuan' => null],
            
            // Kebutuhan Peruntukan
            ['category' => 'kebutuhan_peruntukan', 'value' => 'Kantor PT.INTI Moch.Toha', 'harga_satuan' => null],
            ['category' => 'kebutuhan_peruntukan', 'value' => 'Pabrik PT.INTI Palasari', 'harga_satuan' => null],
            
            // Deskripsi Barang
            ['category' => 'deskripsi_barang', 'value' => 'Classic botol 600ml', 'harga_satuan' => 28073],
            ['category' => 'deskripsi_barang', 'value' => 'Botol premium 350ml', 'harga_satuan' => 29099],
            ['category' => 'deskripsi_barang', 'value' => 'Classic botol 1500ml', 'harga_satuan' => 28500],
            ['category' => 'deskripsi_barang', 'value' => 'Classic Cup 220ml', 'harga_satuan' => 14807],
            ['category' => 'deskripsi_barang', 'value' => 'Botol compact 220ml', 'harga_satuan' => 13784],
            
            // Isi Pcs
            ['category' => 'isi_pcs', 'value' => '12', 'harga_satuan' => null],
            ['category' => 'isi_pcs', 'value' => '24', 'harga_satuan' => null],
            ['category' => 'isi_pcs', 'value' => '48', 'harga_satuan' => null],
        ];

        foreach ($options as $option) {
            DB::table('dropdown_options')->insert([
                'category' => $option['category'],
                'value' => $option['value'],
                'harga_satuan' => $option['harga_satuan'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}