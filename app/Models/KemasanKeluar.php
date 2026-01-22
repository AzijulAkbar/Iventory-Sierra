<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KemasanKeluar extends Model
{
    protected $table = 'kemasan_keluar';
    
    protected $fillable = [
        'tanggal',
        'nama_pengirim',
        'nama_penerima',
        'kebutuhan_peruntukan',
        'deskripsi_barang',
        'isi_pcs',
        'satuan_dus',
        'harga_exc_ppn',
        'ppn',
        'harga_inc_ppn',
        'is_profit'
    ];
    
    protected $casts = [
        'tanggal' => 'date',
        'is_profit' => 'boolean',
    ];
}
