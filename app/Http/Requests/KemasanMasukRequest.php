<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KemasanMasukRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tanggal' => 'required|date',
            'nama_pengirim' => 'required|string|max:255',
            'nama_penerima' => 'required|string|max:255',
            'kebutuhan_peruntukan' => 'required|string|max:255',
            'deskripsi_barang' => 'required|string|max:255',
            'isi_pcs' => 'required|integer|min:1',
            'satuan_dus' => 'required|integer|min:1',
            'harga_exc_ppn' => 'required|numeric|min:0',
            'ppn' => 'required|numeric|min:0',
            'harga_inc_ppn' => 'required|numeric|min:0'
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'nama_pengirim.required' => 'Nama pengirim harus diisi.',
            'nama_penerima.required' => 'Nama penerima harus diisi.',
            'kebutuhan_peruntukan.required' => 'Kebutuhan & peruntukan harus diisi.',
            'deskripsi_barang.required' => 'Deskripsi barang harus diisi.',
            'isi_pcs.required' => 'Isi (Pcs) harus diisi.',
            'isi_pcs.integer' => 'Isi (Pcs) harus berupa angka.',
            'isi_pcs.min' => 'Isi (Pcs) minimal 1.',
            'satuan_dus.required' => 'Satuan (Dus) harus diisi.',
            'satuan_dus.integer' => 'Satuan (Dus) harus berupa angka.',
            'satuan_dus.min' => 'Satuan (Dus) minimal 1.',
            'harga_exc_ppn.required' => 'Harga Exc PPN harus diisi.',
            'harga_exc_ppn.numeric' => 'Harga Exc PPN harus berupa angka.',
            'harga_exc_ppn.min' => 'Harga Exc PPN tidak boleh negatif.',
            'ppn.required' => 'PPN harus diisi.',
            'ppn.numeric' => 'PPN harus berupa angka.',
            'ppn.min' => 'PPN tidak boleh negatif.',
            'harga_inc_ppn.required' => 'Harga Inc PPN harus diisi.',
            'harga_inc_ppn.numeric' => 'Harga Inc PPN harus berupa angka.',
            'harga_inc_ppn.min' => 'Harga Inc PPN tidak boleh negatif.'
        ];
    }
}
