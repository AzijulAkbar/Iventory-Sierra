<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssetGalon;

class AssetGalonSeeder extends Seeder
{
    public function run(): void
    {
        AssetGalon::create([
            'tanggal' => '2025-10-14',
            'pengirim' => 'Eka',
            'penerima' => 'Geusan',
            'deskripsi' => 'Galon Kosong',
            'quantity' => 50
        ]);
        
        AssetGalon::create([
            'tanggal' => '2025-10-22',
            'pengirim' => 'Eka',
            'penerima' => 'Geusan',
            'deskripsi' => 'Galon Kosong',
            'quantity' => 75
        ]);
        
        AssetGalon::create([
            'tanggal' => '2025-11-14',
            'pengirim' => 'Eka',
            'penerima' => 'Indra',
            'deskripsi' => 'Galon Kosong',
            'quantity' => 10
        ]);
    }
}
