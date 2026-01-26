<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KemasanMasukRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string',
            'nama_penerima' => 'required|string',
            'kebutuhan_peruntukan' => 'required|string',
            'deskripsi_barang' => 'required|string',
            'isi_pcs' => 'required|integer',
            'satuan_dus' => 'required|integer',
            'harga_exc_ppn' => 'required|numeric',
            'ppn' => 'required|numeric',
            'harga_inc_ppn' => 'required|numeric',
        ];
    }
}