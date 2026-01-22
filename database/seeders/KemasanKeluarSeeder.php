<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KemasanKeluar;

class KemasanKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $nonProfitCategories = [
            'Kegiatan seminar kampus UKRI',
            'ITERA',
            'MBIP',
            'DKM Mesjid INTI',
            'Security INTI',
            'Kegiatan HMI',
            'Kegiatan seminar kampus UKRI Teknik Lingkungan',
        ];

        $data = [
            ['2025-10-14', 'Geusan', 'Sobur', 'Kegiatan seminar kampus UKRI', 'Botol compact 220ml', 24, 24, 330816, 36390, 367206],
            ['2025-10-14', 'Geusan', 'Nana', 'Koperasi INTI', 'Classic botol 600ml', 24, 25, 788300, 86713, 875013],
            ['2025-10-14', 'Geusan', 'Nana', 'Koperasi INTI', 'Classic botol 1500ml', 12, 10, 319820, 35180, 355000],
            ['2025-10-14', 'Geusan', 'Nana', 'Koperasi INTI', 'Botol compact 220ml', 24, 50, 810800, 89188, 899988],
            ['2025-10-14', 'Geusan', 'Nana', 'Koperasi INTI', 'Classic Cup 220ml', 48, 25, 409900, 45089, 454989],
            ['2025-10-14', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 2, 76000, 8360, 84360],
            ['2025-10-22', 'Geusan', 'ITERA', 'ITERA', 'Botol premium 350ml', 24, 5, 145495, 16004, 161499],
            ['2025-10-22', 'Geusan', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 29099, 3201, 32300],
            ['2025-10-22', 'Geusan', 'Nana', 'Koperasi INTI', 'Classic botol 600ml', 24, 25, 701825, 77201, 779026],
            ['2025-10-28', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol compact 220ml', 24, 2, 76000, 8360, 84360],
            ['2025-10-28', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 29099, 3201, 32300],
            ['2025-11-04', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 2, 76000, 8360, 84360],
            ['2025-11-04', 'Indra', 'Nana', 'Koperasi INTI', 'Classic botol 600ml', 24, 50, 1576600, 173426, 1750026],
            ['2025-11-04', 'Indra', 'Nana', 'Koperasi INTI', 'Classic Cup 220ml', 48, 25, 409900, 45089, 454989],
            ['2025-11-07', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 2, 64864, 7135, 71999],
            ['2025-11-07', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol compact 220ml', 24, 3, 51351, 5649, 57000],
            ['2025-11-07', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 4, 59228, 6515, 65743],
            ['2025-11-07', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 13784, 1516, 15300],
            ['2025-11-07', 'Indra', 'Danru Ujang', 'Security INTI', 'Classic Cup 220ml', 48, 2, 29614, 3258, 32872],
            ['2025-11-07', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 29099, 3201, 32300],
            ['2025-11-11', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 2, 76000, 8360, 84360],
            ['2025-11-14', 'Indra', 'Cep Hilman', 'Security INTI', 'Classic Cup 220ml', 48, 2, 29614, 3258, 32872],
            ['2025-11-17', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 29099, 3201, 32300],
            ['2025-11-18', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol compact 220ml', 24, 105, 2100000, 231000, 2331000],
            ['2025-11-19', 'Geusan', 'Inggit', 'MGIU', 'Botol compact 220ml', 24, 2, 40000, 4400, 44400],
            ['2025-11-21', 'Indra', 'Nana', 'Koperasi INTI', 'Classic botol 600ml', 24, 50, 1576600, 173426, 1750026],
            ['2025-11-21', 'Indra', 'Nana', 'Koperasi INTI', 'Botol premium 350ml', 24, 10, 324320, 35675, 359995],
            ['2025-11-21', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 4, 59228, 6515, 65743],
            ['2025-11-21', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 13784, 1516, 15300],
            ['2025-11-21', 'Indra', 'Franky', 'Security INTI', 'Classic Cup 220ml', 48, 2, 29614, 3258, 32872],
            ['2025-11-21', 'Indra', 'Juan', 'Kegiatan seminar kampus UKRI', 'Botol compact 220ml', 24, 12, 165408, 18195, 183603],
            ['2025-11-21', 'Indra', 'Irza', 'Kegiatan HMI', 'Classic Cup 220ml', 48, 9, 133263, 14659, 147922],
            ['2025-11-21', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 29099, 3201, 32300],
            ['2025-11-25', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol compact 220ml', 24, 2, 76000, 8360, 84360],
            ['2025-11-27', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 1, 38000, 4180, 42180],
            ['2025-11-27', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 4, 129728, 14270, 143998],
            ['2025-11-28', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 2, 29614, 3258, 32872],
            ['2025-11-28', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 13784, 1516, 15300],
            ['2025-11-28', 'Indra', 'Franky', 'Security INTI', 'Classic Cup 220ml', 48, 2, 29614, 3258, 32872],
            ['2025-11-28', 'Indra', 'Bagas Teknik Lingkungan', 'Kegiatan seminar kampus UKRI Teknik Lingkungan', 'Classic botol 600ml', 24, 8, 224584, 24704, 249288],
            ['2025-12-02', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol compact 220ml', 24, 2, 76000, 8360, 84360],
            ['2025-12-05', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol compact 220ml', 24, 6, 102702, 11297, 113999],
            ['2025-12-05', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Classic botol 600ml', 24, 2, 63063, 6937, 70000],
            ['2025-12-05', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 2, 0, 0, 0],
            ['2025-12-05', 'Indra', 'Cep Hilman', 'Security INTI', 'Classic Cup 220ml', 48, 2, 0, 0, 0],
            ['2025-12-07', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 1, 32432, 3568, 36000],
            ['2025-12-09', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 0, 0, 0],
            ['2025-12-09', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 2, 76000, 8360, 84360],
            ['2025-12-09', 'Indra', 'Apang', 'Kios Apang', 'Classic botol 600ml', 24, 1, 37838, 4162, 42000],
            ['2025-12-12', 'Geusan', 'Apang', 'Kios Apang', 'Classic botol 600ml', 24, 1, 37838, 4162, 42000],
            ['2025-12-12', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 2, 0, 0, 0],
            ['2025-12-12', 'Indra', 'Jeri Novriandi', 'Security INTI', 'Classic Cup 220ml', 48, 1, 0, 0, 0],
            ['2025-12-16', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol premium 350ml', 24, 2, 76000, 8360, 84360],
            ['2025-12-16', 'Indra', 'Apang', 'KIos Apang', 'Classic botol 600ml', 24, 1, 37838, 4162, 42000],
            ['2025-12-19', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 2, 0, 0, 0],
            ['2025-12-19', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 0, 0, 0],
            ['2025-12-19', 'Indra', 'Jeri Novriandi', 'Security INTI', 'Classic Cup 220ml', 48, 2, 0, 0, 0],
            ['2025-12-20', 'Indra', 'Nana', 'Koperasi INTI', 'Classic botol 600ml', 24, 50, 1576600, 173426, 1750026],
            ['2025-12-20', 'Indra', 'Nana', 'Koperasi INTI', 'Botol compact 220ml', 24, 50, 810800, 89188, 899988],
            ['2025-12-20', 'Indra', 'Nana', 'Koperasi INTI', 'Classic Cup 220ml', 48, 25, 409900, 45089, 454989],
            ['2025-12-22', 'Indra', 'Mas Adi', 'Pengajian rutin Ustadz Alvin Kopo', 'Botol compact 220ml', 24, 30, 513510, 56486, 569996],
            ['2025-12-22', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 3, 97296, 10703, 107999],
            ['2025-12-23', 'Indra', 'Riska Indari', 'Corporate Secretary', 'Botol compact 220ml', 24, 2, 76000, 8360, 84360],
            ['2025-12-24', 'Indra', 'Intan', 'Apotek Baladewa 2 Kopo', 'Classic botol 600ml', 24, 5, 162160, 17838, 179998],
            ['2025-12-24', 'Indra', 'Apang', 'Kios Apang', 'Classic botol 600ml', 24, 2, 75676, 8324, 84000],
            ['2026-01-02', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 37838, 4162, 42000],
            ['2026-01-02', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 1, 37838, 4162, 42000],
            ['2026-01-02', 'Indra', 'Jeri Novriandi', 'Security INTI', 'Classic Cup 220ml', 48, 3, 113514, 12486, 126000],
            ['2026-01-04', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 3, 113514, 12486, 126000],
            ['2026-01-06', 'Indra', 'Aziz Nalole', 'Kebutuhan Pribadi', 'Botol compact 220ml', 24, 5, 189189, 20811, 210000],
            ['2026-01-06', 'Indra', 'Aziz Nalole', 'Kebutuhan Pribadi', 'Classic botol 600ml', 24, 1, 37838, 4162, 42000],
            ['2026-01-07', 'Indra', 'Yulli', 'MBIP', 'Botol premium 350ml', 24, 1, 37838, 4162, 42000],
            ['2026-01-09', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Classic Cup 220ml', 48, 1, 37838, 4162, 42000],
            ['2026-01-09', 'Indra', 'Heri', 'DKM Mesjid INTI', 'Botol compact 220ml', 24, 1, 37838, 4162, 42000],
            ['2026-01-09', 'Indra', 'Jeri Novriandi', 'Security INTI', 'Classic Cup 220ml', 48, 2, 75676, 8324, 84000],
            ['2026-01-11', 'Indra', 'Mas Adi', 'Pengajian rutin di Kopo', 'Botol premium 350ml', 24, 4, 151351, 16649, 168000],
            ['2026-01-13', 'Indra', 'Yulli', 'MBIP', 'Classic botol 600ml', 24, 1, 37838, 4162, 42000],
            ['2026-01-14', 'Indra', 'Yulli', 'MBIP', 'Botol compact 220ml', 24, 1, 37838, 4162, 42000],
        ];

        foreach ($data as $row) {
            KemasanKeluar::create([
                'tanggal' => $row[0],
                'nama_pengirim' => $row[1],
                'nama_penerima' => $row[2],
                'kebutuhan_peruntukan' => $row[3],
                'deskripsi_barang' => $row[4],
                'isi_pcs' => $row[5],
                'satuan_dus' => $row[6],
                'harga_exc_ppn' => $row[7],
                'ppn' => $row[8],
                'harga_inc_ppn' => $row[9],
                'is_profit' => !in_array($row[3], $nonProfitCategories),
            ]);
        }
    }
}
