<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetGalon extends Model
{
    protected $table = 'asset_galon';
    
    protected $fillable = [
        'tanggal',
        'pengirim',
        'penerima',
        'deskripsi',
        'quantity'
    ];
    
    protected $casts = [
        'tanggal' => 'date'
    ];
}
