<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KemasanMasuk extends Model
{
    protected $table = 'kemasan_masuk';
    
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
        'total'
    ];
    
    protected $casts = [
        'tanggal' => 'date',
    ];
}
