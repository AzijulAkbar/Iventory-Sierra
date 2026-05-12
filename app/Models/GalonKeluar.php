<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalonKeluar extends Model
{
    use SoftDeletes;
    protected $table = 'galon_keluar';
    
    protected $fillable = [
        'tanggal',
        'nama_pengirim',
        'nama_penerima',
        'kebutuhan_peruntukan',
        'deskripsi_barang',
        'satuan_galon',
        'harga_exc_ppn',
        'ppn',
        'harga_inc_ppn',
    ];
    
    protected $casts = [
        'tanggal' => 'date',
    ];
}
