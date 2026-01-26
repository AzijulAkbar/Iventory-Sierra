<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DropdownOption extends Model
{
    use HasFactory;

    protected $fillable = ['category', 'value', 'harga_satuan'];

    public static function getOptions($category)
    {
        return self::where('category', $category)->pluck('value')->toArray();
    }

    public static function getProductsWithPrice()
    {
        return self::where('category', 'deskripsi_barang')->get();
    }
}