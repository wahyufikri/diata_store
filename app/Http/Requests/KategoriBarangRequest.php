<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriBarangRequest extends FormRequest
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
            'nama_kategori_barang'=>'required|string|max:20|unique:kategori_barang,nama_kategori_barang',
            'keterangan'=>'nullable|string'
        ];
    }

    public function messages(): array {
        return [
            'nama_kategori_barang.required'=>'Nama kategori barang wajib diisi',
            'nama_kategori_barang.max'=>'Maksimum nama kategori barang 20 karakter',
            'nama_kategori_barang.unique'=>'Nama kategori barang sudah ada',
        ];
    }
}
