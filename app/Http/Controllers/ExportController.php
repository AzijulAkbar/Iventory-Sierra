<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Shuchkin\SimpleXLSXGen;
use App\Models\KemasanMasuk;
use App\Models\KemasanKeluar;
use App\Models\GalonMasuk;
use App\Models\GalonKeluar;

class ExportController extends Controller
{
    private function formatRupiah($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    public function exportKemasanMasuk(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        $query = KemasanMasuk::query();
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        $data = $query->orderBy('tanggal', 'desc')->get();

        $excelData = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY KEMASAN MASUK SIERRA</b></center>', '', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENGIRIM</b></center>',
                '<center><b>KEBUTUHAN & PERUNTUKAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>ISI (PCS)</b></center>',
                '<center><b>SATUAN (DUS)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($data as $item) {
            $excelData[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_pengirim ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->isi_pcs ?? '-') . '</center>',
                '<center>' . ($item->satuan_dus ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        $xlsx = SimpleXLSXGen::fromArray($excelData);
        $xlsx->mergeCells('A1:J1');
        $xlsx->mergeCells('A2:J2');
        
        return response($xlsx->downloadAs('Data_Kemasan_Masuk_' . $year . '.xlsx'));
    }

    public function exportKemasanKeluar(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        $query = KemasanKeluar::query();
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        $data = $query->orderBy('tanggal', 'desc')->get();

        $excelData = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY KEMASAN KELUAR SIERRA</b></center>', '', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENERIMA</b></center>',
                '<center><b>CUSTOMER / KEBUTUHAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>ISI (PCS)</b></center>',
                '<center><b>SATUAN (DUS)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($data as $item) {
            $excelData[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_penerima ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->isi_pcs ?? '-') . '</center>',
                '<center>' . ($item->satuan_dus ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        $xlsx = SimpleXLSXGen::fromArray($excelData);
        $xlsx->mergeCells('A1:J1');
        $xlsx->mergeCells('A2:J2');
        
        return response($xlsx->downloadAs('Data_Kemasan_Keluar_' . $year . '.xlsx'));
    }

    public function exportGalonMasuk(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        $query = GalonMasuk::query();
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        $data = $query->orderBy('tanggal', 'desc')->get();

        $excelData = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY GALON MASUK SIERRA</b></center>', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENGIRIM</b></center>',
                '<center><b>JENIS TRANSAKSI</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>SATUAN (GALON)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($data as $item) {
            $excelData[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_pengirim ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->satuan_galon ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        $xlsx = SimpleXLSXGen::fromArray($excelData);
        $xlsx->mergeCells('A1:I1');
        $xlsx->mergeCells('A2:I2');
        
        return response($xlsx->downloadAs('Data_Galon_Masuk_' . $year . '.xlsx'));
    }

    public function exportGalonKeluar(Request $request)
    {
        $year = $request->get('year', date('Y'));
        
        $query = GalonKeluar::query();
        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }
        $data = $query->orderBy('tanggal', 'desc')->get();

        $excelData = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY GALON KELUAR SIERRA</b></center>', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENERIMA</b></center>',
                '<center><b>CUSTOMER / KEBUTUHAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>SATUAN (GALON)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($data as $item) {
            $excelData[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_penerima ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->satuan_galon ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        $xlsx = SimpleXLSXGen::fromArray($excelData);
        $xlsx->mergeCells('A1:I1');
        $xlsx->mergeCells('A2:I2');
        
        return response($xlsx->downloadAs('Data_Galon_Keluar_' . $year . '.xlsx'));
    }

    public function exportAll(Request $request)
    {
        $year = $request->get('year', 'all');

        // Kemasan Masuk
        $kmQuery = KemasanMasuk::query();
        if ($year !== 'all') $kmQuery->whereYear('tanggal', $year);
        $kmData = $kmQuery->orderBy('tanggal', 'desc')->get();

        $kmExcel = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY KEMASAN MASUK SIERRA</b></center>', '', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENGIRIM</b></center>',
                '<center><b>KEBUTUHAN & PERUNTUKAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>ISI (PCS)</b></center>',
                '<center><b>SATUAN (DUS)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($kmData as $item) {
            $kmExcel[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_pengirim ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->isi_pcs ?? '-') . '</center>',
                '<center>' . ($item->satuan_dus ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        // Kemasan Keluar
        $kkQuery = KemasanKeluar::query();
        if ($year !== 'all') $kkQuery->whereYear('tanggal', $year);
        $kkData = $kkQuery->orderBy('tanggal', 'desc')->get();

        $kkExcel = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY KEMASAN KELUAR SIERRA</b></center>', '', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENERIMA</b></center>',
                '<center><b>CUSTOMER / KEBUTUHAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>ISI (PCS)</b></center>',
                '<center><b>SATUAN (DUS)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($kkData as $item) {
            $kkExcel[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_penerima ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->isi_pcs ?? '-') . '</center>',
                '<center>' . ($item->satuan_dus ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        // Galon Masuk
        $gmQuery = GalonMasuk::query();
        if ($year !== 'all') $gmQuery->whereYear('tanggal', $year);
        $gmData = $gmQuery->orderBy('tanggal', 'desc')->get();

        $gmExcel = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY GALON MASUK SIERRA</b></center>', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENGIRIM</b></center>',
                '<center><b>JENIS TRANSAKSI</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>SATUAN (GALON)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($gmData as $item) {
            $gmExcel[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_pengirim ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->satuan_galon ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        // Galon Keluar
        $gkQuery = GalonKeluar::query();
        if ($year !== 'all') $gkQuery->whereYear('tanggal', $year);
        $gkData = $gkQuery->orderBy('tanggal', 'desc')->get();

        $gkExcel = [
            ['<center><b style="font-size: 16px;">DATA INVENTORY GALON KELUAR SIERRA</b></center>', '', '', '', '', '', '', '', ''],
            ['<center><b>TAHUN ' . ($year === 'all' ? 'SEMUA' : $year) . '</b></center>', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
            [
                '<center><b>NO</b></center>',
                '<center><b>TANGGAL</b></center>',
                '<center><b>NAMA PENERIMA</b></center>',
                '<center><b>CUSTOMER / KEBUTUHAN</b></center>',
                '<center><b>DESKRIPSI BARANG</b></center>',
                '<center><b>SATUAN (GALON)</b></center>',
                '<center><b>HARGA (EXC PPN)</b></center>',
                '<center><b>PPN 11%</b></center>',
                '<center><b>HARGA (INC PPN)</b></center>'
            ]
        ];

        $no = 1;
        foreach ($gkData as $item) {
            $gkExcel[] = [
                '<center>' . $no++ . '</center>',
                '<center>' . $item->tanggal->format('d/m/Y') . '</center>',
                $item->nama_penerima ?? '-',
                $item->kebutuhan_peruntukan ?? '-',
                $item->deskripsi_barang ?? '-',
                '<center>' . ($item->satuan_galon ?? 0) . '</center>',
                $this->formatRupiah($item->harga_exc_ppn),
                $this->formatRupiah($item->ppn),
                $this->formatRupiah($item->harga_inc_ppn)
            ];
        }

        $xlsx = SimpleXLSXGen::fromArray($kmExcel, 'KEMASAN MASUK');
        $xlsx->addSheet($kkExcel, 'KEMASAN KELUAR');
        $xlsx->addSheet($gmExcel, 'GALON MASUK');
        $xlsx->addSheet($gkExcel, 'GALON KELUAR');
        
        return response($xlsx->downloadAs('Data_Inventory_Semua_Modul_' . $year . '.xlsx'));
    }
}
