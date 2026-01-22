<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalonMasuk extends Model
{
    protected $table = 'galon_masuk';
    
    protected $fillable = [
        'tanggal',
        'nama_pengirim',
        'nama_penerima',
        'kebutuhan_peruntukan',
        'deskripsi_barang',
        'satuan_galon',
        'harga',
        'ppn',
        'harga_inc_ppn',
    ];
    
    protected $casts = [
        'tanggal' => 'date',
    ];
}
