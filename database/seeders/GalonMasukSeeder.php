<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GalonMasuk;

class GalonMasukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['2025-10-14', 'Miki', 'Geusan', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 50, 495500, 54505, 550005],
            ['2025-10-22', '', 'Geusan', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 75, 743250, 81758, 825008],
            ['2025-10-22', 'Teguh Eki', 'Geusan', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 21, 208110, 22892, 231002],
            ['2025-10-29', '', 'Geusan', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 47, 465770, 51235, 517005],
            ['2025-11-05', '', 'Geusan', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 51, 505410, 55595, 561005],
            ['2025-11-12', 'Teguh Eki', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 52, 515320, 56685, 572005],
            ['2025-11-19', 'Teguh Eki', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 55, 545050, 59956, 605006],
            ['2025-11-26', 'Teguh Eki', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 50, 495500, 54505, 550005],
            ['2025-11-28', 'Rizal', 'Hendra', 'Pabrik PT.INTI Palasari', 'Galon 19Lt Isi', 14, 138740, 15261, 154001],
            ['2025-12-03', 'Teguh Eki', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 55, 545050, 59956, 605006],
            ['2025-12-10', 'Teguh Eki', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 58, 574780, 63226, 638006],
            ['2025-12-17', 'Teguh Agus', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 53, 525230, 57775, 583005],
            ['2025-12-24', 'Teguh Agus', 'Indra', 'Kantor PT.INTI Moch.Toha', 'Galon 19Lt Isi', 58, 574780, 63226, 638006],
            ['2026-01-07', 'Teguh Agus', 'Indra', 'Kantor PT.Inti Moch.Toha', 'Galon 19Lt Isi', 61, 604510, 66496, 671006],
            ['2026-01-14', 'Teguh Agus', 'Indra', 'Kantor PT.Inti Moch.Toha', 'Galon 19Lt Isi', 53, 525230, 57775, 583005],
            ['2026-01-21', 'Teguh Agus', 'Indra', 'Kantor PT.Inti Moch.Toha', 'Galon 19Lt Isi', 40, 396400, 43604, 440004],
        ];

        foreach ($data as $row) {
            GalonMasuk::create([
                'tanggal' => $row[0],
                'nama_pengirim' => $row[1] ?: null,
                'nama_penerima' => $row[2],
                'kebutuhan_peruntukan' => $row[3],
                'deskripsi_barang' => $row[4],
                'satuan_galon' => $row[5],
                'harga' => $row[6],
                'ppn' => $row[7],
                'harga_inc_ppn' => $row[8],
            ]);
        }
    }
}
