<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        // Ambil ID dari route param
        $id = $this->route('kategori_barang'); // <-- ini yang benar

        return [
            'nama_kategori_barang' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kategori_barang', 'nama_kategori_barang')->ignore($id, 'id_kategori_barang'), // kolom PK di DB
            ],
            'keterangan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kategori_barang.required' => 'Nama kategori barang wajib diisi',
            'nama_kategori_barang.max' => 'Maksimum nama kategori barang 20 karakter',
            'nama_kategori_barang.unique' => 'Nama kategori barang sudah ada',
        ];
    }
}
